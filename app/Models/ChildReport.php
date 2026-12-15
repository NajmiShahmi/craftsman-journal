<?php

namespace App\Models;

use App\Services\ReportBuilder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChildReport extends Model
{
    protected $table = 'child_report';

    protected $primaryKey = 'rpID';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'rpID', 'cID', 'crTotalScreenings', 'crLatestScore', 'crLatestRiskLevel',
        'crTotalGameSessions', 'crTotalStars',
    ];

    protected $casts = [
        'cID' => 'integer',
        'crTotalScreenings' => 'integer',
        'crLatestScore' => 'float',
        'crTotalGameSessions' => 'integer',
        'crTotalStars' => 'integer',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'rpID', 'rpID');
    }

    /** The child's name from Module 1's CHILD table, if it exists yet. */
    public function childName(): string
    {
        return app(ReportBuilder::class)->childName($this->cID) ?? 'Child #'.$this->cID;
    }
}
