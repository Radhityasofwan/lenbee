<?php
// app/Http/Controllers/Teacher/AssignmentAudienceController.php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class AssignmentAudienceController extends Controller
{
    public function edit(Request $request, Assignment $assignment)
    {
        $this->authorize('manageAudience', $assignment);

        // Ambil daftar siswa di tenant (opsional: filter ke classroom program)
        $tenantId = Auth::user()->tenant_id;

        $studentsQ = User::query()
            ->where('role', 'student')
            ->when(\App\Support\SchemaCache::hasColumn('users','tenant_id'), fn($q)=>$q->where('tenant_id', $tenantId))
            ->orderBy('name');

        // Jika assignment punya program & classroom_id, batasi ke anggota classroom tsb (lebih aman)
        $classroomId = $assignment->program->classroom_id ?? null;
        if ($classroomId) {
            $studentsQ->whereIn('id', function ($q) use ($classroomId) {
                $q->from('classroom_user')->select('user_id')->where('classroom_id', $classroomId);
            });
        }

        $students = $studentsQ->get(['id','name','email']);

        // Preselect manual audience
        $selectedManualIds = $assignment->students()->pluck('users.id')->all();

        return view('teacher.assignments.audience', [
            'assignment'       => $assignment->loadMissing('program.classroom'),
            'students'         => $students,
            'selectedManualIds'=> $selectedManualIds,
        ]);
    }

    /**
     * Update assign_scope (= auto/manual) + optional level (bebas, tidak wajib).
     * Tidak menyentuh pivot manual kecuali scope=manual (diserahkan ke syncManual()).
     */
    public function update(Request $request, Assignment $assignment)
    {
        $this->authorize('manageAudience', $assignment);

        $data = $request->validate([
            'assign_scope' => ['required', Rule::in(['auto','manual'])],
        ]);

        $assignment->update([
            'assign_scope' => $data['assign_scope'],
        ]);

        // Jika pindah ke AUTO, kosongkan whitelist manual agar jelas (opsional)
        if ($data['assign_scope'] === 'auto') {
            $assignment->students()->detach();
        }

        return back()->with('success', 'Pengaturan audiens diperbarui.');
    }

    /**
     * Sinkronisasi whitelist manual (hanya saat assign_scope=manual).
     */
    public function syncManual(Request $request, Assignment $assignment)
    {
        $this->authorize('manageAudience', $assignment);

        if (($assignment->assign_scope ?? 'auto') !== 'manual') {
            return back()->with('status', 'Mode audiens saat ini bukan MANUAL. Ubah ke MANUAL dulu.');
        }

        $payload = $request->validate([
            'students'   => ['nullable','array'],
            'students.*' => ['integer','min:1'],
        ]);

        $ids = array_values(array_unique(array_map('intval', $payload['students'] ?? [])));

        // Tapis keamanan: hanya siswa di tenant yang sama & (bila ada) anggota classroom program
        $tenantId   = Auth::user()->tenant_id;
        $classroomId= $assignment->program->classroom_id ?? null;

        $validIds = User::query()
            ->where('role','student')
            ->when(\App\Support\SchemaCache::hasColumn('users','tenant_id'), fn($q)=>$q->where('tenant_id',$tenantId))
            ->when($classroomId, function($q) use ($classroomId) {
                $q->whereIn('id', function($qq) use ($classroomId){
                    $qq->from('classroom_user')->select('user_id')->where('classroom_id', $classroomId);
                });
            })
            ->whereIn('id', $ids)
            ->pluck('id')->all();

        $assignment->students()->sync($validIds);

        return back()->with('success', 'Audiens manual berhasil disinkronkan.');
    }
}
