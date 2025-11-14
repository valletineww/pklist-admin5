<?php

namespace App\Services;

use App\Models\Logbook;
use App\Models\Approval;
use App\Models\User;

class ApprovalService
{
    public function createApprovalWorkflow(Logbook $logbook): void
    {
        // Cari PL dan Dosen yang terkait dengan internship ini
        $internship = $logbook->internship;
        
        // Untuk demo, kita ambil PL dan Dosen pertama yang ada
        $pl = User::role('pl')->first();
        $dosen = User::role('dosen')->first();
        
        if ($pl) {
            Approval::create([
                'entity_type' => 'logbook',
                'entity_id' => $logbook->id,
                'approver_user_id' => $pl->id,
                'role' => 'PL',
                'status' => 'pending',
                'note' => null,
            ]);
        }
        
        if ($dosen) {
            Approval::create([
                'entity_type' => 'logbook',
                'entity_id' => $logbook->id,
                'approver_user_id' => $dosen->id,
                'role' => 'DOSEN', 
                'status' => 'pending',
                'note' => null,
            ]);
        }
    }
    
    public function getApprovalStatus(Logbook $logbook): string
    {
        $approvals = $logbook->approvals;
        
        if ($approvals->isEmpty()) {
            return 'not_submitted';
        }
        
        $hasRejected = $approvals->where('status', 'rejected')->isNotEmpty();
        $allApproved = $approvals->where('status', 'approved')->count() === $approvals->count();
        $hasPending = $approvals->where('status', 'pending')->isNotEmpty();
        
        if ($hasRejected) {
            return 'rejected';
        }
        
        if ($allApproved) {
            return 'approved';
        }
        
        if ($hasPending) {
            return 'pending';
        }
        
        return 'in_review';
    }
}