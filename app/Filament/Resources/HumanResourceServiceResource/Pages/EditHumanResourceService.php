<?php

namespace App\Filament\Resources\HumanResourceServiceResource\Pages;

use App\Filament\Resources\HumanResourceServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHumanResourceService extends EditRecord
{
    protected static string $resource = HumanResourceServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
