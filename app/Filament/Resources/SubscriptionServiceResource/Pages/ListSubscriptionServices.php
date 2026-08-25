<?php

namespace App\Filament\Resources\SubscriptionServiceResource\Pages;

use App\Filament\Resources\SubscriptionServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSubscriptionServices extends ListRecords
{
    protected static string $resource = SubscriptionServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
