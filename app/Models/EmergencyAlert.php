<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmergencyAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'status',
        'type',
        'severity',
        'title',
        'message',
        'duration_seconds',
        'triggered_by',
        'triggered_at',
        'resolved_at',
        'assembly_point_id',
    ];

    protected $casts = [
        'duration_seconds' => 'integer',
        'triggered_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    /**
     * Signed remaining seconds until target evacuation deadline (negative if overtime).
     */
    public function remainingSeconds(): ?int
    {
        if (!$this->duration_seconds || !$this->triggered_at) {
            return null;
        }

        return ($this->triggered_at->timestamp + $this->duration_seconds) - now()->timestamp;
    }

    public function assemblyPoint()
    {
        return $this->belongsTo(AssemblyPoint::class);
    }

    public function checkIns()
    {
        return $this->hasMany(EvacueeCheckIn::class);
    }

    public static function getActiveAlert()
    {
        return self::with('assemblyPoint')
            ->where('status', 'ACTIVE')
            ->latest('triggered_at')
            ->first();
    }
}
