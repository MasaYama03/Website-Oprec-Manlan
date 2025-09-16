<?php

namespace App\Filament\Resources\TahapUjians\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Filters\SelectFilter;
use App\Models\ManlanNilaiUjian;
use App\Models\ManlanAdmin;
use Illuminate\Support\Facades\DB;

class TahapUjiansTable
{
    public static function configure(Table $table): Table
    {
        return $table
        ->query(
            ManlanAdmin::query()
                ->leftJoin('manlan_nilaiujian', 'manlan_admin.id_user', '=', 'manlan_nilaiujian.id_penilaian')
                ->select(
                    'manlan_admin.*',
                    'manlan_nilaiujian.nilai_ujian'
                )
        )
        ->columns([
            TextColumn::make('npm')
                ->searchable(),
            TextColumn::make('nama')
                ->searchable(),
            TextColumn::make('sebagai')
                ->searchable(), 
            // TextInputColumn untuk nilai ujian
            TextInputColumn::make('nilai_ujian')
                ->label('Nilai Ujian')
                ->getStateUsing(fn ($record) => optional(
                    ManlanNilaiUjian::where('id_penilaian', $record->id_user)->first()
                )->nilai_ujian)
                ->afterStateUpdated(function ($record, $state) {
                    // update di tabel manlan_nilaiujian
                    $nilai = ManlanNilaiUjian::firstOrNew([
                        'id_penilaian' => $record->id_user,
                    ]);
                    $nilai->nilai_ujian = $state;
                    $nilai->save();
                    
                    // jangan panggil $record->save() sama sekali
                }),
            SelectColumn::make('status_peserta')
                ->label('Status')
                ->options([
                    'proses' => 'Proses',
                    'lulus' => 'Lulus',
                    'tidak' => 'Tidak',
                ])
                ->searchable(),
                
            ])
            ->filters([
                SelectFilter::make('status_peserta')
                    ->options([
                        'proses' => 'Proses',
                        'lulus'  => 'Lulus',
                        'tidak'  => 'Tidak',
                    ])
                    ->native(false) // biar pakai select style Filament, bukan default browser
            ])
            ->filtersTriggerAction(
                fn (Action $action) => $action
                    ->button()
                    ->label('Urutkan Status'),
            )
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
