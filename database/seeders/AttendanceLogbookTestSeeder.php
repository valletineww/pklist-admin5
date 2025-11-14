<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Internship;
use App\Models\AttendanceLog;
use App\Models\Logbook;
use Carbon\Carbon;

class AttendanceLogbookTestSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil internship pertama
        $internship = Internship::first();
        
        if (!$internship) {
            $this->command->error('Tidak ada internship! Jalankan InternshipTestSeeder dulu.');
            return;
        }
        
        $this->command->info('Membuat sample data untuk: ' . $internship->company_name);
        
        // Buat sample attendance logs (5 hari terakhir)
        for ($i = 1; $i <= 5; $i++) {
            $date = Carbon::now()->subDays($i);
            
            // Attendance Log
            AttendanceLog::create([
                'internship_id' => $internship->id,
                'date' => $date,
                'check_in_at' => $date->copy()->setTime(8, 15 + $i), // Sedikit variasi jam
                'check_in_lat' => -6.208763 + (rand(-100, 100) / 10000),
                'check_in_lng' => 106.845599 + (rand(-100, 100) / 10000),
                'check_out_at' => $date->copy()->setTime(17, 30 + $i),
                'status' => $i == 1 ? 'late' : 'valid', // Hari pertama terlambat
                'work_minutes' => 540, // 9 jam
            ]);
            
            // Logbook
            Logbook::create([
                'internship_id' => $internship->id,
                'date' => $date,
                'summary' => 'Hari ke-' . $i . ' PKL: ' . $this->generateSummary($i),
            ]);
            
            $this->command->info('Created data for: ' . $date->format('Y-m-d'));
        }
        
        $this->command->info('Sample data created successfully!');
    }
    
    private function generateSummary($day): string
    {
        $activities = [
            'Mempelajari sistem database perusahaan',
            'Mengikuti meeting tim development',
            'Membuat dokumentasi API',
            'Testing aplikasi internal',
            'Belajar framework Laravel',
            'Membuat laporan progress',
            'Review code dengan senior developer',
            'Setup environment development',
            'Mengikuti training internal',
            'Mengerjakan tugas project kecil',
        ];
        
        return $activities[array_rand($activities)] . '. ' .
               'Mengerjakan modul ' . ['A', 'B', 'C', 'D'][array_rand(['A', 'B', 'C', 'D'])] . '. ' .
               'Progress hari ini sangat memuaskan.';
    }
}