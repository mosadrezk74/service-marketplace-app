<?php

namespace App\Filament\Resources\HumanResourceServiceResource\Pages;

use App\Filament\Resources\HumanResourceServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHumanResourceServices extends ListRecords
{
    protected static string $resource = HumanResourceServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
