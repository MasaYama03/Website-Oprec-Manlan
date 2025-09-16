<?php

namespace App\Filament\Resources\TahapDuas\Pages;

use App\Filament\Resources\TahapDuas\TahapDuaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTahapDuas extends ListRecords
{
    protected static string $resource = TahapDuaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
