<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateValidationController extends Controller
{
    /**
     * Menampilkan halaman verifikasi sertifikat publik.
     */
    public function show(string $validationCode)
    {
        // Cari sertifikat berdasarkan kode unik, otomatis 404 jika tidak ketemu
        $certificate = Certificate::where('validation_code', $validationCode)
            ->with(['student', 'program.user', 'tenant'])
            ->firstOrFail(); 

        // Tampilkan view publik dengan data sertifikat
        return view('certificates.public-verify', compact('certificate'));
    }
}