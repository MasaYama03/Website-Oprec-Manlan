<?php

namespace App\Filament\Resources\TahapDuas\Pages;

use App\Filament\Resources\TahapDuas\TahapDuaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTahapDua extends EditRecord
{
    protected static string $resource = TahapDuaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
