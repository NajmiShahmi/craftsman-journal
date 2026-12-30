<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/** ERD entity: NOTIFICATION (table: notification) */
class Notification extends Model
{
    protected $table = 'notification';
    protected $primaryKey = 'nID';
    public $timestamps = false;

    protected $fillable = [
        'uacID', 'nType', 'nChannel', 'nMessage', 'nActionLink', 'nCreatedDateTime', 'nStatus',
    ];

    protected $casts = [
        'nCreatedDateTime' => 'datetime',
    ];

    /** The 4 notification types from US008. */
    public const TYPES = [
        'screening_reminder' => 'Screening reminders',
        'report_ready' => 'Report ready alerts',
        'game_activity' => 'Game activity updates',
        'system' => 'System announcements',
    ];

    public function account()
    {
        return $this->belongsTo(User::class, 'uacID', 'uacID');
    }

    public function isUnread(): bool
    {
        return $this->nStatus === 'Unread';
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->nType] ?? ucfirst($this->nType);
    }

    /**
     * createNotification() from the SDD.
     * Creates a notification only if the user has that type switched ON in Notification Settings.
     * Returns the new notification, or null when the type is turned off.
     */
    public static function createNotification(int $uacID, string $type, string $message, ?string $link = null): ?self
    {
        $pref = NotificationPreference::where('uacID', $uacID)->where('npType', $type)->first();
        if ($pref && ! $pref->npIsEnabled) {
            return null;   // the user turned this type off
        }

        return self::create([
            'uacID' => $uacID,
            'nType' => $type,
            'nChannel' => 'In-app',
            'nMessage' => $message,
            'nActionLink' => $link,
            'nCreatedDateTime' => Carbon::now(),
            'nStatus' => 'Unread',
        ]);
    }
}
