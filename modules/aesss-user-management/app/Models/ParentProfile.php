<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** ERD entity: PARENT (table: parent) */
class ParentProfile extends Model
{
    protected $table = 'parent';
    protected $primaryKey = 'pID';
    public $timestamps = false;

    protected $fillable = ['uacID', 'pName', 'pPhoneNumber', 'pAddress'];

    public function account()
    {
        return $this->belongsTo(User::class, 'uacID', 'uacID');
    }

    /** PARENT "Manage" CHILD (1..1 to 0..*) */
    public function children()
    {
        return $this->hasMany(ChildProfile::class, 'pID', 'pID');
    }

    public function initials(): string
    {
        return ChildProfile::makeInitials($this->pName);
    }
}
