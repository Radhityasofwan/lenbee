<?php

namespace App\Modules\Material\Services;

use App\Models\Comment;
use App\Models\Material;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class MaterialService
{
    /**
     * Get all materials for a program.
     */
    public function getProgramMaterials(Program $program): Collection
    {
        return $program->materials()
            ->with(['comments.user'])
            ->orderBy('order')
            ->get();
    }

    /**
     * Get material with detailed information.
     */
    public function getMaterialWithDetails(Material $material): Material
    {
        return $material->load([
            'program.user',
            'comments.user',
            'assignments.submissions'
        ]);
    }

    /**
     * Create a new material.
     */
    public function createMaterial(Program $program, array $data): Material
    {
        // Get the next order number
        $nextOrder = $program->materials()->max('order') + 1;

        $data['program_id'] = $program->id;
        $data['order'] = $nextOrder;

        // Handle file upload for PDF materials
        if ($data['type'] === 'pdf' && isset($data['file'])) {
            $data['content'] = $this->storeFile($data['file']);
            unset($data['file']);
        }

        return Material::create($data);
    }

    /**
     * Update an existing material.
     */
    public function updateMaterial(Material $material, array $data): Material
    {
        // Handle file upload for PDF materials
        if ($data['type'] === 'pdf' && isset($data['file'])) {
            // Delete old file
            if ($material->content && $material->type === 'pdf') {
                Storage::delete($material->content);
            }
            $data['content'] = $this->storeFile($data['file']);
            unset($data['file']);
        }

        $material->update($data);

        return $material->fresh();
    }

    /**
     * Delete a material.
     */
    public function deleteMaterial(Material $material): bool
    {
        // Delete file if it's a PDF
        if ($material->type === 'pdf' && $material->content) {
            Storage::delete($material->content);
        }

        return $material->delete();
    }

    /**
     * Reorder materials in a program.
     */
    public function reorderMaterials(Program $program, array $materialIds): void
    {
        foreach ($materialIds as $index => $materialId) {
            $program->materials()
                ->where('id', $materialId)
                ->update(['order' => $index + 1]);
        }
    }

    /**
     * Add a comment to a material.
     */
    public function addComment(Material $material, User $user, string $content): Comment
    {
        return Comment::create([
            'material_id' => $material->id,
            'user_id' => $user->id,
            'content' => $content,
        ]);
    }

    /**
     * Download material file.
     */
    public function downloadMaterial(Material $material): Response
    {
        if ($material->type !== 'pdf' || !$material->content) {
            abort(404, 'File tidak ditemukan.');
        }

        if (!Storage::exists($material->content)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::download($material->content, $material->title . '.pdf');
    }

    /**
     * Store uploaded file.
     */
    private function storeFile($file): string
    {
        return $file->store('materials/files', 'public');
    }

    /**
     * Get next material in sequence.
     */
    public function getNextMaterial(Material $material): ?Material
    {
        return $material->program->materials()
            ->where('order', '>', $material->order)
            ->orderBy('order')
            ->first();
    }

    /**
     * Get previous material in sequence.
     */
    public function getPreviousMaterial(Material $material): ?Material
    {
        return $material->program->materials()
            ->where('order', '<', $material->order)
            ->orderBy('order', 'desc')
            ->first();
    }

    /**
     * Mark material as viewed by student.
     */
    public function markAsViewed(Material $material, User $student): void
    {
        // This could be implemented with a pivot table or activity log
        // For now, we'll use the activity log
        \App\Models\ActivityLog::logActivity(
            'material_viewed',
            $student,
            $student->tenant,
            [
                'material_id' => $material->id,
                'material_title' => $material->title,
                'program_id' => $material->program_id,
                'program_title' => $material->program->title,
            ]
        );
    }

    /**
     * Get material statistics.
     */
    public function getMaterialStatistics(Material $material): array
    {
        $totalComments = $material->comments()->count();
        $totalAssignments = $material->assignments()->count();

        // Get view count from activity logs
        $viewCount = \App\Models\ActivityLog::where('action', 'material_viewed')
            ->where('details->material_id', $material->id)
            ->count();

        return [
            'total_comments' => $totalComments,
            'total_assignments' => $totalAssignments,
            'view_count' => $viewCount,
        ];
    }

    /**
     * Duplicate material to another program.
     */
    public function duplicateMaterial(Material $material, Program $targetProgram): Material
    {
        $data = $material->toArray();
        unset($data['id'], $data['created_at'], $data['updated_at']);

        $data['program_id'] = $targetProgram->id;
        $data['order'] = $targetProgram->materials()->max('order') + 1;

        // Copy file if it's a PDF
        if ($material->type === 'pdf' && $material->content) {
            $originalPath = $material->content;
            $newPath = 'materials/files/' . uniqid() . '_' . basename($originalPath);
            Storage::copy($originalPath, $newPath);
            $data['content'] = $newPath;
        }

        return Material::create($data);
    }

    /**
     * Get materials by type.
     */
    public function getMaterialsByType(Program $program, string $type): Collection
    {
        return $program->materials()
            ->where('type', $type)
            ->orderBy('order')
            ->get();
    }

    /**
     * Search materials within a program.
     */
    public function searchMaterials(Program $program, string $query): Collection
    {
        return $program->materials()
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('content', 'like', "%{$query}%");
            })
            ->orderBy('order')
            ->get();
    }
}

