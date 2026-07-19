<?php

return [

    /*
    |--------------------------------------------------------------------------
    | QUICK ACTIONS per ROLE
    |--------------------------------------------------------------------------
    | Aksi cepat yang muncul di header, dipilah per role dan DISESUAIKAN
    | dengan deklarasi route pada routes/web.php Anda.
    | Item boleh berupa "create" maupun shortcut ke halaman index penting.
    */

    // ========================= Admin (system_admin) =========================
    'admin' => [
        [
            'label' => 'Tenant Baru',
            'route' => 'admin.tenants.create',
            'icon'  => '<path d="M3 21h18v-2H3v2Zm2-4h14V5H5v12Zm8-7h4v4h-4v-4Zm-6 0h4v4H7v-4Z"/>',
            'can'   => null,
        ],
        [
            'label' => 'Tambah User',
            'route' => 'admin.users.create',
            'icon'  => '<path d="M16 11c1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3 1.34 3 3 3ZM8 11c1.66 0 3-1.34 3-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3Zm0 2c-2.67 0-8 1.34-8 4v2h10v-2c0-1.51.78-2.83 2-3.74C11.08 12.5 9.64 13 8 13Zm8 0c-.74 0-1.44.09-2.08.24 1.24.91 2.08 2.26 2.08 3.76v2h8v-2c0-2.66-5.33-4-8-4Z"/>',
            'can'   => null,
        ],
        [
            'label' => 'Export Laporan',
            'route' => 'admin.reports.export',
            'icon'  => '<path d="M5 20h14v-2H5v2ZM12 2l4 4h-3v6h-2V6H8l4-4Z"/>',
            'can'   => null,
        ],
    ],

    // ============================== Owner ===================================
    'owner' => [
        [
            'label' => 'Program Baru',
            'route' => 'owner.programs.create',
            'icon'  => '<path d="M3 5h18v4H3V5Zm0 6h12v4H3v-4Zm0 6h18v2H3v-2Z"/>',
            'can'   => null,
        ],
        [
            'label' => 'Tambah Guru',
            'route' => 'owner.teachers.create',
            'icon'  => '<path d="M16 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>',
            'can'   => null,
        ],
        [
            'label' => 'Tambah Siswa',
            'route' => 'owner.students.create',
            'icon'  => '<path d="M12 12c2.76 0 5-2.24 5-5S14.76 2 12 2 7 4.24 7 7s2.24 5 5 5Z"/>',
            'can'   => null,
        ],
        [
            'label' => 'Export Keuangan',
            'route' => 'owner.finances.export',
            'icon'  => '<path d="M3 13h4V3H3v10Zm6 8h4V3H9v18Zm6-4h4V3h-4v14Z"/>',
            'can'   => null,
        ],
        [
            'label' => 'Export Laporan',
            'route' => 'owner.reports.export',
            'icon'  => '<path d="M5 20h14v-2H5v2ZM12 2l4 4h-3v6h-2V6H8l4-4Z"/>',
            'can'   => null,
        ],
    ],

    // ============================== Teacher =================================
    'teacher' => [
        [
            'label' => 'Buat Tugas',
            'route' => 'teacher.assignments.create',
            'icon'  => '<path d="M7 17h10v2H7v-2Zm0-8h10v6H7V9Zm0-6h10v4H7V3Z"/>',
            'can'   => null,
        ],
        [
            'label' => 'Upload Materi',
            'route' => 'teacher.materials.create',
            'icon'  => '<path d="M6 2h12v2H6V2ZM4 6h16v12H4V6Zm2 2v8h12V8H6Z"/>',
            'can'   => null,
        ],
        [
            'label' => 'Program Baru',
            'route' => 'teacher.programs.create',
            'icon'  => '<path d="M3 5h18v4H3V5Zm0 6h12v4H3v-4Zm0 6h18v2H3v-2Z"/>',
            'can'   => null,
        ],
        [
            'label' => 'Jadwal Baru',
            'route' => 'teacher.schedules.create',
            'icon'  => '<path d="M7 2v2H5a2 2 0 0 0-2 2v2h18V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2H7Z"/>',
            'can'   => null,
        ],
    ],

    // ============================== Student =================================
    'student' => [
        // Shortcut ke area yang sering dipakai siswa (semua ada di routes student.*)
        [
            'label' => 'Lihat Program',
            'route' => 'student.programs.index',
            'icon'  => '<path d="M3 5h18v4H3V5Zm0 6h12v4H3v-4Zm0 6h18v2H3v-2Z"/>',
            'can'   => null,
        ],
        [
            'label' => 'Materi Saya',
            'route' => 'student.materials.index',
            'icon'  => '<path d="M6 2h12v2H6V2ZM4 6h16v12H4V6Zm2 2v8h12V8H6Z"/>',
            'can'   => null,
        ],
        [
            'label' => 'Tugas Aktif',
            'route' => 'student.assignments.index',
            'icon'  => '<path d="M7 17h10v2H7v-2ZM7 9h10v6H7V9Zm0-6h10v4H7V3Z"/>',
            'can'   => null,
        ],
        [
            'label' => 'Jadwal & Booking',
            'route' => 'student.schedules.index',
            'icon'  => '<path d="M7 2v2H5a2 2 0 0 0-2 2v2h18V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2H7Zm14 8H3v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V10Z"/>',
            'can'   => null,
        ],
        [
            'label' => 'Nilai Saya',
            'route' => 'student.scores.index',
            'icon'  => '<path d="M3 3h18v2H3V3Zm0 14h8v4H3v-4Zm10 0h8v4h-8v-4ZM3 7h18v8H3V7Z"/>',
            'can'   => null,
        ],
        [
            'label' => 'Progres Belajar',
            'route' => 'student.progress.index',
            'icon'  => '<path d="M12 4a8 8 0 1 0 8 8h-2a6 6 0 1 1-6-6V4Z"/>',
            'can'   => null,
        ],
        [
            'label' => 'Sertifikat',
            'route' => 'student.certificates.index',
            'icon'  => '<path d="M6 2h12v20l-6-3-6 3V2Z"/>',
            'can'   => null,
        ],
        [
            'label' => 'Tagihan',
            'route' => 'student.invoices.index',
            'icon'  => '<path d="M6 2h12v2H6V2ZM4 6h16v14H4V6Zm2 2v10h12V8H6Z"/>',
            'can'   => null,
        ],
    ],

    // =============================== Parent =================================
    'parent' => [
        // Parent bersifat monitoring → arahkan ke hub anak lalu pilih siswa.
        [
            'label' => 'Daftar Anak',
            'route' => 'parent.children.index',
            'icon'  => '<path d="M16 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM8 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>',
            'can'   => null,
        ],
        [
            'label' => 'Progress Anak',
            'route' => 'parent.children.index', // pilih anak → progress
            'icon'  => '<path d="M12 4a8 8 0 1 0 8 8h-2a6 6 0 1 1-6-6V4Z"/>',
            'can'   => null,
        ],
        [
            'label' => 'Nilai & Rapor',
            'route' => 'parent.children.index', // pilih anak → scores
            'icon'  => '<path d="M3 7h18v8H3V7Zm0 10h8v4H3v-4Zm10 0h8v4h-8v-4Z"/>',
            'can'   => null,
        ],
        [
            'label' => 'Jadwal Anak',
            'route' => 'parent.children.index', // pilih anak → schedules
            'icon'  => '<path d="M7 2v2H5a2 2 0 0 0-2 2v2h18V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2H7Z"/>',
            'can'   => null,
        ],
    ],

];
