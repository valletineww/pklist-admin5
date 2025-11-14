<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Logbook;
use App\Models\Approval;
use App\Models\User;

class ApprovalTestSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil logbook pertama
        $logbook = Logbook::first();
        
        if (!$logbook) {
            $this->command->error('Tidak ada logbook! Jalankan AttendanceLogbookTestSeeder dulu.');
            return;
        }
        
        // Ambil user PL dan Dosen
        $pl = User::role('pl')->first();
        $dosen = User::role('dosen')->first();
        
        if (!$pl || !$dosen) {
            $this->command->error('User PL atau Dosen tidak ditemukan!');
            return;
        }
        
        // Buat approval untuk PL
        Approval::create([
            'entity_type' => 'logbook',
            'entity_id' => $logbook->id,
            'approver_user_id' => $pl->id,
            'role' => 'PL',
            'status' => 'approved',
            'note' => 'Logbook sudah baik, teruskan ke dosen pembimbing.',
        ]);
        
        // Buat approval untuk Dosen
        Approval::create([
            'entity_type' => 'logbook',
            'entity_id' => $logbook->id,
            'approver_user_id' => $dosen->id,
            'role' => 'DOSEN',
            'status' => 'pending',
            'note' => null,
        ]);
        
        $this->command->info('Sample approval data created successfully!');
        $this->command->info('PL: ' . $pl->name . ' - Approved');
        $this->command->info('Dosen: ' . $dosen->name . ' - Pending');
    }
}