<?php

namespace App\Filament\Resources\TahapUjians\Pages;

use App\Filament\Resources\TahapUjians\TahapUjianResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTahapUjians extends ListRecords
{
    protected static string $resource = TahapUjianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
