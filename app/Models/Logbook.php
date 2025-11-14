<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Logbook extends Model
{
    use HasFactory;

    protected $fillable = [
        'internship_id',
        'date',
        'summary',
        'attachment_url',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // Tambah appends untuk serialization
    protected $appends = ['approval_status'];

    public function internship(): BelongsTo
    {
        return $this->belongsTo(Internship::class);
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(Approval::class, 'entity_id')
                    ->where('entity_type', 'logbook');
    }
    
    // FIX: Method yang lebih sederhana
    public function getApprovalStatusAttribute(): string
    {
        $approvals = $this->approvals;
        
        if ($approvals->isEmpty()) {
            return 'not_submitted';
        }
        
        // Check for rejected first
        if ($approvals->where('status', 'rejected')->isNotEmpty()) {
            return 'rejected';
        }
        
        // Check if all approved
        if ($approvals->where('status', 'approved')->count() === $approvals->count()) {
            return 'approved';
        }
        
        // Check if any pending
        if ($approvals->where('status', 'pending')->isNotEmpty()) {
            return 'pending';
        }
        
        return 'in_review';
    }
}