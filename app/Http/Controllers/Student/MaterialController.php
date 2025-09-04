<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Material, Program, Comment};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Events\MaterialRead;

class MaterialController extends Controller
{
    protected function hasTable(string $table): bool
    { try { return Schema::hasTable($table); } catch (\Throwable $e) { return false; } }

    protected function hasColumn(string $table, string $column): bool
    { try { return Schema::hasColumn($table, $column); } catch (\Throwable $e) { return false; } }

    protected function accessibleProgramIds(int $userId, int $tenantId): array
    {
        $ids = [];

        if ($this->hasTable('program_user')) {
            $pu = DB::table('program_user')->where('user_id', $userId);
            $ids = array_merge($ids, $pu->pluck('program_id')->filter()->all());
        }

        if ($this->hasTable('classroom_user') && $this->hasTable('programs')) {
            $classroomIds = DB::table('classroom_user')->where('user_id', $userId)->pluck('classroom_id')->all();

            if (!empty($classroomIds)) {
                $pq = DB::table('programs')->whereIn('classroom_id', $classroomIds);
                if ($this->hasColumn('programs','tenant_id')) $pq->where('tenant_id', $tenantId);
                if ($this->hasColumn('programs','is_active')) $pq->where('is_active', true);
                $ids = array_merge($ids, $pq->pluck('id')->all());
            }
        }

        return array_values(array_unique(array_map('intval', $ids)));
    }

    protected function findMaterialForStudent(int $materialId, $student): Material
    {
        $programIds = $this->accessibleProgramIds((int)$student->id, (int)$student->tenant_id);

        $q = Material::query()->where('id', $materialId);
        if ($this->hasColumn('materials', 'tenant_id')) $q->where('tenant_id', $student->tenant_id);
        if ($this->hasColumn('materials', 'program_id') && !empty($programIds)) $q->whereIn('program_id', $programIds);

        return $q->firstOrFail();
    }

    public function index(Request $request)
    {
        $student    = $request->user();
        $programIds = $this->accessibleProgramIds((int)$student->id, (int)$student->tenant_id);

        $materials = Material::with(['program:id,title', 'creator:id,name'])
            ->when($this->hasColumn('materials','tenant_id'), fn($q)=>$q->where('tenant_id',$student->tenant_id))
            ->when($this->hasColumn('materials','program_id') && !empty($programIds), fn($q)=>$q->whereIn('program_id',$programIds))
            ->when($request->filled('q'), fn($q)=>$q->where('title','like','%'.$request->q.'%'))
            ->when($request->filled('program_id'), fn($q)=>$q->where('program_id',$request->program_id))
            ->latest()
            ->paginate(12)->withQueryString();

        $programOptions = Program::query()
            ->whereIn('id', $programIds)
            ->orderBy('title')
            ->pluck('title','id');

        return view('student.materials.index', [
            'materials'      => $materials,
            'programOptions' => $programOptions,
            'filters'        => $request->only(['q','program_id']),
        ]);
    }

    public function show(Request $request, int $materialId)
    {
        $student  = $request->user();
        $material = $this->findMaterialForStudent($materialId, $student)->load(['program','creator:id,name']);

        // Dispatch event → evaluasi mission (membaca materi)
        event(new MaterialRead($student, $material->id));

        $programIds = $this->accessibleProgramIds((int)$student->id, (int)$student->tenant_id);

        $materials = Material::with('program:id,title')
            ->when($this->hasColumn('materials','tenant_id'), fn($q)=>$q->where('tenant_id',$student->tenant_id))
            ->when($this->hasColumn('materials','program_id'), fn($q)=>$q->whereIn('program_id',$programIds))
            ->when($request->filled('q'), fn($q)=>$q->where('title','like','%'.$request->q.'%'))
            ->when($request->filled('program_id'), fn($q)=>$q->where('program_id',$request->program_id))
            ->latest()
            ->paginate(12, ['*'], 'mpage')->withQueryString();

        $comments = $material->comments()->with('user:id,name')->latest()
            ->paginate(10, ['*'], 'cpage')->withQueryString();

        $programOptions = Program::query()->whereIn('id',$programIds)->orderBy('title')->pluck('title','id');

        return view('student.materials.show', [
            'material'       => $material,
            'materials'      => $materials,
            'comments'       => $comments,
            'programOptions' => $programOptions,
            'filters'        => $request->only(['q', 'program_id']),
        ]);
    }
}
