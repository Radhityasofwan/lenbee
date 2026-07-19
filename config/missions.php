<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Mission Templates — per Level (Basic / Intermediate / Advance)
    |--------------------------------------------------------------------------
    | Basic     : 7 misi  — pondasi belajar, ringan & memotivasi
    | Intermediate: 8 misi — menantang, eksplorasi lebih dalam
    | Advance   : 9 misi — penguasaan penuh, persiapan naik level tertinggi
    |
    | Total: 24 misi bervariasi
    */

    'templates' => [

        // ═══════════════════════════════════════════════════════════════
        // LEVEL: BASIC (⭐) — Pondasi, ringan, memotivasi
        // ═══════════════════════════════════════════════════════════════
        'basic_graduation' => [
            'name'            => '⭐ Syarat Kenaikan Basic',
            'description'     => 'Selesaikan tugas & capai nilai minimal untuk naik level.',
            'promotion_level' => 'basic',
            'criteria' => [
                ['type' => 'completion', 'config' => ['target' => 'assignment', 'min' => 6]],
                ['type' => 'score',      'config' => ['min_score' => 70]],
            ],
            'rewards' => [
                ['type' => 'points',       'config' => ['points' => 100]],
                ['type' => 'badge',        'config' => ['badge_code' => 'BASIC_PASS']],
                ['type' => 'unlock_level', 'config' => []],
            ],
        ],

        'basic_rajin' => [
            'name'            => '⭐ Rajin Pangkal Pandai',
            'description'     => 'Hadir secara konsisten untuk membangun kebiasaan belajar.',
            'promotion_level' => 'basic',
            'criteria' => [
                ['type' => 'attendance', 'config' => ['min_sessions' => 5, 'status' => ['present','attended']]],
                ['type' => 'completion', 'config' => ['target' => 'assignment', 'min' => 3]],
            ],
            'rewards' => [
                ['type' => 'points', 'config' => ['points' => 60]],
                ['type' => 'badge',  'config' => ['badge_code' => 'RAJIN']],
            ],
        ],

        'basic_math_starter' => [
            'name'            => '⭐ Bintang Matematika',
            'description'     => 'Kuasai hitungan dasar dengan menyelesaikan tugas matematika.',
            'promotion_level' => 'basic',
            'criteria' => [
                ['type' => 'completion', 'config' => ['target' => 'assignment', 'min' => 5]],
                ['type' => 'score',      'config' => ['min_score' => 65]],
            ],
            'rewards' => [
                ['type' => 'points', 'config' => ['points' => 80]],
                ['type' => 'badge',  'config' => ['badge_code' => 'MATH_STARTER']],
            ],
        ],

        'basic_language_explorer' => [
            'name'            => '⭐ Penjelajah Bahasa',
            'description'     => 'Selesaikan materi bacaan Bahasa dan dapatkan nilai memuaskan.',
            'promotion_level' => 'basic',
            'criteria' => [
                ['type' => 'completion', 'config' => ['target' => 'material', 'min' => 5]],
                ['type' => 'score',      'config' => ['min_score' => 68]],
            ],
            'rewards' => [
                ['type' => 'points', 'config' => ['points' => 80]],
                ['type' => 'badge',  'config' => ['badge_code' => 'LANG_EXPLORER']],
            ],
        ],

        'basic_bookworm' => [
            'name'            => '⭐ Kutu Buku Cilik',
            'description'     => 'Baca dan selesaikan semua materi. Bangun kebiasaan membaca!',
            'promotion_level' => 'basic',
            'criteria' => [
                ['type' => 'completion', 'config' => ['target' => 'material', 'min' => 8]],
            ],
            'rewards' => [
                ['type' => 'points', 'config' => ['points' => 50]],
                ['type' => 'badge',  'config' => ['badge_code' => 'BOOKWORM']],
            ],
        ],

        'basic_hardworker' => [
            'name'            => '⭐ Si Pekerja Keras',
            'description'     => 'Kerjakan banyak tugas tanpa kenal lelah.',
            'promotion_level' => 'basic',
            'criteria' => [
                ['type' => 'completion', 'config' => ['target' => 'assignment', 'min' => 10]],
            ],
            'rewards' => [
                ['type' => 'points', 'config' => ['points' => 70]],
                ['type' => 'badge',  'config' => ['badge_code' => 'HARDWORKER']],
            ],
        ],

        'basic_honest_star' => [
            'name'            => '⭐ Bintang Kejujuran',
            'description'     => 'Capai nilai rata-rata baik di semua mata pelajaran.',
            'promotion_level' => 'basic',
            'criteria' => [
                ['type' => 'score', 'config' => ['min_score' => 72, 'any' => false]],
            ],
            'rewards' => [
                ['type' => 'points', 'config' => ['points' => 60]],
                ['type' => 'badge',  'config' => ['badge_code' => 'HONEST_STAR']],
            ],
        ],

        // ═══════════════════════════════════════════════════════════════
        // LEVEL: INTERMEDIATE (🌟) — Menantang, eksplorasi lebih dalam
        // ═══════════════════════════════════════════════════════════════
        'inter_graduation' => [
            'name'            => '🌟 Syarat Kenaikan Intermediate',
            'description'     => 'Selesaikan tugas, capai nilai tinggi, dan hadir secara konsisten.',
            'promotion_level' => 'intermediate',
            'criteria' => [
                ['type' => 'completion', 'config' => ['target' => 'assignment', 'min' => 8]],
                ['type' => 'score',      'config' => ['min_score' => 75]],
                ['type' => 'attendance', 'config' => ['min_sessions' => 6, 'status' => ['present','attended']]],
            ],
            'rewards' => [
                ['type' => 'points',       'config' => ['points' => 150]],
                ['type' => 'badge',        'config' => ['badge_code' => 'INTER_PASS']],
                ['type' => 'certificate',  'config' => []],
                ['type' => 'unlock_level', 'config' => []],
            ],
        ],

        'inter_exam_conqueror' => [
            'name'            => '🌟 Penakluk Ujian',
            'description'     => 'Capai nilai tinggi di seluruh ujian. Buktikan kamu siap!',
            'promotion_level' => 'intermediate',
            'criteria' => [
                ['type' => 'score',      'config' => ['min_score' => 80, 'any' => false]],
                ['type' => 'completion', 'config' => ['target' => 'assignment', 'min' => 5]],
            ],
            'rewards' => [
                ['type' => 'points', 'config' => ['points' => 120]],
                ['type' => 'badge',  'config' => ['badge_code' => 'EXAM_WIN']],
            ],
        ],

        'inter_attendance_champ' => [
            'name'            => '🌟 Hadir Tanpa Bolos',
            'description'     => 'Jaga kehadiran sempurna. Buktikan dedikasimu!',
            'promotion_level' => 'intermediate',
            'criteria' => [
                ['type' => 'attendance', 'config' => ['min_sessions' => 10, 'status' => ['present','attended']]],
            ],
            'rewards' => [
                ['type' => 'points', 'config' => ['points' => 100]],
                ['type' => 'badge',  'config' => ['badge_code' => 'ATTEND_CHAMP']],
            ],
        ],

        'inter_first_project' => [
            'name'            => '🌟 Project Pertamaku',
            'description'     => 'Ikuti urutan belajar yang ditentukan dan selesaikan project.',
            'promotion_level' => 'intermediate',
            'criteria' => [
                ['type' => 'sequence',   'config' => ['require_order' => []]],
                ['type' => 'completion', 'config' => ['target' => 'assignment', 'min' => 6]],
            ],
            'rewards' => [
                ['type' => 'points',      'config' => ['points' => 130]],
                ['type' => 'badge',       'config' => ['badge_code' => 'FIRST_PROJECT']],
                ['type' => 'certificate', 'config' => []],
            ],
        ],

        'inter_science_genius' => [
            'name'            => '🌟 Sang Jenius Sains',
            'description'     => 'Kuasai sains dengan nilai tinggi dan selesaikan semua praktikum.',
            'promotion_level' => 'intermediate',
            'criteria' => [
                ['type' => 'completion', 'config' => ['target' => 'assignment', 'min' => 7]],
                ['type' => 'score',      'config' => ['min_score' => 78]],
            ],
            'rewards' => [
                ['type' => 'points', 'config' => ['points' => 110]],
                ['type' => 'badge',  'config' => ['badge_code' => 'SCIENCE_GENIUS']],
            ],
        ],

        'inter_creative_writer' => [
            'name'            => '🌟 Penulis Kreatif',
            'description'     => 'Selesaikan tugas esai dan dapatkan nilai menulis tinggi.',
            'promotion_level' => 'intermediate',
            'criteria' => [
                ['type' => 'completion', 'config' => ['target' => 'assignment', 'min' => 5]],
                ['type' => 'score',      'config' => ['min_score' => 76]],
            ],
            'rewards' => [
                ['type' => 'points', 'config' => ['points' => 90]],
                ['type' => 'badge',  'config' => ['badge_code' => 'CREATIVE_WRITER']],
            ],
        ],

        'inter_marathon' => [
            'name'            => '🌟 Marathon Belajar',
            'description'     => 'Selesaikan banyak materi dalam waktu yang ditentukan.',
            'promotion_level' => 'intermediate',
            'criteria' => [
                ['type' => 'completion', 'config' => ['target' => 'material', 'min' => 12]],
                ['type' => 'time',       'config' => ['days' => 30]],
            ],
            'rewards' => [
                ['type' => 'points', 'config' => ['points' => 150]],
                ['type' => 'badge',  'config' => ['badge_code' => 'MARATHON']],
            ],
        ],

        'inter_collaborator' => [
            'name'            => '🌟 Kolaborator Hebat',
            'description'     => 'Selesaikan tugas kelompok dan dapatkan nilai tim yang solid.',
            'promotion_level' => 'intermediate',
            'criteria' => [
                ['type' => 'completion', 'config' => ['target' => 'assignment', 'min' => 4]],
                ['type' => 'score',      'config' => ['min_score' => 74, 'any' => true]],
            ],
            'rewards' => [
                ['type' => 'points', 'config' => ['points' => 100]],
                ['type' => 'badge',  'config' => ['badge_code' => 'COLLABORATOR']],
            ],
        ],

        // ═══════════════════════════════════════════════════════════════
        // LEVEL: ADVANCE (💎) — Penguasaan penuh, tantangan puncak
        // ═══════════════════════════════════════════════════════════════
        'advance_graduation' => [
            'name'            => '💎 Syarat Kenaikan Advance',
            'description'     => 'Tuntaskan seluruh syarat: tugas lengkap, nilai tinggi, kehadiran sempurna.',
            'promotion_level' => 'advance',
            'criteria' => [
                ['type' => 'completion', 'config' => ['target' => 'assignment', 'min' => 12]],
                ['type' => 'score',      'config' => ['min_score' => 80, 'any' => false]],
                ['type' => 'attendance', 'config' => ['min_sessions' => 10, 'status' => ['present','attended']]],
            ],
            'rewards' => [
                ['type' => 'points',       'config' => ['points' => 250]],
                ['type' => 'badge',        'config' => ['badge_code' => 'ADVANCE_PASS']],
                ['type' => 'certificate',  'config' => []],
                ['type' => 'unlock_level', 'config' => []],
            ],
        ],

        'advance_final_project' => [
            'name'            => '💎 Project Akhir',
            'description'     => 'Kerjakan project komprehensif dengan mengikuti urutan belajar.',
            'promotion_level' => 'advance',
            'criteria' => [
                ['type' => 'sequence',   'config' => ['require_order' => []]],
                ['type' => 'score',      'config' => ['min_score' => 82, 'any' => true]],
                ['type' => 'completion', 'config' => ['target' => 'assignment', 'min' => 10]],
            ],
            'rewards' => [
                ['type' => 'points',      'config' => ['points' => 300]],
                ['type' => 'badge',       'config' => ['badge_code' => 'FINAL_BOSS']],
                ['type' => 'certificate', 'config' => []],
            ],
        ],

        'advance_master_of_all' => [
            'name'            => '💎 Master of All',
            'description'     => 'Selesaikan SEMUA tugas di seluruh program. Penguasaan total!',
            'promotion_level' => 'advance',
            'criteria' => [
                ['type' => 'completion', 'config' => ['target' => 'assignment', 'min' => 20]],
                ['type' => 'score',      'config' => ['min_score' => 85, 'any' => false]],
            ],
            'rewards' => [
                ['type' => 'points', 'config' => ['points' => 500]],
                ['type' => 'badge',  'config' => ['badge_code' => 'MASTER_ALL']],
            ],
        ],

        'advance_perfect_score' => [
            'name'            => '💎 Nilai Sempurna',
            'description'     => 'Capai nilai 90+ di seluruh ujian. Bukti keunggulan!',
            'promotion_level' => 'advance',
            'criteria' => [
                ['type' => 'score', 'config' => ['min_score' => 90, 'any' => false]],
            ],
            'rewards' => [
                ['type' => 'points',      'config' => ['points' => 200]],
                ['type' => 'badge',       'config' => ['badge_code' => 'PERFECT_SCORE']],
                ['type' => 'certificate', 'config' => []],
            ],
        ],

        'advance_legendary_attendance' => [
            'name'            => '💎 Kehadiran Legendaris',
            'description'     => 'Hadir 20+ kali tanpa bolos. Dedikasi tingkat dewa!',
            'promotion_level' => 'advance',
            'criteria' => [
                ['type' => 'attendance', 'config' => ['min_sessions' => 20, 'status' => ['present','attended']]],
            ],
            'rewards' => [
                ['type' => 'points', 'config' => ['points' => 200]],
                ['type' => 'badge',  'config' => ['badge_code' => 'LEGENDARY']],
            ],
        ],

        'advance_researcher' => [
            'name'            => '💎 Sang Peneliti',
            'description'     => 'Selesaikan riset mandiri: baca semua materi dan kerjakan tugas analisis.',
            'promotion_level' => 'advance',
            'criteria' => [
                ['type' => 'completion', 'config' => ['target' => 'material',   'min' => 15]],
                ['type' => 'completion', 'config' => ['target' => 'assignment', 'min' => 8]],
                ['type' => 'score',      'config' => ['min_score' => 83]],
            ],
            'rewards' => [
                ['type' => 'points',      'config' => ['points' => 250]],
                ['type' => 'badge',       'config' => ['badge_code' => 'RESEARCHER']],
                ['type' => 'certificate', 'config' => []],
            ],
        ],

        'advance_peer_mentor' => [
            'name'            => '💎 Mentor Sebaya',
            'description'     => 'Selesaikan semua tugas & bantu teman dengan nilai sempurna.',
            'promotion_level' => 'advance',
            'criteria' => [
                ['type' => 'completion', 'config' => ['target' => 'assignment', 'min' => 15]],
                ['type' => 'score',      'config' => ['min_score' => 88, 'any' => false]],
            ],
            'rewards' => [
                ['type' => 'points', 'config' => ['points' => 200]],
                ['type' => 'badge',  'config' => ['badge_code' => 'MENTOR']],
            ],
        ],

        'advance_exam_ready' => [
            'name'            => '💎 Ujian Nasional Siap',
            'description'     => 'Latihan ujian komprehensif. Siap hadapi ujian sesungguhnya!',
            'promotion_level' => 'advance',
            'criteria' => [
                ['type' => 'completion', 'config' => ['target' => 'assignment', 'min' => 10]],
                ['type' => 'score',      'config' => ['min_score' => 85]],
                ['type' => 'time',       'config' => ['days' => 14]],
            ],
            'rewards' => [
                ['type' => 'points',      'config' => ['points' => 300]],
                ['type' => 'badge',       'config' => ['badge_code' => 'EXAM_READY']],
                ['type' => 'certificate', 'config' => []],
            ],
        ],

        'advance_honor_roll' => [
            'name'            => '💎 Gelar Kehormatan',
            'description'     => 'Gabungan semua: nilai sempurna + kehadiran penuh + semua tugas selesai.',
            'promotion_level' => 'advance',
            'criteria' => [
                ['type' => 'completion', 'config' => ['target' => 'assignment', 'min' => 18]],
                ['type' => 'score',      'config' => ['min_score' => 90, 'any' => false]],
                ['type' => 'attendance', 'config' => ['min_sessions' => 15, 'status' => ['present','attended']]],
            ],
            'rewards' => [
                ['type' => 'points',      'config' => ['points' => 500]],
                ['type' => 'badge',       'config' => ['badge_code' => 'HONOR_ROLL']],
                ['type' => 'certificate', 'config' => []],
            ],
        ],
    ],
];
