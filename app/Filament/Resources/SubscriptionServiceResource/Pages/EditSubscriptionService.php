<?php

namespace App\Filament\Resources\SubscriptionServiceResource\Pages;

use App\Filament\Resources\SubscriptionServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSubscriptionService extends EditRecord
{
    protected static string $resource = SubscriptionServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
