<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Report extends Model
{
    public const TYPE_PROGRESS = 'Progress Report';

    public const TYPE_HISTORY = 'Child Screening History';

    public const TYPE_USAGE = 'System Usage Report';

    public const TYPES = [self::TYPE_PROGRESS, self::TYPE_HISTORY, self::TYPE_USAGE];

    public const STATUSES = ['Active', 'Archived'];

    // User roles. Administrators are users with is_admin = true.
    // Other users use users.role ('parent' or 'healthcare') once User Management adds it.
    public const ROLE_PARENT = 'parent';

    public const ROLE_HEALTHCARE = 'healthcare';

    public const ROLE_ADMIN = 'admin';

    protected $table = 'report';

    protected $primaryKey = 'rpID';

    public $timestamps = false;

    protected $fillable = [
        'uID', 'rpType', 'rpPeriodStart', 'rpPeriodEnd', 'rpGeneratedDateTime', 'rpStatus',
    ];

    protected $casts = [
        'uID' => 'integer',
        'rpPeriodStart' => 'date',
        'rpPeriodEnd' => 'date',
        'rpGeneratedDateTime' => 'datetime',
    ];

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uID');
    }

    public function childReport(): HasOne
    {
        return $this->hasOne(ChildReport::class, 'rpID', 'rpID');
    }

    public function usageReport(): HasOne
    {
        return $this->hasOne(UsageReport::class, 'rpID', 'rpID');
    }

    public function isUsage(): bool
    {
        return $this->rpType === self::TYPE_USAGE;
    }

    public static function roleOf(User $user): string
    {
        if ($user->is_admin) {
            return self::ROLE_ADMIN;
        }

        return in_array($user->role ?? null, [self::ROLE_PARENT, self::ROLE_HEALTHCARE], true)
            ? $user->role
            : self::ROLE_PARENT;
    }

    public static function isAdmin(User $user): bool
    {
        return self::roleOf($user) === self::ROLE_ADMIN;
    }

    /** BR-R13: users see their own reports, the Administrator sees all. */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return self::isAdmin($user) ? $query : $query->where('uID', $user->id);
    }

    /** BR-R02, BR-R03, BR-R05: which report types each role may request. */
    public static function typesFor(User $user): array
    {
        return match (self::roleOf($user)) {
            self::ROLE_PARENT => [self::TYPE_PROGRESS],
            self::ROLE_HEALTHCARE => [self::TYPE_HISTORY],
            self::ROLE_ADMIN => self::TYPES,
            default => [],
        };
    }
}
