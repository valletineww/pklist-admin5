<?php

namespace App\Filament\Resources\TestLogbookResource\Pages;

use App\Filament\Resources\TestLogbookResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTestLogbooks extends ListRecords
{
    protected static string $resource = TestLogbookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
