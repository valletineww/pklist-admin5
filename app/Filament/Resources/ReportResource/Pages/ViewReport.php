<?php

namespace App\Filament\Resources\ReportResource\Pages;

use App\Filament\Resources\ReportResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;

class ViewReport extends ViewRecord
{
    protected static string $resource = ReportResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Informasi Internship')
                    ->schema([
                        TextEntry::make('student.name')
                            ->label('Mahasiswa'),
                        TextEntry::make('company_name')
                            ->label('Perusahaan'),
                        TextEntry::make('start_date')
                            ->label('Mulai')
                            ->date(),
                        TextEntry::make('end_date')
                            ->label('Selesai')
                            ->date(),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn ($state) => match ($state) {
                                'active' => 'success',
                                'completed' => 'warning',
                                'cancelled' => 'danger',
                            }),
                    ])->columns(2),
                    
                Section::make('Statistik')
                    ->schema([
                        TextEntry::make('attendance_logs_count')
                            ->label('Total Presensi')
                            ->getStateUsing(fn ($record) => $record->attendanceLogs->count()),
                        TextEntry::make('logbooks_count')
                            ->label('Total Logbook')
                            ->getStateUsing(fn ($record) => $record->logbooks->count()),
                    ])->columns(2),
            ]);
    }
    
    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('export_pdf')
                ->label('Export PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->action(function () {
                    return response()->streamDownload(
                        function () { echo "PDF Export - Dalam Pengembangan"; },
                        'report_pdf.txt'
                    );
                }),
                
            \Filament\Actions\Action::make('export_excel')
                ->label('Export Excel')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->action(function () {
                    return response()->streamDownload(
                        function () { echo "Excel Export - Dalam Pengembangan"; },
                        'report_excel.txt'
                    );
                }),
        ];
    }
}