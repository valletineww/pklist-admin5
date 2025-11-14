<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ApprovalResource\Pages;
use App\Filament\Resources\ApprovalResource\RelationManagers;
use App\Models\Approval;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ApprovalResource extends Resource
{
    protected static ?string $model = Approval::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-badge';

    protected static ?string $navigationGroup = 'PKL Management';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Approval')
                    ->schema([
                        Forms\Components\Select::make('entity_type')
                            ->label('Tipe Entity')
                            ->options([
                                'logbook' => 'Logbook',
                                'week_recap' => 'Rekap Mingguan',
                            ])
                            ->required()
                            ->reactive(),
                            
                        Forms\Components\TextInput::make('entity_id')
                            ->label('ID Entity')
                            ->numeric()
                            ->required(),
                            
                        Forms\Components\Select::make('approver_user_id')
                            ->label('Approver')
                            ->options(User::role(['pl', 'dosen'])->pluck('name', 'id'))
                            ->searchable()
                            ->required(),
                            
                        Forms\Components\Select::make('role')
                            ->label('Peran Approver')
                            ->options([
                                'PL' => 'Pembimbing Lapangan',
                                'DOSEN' => 'Dosen Pembimbing',
                            ])
                            ->required(),
                    ])->columns(2),
                
                Forms\Components\Section::make('Status Approval')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pending',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                            ])
                            ->default('pending')
                            ->required(),
                            
                        Forms\Components\Textarea::make('note')
                            ->label('Catatan')
                            ->rows(3)
                            ->maxLength(500)
                            ->helperText('Catatan untuk approval/rejection'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('entity_type')
                    ->label('Tipe')
                    ->formatStateUsing(fn ($state) => [
                        'logbook' => 'Logbook',
                        'week_recap' => 'Rekap Mingguan',
                    ][$state] ?? $state)
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('entity_id')
                    ->label('ID Entity')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('approver.name')
                    ->label('Approver')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('role')
                    ->label('Peran')
                    ->formatStateUsing(fn ($state) => [
                        'PL' => 'Pembimbing Lapangan',
                        'DOSEN' => 'Dosen Pembimbing',
                    ][$state] ?? $state),
                    
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'approved',
                        'danger' => 'rejected',
                    ]),
                    
                Tables\Columns\TextColumn::make('note')
                    ->label('Catatan')
                    ->words(5)
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('entity_type')
                    ->options([
                        'logbook' => 'Logbook',
                        'week_recap' => 'Rekap Mingguan',
                    ]),
                    
                Tables\Filters\SelectFilter::make('role')
                    ->options([
                        'PL' => 'Pembimbing Lapangan',
                        'DOSEN' => 'Dosen Pembimbing',
                    ]),
                    
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListApprovals::route('/'),
            'create' => Pages\CreateApproval::route('/create'),
            'edit' => Pages\EditApproval::route('/{record}/edit'),
            'view' => Pages\ViewApproval::route('/{record}'),
        ];
    }
}