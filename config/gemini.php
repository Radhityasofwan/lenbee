<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Gemini AI Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi integrasi Google Gemini API untuk LMS Lenbee.
    | API key disimpan terenkripsi di tenant.settings (per tenant).
    | Model registry di bawah memetakan use-case ke model yang optimal.
    |
    */

    // Base URL Gemini API
    'base_url' => env('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),

    // Timeout dalam detik
    'timeout' => (int) env('GEMINI_TIMEOUT', 60),

    // Maksimum retry saat rate-limit (429)
    'max_retries' => (int) env('GEMINI_MAX_RETRIES', 3),

    // Delay awal untuk exponential backoff (detik)
    'retry_base_delay' => (float) env('GEMINI_RETRY_BASE_DELAY', 1.0),

    // Apakah request/response di-log ke activity_log
    'log_requests' => env('GEMINI_LOG_REQUESTS', false),

    /*
    |--------------------------------------------------------------------------
    | Model Registry — Text-Only Models (Free Tier)
    |--------------------------------------------------------------------------
    |
    | Key: use-case identifier (digunakan dari kode)
    | Model: nama model Gemini API
    |
    | Semua model di bawah tersedia di Google AI Studio free tier.
    | "thinking" = model mendukung pemikiran mendalam untuk reasoning tasks.
    |
    */
    'models' => [

        // ── Heavy Reasoning ──
        'essay_grading'  => [
            'model'    => 'gemini-2.5-pro',
            'thinking' => true,
            'desc'     => 'AI grading essay & short answer dengan rubrik',
        ],
        'lesson_plan'    => [
            'model'    => 'gemini-2.5-pro',
            'thinking' => true,
            'desc'     => 'Generate RPP & lesson plan mendalam',
        ],

        // ── Fast & Creative ──
        'question_gen'   => [
            'model'    => 'gemini-3.5-flash',
            'thinking' => false,
            'desc'     => 'Generate soal pilihan ganda, essay, matching, dll.',
        ],
        'teaching_assist' => [
            'model'    => 'gemini-2.5-flash',
            'thinking' => false,
            'desc'     => 'AI Asisten Mengajar — chat companion',
        ],
        'tutor_chat'     => [
            'model'    => 'gemini-2.5-flash',
            'thinking' => false,
            'desc'     => 'AI Tutor untuk siswa — tanya jawab konteks materi',
        ],

        // ── Light & Cheap (Bulk) ──
        'feedback_mass'  => [
            'model'    => 'gemini-3.1-flash-lite',
            'thinking' => false,
            'desc'     => 'Generate feedback massal ke banyak siswa',
        ],
        'rubric_gen'     => [
            'model'    => 'gemini-3.1-flash-lite',
            'thinking' => false,
            'desc'     => 'Generate rubrik penilaian dari deskripsi tugas',
        ],
        'study_summary'  => [
            'model'    => 'gemini-3.1-flash-lite',
            'thinking' => false,
            'desc'     => 'Ringkasan materi untuk siswa',
        ],

        // ── Specialized ──
        'deep_research'  => [
            'model'    => 'deep-research-max-preview-04-2026',
            'thinking' => true,
            'desc'     => 'Deep research kurikulum & analisis mendalam',
        ],
        'embedding'      => [
            'model'    => 'gemini-embedding-001',
            'thinking' => false,
            'desc'     => 'Text embedding untuk semantic search',
        ],
        'grounded_qa'    => [
            'model'    => 'aqa',
            'thinking' => false,
            'desc'     => 'Attributed Question Answering — jawaban grounded di sumber',
        ],

        // ── Fallback ──
        'fallback'       => [
            'model'    => 'gemma-4-26b-a4b-it',
            'thinking' => true,
            'desc'     => 'Backup model — digunakan jika primary gagal',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Fallback Chain — Model Auto-Router
    |--------------------------------------------------------------------------
    |
    | Saat model utama rate-limit (429), system otomatis mencoba model berikutnya
    | dalam chain ini secara berurutan. Setelah semua model habis untuk satu API key,
    | system pindah ke API key berikutnya dan mengulang dari model pertama lagi.
    |
    | Pola: Key#1→M1 → Key#1→M2 → Key#1→M3 → Key#2→M1 → Key#2→M2 → ...
    |
    | Semua model di bawah ini GRATIS di Google AI Studio (text-only).
    */
    'fallback_chain' => [
        'gemini-2.5-flash',           // Primary — fast & balanced
        'gemini-3.5-flash',           // Latest fast
        'gemini-2.5-flash-lite',      // Lite variant
        'gemini-3.1-flash-lite',      // Previous gen lite
        'gemini-2.0-flash',           // Older stable
        'gemini-2.0-flash-lite',      // Lightest
        'gemma-4-26b-a4b-it',         // Open model — last resort
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Model (jika tidak dispesifikasikan di tenant settings)
    |--------------------------------------------------------------------------
    */
    'default_model' => 'teaching_assist',

    /*
    |--------------------------------------------------------------------------
    | Generation defaults
    |--------------------------------------------------------------------------
    */
    'defaults' => [
        'temperature'      => 0.7,
        'top_p'            => 0.95,
        'top_k'            => 40,
        'max_output_tokens'=> 4096,
    ],

];
