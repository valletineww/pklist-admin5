<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReportResource\Pages;
use App\Filament\Resources\ReportResource\RelationManagers;
use App\Models\Internship;
use App\Models\AttendanceLog;
use App\Models\Logbook;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class ReportResource extends Resource
{
    protected static ?string $model = Internship::class; // Kita pakai Internship sebagai base

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationGroup = 'Reporting';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Laporan PKL';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Parameter Laporan')
                    ->schema([
                        Forms\Components\Select::make('internship_id')
                            ->label('Pilih Internship')
                            ->options(Internship::all()->pluck('company_name', 'id'))
                            ->searchable(),
                            
                        Forms\Components\DatePicker::make('start_date')
                            ->label('Tanggal Mulai')
                            ->required()
                            ->default(now()->subMonth()),
                            
                        Forms\Components\DatePicker::make('end_date')
                            ->label('Tanggal Selesai')
                            ->required()
                            ->default(now()),
                            
                        Forms\Components\Select::make('report_type')
                            ->label('Jenis Laporan')
                            ->options([
                                'attendance' => 'Rekap Presensi',
                                'logbook' => 'Rekap Logbook',
                                'summary' => 'Ringkasan PKL',
                            ])
                            ->default('attendance')
                            ->required(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('student.name')
                    ->label('Mahasiswa')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('company_name')
                    ->label('Perusahaan')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('start_date')
                    ->label('Mulai')
                    ->date()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('end_date')
                    ->label('Selesai')
                    ->date()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('attendance_count')
                    ->label('Jumlah Presensi')
                    ->getStateUsing(function ($record) {
                        return $record->attendanceLogs()->count();
                    })
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('logbook_count')
                    ->label('Jumlah Logbook')
                    ->getStateUsing(function ($record) {
                        return $record->logbooks()->count();
                    })
                    ->sortable(),
                    
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'active',
                        'warning' => 'completed',
                        'danger' => 'cancelled',
                    ]),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => 'Aktif',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('generate_report')
                    ->label('Generate Report')
                    ->icon('heroicon-o-document-chart-bar')
                    ->url(fn ($record) => route('filament.admin.resources.reports.view', $record))
                    ->color('success'),
                    
                Tables\Actions\Action::make('export_excel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->action(function ($record) {
                        // Akan kita implementasi nanti
                        return redirect()->back()->with('success', 'Export akan diimplementasi');
                    })
                    ->color('primary'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\ExportBulkAction::make(), // Akan kita custom nanti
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
            'index' => Pages\ListReports::route('/'),
            'create' => Pages\CreateReport::route('/create'),
            'view' => Pages\ViewReport::route('/{record}'),
            'edit' => Pages\EditReport::route('/{record}/edit'),
        ];
    }
    
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['student', 'attendanceLogs', 'logbooks']);
    }
}