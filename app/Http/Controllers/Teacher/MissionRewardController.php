<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Mission;
use App\Models\MissionReward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MissionRewardController extends Controller
{
    /**
     * POST /teacher/missions/{mission}/rewards
     */
    public function store(Request $request, Mission $mission)
    {
        $this->guardTenant($mission, $request->user()->tenant_id);

        $data = $this->validatePayload($request);

        DB::transaction(function () use ($mission, $data) {
            $mission->rewards()->create([
                'type'        => $data['type'],
                'config_json' => $data['config_json'] ?? [],
            ]);
        });

        return back()->with('success', 'Reward ditambahkan.');
    }

    /**
     * PUT /teacher/missions/{mission}/rewards/{reward}
     */
    public function update(Request $request, Mission $mission, MissionReward $reward)
    {
        $this->guardTenant($mission, $request->user()->tenant_id);
        abort_unless((int) $reward->mission_id === (int) $mission->id, 404);

        $data = $this->validatePayload($request);

        $reward->update([
            'type'        => $data['type'],
            'config_json' => $data['config_json'] ?? [],
        ]);

        return back()->with('success', 'Reward diperbarui.');
    }

    /**
     * DELETE /teacher/missions/{mission}/rewards/{reward}
     */
    public function destroy(Request $request, Mission $mission, MissionReward $reward)
    {
        $this->guardTenant($mission, $request->user()->tenant_id);
        abort_unless((int) $reward->mission_id === (int) $mission->id, 404);

        $reward->delete();

        return back()->with('success', 'Reward dihapus.');
    }

    // -----------------------------------------------------

    private function validatePayload(Request $request): array
    {
        $data = $request->validate([
            'type'        => ['required', Rule::in(MissionReward::TYPES)],
            'config_json' => ['nullable', 'array'],
        ]);

        $cfg = (array) ($data['config_json'] ?? []);

        // Normalisasi kunci umum:
        // points → int
        if (isset($cfg['points']) && $cfg['points'] !== '') {
            $cfg['points'] = (int) $cfg['points'];
        }

        // unlock_level → harus salah satu LEVELS (bila ada)
        if (isset($cfg['unlock_level']) && $cfg['unlock_level'] !== '') {
            $lvl = strtolower((string) $cfg['unlock_level']);
            abort_unless(in_array($lvl, \App\Models\Mission::LEVELS, true), 422, 'unlock_level tidak valid.');
            $cfg['unlock_level'] = $lvl;
        }

        // certificate_template_id → int (opsional)
        if (isset($cfg['certificate_template_id']) && $cfg['certificate_template_id'] !== '') {
            $cfg['certificate_template_id'] = (int) $cfg['certificate_template_id'];
        }

        // badge_code → string (opsional, trim)
        if (isset($cfg['badge_code'])) {
            $cfg['badge_code'] = trim((string) $cfg['badge_code']);
        }

        $data['config_json'] = $cfg;

        return $data;
    }

    private function guardTenant(Mission $mission, int $tenantId): void
    {
        abort_if($mission->tenant_id !== $tenantId, 404);
    }
}
