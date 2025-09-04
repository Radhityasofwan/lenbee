<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ClassroomController extends Controller
{
    /** Level yang didukung */
    private const LEVELS = ['basic','intermediate','advance'];

    private function pivotHasLevel(): bool { return Schema::hasColumn('classroom_user','level'); }
    private function pivotHasRoleInClass(): bool { return Schema::hasColumn('classroom_user','role_in_class'); }

    public function index()
    {
        $user = Auth::user();

        $classrooms = Classroom::query()
            ->where('tenant_id',$user->tenant_id)
            ->where('homeroom_teacher_id',$user->id)
            ->withCount('users')
            ->latest('id')
            ->get();

        return view('teacher.classrooms.index', compact('classrooms'));
    }

    public function create()
    {
        $user = Auth::user();

        $students = User::where('tenant_id',$user->tenant_id)
            ->where('role','student')
            ->orderBy('name')
            ->get(['id','name','email','avatar_path']);

        return view('teacher.classrooms.create',[
            'students'=>$students,
            'levels'=>self::LEVELS,
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'name'          => ['required','string','max:255'],
            'members'       => ['nullable','array'],
            'members.*'     => ['integer','min:1'],
            'member_levels' => ['nullable','array'],
            'member_roles'  => ['nullable','array'],
        ];
        if ($this->pivotHasLevel())       $rules['member_levels.*'] = ['nullable',Rule::in(self::LEVELS)];
        if ($this->pivotHasRoleInClass()) $rules['member_roles.*']  = ['nullable','string','max:50'];
        $request->validate($rules);

        $user = Auth::user();

        return DB::transaction(function() use ($request,$user) {
            $classroom = Classroom::create([
                'tenant_id'           => $user->tenant_id,
                'homeroom_teacher_id' => $user->id,
                'name'                => $request->string('name'),
            ]);

            $sync = $this->buildPivotSyncPayload(
                (array) $request->input('members',[]),
                (array) $request->input('member_levels',[]),
                (array) $request->input('member_roles',[])
            );
            if (!empty($sync)) $classroom->users()->sync($sync);

            return to_route('teacher.classrooms.index')
                ->with('success',"Kelas '{$classroom->name}' berhasil dibuat.");
        });
    }

    public function edit(Classroom $classroom)
    {
        $this->authorize('update',$classroom);

        $students = User::where('tenant_id',$classroom->tenant_id)
            ->where('role','student')
            ->orderBy('name')
            ->get(['id','name','email','avatar_path']);

        $pivotCols = [];
        if ($this->pivotHasLevel())       $pivotCols[] = 'level';
        if ($this->pivotHasRoleInClass()) $pivotCols[] = 'role_in_class';

        $relation = $classroom->users()->select('users.id');
        if (!empty($pivotCols)) $relation->withPivot($pivotCols);

        $selected = $relation->get()->mapWithKeys(function($u) use ($pivotCols) {
            $row = [];
            foreach ($pivotCols as $c) $row[$c] = $u->pivot->$c ?? null;
            return [(string)$u->id => $row];
        });

        return view('teacher.classrooms.edit',[
            'classroom'=>$classroom,
            'students'=>$students,
            'selected'=>$selected,
            'levels'=>self::LEVELS,
        ]);
    }

    public function update(Request $request, Classroom $classroom)
    {
        $this->authorize('update',$classroom);

        $rules = [
            'name'          => ['required','string','max:255'],
            'members'       => ['nullable','array'],
            'members.*'     => ['integer','min:1'],
            'member_levels' => ['nullable','array'],
            'member_roles'  => ['nullable','array'],
        ];
        if ($this->pivotHasLevel())       $rules['member_levels.*'] = ['nullable',Rule::in(self::LEVELS)];
        if ($this->pivotHasRoleInClass()) $rules['member_roles.*']  = ['nullable','string','max:50'];
        $request->validate($rules);

        return DB::transaction(function() use ($request,$classroom) {
            $classroom->update(['name'=>$request->string('name')]);

            $sync = $this->buildPivotSyncPayload(
                (array) $request->input('members',[]),
                (array) $request->input('member_levels',[]),
                (array) $request->input('member_roles',[])
            );
            $classroom->users()->sync($sync);

            return to_route('teacher.classrooms.index')
                ->with('success',"Kelas '{$classroom->name}' berhasil diperbarui.");
        });
    }

    public function destroy(Classroom $classroom)
    {
        $this->authorize('delete',$classroom);
        $name = $classroom->name;
        $classroom->delete();

        return to_route('teacher.classrooms.index')
            ->with('success',"Kelas '{$name}' berhasil dihapus.");
    }

    public function addMember(Request $request, Classroom $classroom)
    {
        $this->authorize('manageMembers',$classroom);

        $rules = ['user_id'=>['required','integer','min:1']];
        if ($this->pivotHasLevel())       $rules['level']         = ['nullable',Rule::in(self::LEVELS)];
        if ($this->pivotHasRoleInClass()) $rules['role_in_class'] = ['nullable','string','max:50'];
        $request->validate($rules);

        $payload = [];
        if ($this->pivotHasLevel() && $request->filled('level')) {
            $payload['level'] = $request->input('level');
        }
        if ($this->pivotHasRoleInClass() && $request->filled('role_in_class')) {
            $payload['role_in_class'] = mb_substr($request->input('role_in_class'),0,50);
        }

        $classroom->users()->syncWithoutDetaching([(int)$request->user_id=>$payload]);

        return back()->with('success','Anggota ditambahkan.');
    }

    public function removeMember(Classroom $classroom, User $user)
    {
        $this->authorize('manageMembers',$classroom);
        $classroom->users()->detach($user->id);

        return back()->with('success','Anggota dihapus.');
    }

    public function updateMember(Request $request, Classroom $classroom, User $user)
    {
        $this->authorize('manageMembers',$classroom);

        $rules = [];
        if ($this->pivotHasLevel())       $rules['level']         = ['nullable',Rule::in(self::LEVELS)];
        if ($this->pivotHasRoleInClass()) $rules['role_in_class'] = ['nullable','string','max:50'];
        $request->validate($rules);

        $data = [];
        if ($this->pivotHasLevel() && $request->has('level')) {
            $val = $request->input('level');
            $data['level'] = ($val === '' ? null : $val);
        }
        if ($this->pivotHasRoleInClass() && $request->has('role_in_class')) {
            $val = $request->input('role_in_class');
            $data['role_in_class'] = ($val === '' ? null : mb_substr($val,0,50));
        }

        if (!empty($data)) {
            $classroom->users()->updateExistingPivot($user->id,$data);
        }

        return back()->with('success','Data anggota diperbarui.');
    }

    /**
     * Helper bangun payload pivot.
     */
    private function buildPivotSyncPayload(array $ids,array $levels,array $roles): array
    {
        $ids = array_map('strval',$ids);
        $sync = [];
        $useL = $this->pivotHasLevel();
        $useR = $this->pivotHasRoleInClass();

        foreach ($ids as $id) {
            $row = [];
            if ($useL && isset($levels[$id]) && in_array($levels[$id],self::LEVELS,true)) {
                $row['level'] = $levels[$id];
            }
            if ($useR && isset($roles[$id]) && is_string($roles[$id]) && $roles[$id] !== '') {
                $row['role_in_class'] = mb_substr($roles[$id],0,50);
            }
            $sync[(int)$id] = $row;
        }
        return $sync;
    }
}
