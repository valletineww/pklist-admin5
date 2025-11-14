<?php

namespace App\Filament\Widgets;

use App\Models\Approval;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class PendingApprovalsWidget extends BaseWidget
{
    protected static ?int $sort = 2;
    
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(function () {
                try {
                    return Approval::where('status', 'pending')
                        ->with(['approver', 'logbook.internship.student'])
                        ->latest();
                } catch (\Exception $e) {
                    // Return empty query jika error
                    return Approval::where('id', 0);
                }
            })
            ->columns([
                Tables\Columns\TextColumn::make('logbook.internship.student.name')
                    ->label('Mahasiswa')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('logbook.date')
                    ->label('Tanggal Logbook')
                    ->date(),
                    
                Tables\Columns\TextColumn::make('approver.name')
                    ->label('Menunggu Approval')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('role')
                    ->label('Peran')
                    ->formatStateUsing(fn ($state) => [
                        'PL' => 'Pembimbing Lapangan',
                        'DOSEN' => 'Dosen Pembimbing',
                    ][$state] ?? $state),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->since()
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\Action::make('approve')
                    ->label('Review')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Approval $record) => route('filament.admin.resources.approvals.edit', $record)),
            ])
            ->emptyStateHeading('Tidak ada approval pending')
            ->emptyStateDescription('Semua approval telah diproses');
    }
}