<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WelcomeSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WelcomeEditorController extends Controller
{
    public function index()
    {
        $sections = WelcomeSection::orderBy('sort_order')->get();
        return view('admin.welcome-editor.index', compact('sections'));
    }

    public function edit(WelcomeSection $section)
    {
        return view('admin.welcome-editor.edit', compact('section'));
    }

    public function update(Request $request, WelcomeSection $section)
    {
        $rules = [
            'title' => 'nullable|string|max:500',
            'subtitle' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
            'content' => 'nullable|array',
            'delete_screenshots' => 'nullable|array',
        ];

        // Only validate screenshot files for the screenshots section
        if ($section->section_key === 'screenshots') {
            $roles = ['admin', 'owner', 'teacher', 'student', 'parent'];
            foreach ($roles as $role) {
                // Accept ALL common image formats: jpg, jpeg, png, gif, webp, svg, bmp, avif, tiff, ico
                // Using 'image' rule (covers jpeg,png,gif,webp,svg,bmp,avif) + explicit mimetypes for extra coverage
                $rules["screenshots.{$role}"] = 'nullable|array';
                $rules["screenshots.{$role}.*"] = 'nullable|file|mimetypes:image/jpeg,image/png,image/gif,image/webp,image/svg+xml,image/bmp,image/avif,image/tiff,image/x-icon,image/heic,image/heif|max:10240';
            }
        }

        $validated = $request->validate($rules);

        // Handle screenshot uploads
        $existingContent = $section->content;
        if ($section->section_key === 'screenshots') {
            // Delete marked screenshots
            if ($request->has('delete_screenshots')) {
                foreach ($request->input('delete_screenshots', []) as $role => $indices) {
                    if (is_array($indices)) {
                        foreach ($indices as $idx) {
                            $path = $existingContent[$role][$idx]['path'] ?? null;
                            if ($path && Storage::disk('public')->exists($path)) {
                                Storage::disk('public')->delete($path);
                            }
                            unset($existingContent[$role][$idx]);
                        }
                        $existingContent[$role] = array_values($existingContent[$role] ?? []);
                    }
                }
            }

            // Upload new screenshots — check each role individually for robustness
            $roles = ['admin', 'owner', 'teacher', 'student', 'parent'];
            foreach ($roles as $role) {
                if ($request->hasFile("screenshots.{$role}")) {
                    if (!isset($existingContent[$role])) {
                        $existingContent[$role] = [];
                    }
                    $files = $request->file("screenshots.{$role}");
                    if (!is_array($files)) {
                        $files = [$files];
                    }
                    foreach ($files as $file) {
                        if (!$file->isValid()) {
                            continue;
                        }
                        $path = $file->store('welcome/screenshots', 'public');
                        $existingContent[$role][] = [
                            'path' => $path,
                            'url' => Storage::disk('public')->url($path),
                            'label' => ucfirst($role) . ' Dashboard #' . (count($existingContent[$role]) + 1),
                        ];
                    }
                }
            }
        }

        // Only update content_json if new content was submitted or screenshots were modified
        $newContentJson = $section->content_json;
        if ($section->section_key === 'screenshots') {
            // Always save the full existingContent (includes new uploads + old images)
            $newContentJson = json_encode($existingContent, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } elseif ($request->has('content')) {
            // For other sections, only update if content was explicitly submitted
            $content = $request->input('content');

            // ── Normalize YouTube ID for video section ──
            if ($section->section_key === 'video' && !empty($content['youtube_id'])) {
                $content['youtube_id'] = $this->extractYoutubeId($content['youtube_id']);
            }

            // ── Normalize pricing: features_text → features[], popular string → bool ──
            if ($section->section_key === 'pricing' && is_array($content)) {
                foreach ($content as $key => &$pkg) {
                    if (isset($pkg['features_text'])) {
                        $pkg['features'] = array_values(array_filter(
                            array_map('trim', explode(',', $pkg['features_text']))
                        ));
                        unset($pkg['features_text']);
                    }
                    $pkg['popular'] = !empty($pkg['popular']) && $pkg['popular'] !== '0';
                }
                unset($pkg);
            }

            $newContentJson = json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        $section->update([
            'title' => $validated['title'] ?? $section->title,
            'subtitle' => $validated['subtitle'] ?? $section->subtitle,
            'is_active' => $request->boolean('is_active', $section->is_active),
            'content_json' => $newContentJson,
        ]);

        return redirect()->route('admin.welcome.index')
            ->with('success', "✅ Section '{$section->section_key}' berhasil diperbarui!");
    }

    /**
     * Static wrapper for Blade views to extract YouTube ID.
     */
    public static function extractYoutubeIdStatic(string $input): string
    {
        return (new static)->extractYoutubeId($input);
    }

    /**
     * Extract YouTube video ID from various URL formats or return the raw ID.
     * Supports: youtube.com/watch?v=, youtu.be/, youtube.com/embed/, youtube.com/shorts/, youtube.com/live/
     */
    private function extractYoutubeId(string $input): string
    {
        // Already a clean 11-char ID? (YouTube IDs are exactly 11 chars: a-zA-Z0-9_-)
        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $input)) {
            return $input;
        }

        // Try to extract from known YouTube URL patterns
        $patterns = [
            '/youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/',
            '/youtu\.be\/([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/shorts\/([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/live\/([a-zA-Z0-9_-]{11})/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $input, $matches)) {
                return $matches[1];
            }
        }

        // Fallback: return input as-is (maybe the admin entered something we can't parse)
        return $input;
    }

    public function toggle(WelcomeSection $section)
    {
        $section->update(['is_active' => !$section->is_active]);
        return back()->with('success', "Section '{$section->section_key}' " . ($section->is_active ? 'diaktifkan' : 'dinonaktifkan'));
    }

    public function seed()
    {
        $defaults = [
            // ── HERO ──
            [
                'section_key' => 'hero',
                'title' => 'Fokus Mengajar, Biar Lenbee Urus Sisanya',
                'subtitle' => 'Tinggalkan Google Drive & grup WA yang berantakan. Bangun e-course profesional dengan sistem kelas, ujian otomatis, gamifikasi seru, tagihan, hingga sertifikat.',
                'content_json' => json_encode([
                    'badge' => 'Platform LMS #1 Pendidikan Anak',
                    'cta_primary' => 'Mulai Tanpa Ribet',
                    'cta_secondary' => 'Jadwalkan Demo',
                    'stat1_value' => 'Tanpa Biaya',
                    'stat1_label' => 'Setup Server',
                    'stat2_value' => '1 Hari',
                    'stat2_label' => 'LMS Siap Pakai',
                ]),
                'sort_order' => 1,
            ],
            // ── FEATURES ──
            [
                'section_key' => 'features',
                'title' => 'Dibuat Khusus Pendidikan Anak',
                'subtitle' => 'Platform yang menyelesaikan kerumitan administrasi, agar Anda fokus pada kualitas mengajar dan kebahagiaan murid.',
                'content_json' => json_encode([
                    ['icon' => 'book', 'color' => 'coral', 'title' => 'Manajemen Terpusat', 'desc' => 'Materi, jadwal, dan nilai tersusun rapi dalam struktur Program & Kelas.'],
                    ['icon' => 'star', 'color' => 'sky', 'title' => 'Gamifikasi & Misi Seru', 'desc' => 'Siswa kumpulkan lencana setiap menyelesaikan target belajar. Motivasi naik hingga 80%!'],
                    ['icon' => 'grad', 'color' => 'mint', 'title' => 'Sertifikat Otomatis', 'desc' => 'Begitu siswa lulus, sertifikat PDF ber-QR Code langsung terbit otomatis.'],
                    ['icon' => 'edit', 'color' => 'sun', 'title' => 'Assignment Builder', 'desc' => 'Buat kuis pilihan ganda, benar-salah, mencocokkan, hingga esai. Skor otomatis.'],
                    ['icon' => 'coin', 'color' => 'lavender', 'title' => 'Tagihan & Invoice', 'desc' => 'Buat tagihan SPP/kursus, pantau status, dan kirim pengingat via WhatsApp.'],
                    ['icon' => 'building', 'color' => 'peach', 'title' => 'Multi-Cabang', 'desc' => 'Punya banyak cabang? Data terisolasi aman, tetap bisa dipantau dari satu Dasbor.'],
                ]),
                'sort_order' => 2,
            ],
            // ── STEPS / WORKFLOW ──
            [
                'section_key' => 'steps',
                'title' => 'Satu Alur Bersih untuk Semua',
                'subtitle' => 'Dirancang end-to-end dari pendaftaran hingga kelulusan — tanpa hambatan administratif.',
                'content_json' => json_encode([
                    ['num' => '1', 'title' => 'Setup Tenant', 'desc' => 'Atur ruang kerja, daftarkan guru & siswa.'],
                    ['num' => '2', 'title' => 'Buat Kurikulum', 'desc' => 'Upload video, PDF, susun kuis interaktif.'],
                    ['num' => '3', 'title' => 'Proses Belajar', 'desc' => 'Siswa belajar mandiri, kejar lencana, ikuti ujian.'],
                    ['num' => '4', 'title' => 'Pantau Ortu', 'desc' => 'Cek perkembangan, nilai, & bayar invoice.'],
                    ['num' => '5', 'title' => 'Sertifikasi', 'desc' => 'Sertifikat digital terbit otomatis! 🎉'],
                ]),
                'sort_order' => 3,
            ],
            // ── PRICING ──
            [
                'section_key' => 'pricing',
                'title' => 'Mulai dari Rp 35rb/bulan',
                'subtitle' => 'Berhenti berlangganan Zoom & Google Drive mahal. Pilih paket yang sesuai kebutuhan Anda.',
                'content_json' => json_encode([
                    'D' => ['name'=>'Paket D','desc'=>'Basic Individual','price'=>250000,'badge'=>'HEMAT','popular'=>false,'features'=>['1 Akun Teacher','Student Tak Terbatas','Materi & Tugas Dasar','Penilaian Otomatis']],
                    'C' => ['name'=>'Paket C','desc'=>'Perorangan / Les Privat','price'=>350000,'badge'=>'FAVORIT','popular'=>true,'features'=>['Semua Paket D','Akun Parent (Ortu)','Sertifikat Otomatis','Gamifikasi Misi']],
                    'B' => ['name'=>'Paket B','desc'=>'Lembaga / Kursus','price'=>699000,'badge'=>'POPULER','popular'=>false,'features'=>['Semua Paket C','Akun Owner/Admin','Multi Guru','Sistem Invoice']],
                    'A' => ['name'=>'Paket A','desc'=>'Sekolah / Yayasan','price'=>1199999,'badge'=>'TERLENGKAP','popular'=>false,'features'=>['Semua Paket B','Multi-Tenant','Dashboard Super Admin','Laporan Lintas Cabang']],
                ]),
                'sort_order' => 4,
            ],
            // ── SCREENSHOTS ──
            [
                'section_key' => 'screenshots',
                'title' => 'Dasbor Modern untuk Setiap Peran',
                'subtitle' => 'UI yang bersih, ramah anak, dan profesional.',
                'content_json' => json_encode(['admin'=>[],'owner'=>[],'teacher'=>[],'student'=>[],'parent'=>[]]),
                'sort_order' => 5,
            ],
            // ── VIDEO ──
            [
                'section_key' => 'video',
                'title' => 'Lihat Lenbee dalam 3 Menit',
                'subtitle' => 'Video singkat cara menggunakan Lenbee.',
                'content_json' => json_encode(['youtube_id' => 'PLACEHOLDER_ID']),
                'sort_order' => 6,
            ],
            // ── TESTIMONIALS ──
            [
                'section_key' => 'testimonials',
                'title' => 'Dipercaya Ratusan Pengajar & Lembaga',
                'subtitle' => 'Kata mereka yang sudah merasakan kemudahan mengelola e-course dengan Lenbee.',
                'content_json' => json_encode([
                    ['name'=>'Bu Anita','role'=>'Pemilik Bimbel Cendekia, Jakarta','text'=>'Sebelum pakai Lenbee, saya pusing mengelola 3 grup WA dan Google Drive. Sekarang semua materi, tugas, dan nilai siswa ada di satu tempat.','stars'=>5],
                    ['name'=>'Pak Ridwan','role'=>'Guru Matematika, Surabaya','text'=>'Fitur gamifikasi-nya keren! Siswa jadi semangat karena ada misi dan lencana. Nilai rata-rata naik 20%!','stars'=>5],
                    ['name'=>'Dian Suryani','role'=>'Founder EnglishCamp, Bandung','text'=>'Sertifikat otomatis dengan QR Code bikin lembaga kami terlihat profesional.','stars'=>5],
                ]),
                'sort_order' => 7,
            ],
            // ── STATS ──
            [
                'section_key' => 'stats',
                'title' => null,
                'subtitle' => null,
                'content_json' => json_encode([
                    ['value'=>'50+','label'=>'Lembaga Aktif'],
                    ['value'=>'500+','label'=>'Siswa Belajar'],
                    ['value'=>'1.200+','label'=>'Tugas Dikerjakan'],
                    ['value'=>'4.9 ★','label'=>'Rating Pengguna'],
                ]),
                'sort_order' => 8,
            ],
        ];

        foreach ($defaults as $data) {
            // Use firstOrCreate to avoid overwriting existing screenshots/testimonials
            $existing = WelcomeSection::where('section_key', $data['section_key'])->first();
            if (!$existing) {
                WelcomeSection::create($data);
            } else {
                // Only update title/subtitle/sort_order, preserve content_json
                $existing->update([
                    'title' => $data['title'] ?? $existing->title,
                    'subtitle' => $data['subtitle'] ?? $existing->subtitle,
                    'sort_order' => $data['sort_order'] ?? $existing->sort_order,
                ]);
            }
        }

        return redirect()->route('admin.welcome.index')
            ->with('success', '✅ 8 sections berhasil di-seed dengan data lengkap!');
    }
}
