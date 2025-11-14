<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Internship extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_user_id',
        'company_name',
        'address',
        'lat',
        'lng',
        'radius_m',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'lat' => 'decimal:7',
        'lng' => 'decimal:7',
    ];

    // Relationship dengan mahasiswa
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_user_id');
    }

    // Relationship dengan jadwal
    public function schedules(): HasMany
    {
        return $this->hasMany(InternshipSchedule::class);
    }

    // Relationship dengan attendance logs
    public function attendanceLogs(): HasMany
    {
        return $this->hasMany(AttendanceLog::class);
    }

    // Relationship dengan logbooks
    public function logbooks(): HasMany
    {
        return $this->hasMany(Logbook::class);
    }

    // Relationship dengan supervisors (pembimbing)
    public function supervisors(): HasMany
    {
        return $this->hasMany(InternshipSupervisor::class);
    }
}