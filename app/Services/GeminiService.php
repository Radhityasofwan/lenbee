<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Shared wrapper untuk Google Gemini API — Multi-Key + Auto-Failover.
 *
 * API keys disimpan terenkripsi di tenant->settings->gemini_api_keys (array).
 * Saat rate-limit (429), service otomatis berpindah ke model fallback berikutnya.
 * Jika semua model pada satu key habis, pindah ke key berikutnya.
 * Pola: Key1→ModelA → Key1→ModelB → ... → Key2→ModelA → ...
 */
class GeminiService
{
    protected string $baseUrl;
    protected int $timeout;
    protected bool $logRequests;

    public function __construct()
    {
        $this->baseUrl     = config('gemini.base_url');
        $this->timeout     = config('gemini.timeout', 60);
        $this->logRequests = config('gemini.log_requests', false);
    }

    // ==================== PUBLIC API ====================

    /**
     * Generate content — dengan auto-failover key + model.
     */
    public function generate(string $prompt, ?string $useCase = null, array $options = []): array
    {
        $payload = fn($model) => [
            'contents' => [
                ['parts' => [['text' => $prompt]]],
            ],
            'generationConfig' => [
                'temperature'     => $options['temperature'] ?? config('gemini.defaults.temperature', 0.7),
                'topP'            => $options['topP'] ?? config('gemini.defaults.top_p', 0.95),
                'topK'            => $options['topK'] ?? config('gemini.defaults.top_k', 40),
                'maxOutputTokens' => $options['maxOutputTokens'] ?? config('gemini.defaults.max_output_tokens', 4096),
            ],
        ];

        $result = $this->tryWithFailover('generateContent', $payload, $useCase);

        if (! $result['success']) {
            return $result;
        }

        $text = $result['data']['candidates'][0]['content']['parts'][0]['text'] ?? null;

        // Track active model + key for admin dashboard
        self::trackActiveSession($result['model'] ?? 'unknown', $result['key_label'] ?? 'Key #' . ($result['key_idx'] ?? 0), $useCase);

        return [
            'success' => true,
            'text'    => $text,
            'error'   => null,
            'model'   => $result['model'],
            'key_idx' => $result['key_idx'],
        ];
    }

    /**
     * Generate structured JSON output.
     */
    public function generateJson(string $prompt, ?string $useCase = null, array $options = []): array
    {
        $jsonPrompt = $prompt . "\n\n⚠️ OUTPUT HARUS DALAM FORMAT JSON VALID. Jangan tambahkan teks apapun di luar JSON. Jangan gunakan markdown code block. Jangan gunakan karakter kontrol literal (tab, newline) di dalam string JSON — gunakan escape sequence \\n, \\t, \\r.";

        // Naikkan maxOutputTokens untuk menghindari output terpotong
        $mergedOptions = array_merge($options, [
            'temperature'     => 0.3,
            'maxOutputTokens' => $options['maxOutputTokens'] ?? 8192,
        ]);

        $result = $this->generate($jsonPrompt, $useCase, $mergedOptions);

        if (! $result['success']) {
            return $result;
        }

        $rawText = $result['text'] ?? null;

        // Guard: API returned no text at all (safety filter, empty response, etc.)
        if ($rawText === null || $rawText === '') {
            Log::error('[Gemini JSON] API returned empty text', [
                'result_keys' => array_keys($result),
                'model' => $result['model'] ?? 'unknown',
            ]);
            return [
                'success' => false,
                'text'    => null,
                'error'   => 'Gagal generate soal: AI tidak menghasilkan output (kemungkinan safety filter). Coba ubah topik atau kurangi jumlah soal.',
                'model'   => $result['model'] ?? null,
            ];
        }

        // Decode dengan full error tracking
        ['decoded' => $decoded, 'error' => $error] = $this->robustJsonDecode($rawText);

        if ($decoded !== null) {
            return [
                'success' => true,
                'data'    => $decoded,
                'error'   => null,
                'model'   => $result['model'],
            ];
        }

        // Debug: simpan raw text ke file untuk inspeksi
        $debugPath = storage_path('logs/ai_response_failed.txt');
        file_put_contents($debugPath, "=== AI RESPONSE FAILED ===\n");
        file_put_contents($debugPath, "Date: " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);
        file_put_contents($debugPath, "Error: " . $error . "\n", FILE_APPEND);
        file_put_contents($debugPath, "Length: " . strlen($rawText) . "\n", FILE_APPEND);
        file_put_contents($debugPath, "Hex (first 2000): " . substr(bin2hex($rawText), 0, 2000) . "\n", FILE_APPEND);
        file_put_contents($debugPath, "Raw text:\n" . $rawText . "\n", FILE_APPEND);
        file_put_contents($debugPath, "=== END ===\n\n", FILE_APPEND);

        $ctrlPositions = [];
        for ($i = 0; $i < min(strlen($rawText), 2000); $i++) {
            $o = ord($rawText[$i]);
            if ($o <= 0x1F || $o === 0x7F || ($o >= 0x80 && $o <= 0x9F)) {
                $ctrlPositions[] = "pos{$i}=0x" . dechex($o);
            }
        }

        Log::error('[Gemini JSON] Parse gagal', [
            'text_preview'   => substr($rawText, 0, 300),
            'text_len'       => strlen($rawText),
            'error'          => $error,
            'ctrl_chars_found' => $ctrlPositions,
            'debug_file'     => $debugPath,
        ]);

        return [
            'success' => false,
            'text'    => substr($rawText, 0, 500),
            'error'   => 'Gagal parse JSON dari response AI: ' . $error,
            'model'   => $result['model'],
        ];
    }

