<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LogbookResource\Pages;
use App\Filament\Resources\LogbookResource\RelationManagers;
use App\Models\Logbook;
use App\Models\Internship;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LogbookResource extends Resource
{
    protected static ?string $model = Logbook::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'PKL Management';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Logbook')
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
                
                Forms\Components\Section::make('Konten Logbook')
                    ->schema([
                        Forms\Components\Textarea::make('summary')
                            ->label('Ringkasan Kegiatan')
                            ->required()
                            ->rows(5)
                            ->maxLength(500)
                            ->helperText('Maksimal 500 karakter'),
                            
                        Forms\Components\FileUpload::make('attachment_url')
                            ->label('Lampiran')
                            ->directory('logbooks')
                            ->acceptedFileTypes(['image/*', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                            ->maxSize(10240) // 10MB
                            ->downloadable()
                            ->helperText('Format: JPG, PNG, PDF, DOC (maks. 10MB)'),
                    ]),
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
                    
                Tables\Columns\TextColumn::make('summary')
                    ->label('Ringkasan')
                    ->words(10)
                    ->tooltip(fn ($record) => $record->summary),
                    
                Tables\Columns\IconColumn::make('has_attachment')
                    ->label('Lampiran')
                    ->boolean()
                    ->getStateUsing(fn ($record) => !empty($record->attachment_url)),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('internship_id')
                    ->label('Perusahaan')
                    ->options(Internship::all()->pluck('company_name', 'id')),
                    
                Tables\Filters\Filter::make('has_attachment')
                    ->label('Ada Lampiran')
                    ->query(fn (Builder $query) => $query->whereNotNull('attachment_url')),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListLogbooks::route('/'),
            'create' => Pages\CreateLogbook::route('/create'),
            'edit' => Pages\EditLogbook::route('/{record}/edit'),
        ];
    }
}