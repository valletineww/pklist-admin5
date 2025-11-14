<?php

namespace App\Filament\Pages;

use App\Models\Logbook;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Contracts\Support\Htmlable;

class ApprovalPage extends Page implements HasTable
{
    use Tables\Concerns\InteractsWithTable;
    
    protected static ?string $navigationIcon = 'heroicon-o-check-badge';
    protected static string $view = 'filament.pages.approval-page';
    protected static ?string $navigationGroup = 'PKL Management';
    protected static ?string $navigationLabel = 'Approve Logbooks';
    
    public function getTitle(): string|Htmlable
    {
        return 'Approve Logbooks';
    }
    
    public function table(Table $table): Table
    {
        return $table
            ->query(Logbook::query())
            ->columns([
                Tables\Columns\TextColumn::make('internship.company_name')
                    ->label('Perusahaan'),
                Tables\Columns\TextColumn::make('internship.student.name')
                    ->label('Mahasiswa'),
                Tables\Columns\TextColumn::make('date')
                    ->label('Tanggal')
                    ->date(),
                Tables\Columns\TextColumn::make('summary')
                    ->label('Ringkasan')
                    ->limit(50),
            ])
            ->actions([
                Tables\Actions\Action::make('approve')
                    ->label('✅ Approve')
                    ->color('success')
                    ->action(function ($record) {
                        $record->approvals()->create([
                            'approver_user_id' => auth()->id(),
                            'role' => 'PL',
                            'status' => 'approved',
                            'entity_type' => 'logbook',
                            'entity_id' => $record->id,
                        ]);
                        
                        \Filament\Notifications\Notification::make()
                            ->title('Logbook Approved')
                            ->success()
                            ->send();
                    }),
                    
                Tables\Actions\Action::make('reject')
                    ->label('❌ Reject')
                    ->color('danger')
                    ->form([
                        \Filament\Forms\Components\Textarea::make('note')->required(),
                    ])
                    ->action(function ($record, $data) {
                        $record->approvals()->create([
                            'approver_user_id' => auth()->id(),
                            'role' => 'PL',
                            'status' => 'rejected',
                            'note' => $data['note'],
                            'entity_type' => 'logbook',
                            'entity_id' => $record->id,
                        ]);
                        
                        \Filament\Notifications\Notification::make()
                            ->title('Logbook Rejected')
                            ->warning()
                            ->send();
                    }),
            ]);
    }
}