    /**
     * Robust JSON decode — coba decode dengan berbagai strategi sanitasi.
     * Return ['decoded' => array|null, 'error' => string].
     */
    private function robustJsonDecode(string $rawText): array
    {
        $lastError = 'Unknown';

        // Pre-sanitasi: pastikan UTF-8 valid + hapus BOM
        $text = $this->sanitizeUtf8($rawText);

        // 1) Hapus markdown code block wrapper
        $text = preg_replace('/^```(?:json)?\s*\n?/i', '', $text);
        $text = preg_replace('/\n?```\s*$/i', '', $text);
        $text = trim($text);

        // 2) Ekstrak JSON object/array dari teks
        $text = $this->extractJson($text);

        // 2.5) Repair truncated/incomplete JSON sebelum decode attempts
        $repaired = $this->repairTruncatedJson($text);

        // 3) Coba decode bertahap
        // Note: apply repair + control strip pada setiap attempt
        $attempts = [
            // Raw + repair
            function() use ($repaired, &$lastError) { return $this->attemptDecode($repaired, $lastError); },
            // Strip control (selective) + repair
            function() use ($text, &$lastError) {
                return $this->attemptDecode($this->repairTruncatedJson($this->stripControl($text, false)), $lastError);
            },
            // Strip control (aggressive) + repair
            function() use ($text, &$lastError) {
                return $this->attemptDecode($this->repairTruncatedJson($this->stripControl($text, true)), $lastError);
            },
            // Escape control in strings + repair
            function() use ($text, &$lastError) {
                return $this->attemptDecode($this->repairTruncatedJson($this->escapeControlCharsInJsonStrings($text)), $lastError);
            },
            // Escape + aggressive strip + repair
            function() use ($text, &$lastError) {
                return $this->attemptDecode($this->repairTruncatedJson($this->stripControl($this->escapeControlCharsInJsonStrings($text), true)), $lastError);
            },
            // Ultimate: ASCII-only + repair
            function() use ($repaired, &$lastError) {
                $clean = preg_replace('/[^\x20-\x7E]/', '', $repaired) ?? $repaired;
                if ($clean === '') { $lastError = 'Teks kosong setelah ASCII cleanup'; return null; }
                return $this->attemptDecode($clean, $lastError);
            },
        ];

        foreach ($attempts as $attempt) {
            $result = $attempt();
            if ($result !== null && is_array($result)) {
                return ['decoded' => $result, 'error' => ''];
            }
        }

        return ['decoded' => null, 'error' => $lastError];
    }

