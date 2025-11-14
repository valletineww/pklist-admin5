<?php

namespace App\Filament\Resources\TestLogbookResource\Pages;

use App\Filament\Resources\TestLogbookResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTestLogbook extends EditRecord
{
    protected static string $resource = TestLogbookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
