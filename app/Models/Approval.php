<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Approval extends Model
{
    use HasFactory;

    protected $fillable = [
        'entity_type',
        'entity_id',
        'approver_user_id',
        'role',
        'status',
        'note',
    ];

    protected $casts = [
        // 
    ];

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_user_id');
    }

    // Relationship ke logbook (jika entity_type = 'logbook')
    public function logbook()
    {
        return $this->belongsTo(Logbook::class, 'entity_id')
                    ->where('entity_type', 'logbook');
    }
}