<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AttendanceLogResource\Pages;
use App\Filament\Resources\AttendanceLogResource\RelationManagers;
use App\Models\AttendanceLog;
use App\Models\Internship;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AttendanceLogResource extends Resource
{
    protected static ?string $model = AttendanceLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationGroup = 'PKL Management';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Presensi')
                    ->schema([
                        Forms\Components\Select::make('internship_id')
                            ->label('Internship')
                            ->options(Internship::all()->pluck('company_name', 'id'))
                            ->searchable()
                            ->required(),
                            
                        Forms\Components\DatePicker::make('date')
                            ->label('Tanggal')
                            ->required()
                            ->default(now()),
                    ]),
                
                Forms\Components\Section::make('Check-In')
                    ->schema([
                        Forms\Components\DateTimePicker::make('check_in_at')
                            ->label('Waktu Check-In'),
                            
                        Forms\Components\TextInput::make('check_in_lat')
                            ->label('Latitude Check-In')
                            ->numeric()
                            ->step(0.0000001),
                            
                        Forms\Components\TextInput::make('check_in_lng')
                            ->label('Longitude Check-In')
                            ->numeric()
                            ->step(0.0000001),
                            
                        Forms\Components\TextInput::make('check_in_accuracy')
                            ->label('Akurasi (meter)')
                            ->numeric(),
                    ])->columns(2),
                
                Forms\Components\Section::make('Check-Out')
                    ->schema([
                        Forms\Components\DateTimePicker::make('check_out_at')
                            ->label('Waktu Check-Out'),
                            
                        Forms\Components\TextInput::make('check_out_lat')
                            ->label('Latitude Check-Out')
                            ->numeric()
                            ->step(0.0000001),
                            
                        Forms\Components\TextInput::make('check_out_lng')
                            ->label('Longitude Check-Out')
                            ->numeric()
                            ->step(0.0000001),
                    ])->columns(2),
                
                Forms\Components\Section::make('Status')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status Presensi')
                            ->options([
                                'valid' => 'Valid',
                                'late' => 'Terlambat',
                                'out_of_area' => 'Luar Area',
                            ])
                            ->default('valid'),
                            
                        Forms\Components\TextInput::make('distance_m')
                            ->label('Jarak dari Lokasi (meter)')
                            ->numeric()
                            ->default(0),
                            
                        Forms\Components\TextInput::make('work_minutes')
                            ->label('Total Menit Kerja')
                            ->numeric()
                            ->default(0),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('internship.company_name')
                    ->label('Perusahaan')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('internship.student.name')
                    ->label('Mahasiswa')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('date')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('check_in_at')
                    ->label('Check-In')
                    ->dateTime('H:i')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('check_out_at')
                    ->label('Check-Out')
                    ->dateTime('H:i')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('work_minutes')
                    ->label('Durasi')
                    ->formatStateUsing(fn ($state) => floor($state/60) . ' jam ' . ($state%60) . ' menit')
                    ->sortable(),
                    
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'valid',
                        'warning' => 'late',
                        'danger' => 'out_of_area',
                    ]),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('internship_id')
                    ->label('Perusahaan')
                    ->options(Internship::all()->pluck('company_name', 'id')),
                    
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'valid' => 'Valid',
                        'late' => 'Terlambat', 
                        'out_of_area' => 'Luar Area',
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
            'index' => Pages\ListAttendanceLogs::route('/'),
            'create' => Pages\CreateAttendanceLog::route('/create'),
            'edit' => Pages\EditAttendanceLog::route('/{record}/edit'),
            'view' => Pages\ViewAttendanceLog::route('/{record}'),
        ];
    }
}