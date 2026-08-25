<?php

namespace App\Filament\Resources\CustomerServiceMessageResource\Pages;

use App\Filament\Resources\CustomerServiceMessageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCustomerServiceMessage extends EditRecord
{
    protected static string $resource = CustomerServiceMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
