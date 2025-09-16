<?php

namespace App\Filament\Resources\TahapUjians;

use App\Filament\Resources\TahapUjians\Pages\CreateTahapUjian;
use App\Filament\Resources\TahapUjians\Pages\EditTahapUjian;
use App\Filament\Resources\TahapUjians\Pages\ListTahapUjians;
use App\Filament\Resources\TahapUjians\Schemas\TahapUjianForm;
use App\Filament\Resources\TahapUjians\Tables\TahapUjiansTable;
use App\Models\ManlanAdmin;
use App\Models\ManlanNilaiUjian;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Support\Enums\UnitEnum;

class TahapUjianResource extends Resource
{
   
    protected static ?string $model = ManlanAdmin::class;

    protected static ?string $navigationLabel = 'Tahap 1 - Ujian';
    protected static ?string $title = 'Tahap 1 - Ujian';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'npm';

    public static function form(Schema $schema): Schema
    {
        return TahapUjianForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TahapUjiansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTahapUjians::route('/'),
            'create' => CreateTahapUjian::route('/create'),
            'edit' => EditTahapUjian::route('/{record}/edit'),
        ];
    }
}
