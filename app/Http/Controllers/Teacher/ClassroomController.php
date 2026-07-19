<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Classroom, User, Mission, Program, Material, Assignment};
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ClassroomController extends Controller
{
    /** Level yang didukung */
    private const LEVELS = ['basic','intermediate','advance'];

    private function pivotHasLevel(): bool       { return \App\Support\SchemaCache::hasColumn('classroom_user','level'); }
    private function pivotHasRoleInClass(): bool { return \App\Support\SchemaCache::hasColumn('classroom_user','role_in_class'); }

    public function index()
    {
        $user = Auth::user();

        // Fokus ke kelas di mana teacher adalah homeroom.
        // (Jika ingin menampilkan juga asisten, bisa tambahkan whereHas('users', ...) dengan role_in_class='assistant'.)
        $classrooms = Classroom::query()
            ->where('tenant_id', $user->tenant_id)
            ->where('homeroom_teacher_id', $user->id)
            ->withCount('users')
            ->latest('id')
            ->get();

        return view('teacher.classrooms.index', compact('classrooms'));
    }

    public function create()
    {
        $user = Auth::user();
        $this->authorize('create', Classroom::class);

        // Hanya siswa di tenant yang sama
        $students = User::query()
            ->where('tenant_id', $user->tenant_id)
            ->where('role', 'student')
            ->orderBy('name')
            ->get(['id','name','email','avatar_path']);

        // Kirim daftar template agar UI bisa render picker (opsional).
        $missionTemplates = array_keys((array) config('missions.templates', []));

        $programs = Program::query()
            ->when(\App\Support\SchemaCache::hasColumn('programs', 'tenant_id'), fn ($q) => $q->where('tenant_id', $user->tenant_id))
            ->orderBy('title')
            ->get(['id', 'title']);

        $materials = Material::query()
            ->when(\App\Support\SchemaCache::hasColumn('materials', 'tenant_id'), fn ($q) => $q->where('tenant_id', $user->tenant_id))
            ->orderBy('title')
            ->get(['id', 'title', 'program_id']);

        $assignments = Assignment::query()
            ->when(\App\Support\SchemaCache::hasColumn('assignments', 'tenant_id'), fn ($q) => $q->where('tenant_id', $user->tenant_id))
            ->orderBy('title')
            ->get(['id', 'title', 'program_id', 'material_id']);

        return view('teacher.classrooms.create', [
            'students'         => $students,
            'levels'           => self::LEVELS,
            'missionTemplates' => $missionTemplates,
            'programs'         => $programs,
            'materials'        => $materials,
            'assignments'      => $assignments,
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $this->authorize('create', Classroom::class);

        // ----- Validasi dasar classroom + members
        $rules = [
            'name'              => ['required','string','max:255'],
            'members'           => ['nullable','array'],
            'members.*'         => ['integer','min:1'],
            'member_levels'     => ['nullable','array'],
            'member_roles'      => ['nullable','array'],
            // Mission templates (opsional)
            'mission_templates' => ['nullable','array'],
            'mission_templates.*' => ['string', Rule::in(array_keys((array) config('missions.templates', [])))],
            'mission_overrides' => ['nullable','array'],
        ];
        if ($this->pivotHasLevel())       { $rules['member_levels.*'] = ['nullable', Rule::in(self::LEVELS)]; }
        if ($this->pivotHasRoleInClass()) { $rules['member_roles.*']  = ['nullable','string','max:50']; }
                $validated = $request->validate($rules);

        // [CSV->Array] Sanitize mission_overrides dari input CSV kalau ada (server-side fallback)
        // -------------------------------------------------------------------------------
        $sanitizedOverrides = $this->sanitizeCsvInOverrides((array) $request->input('mission_overrides', []));
        if (!empty($sanitizedOverrides)) {
            $request->merge(['mission_overrides' => $sanitizedOverrides]);
        }

        // Siapkan daftar siswa valid (tenant & role student) untuk mencegah lintas-tenant / non-student
        $allowedStudentIds = User::query()
            ->where('tenant_id', $user->tenant_id)
            ->where('role', 'student')
            ->pluck('id')
            ->all();
        $allowedIndex = array_flip($allowedStudentIds);

        return DB::transaction(function () use ($request, $user, $allowedIndex) {
            // 1) Buat classroom
            $classroom = Classroom::create([
                'tenant_id'           => $user->tenant_id,
                'homeroom_teacher_id' => $user->id,
                'name'                => (string) $request->string('name'),
            ]);

            // 2) Sinkronisasi anggota (hanya siswa yang valid di tenant)
            $members       = array_map('intval', (array) $request->input('members', []));
            $memberLevels  = (array) $request->input('member_levels', []);
            $memberRoles   = (array) $request->input('member_roles', []);

            // Filter ID ke yang diizinkan (siswa di tenant yang sama)
            $members = array_values(array_filter($members, fn ($id) => isset($allowedIndex[$id])));

            $sync = $this->buildPivotSyncPayload(
                $members,
                $memberLevels,
                $memberRoles
            );
            if (!empty($sync)) {
                $classroom->users()->sync($sync);
            }

            // 3) Sync missions from templates (add new, deactivate removed)
            $this->syncMissionTemplates($request, $classroom);

            return to_route('teacher.classrooms.index')
                ->with('success', "Kelas '{$classroom->name}' berhasil dibuat.");
        });
    }

    public function edit(Classroom $classroom)
    {
        $this->authorize('update', $classroom);

        $students = User::query()
            ->where('tenant_id', $classroom->tenant_id)
            ->where('role', 'student')
            ->orderBy('name')
            ->get(['id','name','email','avatar_path']);

        $pivotCols = [];
        if ($this->pivotHasLevel())       { $pivotCols[] = 'level'; }
        if ($this->pivotHasRoleInClass()) { $pivotCols[] = 'role_in_class'; }

        $relation = $classroom->users()->select('users.id');
        if (!empty($pivotCols)) { $relation->withPivot($pivotCols); }

        $selected = $relation->get()->mapWithKeys(function ($u) use ($pivotCols) {
            $row = [];
            foreach ($pivotCols as $c) { $row[$c] = $u->pivot->$c ?? null; }
            return [(string) $u->id => $row];
        });

        // Kirim juga daftar template + template yang sudah aktif di kelas ini
        $missionTemplates = array_keys((array) config('missions.templates', []));
        // Cari template mana yang sudah ada misi aktif di kelas ini
        $activeMissions = Mission::query()
            ->where('scope_type', Mission::SCOPE_CLASSROOM)
            ->where('scope_id', $classroom->id)
            ->where('is_active', true)
            ->pluck('name')->all();
        // Cocokkan dengan template names
        $oldTemplateKeys = [];
        foreach (config('missions.templates', []) as $key => $tpl) {
            if (in_array($tpl['name'] ?? '', $activeMissions)) {
                $oldTemplateKeys[] = $key;
            }
        }

        $programs = Program::query()
            ->when(\App\Support\SchemaCache::hasColumn('programs', 'tenant_id'), fn ($q) => $q->where('tenant_id', $classroom->tenant_id))
            ->orderBy('title')
            ->get(['id', 'title']);

        $materials = Material::query()
            ->when(\App\Support\SchemaCache::hasColumn('materials', 'tenant_id'), fn ($q) => $q->where('tenant_id', $classroom->tenant_id))
            ->orderBy('title')
            ->get(['id', 'title', 'program_id']);

        $assignments = Assignment::query()
            ->when(\App\Support\SchemaCache::hasColumn('assignments', 'tenant_id'), fn ($q) => $q->where('tenant_id', $classroom->tenant_id))
            ->orderBy('title')
            ->get(['id', 'title', 'program_id', 'material_id']);

        return view('teacher.classrooms.edit', [
            'classroom'        => $classroom,
            'students'         => $students,
            'selected'         => $selected,
            'levels'           => self::LEVELS,
            'missionTemplates' => $missionTemplates,
            'programs'         => $programs,
            'materials'        => $materials,
            'assignments'      => $assignments,
        ]);
    }

    public function update(Request $request, Classroom $classroom)
    {
        $this->authorize('update', $classroom);

        $rules = [
            'name'              => ['required','string','max:255'],
            'members'           => ['nullable','array'],
            'members.*'         => ['integer','min:1'],
            'member_levels'     => ['nullable','array'],
            'member_roles'      => ['nullable','array'],
            // Tambahkan dukungan template saat edit jika diperlukan:
            'mission_templates'    => ['nullable','array'],
            'mission_templates.*'  => ['string', Rule::in(array_keys((array) config('missions.templates', [])))],
            'mission_overrides'    => ['nullable','array'],
        ];
        if ($this->pivotHasLevel())       { $rules['member_levels.*'] = ['nullable', Rule::in(self::LEVELS)]; }
        if ($this->pivotHasRoleInClass()) { $rules['member_roles.*']  = ['nullable','string','max:50']; }
        $validated = $request->validate($rules);

        // Batasi anggota ke siswa di tenant yang sama
        $allowedStudentIds = User::query()
            ->where('tenant_id', $classroom->tenant_id)
            ->where('role', 'student')
            ->pluck('id')
            ->all();
        $allowedIndex = array_flip($allowedStudentIds);

        return DB::transaction(function () use ($request, $classroom, $allowedIndex) {
            $classroom->update(['name' => (string) $request->string('name')]);

            $members       = array_map('intval', (array) $request->input('members', []));
            $memberLevels  = (array) $request->input('member_levels', []);
            $memberRoles   = (array) $request->input('member_roles', []);

            $members = array_values(array_filter($members, fn ($id) => isset($allowedIndex[$id])));

            $sync = $this->buildPivotSyncPayload($members, $memberLevels, $memberRoles);
            $classroom->users()->sync($sync);

            // Sync missions from templates
            $this->syncMissionTemplates($request, $classroom);

            return to_route('teacher.classrooms.index')
                ->with('success', "Kelas '{$classroom->name}' berhasil diperbarui.");
        });
    }

    public function destroy(Classroom $classroom)
    {
        $this->authorize('delete', $classroom);

        $name = $classroom->name;
        $classroom->delete();

        return to_route('teacher.classrooms.index')
            ->with('success', "Kelas '{$name}' berhasil dihapus.");
    }

    public function addMember(Request $request, Classroom $classroom)
    {
        $this->authorize('manageMembers', $classroom);

        $rules = ['user_id' => ['required','integer','min:1']];
        if ($this->pivotHasLevel())       { $rules['level']         = ['nullable', Rule::in(self::LEVELS)]; }
        if ($this->pivotHasRoleInClass()) { $rules['role_in_class'] = ['nullable','string','max:50']; }
        $validated = $request->validate($rules);

        // Pastikan user adalah siswa di tenant yang sama
        $target = User::query()
            ->where('id', (int) $request->user_id)
            ->where('tenant_id', $classroom->tenant_id)
            ->where('role', 'student')
            ->firstOrFail();

        $payload = [];
        if ($this->pivotHasLevel() && $request->filled('level')) {
            $payload['level'] = $request->input('level');
        }
        if ($this->pivotHasRoleInClass() && $request->filled('role_in_class')) {
            $payload['role_in_class'] = mb_substr($request->input('role_in_class'), 0, 50);
        }

        $classroom->users()->syncWithoutDetaching([$target->id => $payload]);

        return back()->with('success', 'Anggota ditambahkan.');
    }

    public function removeMember(Classroom $classroom, User $user)
    {
        $this->authorize('manageMembers', $classroom);

        // Batasi hanya siswa di tenant yang sama
        if ($user->tenant_id !== $classroom->tenant_id || $user->role !== 'student') {
            abort(404);
        }

        $classroom->users()->detach($user->id);

        return back()->with('success', 'Anggota dihapus.');
    }

    public function updateMember(Request $request, Classroom $classroom, User $user)
    {
        $this->authorize('manageMembers', $classroom);

        // Batasi hanya siswa di tenant yang sama
        if ($user->tenant_id !== $classroom->tenant_id || $user->role !== 'student') {
            abort(404);
        }

        $rules = [];
        if ($this->pivotHasLevel())       { $rules['level']         = ['nullable', Rule::in(self::LEVELS)]; }
        if ($this->pivotHasRoleInClass()) { $rules['role_in_class'] = ['nullable','string','max:50']; }
        $validated = $request->validate($rules);

        $data = [];
        if ($this->pivotHasLevel() && $request->has('level')) {
            $val = $request->input('level');
            $data['level'] = ($val === '' ? null : $val);
        }
        if ($this->pivotHasRoleInClass() && $request->has('role_in_class')) {
            $val = $request->input('role_in_class');
            $data['role_in_class'] = ($val === '' ? null : mb_substr($val, 0, 50));
        }

        if (!empty($data)) {
            $classroom->users()->updateExistingPivot($user->id, $data);
        }

        return back()->with('success', 'Data anggota diperbarui.');
    }

    /**
     * Helper bangun payload pivot yang aman.
     * - Hanya memasukkan kolom yang tersedia di pivot.
     * - Memotong string panjang untuk role_in_class.
     */
    private function buildPivotSyncPayload(array $ids, array $levels, array $roles): array
    {
        $sync = [];
        $useL = $this->pivotHasLevel();
        $useR = $this->pivotHasRoleInClass();

        foreach ($ids as $id) {
            $key = (string) $id;
            $row = [];

            if ($useL && isset($levels[$key]) && in_array($levels[$key], self::LEVELS, true)) {
                $row['level'] = $levels[$key];
            }

            if ($useR && isset($roles[$key]) && is_string($roles[$key]) && $roles[$key] !== '') {
                $row['role_in_class'] = mb_substr($roles[$key], 0, 50);
            }

            $sync[(int) $id] = $row;
        }

        return $sync;
    }

    private function sanitizeCsvInOverrides(array $overrides): array
    {
        foreach ($overrides as $tKey => &$tpl) {
            if (!is_array($tpl)) continue;

            // Criteria
            if (!empty($tpl['criteria']) && is_array($tpl['criteria'])) {
                foreach ($tpl['criteria'] as $i => &$crit) {
                    if (!isset($crit['config']) || !is_array($crit['config'])) continue;
                    $cfg = &$crit['config'];

                    // Map CSV -> array
                    $mapCsv = [
                        'assignment_ids_csv' => 'assignment_ids',
                        'material_ids_csv'   => 'material_ids',
                        'program_ids_csv'    => 'program_ids',
                    ];
                    foreach ($mapCsv as $csvKey => $arrKey) {
                        if (isset($cfg[$csvKey]) && is_string($cfg[$csvKey])) {
                            $vals = array_filter(array_map('trim', explode(',', $cfg[$csvKey])), fn($v) => $v !== '');
                            $cfg[$arrKey] = array_map(fn($v) => (int) $v, $vals);
                            unset($cfg[$csvKey]);
                        }
                    }

                    // require_order_csv -> require_order (token string, tidak di-cast int)
                    if (isset($cfg['require_order_csv']) && is_string($cfg['require_order_csv'])) {
                        $tokens = array_filter(array_map('trim', explode(',', $cfg['require_order_csv'])), fn($v) => $v !== '');
                        $cfg['require_order'] = array_values($tokens);
                        unset($cfg['require_order_csv']);
                    }
                }
                unset($crit);
            }

            // Rewards: tidak ada CSV standar saat ini; biarkan apa adanya
        }
        unset($tpl);

        return $overrides;
    }

    /**
     * Sync missions: enable checked templates, disable unchecked ones.
     * Uses firstOrCreate to avoid duplicates.
     */
    private function syncMissionTemplates(Request $request, Classroom $classroom): void
    {
        $checkedKeys = array_values(array_filter((array) $request->input('mission_templates', []), 'is_string'));
        $allTemplates = config('missions.templates', []);

        // Get currently active mission template keys for this classroom
        $existingMissions = Mission::query()
            ->where('scope_type', Mission::SCOPE_CLASSROOM)
            ->where('scope_id', $classroom->id)
            ->get();

        // Deactivate missions whose templates are unchecked
        foreach ($existingMissions as $m) {
            $matchedKey = null;
            foreach ($allTemplates as $key => $tpl) {
                if (($tpl['name'] ?? '') === $m->name) {
                    $matchedKey = $key;
                    break;
                }
            }
            if ($matchedKey && !in_array($matchedKey, $checkedKeys)) {
                $m->update(['is_active' => false]);
            } elseif ($matchedKey && in_array($matchedKey, $checkedKeys)) {
                $m->update(['is_active' => true]);
            }
        }

        // Create new missions for checked templates not yet existing
        foreach ($checkedKeys as $key) {
            $tpl = $allTemplates[$key] ?? null;
            if (!$tpl) continue;
            $tplName = $tpl['name'] ?? '';

            $alreadyExists = $existingMissions->contains(fn($m) => $m->name === $tplName && $m->is_active);
            if ($alreadyExists) continue;

            try {
                Mission::createFromTemplate(
                    $key,
                    ['is_active' => true],
                    Mission::SCOPE_CLASSROOM,
                    $classroom->id
                );
            } catch (\Throwable $e) {
                // Skip silently — mission may already exist
            }
        }
    }
}
