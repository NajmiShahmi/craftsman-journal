<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Data Dictionary entity: NotificationPreference (table: notification_preference) */
class NotificationPreference extends Model
{
    protected $table = 'notification_preference';
    protected $primaryKey = 'npID';
    public $timestamps = false;

    protected $fillable = ['uacID', 'npType', 'npIsEnabled', 'npReminderFrequency'];

    protected $casts = [
        'npIsEnabled' => 'boolean',
    ];

    public const FREQUENCIES = ['Immediately', 'Daily', 'Weekly'];

    /** Make sure the user has one row for every notification type (all ON by default). */
    public static function ensureDefaults(int $uacID): void
    {
        foreach (array_keys(Notification::TYPES) as $type) {
            self::firstOrCreate(
                ['uacID' => $uacID, 'npType' => $type],
                ['npIsEnabled' => true, 'npReminderFrequency' => 'Immediately']
            );
        }
    }
}
