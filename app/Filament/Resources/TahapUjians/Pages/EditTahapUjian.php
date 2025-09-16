<?php

namespace App\Filament\Resources\TahapUjians\Pages;

use App\Filament\Resources\TahapUjians\TahapUjianResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTahapUjian extends EditRecord
{
    protected static string $resource = TahapUjianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
