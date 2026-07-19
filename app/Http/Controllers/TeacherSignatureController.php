<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TeacherSignatureController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.signature', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        // Validasi: PNG/JPG s/d 1MB (rekomendasi PNG transparan)
        $data = $request->validate([
            'signature' => ['required', 'file', 'mimes:png,jpg,jpeg', 'max:1024'],
        ], [
            'signature.required' => 'Pilih file tanda tangan.',
            'signature.mimes'    => 'Format wajib PNG/JPG.',
            'signature.max'      => 'Ukuran maksimal 1MB.',
        ]);

        $dir  = 'signatures';
        $ext  = strtolower($request->file('signature')->getClientOriginalExtension());
        $name = 'teacher-'.$user->id.'-'.Str::slug($user->name).'-'.time().'.'.$ext;

        // Simpan ke disk public
        $path = $request->file('signature')->storeAs($dir, $name, 'public');

        // Hapus file lama bila ada
        if ($user->signature_path && Storage::disk('public')->exists($user->signature_path)) {
            Storage::disk('public')->delete($user->signature_path);
        }

        // Simpan path ke kolom users.signature_path
        $user->forceFill(['signature_path' => $path])->save();

        return back()->with('status', 'Tanda tangan berhasil di-upload.');
    }

    public function destroy(Request $request)
    {
        $user = $request->user();

        if ($user->signature_path && Storage::disk('public')->exists($user->signature_path)) {
            Storage::disk('public')->delete($user->signature_path);
        }

        $user->forceFill(['signature_path' => null])->save();

        return back()->with('status', 'Tanda tangan dihapus.');
    }
}
