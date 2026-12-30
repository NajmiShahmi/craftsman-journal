<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** Data Dictionary entity: PasswordResetToken (table: password_reset_token) */
class PasswordResetToken extends Model
{
    protected $table = 'password_reset_token';
    protected $primaryKey = 'tokenID';
    public $timestamps = false;

    protected $fillable = ['uacID', 'token', 'expiryDate', 'isUsed', 'createdAt'];

    protected $casts = [
        'expiryDate' => 'datetime',
        'createdAt' => 'datetime',
        'isUsed' => 'boolean',
    ];

    public function account()
    {
        return $this->belongsTo(User::class, 'uacID', 'uacID');
    }

    /** generateToken() – make a new token that works for 60 minutes. */
    public static function generateToken(User $user): string
    {
        $token = Str::random(64);
        self::where('uacID', $user->uacID)->where('isUsed', false)->update(['isUsed' => true]);
        self::create([
            'uacID' => $user->uacID,
            'token' => hash('sha256', $token),
            'createdAt' => Carbon::now(),
            'expiryDate' => Carbon::now()->addMinutes(60),
            'isUsed' => false,
        ]);
        return $token;
    }

    /** isExpired() */
    public function isExpired(): bool
    {
        return Carbon::now()->greaterThanOrEqualTo($this->expiryDate);
    }

    /** validateToken() – token must exist, not be expired and not be used. */
    public static function validateToken(string $token): ?self
    {
        $record = self::where('token', hash('sha256', $token))->first();
        if (! $record || $record->isExpired() || $record->isUsed) {
            return null;
        }
        return $record;
    }

    /** markAsUsed() */
    public function markAsUsed(): bool
    {
        $this->isUsed = true;
        return $this->save();
    }
}
