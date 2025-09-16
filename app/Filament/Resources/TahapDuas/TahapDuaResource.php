<?php

namespace App\Filament\Resources\TahapDuas;

use App\Filament\Resources\TahapDuas\Pages\CreateTahapDua;
use App\Filament\Resources\TahapDuas\Pages\EditTahapDua;
use App\Filament\Resources\TahapDuas\Pages\ListTahapDuas;
use App\Filament\Resources\TahapDuas\Schemas\TahapDuaForm;
use App\Filament\Resources\TahapDuas\Tables\TahapDuasTable;
use App\Models\TahapDua;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Models\ManlanAdmin;

class TahapDuaResource extends Resource
{
    protected static ?string $model = ManlanAdmin::class;
    protected static ?string $navigationLabel = 'Tahap 2 - Tutor, Wawancara, dan Pemrogramman (Programmer)';
    protected static ?string $title = 'Seleksi Tahap 2 - Tutor, Wawancara, dan Pemrogramman (Programmer)';


    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'npm';

    public static function form(Schema $schema): Schema
    {
        return TahapDuaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TahapDuasTable::configure($table);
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
            'index' => ListTahapDuas::route('/'),
            'create' => CreateTahapDua::route('/create'),
            'edit' => EditTahapDua::route('/{record}/edit'),
        ];
    }
}
