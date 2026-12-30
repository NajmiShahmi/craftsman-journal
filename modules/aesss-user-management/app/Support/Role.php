<?php

namespace App\Support;

use Illuminate\Support\Facades\Auth;

/**
 * Remembers which role the user picked on the login page ("parent" or "staff").
 * One account can have both profiles, so we keep the chosen role in the session.
 */
class Role
{
    public static function current(): ?string
    {
        if (! Auth::check()) {
            return null;
        }

        $role = session('role');
        if ($role && Auth::user()->validateSelectedRole($role)) {
            return $role;
        }

        // Logged in again through "Remember me": pick the role the account has.
        $user = Auth::user();
        $role = $user->parentProfile ? 'parent' : ($user->staffProfile ? 'staff' : null);
        session(['role' => $role]);

        return $role;
    }

    public static function isStaff(): bool
    {
        return self::current() === 'staff';
    }

    public static function isParent(): bool
    {
        return self::current() === 'parent';
    }
}
