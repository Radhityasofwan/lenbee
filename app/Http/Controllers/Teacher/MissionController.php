<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Mission, MissionCriteria, MissionReward, Program, Classroom};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MissionController extends Controller
{
    /**
     * GET /teacher/missions
     * List + filter misi per tenant guru.
     */
    public function index(Request $request)
    {
        $user     = $request->user();
        $tenantId = (int) $user->tenant_id;

        $filters = $request->only(['q', 'scope_type', 'is_active']);

        $missions = Mission::query()
            ->forTenant($tenantId)
            ->when($filters['q'] ?? null, fn($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when(isset($filters['scope_type']) && $filters['scope_type'] !== '',
                fn($q) => $q->where('scope_type', $filters['scope_type']))
            ->when(isset($filters['is_active']) && $filters['is_active'] !== '',
                fn($q) => $q->where('is_active', (bool) $filters['is_active']))
            ->with(['classroom:id,name', 'program:id,title'])
            ->withCount(['criteria', 'rewards'])
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('teacher.missions.index', [
            'missions' => $missions,
            'filters'  => $filters,
            'scopes'   => [
                Mission::SCOPE_PROGRAM,
                Mission::SCOPE_CLASSROOM,
                Mission::SCOPE_GLOBAL,
            ],
        ]);
    }

    /**
     * GET /teacher/missions/create
     * Form create.
     */
    public function create(Request $request)
    {
        [$programs, $classrooms] = $this->formData($request->user());

        return view('teacher.missions.create', [
            'levels'     => Mission::LEVELS,
            'scopes'     => [Mission::SCOPE_PROGRAM, Mission::SCOPE_CLASSROOM, Mission::SCOPE_GLOBAL],
            'programs'   => $programs,
            'classrooms' => $classrooms,
        ]);
    }

    /**
     * POST /teacher/missions
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $data = $this->validateMission($request);

        // Validasi scope_id sesuai scope_type
        $scopeId = $this->validateScopeOwnership($user->tenant_id, $data['scope_type'], $data['scope_id'] ?? null);

        DB::transaction(function () use ($user, $data, $scopeId) {
            Mission::create([
                'tenant_id'       => $user->tenant_id,
                'name'            => $data['name'],
                'description'     => $data['description'] ?? null,
                'scope_type'      => $data['scope_type'],
                'scope_id'        => $scopeId,
                'promotion_level' => $data['promotion_level'] ?? null,
                'is_active'       => (bool) ($data['is_active'] ?? true),
            ]);
        });

        return to_route('teacher.missions.index')->with('success', 'Misi berhasil dibuat.');
    }

    /**
     * GET /teacher/missions/{mission}/edit
     */
    public function edit(Request $request, Mission $mission)
    {
        $this->guardTenant($mission, $request->user()->tenant_id);

        [$programs, $classrooms] = $this->formData($request->user());

        return view('teacher.missions.edit', [
            'mission'    => $mission->loadMissing(['criteria', 'rewards']),
            'levels'     => Mission::LEVELS,
            'scopes'     => [Mission::SCOPE_PROGRAM, Mission::SCOPE_CLASSROOM, Mission::SCOPE_GLOBAL],
            'programs'   => $programs,
            'classrooms' => $classrooms,
        ]);
    }

    /**
     * PUT /teacher/missions/{mission}
     */
    public function update(Request $request, Mission $mission)
    {
        $this->guardTenant($mission, $request->user()->tenant_id);

        $data = $this->validateMission($request);

        $scopeId = $this->validateScopeOwnership($request->user()->tenant_id, $data['scope_type'], $data['scope_id'] ?? null);

        DB::transaction(function () use ($mission, $data, $scopeId) {
            $mission->update([
                'name'            => $data['name'],
                'description'     => $data['description'] ?? null,
                'scope_type'      => $data['scope_type'],
                'scope_id'        => $scopeId,
                'promotion_level' => $data['promotion_level'] ?? null,
                'is_active'       => (bool) ($data['is_active'] ?? $mission->is_active),
            ]);
        });

        return to_route('teacher.missions.edit', $mission)->with('success', 'Misi diperbarui.');
    }

    /**
     * DELETE /teacher/missions/{mission}
     */
    public function destroy(Request $request, Mission $mission)
    {
        $this->guardTenant($mission, $request->user()->tenant_id);

        DB::transaction(function () use ($mission) {
            $mission->criteria()->delete();
            $mission->rewards()->delete();
            $mission->delete();
        });

        return to_route('teacher.missions.index')->with('success', 'Misi dihapus.');
    }

    /**
     * POST /teacher/missions/{mission}/toggle
     */
    public function toggle(Request $request, Mission $mission)
    {
        $this->guardTenant($mission, $request->user()->tenant_id);

        $mission->update(['is_active' => ! $mission->is_active]);

        return back()->with('success', 'Status misi diperbarui.');
    }

    // ---------------------------------------------------------------------
    // Helpers
    // ---------------------------------------------------------------------

    private function validateMission(Request $request): array
    {
        return $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'description'     => ['nullable', 'string'],
            'scope_type'      => ['required', Rule::in([Mission::SCOPE_PROGRAM, Mission::SCOPE_CLASSROOM, Mission::SCOPE_GLOBAL])],
            'scope_id'        => ['nullable', 'integer', 'min:1'], // divalidasi lanjut berdasar scope_type
            'promotion_level' => ['nullable', Rule::in(Mission::LEVELS)],
            'is_active'       => ['nullable', 'boolean'],
        ]);
    }

    private function validateScopeOwnership(int $tenantId, string $scopeType, $scopeId): ?int
    {
        if ($scopeType === Mission::SCOPE_GLOBAL) {
            return null;
        }

        if ($scopeType === Mission::SCOPE_PROGRAM) {
            $program = Program::query()
                ->when(\App\Support\SchemaCache::hasColumn('programs', 'tenant_id'), fn($q) => $q->where('tenant_id', $tenantId))
                ->find($scopeId);
            abort_unless($program, 422, 'Program tidak valid.');
            return (int) $program->id;
        }

        // CLASSROOM
        $classroom = Classroom::query()
            ->when(\App\Support\SchemaCache::hasColumn('classrooms', 'tenant_id'), fn($q) => $q->where('tenant_id', $tenantId))
            ->find($scopeId);
        abort_unless($classroom, 422, 'Classroom tidak valid.');
        return (int) $classroom->id;
    }

    private function guardTenant(Mission $mission, int $tenantId): void
    {
        abort_if($mission->tenant_id !== $tenantId, 404);
    }

    private function formData($user): array
    {
        $programs = Program::query()
            ->when(\App\Support\SchemaCache::hasColumn('programs', 'tenant_id'), fn($q) => $q->where('tenant_id', $user->tenant_id))
            ->orderBy('title')
            ->pluck('title', 'id');

        $classrooms = Classroom::query()
            ->when(\App\Support\SchemaCache::hasColumn('classrooms', 'tenant_id'), fn($q) => $q->where('tenant_id', $user->tenant_id))
            ->orderBy('name')
            ->pluck('name', 'id');

        return [$programs, $classrooms];
    }
}