    /** Single json_decode attempt with error tracking */
    private function attemptDecode(string $text, string &$lastError): ?array
    {
        if ($text === '') {
            $lastError = 'Teks kosong setelah sanitasi';
            return null;
        }

        try {
            $decoded = json_decode($text, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            $lastError = $e->getMessage();
            return null;
        }

        // JSON valid tapi bukan array (misal: null, string, number literal)
        if (!is_array($decoded)) {
            $lastError = 'JSON valid tapi bukan object/array (tipe: ' . gettype($decoded) . ')';
            return null;
        }

        return $decoded;
    }

    /** Pastikan UTF-8 valid. Kalau tidak, bersihkan. */
    private function sanitizeUtf8(string $text): string
    {
        // Hapus BOM
        $text = str_replace(["\xEF\xBB\xBF", "\x00"], '', $text);

        // Deteksi & perbaiki UTF-8
        if (!mb_check_encoding($text, 'UTF-8')) {
            // Hapus byte yang bukan UTF-8 valid
            $text = mb_convert_encoding($text, 'UTF-8', 'UTF-8');
            // Fallback: hapus semua non-printable high bytes jika masih rusak
            if (!mb_check_encoding($text, 'UTF-8')) {
                $text = preg_replace('/[^\x20-\x7E\x{0080}-\x{FFFF}]/u', '', $text) ?? $text;
            }
        }

        return $text;
    }

    /** Ekstrak JSON object/array dari teks yang mungkin dibungkus teks lain */
    private function extractJson(string $text): string
    {
        if (str_starts_with($text, '{') || str_starts_with($text, '[')) {
            return $text;
        }

        $start = strpos($text, '{');
        if ($start === false) $start = strpos($text, '[');
        if ($start === false) return $text; // no JSON found

        $text = substr($text, $start);
        $lastBrace = strrpos($text, '}');
        $lastBracket = strrpos($text, ']');
        $end = max((int)$lastBrace, (int)$lastBracket);
        if ($end > 0) $text = substr($text, 0, $end + 1);

        return $text;
    }

    /**
     * Repair truncated/incomplete JSON dari AI.
     * - Hapus trailing comma sebelum } atau ]
     * - Tutup unclosed string
     * - Tutup unclosed bracket/brace dalam urutan yang benar (LIFO)
     */
    private function repairTruncatedJson(string $text): string
    {
        // 1) Hapus trailing comma sebelum closing bracket/brace
        $text = preg_replace('/,\s*([}\]])/', '$1', $text);

        // 2) Tutup unclosed string
        $text = $this->closeUnclosedString($text);

        // 3) Hapus trailing comma (lagi, setelah close string)
        $text = rtrim($text, ",\n\r\t ");

        // 4) Track bracket stack dan tutup dalam urutan LIFO
        $stack = [];
        $len = strlen($text);
        $inString = false;
        $escaped = false;

        for ($i = 0; $i < $len; $i++) {
            $ch = $text[$i];
            if ($inString) {
                if ($escaped) { $escaped = false; continue; }
                if ($ch === '\\') { $escaped = true; continue; }
                if ($ch === '"') { $inString = false; continue; }
            } else {
                if ($ch === '"') { $inString = true; }
                elseif ($ch === '{' || $ch === '[') { $stack[] = $ch; }
                elseif ($ch === '}') {
                    if (!empty($stack) && end($stack) === '{') array_pop($stack);
                }
                elseif ($ch === ']') {
                    if (!empty($stack) && end($stack) === '[') array_pop($stack);
                }
            }
        }

        // Tutup unclosed brackets dalam urutan LIFO (reverse stack)
        $closers = '';
        while (!empty($stack)) {
            $opener = array_pop($stack);
            $closers .= ($opener === '{') ? '}' : ']';
        }

        return $text . $closers;
    }

    /** Tutup unclosed string (jika jumlah " ganjil). */
    private function closeUnclosedString(string $text): string
    {
        $quoteCount = 0;
        $len = strlen($text);
        $escaped = false;

        for ($i = 0; $i < $len; $i++) {
            if ($escaped) { $escaped = false; continue; }
            if ($text[$i] === '\\') { $escaped = true; continue; }
            if ($text[$i] === '"') $quoteCount++;
        }

        if ($quoteCount % 2 !== 0) {
            // Temukan " terakhir yang tidak di-escape
            $escaped = false;
            $lastUnescaped = null;
            for ($i = 0; $i < $len; $i++) {
                if ($escaped) { $escaped = false; continue; }
                if ($text[$i] === '\\') { $escaped = true; continue; }
                if ($text[$i] === '"') $lastUnescaped = $i;
            }
            if ($lastUnescaped !== null) {
                $text = substr($text, 0, $lastUnescaped + 1) . '"' . substr($text, $lastUnescaped + 1);
            }
        }

        return $text;
    }

    /**
     * Hapus control characters — 100% byte-level, zero regex, UTF-8 aware.
     * Tidak akan corrupt multi-byte UTF-8 sequences.
     */
    private function stripControl(string $text, bool $aggressive): string
    {
        $result = '';
        $len = strlen($text);
        $i = 0;

        while ($i < $len) {
            $byte = ord($text[$i]);

            // Tentukan panjang UTF-8 sequence
            $seqLen = 1;
            if (($byte & 0x80) === 0x00)      $seqLen = 1;       // ASCII
            elseif (($byte & 0xE0) === 0xC0)  $seqLen = 2;       // 2-byte (U+0080-U+07FF)
            elseif (($byte & 0xF0) === 0xE0)  $seqLen = 3;       // 3-byte (U+0800-U+FFFF)
            elseif (($byte & 0xF8) === 0xF0)  $seqLen = 4;       // 4-byte (U+10000-U+10FFFF)

            // Hanya hapus single-byte control chars (ASCII control + DEL)
            // Multi-byte sequences dilewati utuh untuk menghindari corrupt UTF-8
            $shouldRemove = false;

            if ($seqLen === 1) {
                if ($aggressive) {
                    // Hapus: 0x00-0x1F (control) + 0x7F (DEL)
                    $shouldRemove = ($byte <= 0x1F || $byte === 0x7F);
                } else {
                    // Hapus: non-whitespace control chars saja
                    $shouldRemove = ($byte <= 0x08 || $byte === 0x0B || $byte === 0x0C
                        || ($byte >= 0x0E && $byte <= 0x1F) || $byte === 0x7F);
                }
            } elseif ($seqLen === 2) {
                // Cek C1 control chars: U+0080-U+009F = 0xC2 0x80-0xC2 0x9F
                if ($byte === 0xC2 && $i + 1 < $len) {
                    $next = ord($text[$i + 1]);
                    if ($next >= 0x80 && $next <= 0x9F) {
                        $shouldRemove = true;
                    }
                }
            } elseif ($seqLen === 3 && $i + 2 < $len) {
                // Cek Unicode Line Separator (U+2028 = 0xE2 0x80 0xA8)
                // dan Paragraph Separator (U+2029 = 0xE2 0x80 0xA9)
                if ($byte === 0xE2 && ord($text[$i + 1]) === 0x80
                    && (ord($text[$i + 2]) === 0xA8 || ord($text[$i + 2]) === 0xA9)) {
                    $shouldRemove = true;
                }
            }

            if ($shouldRemove) {
                $i += $seqLen; // Skip seluruh sequence
            } else {
                // Copy seluruh multi-byte sequence
                for ($j = 0; $j < $seqLen && ($i + $j) < $len; $j++) {
                    $result .= $text[$i + $j];
                }
                $i += $seqLen;
            }
        }

        return $result;
    }

    /**
     * Escape control characters yang berada di DALAM string JSON (di antara tanda kutip).
     * Tidak menyentuh karakter di luar string (whitespace struktural).
     */
    private function escapeControlCharsInJsonStrings(string $json): string
    {
        $result = '';
        $length = strlen($json);
        $inString = false;
        $escaped = false;

        for ($i = 0; $i < $length; $i++) {
            $ch = $json[$i];
            $ord = ord($ch);

            if ($inString) {
                if ($escaped) {
                    $result .= $ch;
                    $escaped = false;
                } elseif ($ch === '\\') {
                    $result .= $ch;
                    $escaped = true;
                } elseif ($ch === '"') {
                    $result .= $ch;
                    $inString = false;
                } elseif ($ord <= 0x1F || $ord === 0x7F) {
                    $result .= match ($ch) {
                        "\t"   => '\t',
                        "\n"   => '\n',
                        "\r"   => '\r',
                        "\f"   => '\f',
                        "\b"   => '\b',
                        default => sprintf('\u%04X', $ord),
                    };
                } else {
                    $result .= $ch;
                }
            } else {
                if ($ch === '"') $inString = true;
                $result .= $ch;
            }
        }

        return $result;
    }

    /**
     * Multi-turn chat — dengan auto-failover.
     */
    public function chat(array $messages, ?string $useCase = null): array
    {
        $contents = [];
        foreach ($messages as $msg) {
            $contents[] = [
                'role'  => $msg['role'] === 'model' ? 'model' : 'user',
                'parts' => [['text' => $msg['text']]],
            ];
        }

        $payload = fn($model) => [
            'contents' => $contents,
            'generationConfig' => [
                'temperature'     => config('gemini.defaults.temperature', 0.7),
                'topP'            => config('gemini.defaults.top_p', 0.95),
                'topK'            => config('gemini.defaults.top_k', 40),
                'maxOutputTokens' => config('gemini.defaults.max_output_tokens', 4096),
            ],
        ];

        $result = $this->tryWithFailover('generateContent', $payload, $useCase);

        if (! $result['success']) {
            return $result;
        }

        $text = $result['data']['candidates'][0]['content']['parts'][0]['text'] ?? null;

        self::trackActiveSession($result['model'] ?? 'unknown', $result['key_label'] ?? 'Key #' . ($result['key_idx'] ?? 0), $useCase);

        return [
            'success' => true,
            'text'    => $text,
            'error'   => null,
            'model'   => $result['model'],
            'key_idx' => $result['key_idx'],
        ];
    }

    /**
     * Text embedding.
     */
    public function embed(string $text): array
    {
        $payload = fn($model) => [
            'model'   => $model,
            'content' => ['parts' => [['text' => $text]]],
        ];

        $result = $this->tryWithFailover('embedContent', $payload, 'embedding');

        if (! $result['success']) {
            return $result;
        }

        return [
            'success'   => true,
            'embedding' => $result['data']['embedding']['values'] ?? null,
            'error'     => null,
        ];
    }

    /**
     * Test single API key validity.
     */
    public function testConnection(string $apiKey): array
    {
        $url = $this->buildUrl('models/gemini-2.5-flash:generateContent', $apiKey);

        $payload = [
            'contents' => [
                ['parts' => [['text' => 'Say "OK" only.']]],
            ],
            'generationConfig' => ['maxOutputTokens' => 10],
        ];

        try {
            $response = Http::timeout(15)->post($url, $payload);

            if ($response->successful()) {
                return ['success' => true, 'error' => null];
            }

            $err = $response->json();
            $msg = $err['error']['message'] ?? 'Unknown error (HTTP ' . $response->status() . ')';
            return ['success' => false, 'error' => $msg];
        } catch (\Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    // ==================== FAILOVER ENGINE ====================

    /**
     * Auto-failover: iterasi semua API key × model fallback chain.
     *
     * Pola:
     *   Key[0] × Model[0] → Key[0] × Model[1] → ... Key[0] × Model[N]
     *   Key[1] × Model[0] → Key[1] × Model[1] → ... Key[1] × Model[N]
     *   ...
     *   sampai sukses, atau semua kombinasi habis.
     *
     * @param string   $method  'generateContent' | 'embedContent'
     * @param callable $payload fn(string $modelName): array
     * @param string|null $useCase
     * @return array
     */
    protected function tryWithFailover(string $method, callable $payload, ?string $useCase = null): array
    {
        $keys        = $this->allApiKeys();
        $primaryModel= $this->modelName($useCase);
        $fallbackChain = $this->buildFallbackChain($primaryModel);

        if (empty($keys)) {
            return $this->error('API key belum dikonfigurasi. Hubungi admin untuk menambahkan API key di AI Settings.');
        }

        $lastError = null;

        foreach ($keys as $ki => $key) {
            foreach ($fallbackChain as $model) {
                $url = $this->buildUrl("models/{$model}:{$method}", $key);

                $response = $this->send($url, $payload($model));

                if ($response['success']) {
                    if ($this->logRequests) {
                        Log::info('[Gemini] Success via failover', [
                            'key_idx' => $ki,
                            'model'   => $model,
                            'method'  => $method,
                        ]);
                    }
                    return [
                        'success' => true,
                        'data'    => $response['data'],
                        'model'   => $model,
                        'key_idx' => $ki,
                    ];
                }

                $lastError = $response['error'];

                // Jika bukan rate-limit (429), model/key ini invalid
                // Lanjut ke model berikutnya hanya jika rate-limit
                if (! str_contains($lastError ?? '', '429') && ! str_contains($lastError ?? '', 'RESOURCE_EXHAUSTED')) {
                    // Jika bukan rate-limit, mungkin key invalid → skip key ini
                    if (str_contains($lastError ?? '', 'API_KEY_INVALID') || str_contains($lastError ?? '', 'PERMISSION_DENIED')) {
                        if ($this->logRequests) {
                            Log::warning("[Gemini] Key #{$ki} invalid, skipping...");
                        }
                        break; // skip ke key berikutnya
                    }
                    // Untuk error lain, tetap lanjut model berikutnya
                }

                if ($this->logRequests) {
                    Log::warning("[Gemini] Rate-limit key #{$ki} model {$model}, trying next...");
                }

                // Jeda singkat antar percobaan
                usleep(200_000); // 0.2s
            }
        }

        $msg = $lastError ?: 'Semua API key dan model telah mencapai limit. Silakan tambahkan API key baru atau tunggu beberapa saat.';
        return $this->error($msg);
    }

    /**
     * Kirim HTTP request ke Gemini API (single attempt, no retry — failover handles retries).
     */
    protected function send(string $url, array $payload): array
    {
        try {
            $start    = microtime(true);
            $response = Http::timeout($this->timeout)->post($url, $payload);
            $elapsed  = round((microtime(true) - $start) * 1000);

            if ($this->logRequests) {
                Log::info('[Gemini] Request', [
                    'url'     => $url,
                    'status'  => $response->status(),
                    'elapsed_ms' => $elapsed,
                ]);
            }

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data'    => $response->json(),
                ];
            }

            $status = $response->status();
            $body   = $response->json();
            $error  = $body['error']['message'] ?? ('HTTP ' . $status);

            // Klasifikasi error untuk failover
            if ($status === 429) {
                $error = '429 RATE_LIMIT: ' . $error;
            }

            return $this->error($error);

        } catch (\Throwable $e) {
            Log::error('[Gemini] Exception: ' . $e->getMessage());
            return $this->error($e->getMessage());
        }
    }

    // ==================== HELPERS ====================

    /**
     * Ambil semua API key (decrypted) dari tenant.
     */
    protected function allApiKeys(): array
    {
        try {
            $user   = auth()->user();
            $tenant = $user?->tenant;

            if (! $tenant || ! $tenant->exists) {
                // Fallback: coba tenant pertama (untuk system admin)
                $tenant = \App\Models\Tenant::first();
            }

            if (! $tenant) {
                return [];
            }

            $settings = $tenant->settings ?? [];

            // Support format baru (array) dan lama (string tunggal)
            $keys = $settings['gemini_api_keys'] ?? [];

            if (empty($keys) && ! empty($settings['gemini_api_key'] ?? null)) {
                // Migrasi dari format lama: single key → array
                $keys = [['key' => $settings['gemini_api_key'], 'label' => 'Default']];
            }

            $decrypted = [];
            foreach ($keys as $entry) {
                try {
                    $decrypted[] = Crypt::decryptString($entry['key']);
                } catch (\Throwable) {
                    // Skip key yang corrupt
                }
            }

            return $decrypted;
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Nama model dari use-case config.
     */
    protected function modelName(?string $useCase): string
    {
        $key    = $useCase ?? config('gemini.default_model', 'teaching_assist');
        $models = config('gemini.models', []);
        $config = $models[$key] ?? $models['teaching_assist'] ?? reset($models);
        return $config['model'] ?? 'gemini-2.5-flash';
    }

    /**
     * Bangun fallback chain: model primer dulu, lalu model fallback dari config.
     * Model primer tidak diduplikasi.
     */
    protected function buildFallbackChain(string $primaryModel): array
    {
        $chain   = [$primaryModel];
        $fallbacks = config('gemini.fallback_chain', []);

        foreach ($fallbacks as $fb) {
            if ($fb !== $primaryModel && ! in_array($fb, $chain, true)) {
                $chain[] = $fb;
            }
        }

        return $chain;
    }

    /**
     * Build URL dengan API key sebagai query parameter.
     */
    protected function buildUrl(string $path, string $apiKey): string
    {
        return "{$this->baseUrl}/{$path}?key=" . urlencode($apiKey);
    }

    protected function error(string $message): array
    {
        return [
            'success' => false,
            'text'    => null,
            'error'   => $message,
        ];
    }

    // ==================== Usage Tracking ====================

    /**
     * Track currently active model + API key for admin dashboard.
     */
    public static function trackActiveSession(string $model, string $keyLabel, ?string $useCase): void
    {
        $data = [
            'model'     => $model,
            'key_label' => $keyLabel,
            'use_case'  => $useCase ?? 'unknown',
            'timestamp' => now()->toDateTimeString(),
        ];
        Cache::put('ai_active_session', $data, 3600);
    }

    /**
     * Get current active session info.
     */
    public static function getActiveSession(): ?array
    {
        return Cache::get('ai_active_session');
    }

    /**
     * Track per-use-case model usage for admin monitoring.
     */
    public static function trackUsage(string $useCase): void
    {
        $today = date('Y-m-d');
        $key   = 'ai_model_usage:' . $today;
        $data  = Cache::get($key, []);
        $data[$useCase] = ($data[$useCase] ?? 0) + 1;
        Cache::put($key, $data, 86400);
    }

    /**
     * Get today's per-use-case usage stats.
     */
    public static function getModelUsageStats(): array
    {
        $today = date('Y-m-d');
        return Cache::get('ai_model_usage:' . $today, []);
    }
}
