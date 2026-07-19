<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AiConversation;
use App\Models\Assignment;
use App\Models\Material;
use App\Models\Program;
use App\Models\Schedule;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AiAssistantController extends Controller
{
    protected GeminiService $gemini;

    public function __construct(GeminiService $gemini)
    {
        $this->gemini = $gemini;
    }

    private function requireFeature(string $feature): void
    {
        $tenant = Auth::user()?->tenant;
        $enabled = $tenant?->settings['ai_features_enabled'] ?? [];
        if (!in_array($feature, $enabled)) {
            abort(403, 'Fitur AI ini dinonaktifkan oleh admin.');
        }
    }

    /**
     * Halaman utama AI Assistant.
     */
    public function index(Request $request)
    {
        $user     = Auth::user();
        $programs = Program::where('tenant_id', $user->tenant_id)->orderBy('title')->get(['id', 'title']);
        $history  = $this->recentHistory($user);

        // Jika ada ?conversation=, load history-nya
        $activeConv = null;
        if ($cid = $request->query('conversation')) {
            $activeConv = AiConversation::where('uuid', $cid)
                ->where('user_id', $user->id)
                ->first();
        }

        return view('teacher.ai.assistant', compact('programs', 'history', 'activeConv'));
    }

    /**
     * Kirim chat message.
     */
    public function chat(Request $request)
    {
        $this->requireFeature('teaching_assist');
        $user = Auth::user();

        $validated = $request->validate([
            'message'         => ['required', 'string', 'max:4000'],
            'conversation_id' => ['nullable', 'string', 'max:36'],
            'program_id'      => ['nullable', 'integer'],
            'material_id'     => ['nullable', 'integer'],
            'context'         => ['nullable', 'string', 'max:255'],
        ]);

        $message        = $validated['message'];
        $conversationId = $validated['conversation_id'] ?? null;
        $programId      = $validated['program_id'] ?? null;
        $materialId     = $validated['material_id'] ?? null;
        $extraContext   = $validated['context'] ?? null;

        // Cek apakah pertanyaan di luar konteks
        $guard = $this->contextGuard($message);
        if (! $guard['allowed']) {
            return response()->json([
                'success' => true,
                'text'    => $guard['reply'],
                'model'   => 'guard',
                'conversation_id' => $conversationId,
            ]);
        }

        // Bangun system prompt super-kaya
        $systemPrompt = $this->buildSystemPrompt($user, $programId, $extraContext);

        // Bangun deep context dari data tenant
        $tenantContext = $this->buildTenantContext($user, $programId, $materialId);

        // Ambil atau buat conversation
        $conversation = null;
        if (! empty($conversationId)) {
            $conversation = AiConversation::where('uuid', $conversationId)
                ->where('user_id', $user->id)
                ->first();
        }

        if (! $conversation) {
            $conversation = AiConversation::create([
                'uuid'      => (string) Str::uuid(),
                'tenant_id' => $user->tenant_id,
                'user_id'   => $user->id,
                'title'     => Str::limit(strip_tags($message), 80),
                'context'   => $programId ? 'program:' . $programId : null,
            ]);
        }

        // Bangun messages
        $history  = $conversation->messages ?? [];
        $messages = [];

        // System message (invisible to user)
        $fullSystem = $systemPrompt . "\n\n" . $tenantContext;
        $messages[] = ['role' => 'user', 'text' => $fullSystem];
        $messages[] = ['role' => 'model', 'text' => 'Baik, saya siap membantu.'];

        // History
        foreach ($history as $h) {
            $role = ($h['role'] === 'model') ? 'model' : 'user';
            $messages[] = ['role' => $role, 'text' => $h['text']];
        }

        // Current message
        $messages[] = ['role' => 'user', 'text' => $message];

        // Panggil Gemini
        $result = $this->gemini->chat($messages, 'teaching_assist');

        // Simpan history
        $history[] = ['role' => 'user', 'text' => $message];

        if ($result['success'] && ! empty($result['text'])) {
            $history[] = ['role' => 'model', 'text' => $result['text']];
        }

        try {
            // Batasi history ke 40 item terakhir agar tidak overload
            if (count($history) > 40) {
                $history = array_slice($history, -40);
            }
            $conversation->messages = $history;
            $conversation->title    = Str::limit(strip_tags($message), 80);
            $conversation->save();
        } catch (\Throwable $e) {
            Log::error('[AI Chat] Gagal menyimpan history: ' . $e->getMessage());
        }

        return response()->json([
            'success'         => $result['success'],
            'text'            => $result['text'] ?? null,
            'error'           => $result['error'] ?? null,
            'conversation_id' => $conversation->uuid,
            'model'           => $result['model'] ?? null,
        ]);
    }

    /** JSON: materi by program (untuk cascading dropdown) */
    public function materialsByProgram(Request $request)
    {
        $user      = Auth::user();
        $programId = (int) $request->query('program_id', 0);
        if (! $programId) return response()->json(['materials' => []]);
        $materials = \App\Models\Material::where('tenant_id', $user->tenant_id)->where('program_id', $programId)->orderBy('title')->get(['id', 'title']);
        return response()->json(['materials' => $materials]);
    }

    /**
     * Riwayat chat.
     */
    public function history(Request $request)
    {
        $user    = Auth::user();
        $history = $this->recentHistory($user);

        return response()->json(['success' => true, 'data' => $history]);
    }

    /**
     * Load satu conversation lengkap.
     */
    public function show($uuid)
    {
        $user = Auth::user();

        $conv = AiConversation::where('uuid', $uuid)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return response()->json([
            'success'  => true,
            'data'     => [
                'uuid'     => $conv->uuid,
                'title'    => $conv->title,
                'messages' => $conv->messages ?? [],
                'context'  => $conv->context,
                'created_at' => $conv->created_at?->toISOString(),
            ],
        ]);
    }

    /**
     * Hapus conversation.
     */
    public function delete(Request $request, $uuid)
    {
        $user = Auth::user();

        AiConversation::where('uuid', $uuid)
            ->where('user_id', $user->id)
            ->delete();

        return response()->json(['success' => true]);
    }

    // ==================== SYSTEM PROMPT ====================

    protected function buildSystemPrompt($user, ?int $programId, ?string $extraContext): string
    {
        $name = $user->name ?? 'Guru';

        $prompt = <<<PROMPT
Kamu adalah AI Asisten Mengajar untuk LMS Lenbee. Nama guru: {$name}.

⚠️ ATURAN KETAT:
1. HANYA jawab pertanyaan seputar: mengajar, pendidikan, kurikulum, membuat soal, RPP, penilaian, feedback siswa, ice breaking, aktivitas kelas, administrasi guru, dan fitur-fitur LMS Lenbee.
2. Jika pertanyaan DI LUAR konteks di atas, tolak dengan sopan: "Maaf, saya hanya bisa membantu pertanyaan seputar mengajar dan pendidikan."
3. Jika pertanyaan ambigu, tanyakan: "Bisa diperjelas konteks mengajarnya?"

📝 FORMAT RESPON:
- Gunakan **tebal** untuk kata kunci penting
- Gunakan *miring* untuk istilah asing
- Gunakan bullet (-) atau nomor (1.) untuk list
- Gunakan paragraf pendek, maksimal 3-4 baris
- ✅ HEMAT TOKEN: langsung ke inti, jangan bertele-tele, jangan ulangi pertanyaan user

📋 SINGKAT & PADAT:
- Jawab dalam 2-4 paragraf pendek
- Jika diminta list, langsung berikan listnya tanpa pembukaan panjang
- Jangan pernah mengulangi pertanyaan user di awal jawaban
PROMPT;

        if ($programId) {
            $program = Program::find($programId);
            if ($program) {
                $prompt .= "\n\n📚 KONTEKS PROGRAM AKTIF:\n" .
                          "Nama: \"{$program->title}\"\n" .
                          "Level: " . ($program->level ?? 'N/A') . "\n" .
                          "Deskripsi: " . ($program->description ? Str::limit($program->description, 300) : 'N/A') . "\n";
            }
        }

        if ($extraContext) {
            $prompt .= "\n🗒️ Konteks tambahan: {$extraContext}";
        }

        return $prompt;
    }

    // ==================== DEEP CONTEXT ====================

    protected function buildTenantContext($user, ?int $programId, ?int $materialId = null): string
    {
        $ctx = "📊 DATA TENANT:\n";

        // Ringkasan program
        $programs = Program::where('tenant_id', $user->tenant_id)->get(['id', 'title', 'level']);
        $ctx .= "- Total program: {$programs->count()}\n";
        if ($programs->isNotEmpty()) {
            $ctx .= "  Daftar: " . $programs->map(fn($p) => "\"{$p->title}\" (level: {$p->level})")->join(', ') . "\n";
        }

        // Jika ada program spesifik, detailkan
        if ($programId) {
            $ctx .= "\n📘 DETAIL PROGRAM #{$programId}:\n";

            $materials = Material::where('tenant_id', $user->tenant_id)
                ->where('program_id', $programId)
                ->get(['title', 'description', 'type']);
            $ctx .= "- Materi ({$materials->count()}): ";
            $ctx .= $materials->isNotEmpty()
                ? $materials->map(fn($m) => "\"{$m->title}\"")->join(', ')
                : '(belum ada)';
            $ctx .= "\n";

            $assignments = Assignment::where('tenant_id', $user->tenant_id)
                ->where('program_id', $programId)
                ->get(['title', 'question_type', 'max_score']);
            $ctx .= "- Tugas ({$assignments->count()}): ";
            $ctx .= $assignments->isNotEmpty()
                ? $assignments->map(fn($a) => "\"{$a->title}\" (tipe: {$a->question_type}, skor: {$a->max_score})")->join(', ')
                : '(belum ada)';
            $ctx .= "\n";

            $schedules = Schedule::where('tenant_id', $user->tenant_id)
                ->where('program_id', $programId)
                ->where('start_time', '>=', now())
                ->orderBy('start_time')
                ->limit(5)
                ->get(['title', 'start_time', 'location']);
            $ctx .= "- Jadwal mendatang ({$schedules->count()}): ";
            $ctx .= $schedules->isNotEmpty()
                ? $schedules->map(fn($s) => "\"{$s->title}\" ({$s->start_time})")->join(', ')
                : '(belum ada)';
            $ctx .= "\n";
        }

        // Panduan fitur (tutorial-aware)
        $ctx .= "\n📖 PANDUAN FITUR LENBEE (untuk menjawab pertanyaan user):\n";
        $ctx .= "Fitur guru: Dashboard, Kelas, Siswa, Program, Materi, Tugas (6 tipe: pilihan ganda/benar-salah/isian/essay/upload/matching, auto-grade, import/export Excel/Word/PDF/Aiken), Jadwal (absensi hadir/terlambat/absen), Misi (gamification, poin/lencana), Laporan (export CSV), Sertifikat, AI Assistant.\n";
        $ctx .= "Fitur siswa: Dashboard, Program, Materi, Tugas, Jadwal (booking), Nilai, Progres, Sertifikat, Misi.\n";

        // Injeksi isi materi jika dipilih
        if ($materialId) {
            $m = \App\Models\Material::where('tenant_id', $user->tenant_id)->find($materialId);
            if ($m) {
                $desc = strip_tags($m->description ?? $m->body ?? $m->content ?? '');
                $ctx .= "\n📖 MATERI DIPILIH: \"{$m->title}\"\n" . \Illuminate\Support\Str::limit($desc, 3000) . "\n";
            }
        }

        return $ctx;
    }

    // ==================== CONTEXT GUARD ====================

    protected function contextGuard(string $message): array
    {
        $msg = strtolower(trim($message));

        // Kata kunci yang DITOLAK (di luar konteks mengajar)
        $blocked = [
            'hack', 'crack', 'password', 'login', 'exploit', 'malware', 'virus',
            'bitcoin', 'crypto', 'saham', 'trading', 'investasi',
            'pacaran', 'dating', 'menikah',
            'resep', 'masak', 'makanan', 'restoran',
            'politik', 'pemilu', 'presiden', 'partai',
            'film', 'drama', 'anime', 'game online', 'free fire', 'mobile legend',
            'cuaca', 'berita', 'gosip', 'selebriti',
            'coding', 'programming', 'javascript', 'python', 'debug',
            'translate', 'terjemahkan',
        ];

        foreach ($blocked as $word) {
            if (str_contains($msg, $word)) {
                return [
                    'allowed' => false,
                    'reply'   => '🙅 Maaf, saya hanya bisa membantu pertanyaan seputar **mengajar dan pendidikan**. Silakan ajukan pertanyaan terkait mengajar, membuat soal, RPP, penilaian, atau manajemen kelas.',
                ];
            }
        }

        return ['allowed' => true];
    }

    // ==================== HISTORY ====================

    protected function recentHistory($user, int $limit = 30)
    {
        return AiConversation::where('user_id', $user->id)
            ->latest('updated_at')
            ->take($limit)
            ->get(['uuid', 'title', 'context', 'updated_at', 'created_at']);
    }
}
