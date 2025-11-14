<?php

namespace App\Filament\Resources\TestLogbookResource\Pages;

use App\Filament\Resources\TestLogbookResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTestLogbook extends CreateRecord
{
    protected static string $resource = TestLogbookResource::class;
}
