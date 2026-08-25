<?php

namespace App\Filament\Resources\PaidServiceResource\Pages;

use App\Filament\Resources\PaidServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPaidService extends EditRecord
{
    protected static string $resource = PaidServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
