<?php

namespace App\Filament\Resources\PrivateOrderResource\Pages;

use App\Filament\Resources\PrivateOrderResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPrivateOrders extends ListRecords
{
    protected static string $resource = PrivateOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
