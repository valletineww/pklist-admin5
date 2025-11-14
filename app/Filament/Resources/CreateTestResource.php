<?php

namespace App\Filament\Resources\TestResource\Pages;

use App\Filament\Resources\TestResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTestResource extends CreateRecord
{
    protected static string $resource = TestResource::class;
}