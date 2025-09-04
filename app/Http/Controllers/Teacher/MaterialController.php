<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $user  = Auth::user();
        $q     = trim((string) $request->get('q',''));
        $pid   = (int) $request->get('program_id',0);

        $materials = Material::with('program:id,title,classroom_id,level')
            ->where('tenant_id',$user->tenant_id)
            ->where('created_by',$user->id)
            ->when($q !== '', fn($qq) => $qq->where('title','like',"%{$q}%"))
            ->when($pid > 0, fn($qq) => $qq->where('program_id',$pid))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $programs = Program::forTenant($user->tenant_id)
            ->createdBy($user->id)
            ->orderBy('title')
            ->pluck('title','id');

        return view('teacher.materials.index', compact('materials','programs','q','pid'));
    }

    public function create()
    {
        $user = Auth::user();
        $programs = Program::forTenant($user->tenant_id)
            ->createdBy($user->id)
            ->orderBy('title')
            ->pluck('title','id');

        $levels = ['basic'=>'Basic','intermediate'=>'Intermediate','advance'=>'Advance'];

        return view('teacher.materials.create', compact('programs','levels'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'program_id' => ['required','integer',
                Rule::exists('programs','id')
                    ->where('tenant_id',$user->tenant_id)
                    ->where('user_id',$user->id)],
            'title'      => ['required','string','max:255'],
            'body'       => ['nullable','string'],
            'file'       => ['nullable','file','max:10240'],
            'level'      => ['nullable', Rule::in(['basic','intermediate','advance'])],
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')
                ->store("tenants/{$user->tenant_id}/materials",'public');
        }

        $nextOrder = (int) (Material::where('tenant_id',$user->tenant_id)
            ->where('created_by',$user->id)
            ->where('program_id',$data['program_id'])
            ->max('order') ?? 0) + 1;

        Material::create([
            'tenant_id'  => $user->tenant_id,
            'created_by' => $user->id,
            'program_id' => $data['program_id'],
            'title'      => $data['title'],
            'body'       => $data['body'] ?? null,
            'file_path'  => $filePath,
            'order'      => $nextOrder,
            'level'      => $data['level'] ?? null,
        ]);

        return redirect()->route('teacher.materials.index')->with('success','Materi berhasil dibuat.');
    }

    public function edit($id)
    {
        $user = Auth::user();
        $material = Material::where('tenant_id',$user->tenant_id)
            ->where('created_by',$user->id)
            ->findOrFail($id);

        $programs = Program::forTenant($user->tenant_id)
            ->createdBy($user->id)
            ->orderBy('title')
            ->pluck('title','id');

        $levels = ['basic'=>'Basic','intermediate'=>'Intermediate','advance'=>'Advance'];

        return view('teacher.materials.edit', compact('material','programs','levels'));
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $material = Material::where('tenant_id',$user->tenant_id)
            ->where('created_by',$user->id)
            ->findOrFail($id);

        $data = $request->validate([
            'program_id' => ['required','integer',
                Rule::exists('programs','id')
                    ->where('tenant_id',$user->tenant_id)
                    ->where('user_id',$user->id)],
            'title'      => ['required','string','max:255'],
            'body'       => ['nullable','string'],
            'file'       => ['nullable','file','max:10240'],
            'level'      => ['nullable', Rule::in(['basic','intermediate','advance'])],
        ]);

        if ($request->hasFile('file')) {
            if ($material->file_path) Storage::disk('public')->delete($material->file_path);
            $material->file_path = $request->file('file')
                ->store("tenants/{$user->tenant_id}/materials",'public');
        }

        $material->update([
            'program_id' => $data['program_id'],
            'title'      => $data['title'],
            'body'       => $data['body'] ?? null,
            'level'      => $data['level'] ?? $material->level,
        ]);

        return redirect()->route('teacher.materials.index')->with('success','Materi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $material = Material::where('tenant_id',$user->tenant_id)
            ->where('created_by',$user->id)
            ->findOrFail($id);

        if ($material->file_path) Storage::disk('public')->delete($material->file_path);
        $material->delete();

        return back()->with('success','Materi berhasil dihapus.');
    }

    /** Aksi cepat upload file materi */
    public function upload($materialId, Request $request)
    {
        $user = Auth::user();
        $material = Material::where('tenant_id',$user->tenant_id)
            ->where('created_by',$user->id)
            ->findOrFail($materialId);

        $request->validate(['file'=>['required','file','max:10240']]);

        if ($material->file_path) Storage::disk('public')->delete($material->file_path);

        $material->file_path = $request->file('file')
            ->store("tenants/{$user->tenant_id}/materials",'public');
        $material->save();

        return back()->with('success','File materi berhasil diunggah.');
    }
}
