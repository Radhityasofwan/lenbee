<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CommentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view comments
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Comment $comment): bool
    {
        // System admin can view all comments
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Users can view comments on materials from their tenant
        return $user->tenant_id === $comment->material->program->tenant_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // All authenticated users can create comments
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Comment $comment): bool
    {
        // System admin can update all comments
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Comment author can update their comment
        if ($user->id === $comment->user_id) {
            return true;
        }

        // Owners can update comments in their tenant
        if ($user->isOwner() && $user->tenant_id === $comment->material->program->tenant_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Comment $comment): bool
    {
        // System admin can delete all comments
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Comment author can delete their comment
        if ($user->id === $comment->user_id) {
            return true;
        }

        // Owners can delete comments in their tenant
        if ($user->isOwner() && $user->tenant_id === $comment->material->program->tenant_id) {
            return true;
        }

        // Teachers can delete comments on materials in their programs
        if ($user->isTeacher() && 
            $user->id === $comment->material->program->user_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Comment $comment): bool
    {
        return $this->delete($user, $comment);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Comment $comment): bool
    {
        return $user->isSystemAdmin() || 
               ($user->isOwner() && $user->tenant_id === $comment->material->program->tenant_id);
    }

    /**
     * Determine whether the user can moderate comments.
     */
    public function moderate(User $user, Comment $comment): bool
    {
        // System admin can moderate all comments
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Owners can moderate comments in their tenant
        if ($user->isOwner() && $user->tenant_id === $comment->material->program->tenant_id) {
            return true;
        }

        // Teachers can moderate comments on materials in their programs
        if ($user->isTeacher() && 
            $user->id === $comment->material->program->user_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can reply to the comment.
     */
    public function reply(User $user, Comment $comment): bool
    {
        // System admin can reply to all comments
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Users can reply to comments on materials from their tenant
        return $user->tenant_id === $comment->material->program->tenant_id;
    }

    /**
     * Determine whether the user can report the comment.
     */
    public function report(User $user, Comment $comment): bool
    {
        // Users can report comments (except their own)
        if ($user->id === $comment->user_id) {
            return false;
        }

        // Users can report comments on materials from their tenant
        return $user->tenant_id === $comment->material->program->tenant_id;
    }

    /**
     * Determine whether the user can pin the comment.
     */
    public function pin(User $user, Comment $comment): bool
    {
        // System admin can pin all comments
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Owners can pin comments in their tenant
        if ($user->isOwner() && $user->tenant_id === $comment->material->program->tenant_id) {
            return true;
        }

        // Teachers can pin comments on materials in their programs
        if ($user->isTeacher() && 
            $user->id === $comment->material->program->user_id) {
            return true;
        }

        return false;
    }
}

