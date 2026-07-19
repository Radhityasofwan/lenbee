<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicCertificateController extends Controller
{
    public function verify(string $validation_code)
    {
        // Ambil sertifikat + relasinya
        $certificate = Certificate::with(['student', 'program.user', 'tenant'])
            ->where('validation_code', $validation_code)
            ->firstOrFail();

        // Cari sumber tanda tangan guru
        $signatureUrl = null;
        $teacher      = optional(optional($certificate->program)->user);
        $sigPath      = $teacher?->signature_path; // contoh: 'signatures/teacher-3.png' atau URL penuh

        if ($sigPath) {
            if (Str::startsWith($sigPath, ['http://', 'https://', 'data:'])) {
                // Jika disimpan sebagai URL penuh atau data URI
                $signatureUrl = $sigPath;
            } elseif (Storage::disk('public')->exists($sigPath)) {
                // Jika file ada di storage public (storage/app/public/...)
                $signatureUrl = Storage::url($sigPath);
            } elseif (file_exists(public_path($sigPath))) {
                // Jika file ada di folder public/ (public/signatures/...)
                $signatureUrl = asset($sigPath);
            }
        }

        return view('certificates.verify', [
            'certificate'  => $certificate,
            'signatureUrl' => $signatureUrl, // null jika tidak ditemukan
        ]);
    }
}
