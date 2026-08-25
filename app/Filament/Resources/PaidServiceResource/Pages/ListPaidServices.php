<?php

namespace App\Filament\Resources\PaidServiceResource\Pages;

use App\Filament\Resources\PaidServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPaidServices extends ListRecords
{
    protected static string $resource = PaidServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
