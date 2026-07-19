<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;
        $q = (string) $request->get('q', '');
        $classroomId = (int) $request->get('classroom_id', 0);

        $query = Program::where('tenant_id', $tenantId);
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                  ->orWhere('description', 'like', "%{$q}%");
            });
        }
        if ($classroomId > 0) {
            $query->where('classroom_id', $classroomId);
        }

        $programs = $query->with('classroom:id,name')->latest()->paginate(15)->withQueryString();

        return view('owner.programs.index', compact('programs', 'q'));
    }

    public function create()
    {
        $classrooms = Classroom::where('tenant_id', Auth::user()->tenant_id)
            ->orderBy('name')->get(['id','name']);
        return view('owner.programs.create', compact('classrooms'));
    }

    public function store(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;

        $data = $request->validate([
            'name'        => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'is_active'   => ['required','boolean'],
            'classroom_id'=> ['nullable','integer','exists:classrooms,id'],
            'difficulty'  => ['nullable','in:basic,intermediate,advance'],
        ]);

        // pastikan classroom milik tenant yang sama jika diisi
        if (!empty($data['classroom_id'])) {
            abort_unless(
                Classroom::where('tenant_id',$tenantId)->where('id',$data['classroom_id'])->exists(),
                422,
                'Classroom tidak valid untuk tenant ini.'
            );
        }

        Program::create([
            'tenant_id'   => $tenantId,
            'user_id'     => Auth::id(),
            'classroom_id'=> $data['classroom_id'] ?? null,
            'title'       => $data['name'],
            'description' => $data['description'] ?? null,
            'difficulty'  => $data['difficulty'] ?? null,
            'is_active'   => (int) $data['is_active'],
        ]);

        return redirect()->route('owner.programs.index')->with('success','Program dibuat.');
    }

    public function edit($id)
    {
        $program = Program::where('tenant_id', Auth::user()->tenant_id)->findOrFail($id);
        $classrooms = Classroom::where('tenant_id', Auth::user()->tenant_id)
            ->orderBy('name')->get(['id','name']);
        return view('owner.programs.edit', compact('program','classrooms'));
    }

    public function update(Request $request, $id)
    {
        $program = Program::where('tenant_id', Auth::user()->tenant_id)->findOrFail($id);

        $data = $request->validate([
            'name'        => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'is_active'   => ['required','boolean'],
            'classroom_id'=> ['nullable','integer','exists:classrooms,id'],
            'difficulty'  => ['nullable','in:basic,intermediate,advance'],
        ]);

        if (!empty($data['classroom_id'])) {
            abort_unless(
                Classroom::where('tenant_id',Auth::user()->tenant_id)->where('id',$data['classroom_id'])->exists(),
                422,
                'Classroom tidak valid untuk tenant ini.'
            );
        }

        $program->update([
            'title'       => $data['name'],
            'description' => $data['description'] ?? null,
            'is_active'   => (int) $data['is_active'],
            'classroom_id'=> $data['classroom_id'] ?? null,
            'difficulty'  => $data['difficulty'] ?? null,
        ]);

        return redirect()->route('owner.programs.index')->with('success','Program diperbarui.');
    }

    public function destroy($id)
    {
        $program = Program::where('tenant_id', Auth::user()->tenant_id)->findOrFail($id);
        $program->delete();

        return back()->with('success','Program dihapus.');
    }

    public function bulk(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;
        $action = (string) $request->input('action', '');
        if (! in_array($action, ['delete','activate','deactivate'], true)) {
            return back()->with('status', 'Aksi tidak valid.');
        }

        $raw = $request->input('ids');
        $ids = is_string($raw) ? json_decode($raw, true) : (is_array($raw) ? $raw : []);
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if (empty($ids)) return back()->with('status', 'Tidak ada item yang dipilih.');

        $ids = Program::where('tenant_id', $tenantId)->whereIn('id', $ids)->pluck('id')->all();
        if (empty($ids)) return back()->with('status', 'Tidak ada item yang diproses.');

        $count = 0;
        switch ($action) {
            case 'delete':     $count = Program::whereIn('id', $ids)->delete(); $msg = "{$count} program dihapus."; break;
            case 'activate':   $count = Program::whereIn('id', $ids)->update(['is_active' => true]); $msg = "{$count} program diaktifkan."; break;
            case 'deactivate': $count = Program::whereIn('id', $ids)->update(['is_active' => false]); $msg = "{$count} program dinonaktifkan."; break;
        }

        return back()->with('success', $msg);
    }
}
