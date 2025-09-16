<?php

namespace App\Filament\Resources\Homes\Tables;
use App\Filament\Resources\Homes\Tables as BaseDashboard;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\SelectFilter;



class HomesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('status_peserta', 'asc')
            ->columns([
                TextColumn::make('npm')
                    ->searchable(),
                ImageColumn::make('foto')
                    ->label('Foto')
                    ->imageHeight(40)
                    ->circular()
                    ->getStateUsing(fn ($record) => $record->foto 
                        ? asset('storage/foto/' . $record->foto) 
                        : null),
                TextColumn::make('nama')
                    ->searchable(),
                TextColumn::make('telepon')
                    ->searchable(),
                TextColumn::make('sebagai')
                    ->searchable(),
                TextColumn::make('tahap')
                    ->label('Tahap')
                    ->getStateUsing(function ($record) {
                        if ($record->seleksi_berkas !== 'ya') {
                            return 'Tahap Berkas';
                        }
                        if ($record->seleksi_ujian !== 'ya') {
                            return 'Tahap Ujian';
                        }
                        if ($record->seleksi_wawancara !== 'ya') {
                            return 'Tahap Wawancara / Tutor';
                        }
                        if ($record->seleksi_staff !== 'ya') {
                            return 'Tahap Staff';
                        }
                        return 'Lulus Semua Seleksi';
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
            ->actions([
                EditAction::make(),
                Action::make('view')
                    ->label('Lihat')
                    ->icon('heroicon-o-eye')
                    ->button()
                    ->modalHeading(fn ($record) => "Detail: {$record->nama}")
                    ->modalWidth('2xl')
                    ->modalContent(fn ($record) => view('filament.partials.detail_modal', [
                        'record' => $record,
                    ]))
                    ->color('primary'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
