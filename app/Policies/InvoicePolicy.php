<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    private function recipientId(Invoice $invoice): ?int
    {
        if (\App\Support\SchemaCache::hasColumn('invoices', 'student_id')) {
            return $invoice->student_id ? (int) $invoice->student_id : null;
        }
        if (\App\Support\SchemaCache::hasColumn('invoices', 'user_id')) {
            return $invoice->user_id ? (int) $invoice->user_id : null;
        }
        return null;
    }

    private function parentId(Invoice $invoice): ?int
    {
        if (\App\Support\SchemaCache::hasColumn('invoices', 'parent_id')) {
            return $invoice->parent_id ? (int) $invoice->parent_id : null;
        }
        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user !== null;
    }

    public function view(User $user, Invoice $invoice): bool
    {
        if ($user->isSystemAdmin()) return true;
        if ($user->isOwner() && $user->tenant_id === (int)$invoice->tenant_id) return true;
        if ($user->id === (int) $this->recipientId($invoice)) return true;
        if ($user->id === (int) $this->parentId($invoice)) return true;

        // TODO: parent-child check jika diperlukan
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isOwner() || $user->isSystemAdmin();
    }

    public function update(User $user, Invoice $invoice): bool
    {
        if ($user->isSystemAdmin()) return true;
        if ($user->isOwner() && $user->tenant_id === (int)$invoice->tenant_id) return true;
        return false;
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        if ($user->isSystemAdmin()) return true;
        if ($user->isOwner() && $user->tenant_id === (int)$invoice->tenant_id && !$invoice->isPaid()) return true;
        return false;
    }

    public function restore(User $user, Invoice $invoice): bool
    {
        return $this->delete($user, $invoice);
    }

    public function forceDelete(User $user, Invoice $invoice): bool
    {
        return $user->isSystemAdmin();
    }

    public function pay(User $user, Invoice $invoice): bool
    {
        // penerima invoice boleh membayar jika pending
        return $user->id === (int) $this->recipientId($invoice) && $invoice->isPending();
    }

    public function markAsPaid(User $user, Invoice $invoice): bool
    {
        if ($user->isSystemAdmin()) return true;
        if ($user->isOwner() && $user->tenant_id === (int)$invoice->tenant_id) return true;
        return false;
    }

    public function sendReminder(User $user, Invoice $invoice): bool
    {
        if ($user->isSystemAdmin()) return true;
        if ($user->isOwner() && $user->tenant_id === (int)$invoice->tenant_id) return true;
        return false;
    }

    public function download(User $user, Invoice $invoice): bool
    {
        if ($user->isSystemAdmin()) return true;
        if ($user->isOwner() && $user->tenant_id === (int)$invoice->tenant_id) return true;
        if ($user->id === (int) $this->recipientId($invoice)) return true;
        if ($user->id === (int) $this->parentId($invoice)) return true;
        return false;
    }

    public function viewStatistics(User $user): bool
    {
        return $user->isSystemAdmin() || $user->isOwner();
    }

    public function export(User $user): bool
    {
        return $user->isSystemAdmin() || $user->isOwner();
    }

    public function void(User $user, Invoice $invoice): bool
    {
        if ($user->isSystemAdmin()) return true;
        if ($user->isOwner() && $user->tenant_id === (int)$invoice->tenant_id && !$invoice->isPaid()) return true;
        return false;
    }

    public function createBulk(User $user): bool
    {
        return $user->isOwner() || $user->isSystemAdmin();
    }
}
