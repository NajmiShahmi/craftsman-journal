<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UsageReport extends Model
{
    protected $table = 'usage_report';

    protected $primaryKey = 'rpID';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'rpID', 'urTotalChildren', 'urTotalScreenings', 'urLowRiskCount',
        'urMediumRiskCount', 'urHighRiskCount', 'urTotalGameSessions',
    ];

    protected $casts = [
        'urTotalChildren' => 'integer',
        'urTotalScreenings' => 'integer',
        'urLowRiskCount' => 'integer',
        'urMediumRiskCount' => 'integer',
        'urHighRiskCount' => 'integer',
        'urTotalGameSessions' => 'integer',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'rpID', 'rpID');
    }
}
