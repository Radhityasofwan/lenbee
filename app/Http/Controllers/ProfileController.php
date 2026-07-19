<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File as FileRule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class ProfileController extends Controller
{
    /**
     * Tampilkan form profil.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Simpan perubahan info profil (nama, email).
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Hapus akun.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    // =========================================================
    // ===============   AVATAR (Foto Profil)   ===============
    // =========================================================

    /**
     * Upload & proses avatar ke rasio 1:1 (contain, tanpa crop),
     * output PNG 256x256 dengan latar transparan.
     */
    public function updateAvatar(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => [
                'required',
                FileRule::image()
                    ->types(['jpg', 'jpeg', 'png', 'webp'])
                    ->max(2 * 1024), // 2MB
            ],
        ]);

        $user = $request->user();

        // Proses ke canvas 256x256 transparan
        [$pngBinary, $w, $h] = $this->processImageToSquareCanvas($request->file('avatar'), 256);

        // Simpan ke storage
        $path = "avatars/user-{$user->id}.png";
        Storage::disk('public')->put($path, $pngBinary);

        // Hapus file lama bila berbeda
        if (!empty($user->avatar_path) && $user->avatar_path !== $path && Storage::disk('public')->exists($user->avatar_path)) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        $user->avatar_path = $path;
        $user->save();

        return back()->with('success', 'Foto profil diperbarui.');
    }

    /**
     * Hapus avatar.
     */
    public function removeAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (!empty($user->avatar_path) && Storage::disk('public')->exists($user->avatar_path)) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        $user->avatar_path = null;
        $user->save();

        return back()->with('success', 'Foto profil dihapus.');
    }

    // =========================================================
    // ===============    SIGNATURE (Ttd Guru)   ===============
    // =========================================================

    /**
     * Upload & proses tanda tangan ke canvas 800x240 transparan (contain, tanpa crop).
     */
    public function updateSignature(Request $request): RedirectResponse
    {
        $request->validate([
            'signature' => [
                'required',
                FileRule::image()
                    ->types(['jpg', 'jpeg', 'png', 'webp'])
                    ->max(2 * 1024), // 2MB
            ],
        ]);

        $user = $request->user();

        [$pngBinary, $w, $h] = $this->processSignatureToCanvas($request->file('signature'), 800, 240);

        $path = "signatures/user-{$user->id}.png";
        Storage::disk('public')->put($path, $pngBinary);

        if (!empty($user->signature_path) && $user->signature_path !== $path && Storage::disk('public')->exists($user->signature_path)) {
            Storage::disk('public')->delete($user->signature_path);
        }

        $user->signature_path = $path;
        $user->save();

        return back()->with('success', 'Tanda tangan diperbarui.');
    }

    /**
     * Hapus tanda tangan.
     */
    public function removeSignature(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (!empty($user->signature_path) && Storage::disk('public')->exists($user->signature_path)) {
            Storage::disk('public')->delete($user->signature_path);
        }

        $user->signature_path = null;
        $user->save();

        return back()->with('success', 'Tanda tangan dihapus.');
    }

    /**
     * [Alias kompatibilitas] — beberapa view lama memanggil destroySignature.
     */
    public function destroySignature(Request $request): RedirectResponse
    {
        return $this->removeSignature($request);
    }

    // =========================================================
    // ===============            Utils            =============
    // =========================================================

    /**
     * LOAD gambar GD tanpa warning (menghindari iCCP warning pada PNG).
     * - Utama: imagecreatefromstring()
     * - Fallback: imagecreatefrompng/jpeg/webp dengan @ (supress warning)
     */
    private function loadImageNoWarnings(string $path, ?string $mime)
    {
        $data = @file_get_contents($path);
        if ($data !== false) {
            $img = @imagecreatefromstring($data);
            if ($img !== false) {
                return $img;
            }
        }

        $mime = strtolower($mime ?? '');
        if (str_contains($mime, 'png')) {
            return @imagecreatefrompng($path);
        }
        if (str_contains($mime, 'jpeg') || str_contains($mime, 'jpg')) {
            return @imagecreatefromjpeg($path);
        }
        if (str_contains($mime, 'webp') && function_exists('imagecreatefromwebp')) {
            return @imagecreatefromwebp($path);
        }

        // fallback terakhir (kurang ideal)
        return @imagecreatefrompng($path);
    }

    /**
     * Konversi gambar ke canvas persegi (contain, tanpa crop), output PNG transparan.
     */
    private function processImageToSquareCanvas(UploadedFile $file, int $target = 256): array
    {
        $srcPath = $file->getRealPath();
        $mime    = $file->getMimeType();

        $src = $this->loadImageNoWarnings($srcPath, $mime);
        if (!$src) {
            abort(422, 'Gagal memproses gambar.');
        }

        $srcW = imagesx($src);
        $srcH = imagesy($src);

        $out = imagecreatetruecolor($target, $target);
        imagealphablending($out, false);
        imagesavealpha($out, true);
        $transparent = imagecolorallocatealpha($out, 0, 0, 0, 127);
        imagefilledrectangle($out, 0, 0, $target, $target, $transparent);

        // scale contain
        $scale = min($target / $srcW, $target / $srcH);
        $newW  = (int) floor($srcW * $scale);
        $newH  = (int) floor($srcH * $scale);
        $dstX  = (int) floor(($target - $newW) / 2);
        $dstY  = (int) floor(($target - $newH) / 2);

        imagecopyresampled($out, $src, $dstX, $dstY, 0, 0, $newW, $newH, $srcW, $srcH);

        ob_start();
        imagepng($out);
        $png = ob_get_clean();

        imagedestroy($src);
        imagedestroy($out);

        return [$png, $target, $target];
    }

    /**
     * Konversi signature ke canvas 800x240 (contain, tanpa crop), PNG transparan.
     * Perbaikan utama: gunakan loader yang tidak memunculkan iCCP warning.
     */
    private function processSignatureToCanvas(UploadedFile $file, int $targetW = 800, int $targetH = 240): array
    {
        $srcPath = $file->getRealPath();
        $mime    = $file->getMimeType();

        // Load tanpa warning
        $src = $this->loadImageNoWarnings($srcPath, $mime);
        if (!$src) {
            abort(422, 'Gagal memproses file tanda tangan.');
        }

        $srcW = imagesx($src);
        $srcH = imagesy($src);

        // Canvas transparan
        $out = imagecreatetruecolor($targetW, $targetH);
        imagealphablending($out, false);
        imagesavealpha($out, true);
        $transparent = imagecolorallocatealpha($out, 0, 0, 0, 127);
        imagefilledrectangle($out, 0, 0, $targetW, $targetH, $transparent);

        // scale contain (lebih melebar ke horizontal)
        $scale = min($targetW / $srcW, $targetH / $srcH);
        $newW  = (int) floor($srcW * $scale);
        $newH  = (int) floor($srcH * $scale);
        $dstX  = (int) floor(($targetW - $newW) / 2);
        $dstY  = (int) floor(($targetH - $newH) / 2);

        imagecopyresampled($out, $src, $dstX, $dstY, 0, 0, $newW, $newH, $srcW, $srcH);

        ob_start();
        imagepng($out);
        $png = ob_get_clean();

        imagedestroy($src);
        imagedestroy($out);

        return [$png, $targetW, $targetH];
    }
}
