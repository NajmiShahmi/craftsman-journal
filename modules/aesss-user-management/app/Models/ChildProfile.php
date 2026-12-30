<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/** ERD entity: CHILD (table: child) */
class ChildProfile extends Model
{
    protected $table = 'child';
    protected $primaryKey = 'cID';
    public $timestamps = false;

    protected $fillable = ['pID', 'cName', 'cDateOfBirth', 'cGender', 'cProfilePicture'];

    protected $casts = [
        'cDateOfBirth' => 'date',
    ];

    public function parentProfile()
    {
        return $this->belongsTo(ParentProfile::class, 'pID', 'pID');
    }

    /** Age in months – M-CHAT-R is meant for 16 to 30 months. */
    public function ageInMonths(): int
    {
        return (int) Carbon::parse($this->cDateOfBirth)->diffInMonths(Carbon::now());
    }

    public function ageText(): string
    {
        $m = $this->ageInMonths();
        if ($m < 24) {
            return $m . ' months';
        }
        $years = intdiv($m, 12);
        $rest = $m % 12;
        return $years . ' yr' . ($rest ? ' ' . $rest . ' mo' : '');
    }

    public function initials(): string
    {
        return self::makeInitials($this->cName);
    }

    public function photoUrl(): ?string
    {
        return $this->cProfilePicture ? asset($this->cProfilePicture) : null;
    }

    public static function makeInitials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name));
        $first = strtoupper(substr($parts[0] ?? '', 0, 1));
        $last = count($parts) > 1 ? strtoupper(substr(end($parts), 0, 1)) : '';
        return $first . $last;
    }
}
