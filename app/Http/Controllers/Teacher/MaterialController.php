<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\UsesGlobalToolbarFilters; // NEW
use App\Models\Material;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
{
    use UsesGlobalToolbarFilters; // NEW

    public function index(Request $request)
    {
        $user = Auth::user();
        $f    = $this->filters($request, $user); // NEW

        $materials = $this->applyToMaterials(
                Material::query()
                    ->where('tenant_id', $user->tenant_id)
                    ->where('created_by', $user->id),
                $f
            )
            ->with('program:id,title,classroom_id,level')
            ->withCount('questions')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        // Dropdown data for contextual filters
        $classrooms = \App\Models\Classroom::query()
            ->where('tenant_id', $user->tenant_id)
            ->where(function ($q) use ($user) {
                $q->where('homeroom_teacher_id', $user->id)
                  ->orWhereHas('teachers', fn($qq) => $qq->where('users.id', $user->id));
            })->orderBy('name')->get(['id','name']);
        $programs = Program::forTenant($user->tenant_id)
            ->createdBy($user->id)
            ->orderBy('title')->pluck('title','id');

        return view('teacher.materials.index', [
            'materials'  => $materials,
            'q'          => $f['q'],
            'classrooms' => $classrooms,
            'programs'   => $programs,
        ]);
    }

    public function create()
    {
        $user = Auth::user();

        // Dipakai form create (bukan filter global)
        $programs = Program::forTenant($user->tenant_id)
            ->createdBy($user->id)
            ->orderBy('title')
            ->pluck('title', 'id');

        $levels = ['basic' => 'Basic', 'intermediate' => 'Intermediate', 'advance' => 'Advance'];

        return view('teacher.materials.create', compact('programs', 'levels'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'program_id' => ['required','integer',
                Rule::exists('programs','id')
                    ->where('tenant_id', $user->tenant_id)
                    ->where('user_id', $user->id)],
            'title'      => ['required','string','max:255'],
            'body'       => ['nullable','string'],
            'file'       => ['nullable','file','max:102400'],
            'level'      => ['nullable', Rule::in(['basic','intermediate','advance'])],
            'reflection_question' => ['nullable','string','max:500'],
            'youtube_url'   => ['nullable','url','max:500'],
            'instagram_url' => ['nullable','url','max:500'],
            'tiktok_url'    => ['nullable','url','max:500'],
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')
                ->store("tenants/{$user->tenant_id}/materials", 'public');
        }

        $nextOrder = (int) (Material::where('tenant_id', $user->tenant_id)
            ->where('created_by', $user->id)
            ->where('program_id', $data['program_id'])
            ->max('order') ?? 0) + 1;

        Material::create([
            'tenant_id'  => $user->tenant_id,
            'created_by' => $user->id,
            'program_id' => $data['program_id'],
            'title'      => $data['title'],
            'type'       => 'text',
            'content'    => $data['body'] ?? null,
            'file_path'  => $filePath,
            'order'      => $nextOrder,
            'level'      => $data['level'] ?? null,
            'reflection_question' => $data['reflection_question'] ?? null,
            'youtube_url'   => $data['youtube_url'] ?? null,
            'instagram_url' => $data['instagram_url'] ?? null,
            'tiktok_url'    => $data['tiktok_url'] ?? null,
        ]);

        return redirect()->route('teacher.materials.index')->with('success', 'Materi berhasil dibuat.');
    }

    public function edit($id)
    {
        $user = Auth::user();

        $material = Material::where('tenant_id', $user->tenant_id)
            ->where('created_by', $user->id)
            ->findOrFail($id);

        // Dipakai form edit (bukan filter global)
        $programs = Program::forTenant($user->tenant_id)
            ->createdBy($user->id)
            ->orderBy('title')
            ->pluck('title', 'id');

        $levels = ['basic' => 'Basic', 'intermediate' => 'Intermediate', 'advance' => 'Advance'];

        return view('teacher.materials.edit', compact('material', 'programs', 'levels'));
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();

        $material = Material::where('tenant_id', $user->tenant_id)
            ->where('created_by', $user->id)
            ->findOrFail($id);

        $data = $request->validate([
            'program_id' => ['required','integer',
                Rule::exists('programs','id')
                    ->where('tenant_id', $user->tenant_id)
                    ->where('user_id', $user->id)],
            'title'      => ['required','string','max:255'],
            'body'       => ['nullable','string'],
            'file'       => ['nullable','file','max:102400'],
            'level'      => ['nullable', Rule::in(['basic','intermediate','advance'])],
            'reflection_question' => ['nullable','string','max:500'],
            'youtube_url'   => ['nullable','url','max:500'],
            'instagram_url' => ['nullable','url','max:500'],
            'tiktok_url'    => ['nullable','url','max:500'],
        ]);

        if ($request->hasFile('file')) {
            if ($material->file_path) {
                Storage::disk('public')->delete($material->file_path);
            }
            $material->file_path = $request->file('file')
                ->store("tenants/{$user->tenant_id}/materials", 'public');
        }

        $material->update([
            'program_id' => $data['program_id'],
            'title'      => $data['title'],
            'content'    => $data['body'] ?? null,
            'level'      => $data['level'] ?? $material->level,
            'reflection_question' => $data['reflection_question'] ?? $material->reflection_question,
            'youtube_url'   => $data['youtube_url'] ?? $material->youtube_url,
            'instagram_url' => $data['instagram_url'] ?? $material->instagram_url,
            'tiktok_url'    => $data['tiktok_url'] ?? $material->tiktok_url,
        ]);

        return redirect()->route('teacher.materials.index')->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = Auth::user();

        $material = Material::where('tenant_id', $user->tenant_id)
            ->where('created_by', $user->id)
            ->findOrFail($id);

        if ($material->file_path) {
            Storage::disk('public')->delete($material->file_path);
        }
        $material->delete();

        return back()->with('success', 'Materi berhasil dihapus.');
    }

    /** Aksi cepat: unggah/replace file materi */
    public function upload($materialId, Request $request)
    {
        $user = Auth::user();

        $material = Material::where('tenant_id', $user->tenant_id)
            ->where('created_by', $user->id)
            ->findOrFail($materialId);

        $request->validate(['file' => ['required', 'file', 'max:102400']]);

        if ($material->file_path) {
            Storage::disk('public')->delete($material->file_path);
        }

        $material->file_path = $request->file('file')
            ->store("tenants/{$user->tenant_id}/materials", 'public');
        $material->save();

        return back()->with('success', 'File materi berhasil diunggah.');
    }

    /** Detail materi + komentar siswa */
    public function show($id)
    {
        $user     = Auth::user();
        $material = Material::where('tenant_id', $user->tenant_id)->where('created_by', $user->id)
            ->with(['program:id,title', 'questions'])->findOrFail($id);
        $comments = $material->comments()->with(['user:id,name,avatar_path','replies.user:id,name,avatar_path'])->whereNull('parent_id')->latest()->paginate(15);
        return view('teacher.materials.show', compact('material', 'comments'));
    }

    /** Teacher balas komentar */
    public function reply(Request $request, $materialId)
    {
        $user     = Auth::user();
        $material = Material::where('tenant_id', $user->tenant_id)->where('created_by', $user->id)->findOrFail($materialId);
        $data = $request->validate(['content' => ['required','string','max:2000'], 'parent_id' => ['required','integer','exists:comments,id']]);
        $material->comments()->create(['tenant_id' => $user->tenant_id, 'parent_id' => $data['parent_id'], 'user_id' => $user->id, 'content' => $data['content']]);
        return back()->with('success', 'Balasan terkirim! 💬');
    }
}
