<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * ERD entity: USER_ACCOUNT  (table: user_account)
 *
 * Laravel's login system always looks for a model called "User",
 * so this class keeps that name but points to our user_account table.
 * One account can be a PARENT, a STAFF member, or both ({Mandatory, And} in the ERD).
 */
class User extends Authenticatable
{
    protected $table = 'user_account';
    protected $primaryKey = 'uacID';
    public $timestamps = false;

    protected $fillable = [
        'ucaUsername', 'ucaEmail', 'ucaPassword', 'ucaStatus', 'ucaCreatedAt',
    ];

    protected $hidden = ['ucaPassword', 'remember_token'];

    protected $casts = [
        'ucaCreatedAt' => 'datetime',
    ];

    /* Tell Laravel that our password column is called ucaPassword. */
    public function getAuthPassword()
    {
        return $this->ucaPassword;
    }

    public function getAuthPasswordName()
    {
        return 'ucaPassword';
    }

    /* ---------- Relationships ---------- */

    public function parentProfile()
    {
        return $this->hasOne(ParentProfile::class, 'uacID', 'uacID');
    }

    public function staffProfile()
    {
        return $this->hasOne(StaffProfile::class, 'uacID', 'uacID');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'uacID', 'uacID');
    }

    /* ---------- Helpers ---------- */

    public function isActive(): bool
    {
        return $this->ucaStatus === 'Active';
    }

    /** validateSelectedRole() from the SDD: does this account have the profile for that role? */
    public function validateSelectedRole(string $selectedRole): bool
    {
        if ($selectedRole === 'parent') {
            return $this->parentProfile()->exists();
        }
        if ($selectedRole === 'staff') {
            return $this->staffProfile()->exists();
        }
        return false;
    }

    /** Name to show in the top bar for the role the user logged in with. */
    public function displayName(?string $role = null): string
    {
        $role = $role ?? session('role');
        if ($role === 'staff' && $this->staffProfile) {
            return $this->staffProfile->sName;
        }
        if ($this->parentProfile) {
            return $this->parentProfile->pName;
        }
        return $this->ucaEmail;
    }
}
