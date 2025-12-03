<?php
namespace App\Policies;

use App\Models\User;
use App\Models\ShortUrl;

class ShortUrlPolicy
{
    /**
     * Determine whether the user can create short urls.
     * According to requirements:
     * - Admin and Member CAN create short URLs
     * - SuperAdmin CANNOT create short URLs
     */
    public function create(User $user)
    {
        if ($user->isSuperAdmin()) {
            return false;
        }

        $role = strtolower($user->role->name ?? '');
        if (in_array($role, ['admin', 'member'])) {
            return true;
        }
        // sales and manager may be allowed depending on your business rule; adjust here.
        return in_array($role, ['sales', 'manager']);
    }

    public function view(User $user, ShortUrl $shortUrl)
    {
        if ($user->isSuperAdmin()) {
            return false; // per requirement: SuperAdmin cannot see global list
        }

        $role = strtolower($user->role->name ?? '');

        if ($role === 'admin') {
            // admin can only view short urls NOT created in their company
            return $shortUrl->company_id != $user->company_id;
        }

        if ($role === 'member') {
            // member can only view short urls NOT created by themselves
            return $shortUrl->user_id != $user->id;
        }

        // Sales / Manager default rules: can view company URLs
        return $shortUrl->company_id == $user->company_id;
    }
}
