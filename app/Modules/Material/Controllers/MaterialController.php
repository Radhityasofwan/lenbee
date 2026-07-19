<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Program;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaterialController extends Controller
{
    /**
     * Ambil material yang dapat diakses siswa:
     * - Berada pada tenant siswa (via relasi program)
     * - Siswa terdaftar pada program material tsb
     */
    private function findAccessibleMaterialOrFail(int|string $materialId)
    {
        $student = Auth::user();

        // daftar program yang diikuti siswa (ID)
        $enrolledProgramIds = $student->enrolledPrograms()
            ->pluck('programs.id');

        // material harus:
        // - id = $materialId
        // - program_id masuk ke program yang diikuti siswa
        // - program tenant_id = tenant siswa (jaga-jaga kalau ada percampuran data)
        $material = Material::query()
            ->with(['program:id,title,tenant_id', 'creator:id,name'])
            ->where('id', $materialId)
            ->whereIn('program_id', $enrolledProgramIds)
            ->whereHas('program', function ($q) use ($student) {
                $q->where('tenant_id', $student->tenant_id);
            })
            ->firstOrFail();

        return $material;
    }

    /**
     * Tampilkan detail materi + daftar materi lain di program yang diikuti siswa.
     * NOTE: Tidak pakai implicit binding agar tidak 404 karena scope tenant.
     */
    public function show(Request $request, int $material)
    {
        $student = $request->user();

        // Material yang pasti bisa diakses siswa
        $material = $this->findAccessibleMaterialOrFail($material);

        // Program-program yang diikuti siswa (untuk filter & sidebar)
        $studentProgramIds = $student->enrolledPrograms()->pluck('programs.id');

        // Daftar materi (sidebar) dibatasi ke program yang diikuti siswa
        $materials = Material::with('program:id,title')
            ->whereIn('program_id', $studentProgramIds)
            ->when($request->filled('q'), fn ($q) =>
                $q->where('title', 'like', '%' . $request->q . '%')
            )
            ->when($request->filled('program_id'), fn ($q) =>
                $q->where('program_id', $request->program_id)
            )
            ->latest()
            ->paginate(12, ['*'], 'mpage')
            ->withQueryString();

        // Komentar untuk materi yang dibuka
        $comments = $material->comments()
            ->with('user:id,name')
            ->latest()
            ->paginate(10, ['*'], 'cpage')
            ->withQueryString();

        // Opsi program untuk dropdown filter
        $programOptions = Program::whereIn('id', $studentProgramIds)
            ->orderBy('title')
            ->pluck('title', 'id');

        return view('student.materials.show', [
            'material'       => $material,
            'materials'      => $materials,
            'comments'       => $comments,
            'programOptions' => $programOptions,
            'filters'        => $request->only(['q', 'program_id']),
        ]);
    }

    /**
     * Simpan komentar baru.
     */
    public function comment(Request $request, int $material)
    {
        $student  = $request->user();
        $material = $this->findAccessibleMaterialOrFail($material);

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:5000'],
        ]);

        $material->comments()->create([
            'user_id'   => $student->id,
            'tenant_id' => $student->tenant_id,
            'content'   => $validated['content'],
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }

    /**
     * Perbarui komentar.
     */
    public function updateComment(Request $request, int $material, Comment $comment)
    {
        // Pastikan materialnya valid & bisa diakses
        $this->findAccessibleMaterialOrFail($material);

        $this->authorize('update', $comment);

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:5000'],
        ]);

        $comment->update(['content' => $validated['content']]);

        return back()->with('success', 'Komentar berhasil diperbarui.');
    }

    /**
     * Hapus komentar.
     */
    public function destroyComment(Request $request, int $material, Comment $comment)
    {
        // Pastikan materialnya valid & bisa diakses
        $this->findAccessibleMaterialOrFail($material);

        $this->authorize('delete', $comment);

        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}
