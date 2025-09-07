<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Jogo;
use Illuminate\Auth\Access\HandlesAuthorization;

class JogoPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_jogo');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Jogo $jogo): bool
    {
        return $user->can('view_jogo');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_jogo');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Jogo $jogo): bool
    {
        return $user->can('update_jogo');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Jogo $jogo): bool
    {
        return $user->can('delete_jogo');
    }

    /**
     * Determine whether the user can bulk delete.
     */
    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_jogo');
    }

    /**
     * Determine whether the user can permanently delete.
     */
    public function forceDelete(User $user, Jogo $jogo): bool
    {
        return $user->can('force_delete_jogo');
    }

    /**
     * Determine whether the user can permanently bulk delete.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_jogo');
    }

    /**
     * Determine whether the user can restore.
     */
    public function restore(User $user, Jogo $jogo): bool
    {
        return $user->can('restore_jogo');
    }

    /**
     * Determine whether the user can bulk restore.
     */
    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_jogo');
    }

    /**
     * Determine whether the user can replicate.
     */
    public function replicate(User $user, Jogo $jogo): bool
    {
        return $user->can('replicate_jogo');
    }

    /**
     * Determine whether the user can reorder.
     */
    public function reorder(User $user): bool
    {
        return $user->can('reorder_jogo');
    }
}
