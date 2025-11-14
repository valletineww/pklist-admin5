<?php

namespace App\Filament\Widgets;

use App\Models\Approval;
use App\Models\Logbook;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ApprovalStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        try {
            $totalLogbooks = Logbook::count();
            $pendingApprovals = Approval::where('status', 'pending')->count();
            $approvedApprovals = Approval::where('status', 'approved')->count();
            $rejectedApprovals = Approval::where('status', 'rejected')->count();
            
            return [
                Stat::make('Total Logbooks', $totalLogbooks)
                    ->description('Jumlah logbook keseluruhan')
                    ->icon('heroicon-o-document-text')
                    ->color('primary'),
                    
                Stat::make('Pending Approvals', $pendingApprovals)
                    ->description('Menunggu persetujuan')
                    ->icon('heroicon-o-clock')
                    ->color('warning'),
                    
                Stat::make('Approved', $approvedApprovals)
                    ->description('Telah disetujui')
                    ->icon('heroicon-o-check-badge')
                    ->color('success'),
                    
                Stat::make('Rejected', $rejectedApprovals)
                    ->description('Ditolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger'),
            ];
        } catch (\Exception $e) {
            // Fallback jika ada error
            return [
                Stat::make('Error', '0')
                    ->description('Widget sedang dalam perbaikan')
                    ->icon('heroicon-o-exclamation-triangle')
                    ->color('gray'),
            ];
        }
    }
}