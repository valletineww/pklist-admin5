<?php

namespace App\Filament\Resources\DebugLogbookResource\Pages;

use App\Filament\Resources\DebugLogbookResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDebugLogbooks extends ListRecords
{
    protected static string $resource = DebugLogbookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
