<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;

class TutorialController extends Controller
{
    /**
     * Halaman panduan lengkap penggunaan fitur untuk guru.
     * Menampilkan tutorial end-to-end dengan quick-action buttons
     * untuk navigasi langsung ke setiap fitur.
     */
    public function index()
    {
        return view('teacher.tutorial');
    }
}
