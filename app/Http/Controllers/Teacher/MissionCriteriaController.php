<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Mission;
use App\Models\MissionCriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MissionCriteriaController extends Controller
{
    /**
     * POST /teacher/missions/{mission}/criteria
     */
    public function store(Request $request, Mission $mission)
    {
        $this->guardTenant($mission, $request->user()->tenant_id);

        $data = $this->validatePayload($request);

        DB::transaction(function () use ($mission, $data) {
            $mission->criteria()->create([
                'type'        => $data['type'],
                'config_json' => $data['config_json'] ?? [],
            ]);
        });

        return back()->with('success', 'Kriteria ditambahkan.');
    }

    /**
     * PUT /teacher/missions/{mission}/criteria/{criteria}
     */
    public function update(Request $request, Mission $mission, MissionCriteria $criteria)
    {
        $this->guardTenant($mission, $request->user()->tenant_id);
        abort_unless((int) $criteria->mission_id === (int) $mission->id, 404);

        $data = $this->validatePayload($request);

        $criteria->update([
            'type'        => $data['type'],
            'config_json' => $data['config_json'] ?? [],
        ]);

        return back()->with('success', 'Kriteria diperbarui.');
    }

    /**
     * DELETE /teacher/missions/{mission}/criteria/{criteria}
     */
    public function destroy(Request $request, Mission $mission, MissionCriteria $criteria)
    {
        $this->guardTenant($mission, $request->user()->tenant_id);
        abort_unless((int) $criteria->mission_id === (int) $mission->id, 404);

        $criteria->delete();

        return back()->with('success', 'Kriteria dihapus.');
    }

    // -----------------------------------------------------

    private function validatePayload(Request $request): array
    {
        $data = $request->validate([
            'type'        => ['required', Rule::in(MissionCriteria::TYPES)],
            'config_json' => ['nullable', 'array'],
        ]);

        // Normalisasi beberapa kunci umum
        $cfg = (array) ($data['config_json'] ?? []);

        // Casting tipikal:
        // - target_ids → int[]
        // - min_score / max_score → float
        foreach (['target_ids', 'program_ids', 'assignment_ids'] as $key) {
            if (isset($cfg[$key]) && is_array($cfg[$key])) {
                $cfg[$key] = array_values(array_unique(array_map('intval', $cfg[$key])));
            }
        }
        foreach (['min_score', 'max_score'] as $key) {
            if (isset($cfg[$key]) && $cfg[$key] !== '') {
                $cfg[$key] = (float) $cfg[$key];
            }
        }
        if (isset($cfg['days']) && $cfg['days'] !== '') {
            $cfg['days'] = (int) $cfg['days'];
        }

        $data['config_json'] = $cfg;

        return $data;
    }

    private function guardTenant(Mission $mission, int $tenantId): void
    {
        abort_if($mission->tenant_id !== $tenantId, 404);
    }
}
