<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LogbookResource\Pages;
use App\Models\Logbook;
use App\Models\Internship;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class LogbookResource extends Resource
{
    protected static ?string $model = Logbook::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Logbooks';
    protected static ?string $navigationGroup = 'PKL Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('internship_id')
                    ->label('Internship')
                    ->options(Internship::all()->pluck('company_name', 'id'))
                    ->required(),
                Forms\Components\DatePicker::make('date')
                    ->required()
                    ->default(now()),
                Forms\Components\Textarea::make('summary')
                    ->required()
                    ->maxLength(500),
            ]);
    }

    public static function table(Table $table): Table
    {
        \Log::info('=== LOGBOOK TABLE METHOD CALLED ===');
        
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id'),
                Tables\Columns\TextColumn::make('date')->date(),
                Tables\Columns\TextColumn::make('summary')->limit(30),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                // ✅ TEST 1: Bulk Action SANGAT SEDERHANA
                Tables\Actions\BulkAction::make('test_simple')
                    ->label('🧪 TEST BULK')
                    ->color('primary')
                    ->action(function (Collection $records) {
                        \Log::info('Test bulk action executed');
                        \Filament\Notifications\Notification::make()
                            ->title('Test Bulk')
                            ->body('Records: ' . $records->count())
                            ->success()
                            ->send();
                    }),
                    
                Tables\Actions\DeleteBulkAction::make(),
                
                // ✅ TEST 2: Bulk Action dengan form
                Tables\Actions\BulkAction::make('test_with_form')
                    ->label('🧪 TEST WITH FORM')
                    ->color('warning')
                    ->form([
                        Forms\Components\TextInput::make('test_field')
                            ->label('Test Field')
                            ->required(),
                    ])
                    ->action(function (Collection $records, array $data) {
                        \Filament\Notifications\Notification::make()
                            ->title('Test with Form')
                            ->body('Field: ' . $data['test_field'])
                            ->success()
                            ->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLogbooks::route('/'),
        ];
    }
}