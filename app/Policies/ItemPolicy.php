<?php

namespace App\Policies;

use App\Models\Item;
use App\Models\User;

class ItemPolicy
{
    /**
     * Determine whether the user can update the item.
     * Hanya pemilik item atau admin yang bisa mengedit.
     */
    public function update(User $user, Item $item): bool
    {
        return $user->id === $item->user_id || $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the item.
     * Hanya pemilik item atau admin yang bisa menghapus.
     */
    public function delete(User $user, Item $item): bool
    {
        return $user->id === $item->user_id || $user->isAdmin();
    }
}
