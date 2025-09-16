<?php

namespace App\Filament\Resources\Homes\Widgets;

use App\Models\ManlanAdmin; // model data peserta
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ParticipantStats extends BaseWidget
{
    protected function getStats(): array
    {
        // --- Kotak 1: Total Peserta ---
        $totalLulus   = ManlanAdmin::where('status_peserta', 'lulus')->count();
        $totalGagal   = ManlanAdmin::where('status_peserta', 'tidak')->count();
        $totalProses  = ManlanAdmin::where('status_peserta', 'proses')->count();

        // --- Kotak 2: Calon Asisten ---
        $asistenLulus   = ManlanAdmin::where('sebagai', 'calonasisten')->where('status_peserta', 'lulus')->count();
        $asistenGagal   = ManlanAdmin::where('sebagai', 'calonasisten')->where('status_peserta', 'tidak')->count();
        $asistenProses  = ManlanAdmin::where('sebagai', 'calonasisten')->where('status_peserta', 'proses')->count();

        // --- Kotak 3: Calon Programmer ---
        $programmerLulus   = ManlanAdmin::where('sebagai', 'calonprogrammer')->where('status_peserta', 'lulus')->count();
        $programmerGagal   = ManlanAdmin::where('sebagai', 'calonprogrammer')->where('status_peserta', 'tidak')->count();
        $programmerProses  = ManlanAdmin::where('sebagai', 'calonprogrammer')->where('status_peserta', 'proses')->count();

        return [
            // Kotak 1
            Stat::make('Peserta', $totalLulus + $totalGagal + $totalProses)
                ->description("Lulus: {$totalLulus} | Proses: {$totalProses} | Gagal: {$totalGagal}")
                ->descriptionIcon('heroicon-o-users')
                ->color('success'),

            // Kotak 2
            Stat::make('Calon Asisten', $asistenLulus + $asistenProses + $asistenGagal)
                ->description("Lulus: {$asistenLulus} | Proses: {$asistenProses} | Gagal: {$asistenGagal}")
                ->descriptionIcon('heroicon-o-academic-cap')
                ->color('success'),

            // Kotak 3
            Stat::make('Calon Programmer', $programmerLulus + $programmerProses + $programmerGagal)
                ->description("Lulus: {$programmerLulus} | Proses: {$programmerProses} | Gagal: {$programmerGagal}")
                ->descriptionIcon('heroicon-o-computer-desktop')
                ->color('success'),
        ];
    }
}
