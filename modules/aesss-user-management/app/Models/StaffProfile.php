<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** ERD entity: STAFF (table: staff) */
class StaffProfile extends Model
{
    protected $table = 'staff';
    protected $primaryKey = 'sID';
    public $timestamps = false;

    protected $fillable = ['uacID', 'sName', 'sPhoneNumber', 'sOrganization'];

    public function account()
    {
        return $this->belongsTo(User::class, 'uacID', 'uacID');
    }
}
