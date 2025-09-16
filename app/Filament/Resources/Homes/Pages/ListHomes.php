<?php

namespace App\Filament\Resources\Homes\Pages;

use App\Filament\Resources\Homes\HomeResource;
use App\Filament\Resources\Homes\Widgets\ParticipantStats;
use Filament\Resources\Pages\ListRecords;

class ListHomes extends ListRecords
{
    protected static string $resource = HomeResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            ParticipantStats::class,
        ];
    }
}
