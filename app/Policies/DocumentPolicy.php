<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    /**
     * Resolve normalized role name for a user.
     */
    private function role(User $user): string
    {
        return $user->role?->role_name ?? '';
    }

    /**
     * Any authenticated user may view the document listing (scoped by accessibleBy).
     */
    public function viewAny(User $user): bool
    {
        return $user->isActive();
    }

    /**
     * Determine whether the user can view a specific document and its attachments.
     */
    public function view(User $user, Document $document): bool
    {
        $role = $this->role($user);

        if (in_array($role, ['admin', 'director', 'deputy_director'], true)) {
            return true;
        }

        if (in_array($role, ['head_dept', 'admin_staff'], true)) {
            if ($document->security_level !== 'secret') {
                return true;
            }

            return (int) $document->created_by === (int) $user->user_id
                || ($user->department_id && (int) $document->department_id === (int) $user->department_id);
        }

        if ($role === 'staff') {
            if ((int) $document->created_by === (int) $user->user_id) {
                return true;
            }

            return $user->department_id
                && (int) $document->department_id === (int) $user->department_id
                && in_array($document->security_level, ['public', 'normal'], true);
        }

        return false;
    }

    /**
     * Determine whether the user can create/register documents.
     */
    public function create(User $user): bool
    {
        return in_array($this->role($user), ['admin', 'head_dept', 'admin_staff', 'staff'], true);
    }

    /**
     * Determine whether the user can update document metadata/files.
     * Already-approved and archived documents are locked for non-admins.
     */
    public function update(User $user, Document $document): bool
    {
        $role = $this->role($user);

        if ($role === 'admin') {
            return true;
        }

        if (in_array($document->status, ['approved', 'archived'], true)) {
            return false;
        }

        if ($role === 'head_dept') {
            return $user->department_id && (int) $document->department_id === (int) $user->department_id;
        }

        if ($role === 'admin_staff') {
            return $this->view($user, $document);
        }

        if ($role === 'staff') {
            return (int) $document->created_by === (int) $user->user_id
                && $document->status === 'draft';
        }

        return false;
    }

    /**
     * Determine whether the user can soft-delete a document.
     */
    public function delete(User $user, Document $document): bool
    {
        $role = $this->role($user);

        if ($role === 'admin') {
            return true;
        }

        if ($role === 'head_dept') {
            return $user->department_id
                && (int) $document->department_id === (int) $user->department_id
                && !in_array($document->status, ['approved', 'archived'], true);
        }

        return false;
    }

    /**
     * Determine whether the user can approve a document.
     */
    public function approve(User $user, Document $document): bool
    {
        return in_array($this->role($user), ['admin', 'director', 'deputy_director'], true)
            && !in_array($document->status, ['approved', 'archived'], true);
    }

    /**
     * Determine whether the user can reject or return a document.
     */
    public function reject(User $user, Document $document): bool
    {
        $role = $this->role($user);

        if (in_array($document->status, ['approved', 'archived', 'rejected'], true)) {
            return false;
        }

        if (in_array($role, ['admin', 'director', 'deputy_director'], true)) {
            return true;
        }

        if ($role === 'head_dept') {
            return $user->department_id && (int) $document->department_id === (int) $user->department_id;
        }

        return false;
    }

    /**
     * Determine whether the user can return a document for revision.
     */
    public function returnForRevision(User $user, Document $document): bool
    {
        $role = $this->role($user);

        if (!in_array($document->status, ['pending_review', 'rejected'], true)) {
            return false;
        }

        if (in_array($role, ['admin', 'director', 'deputy_director'], true)) {
            return true;
        }

        if ($role === 'head_dept') {
            return $user->department_id && (int) $document->department_id === (int) $user->department_id;
        }

        return false;
    }

    /**
     * Determine whether the user can archive an approved document.
     */
    public function archive(User $user, Document $document): bool
    {
        return in_array($this->role($user), ['admin', 'admin_staff'], true)
            && $document->status === 'approved';
    }
}

