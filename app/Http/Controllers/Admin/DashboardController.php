<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tamu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $periode = in_array($request->periode, ['harian', 'mingguan', 'bulanan']) ? $request->periode : 'harian';
        $now = now();
        $keys = [];
        $labels = [];

        if ($periode === 'harian') {
            for ($i = 13; $i >= 0; $i--) {
                $d = $now->copy()->subDays($i);
                $keys[] = $d->format('Y-m-d');
                $labels[] = $d->translatedFormat('d M');
            }
            $kunci = fn ($c) => $c->format('Y-m-d');
        } elseif ($periode === 'mingguan') {
            for ($i = 7; $i >= 0; $i--) {
                $d = $now->copy()->subWeeks($i)->startOfWeek();
                $keys[] = $d->format('Y-m-d');
                $labels[] = 'Mgg ' . $d->translatedFormat('d M');
            }
            $kunci = fn ($c) => $c->copy()->startOfWeek()->format('Y-m-d');
        } else {
            for ($i = 11; $i >= 0; $i--) {
                $d = $now->copy()->subMonthsNoOverflow($i)->startOfMonth();
                $keys[] = $d->format('Y-m');
                $labels[] = $d->translatedFormat('M Y');
            }
            $kunci = fn ($c) => $c->format('Y-m');
        }

        $mulai = match ($periode) {
            'harian' => $now->copy()->subDays(13)->startOfDay(),
            'mingguan' => $now->copy()->subWeeks(7)->startOfWeek(),
            default => $now->copy()->subMonthsNoOverflow(11)->startOfMonth(),
        };

        $hitung = Tamu::where('check_in_at', '>=', $mulai)->get(['check_in_at'])
            ->pluck('check_in_at')->countBy($kunci);
        $grafik = collect($keys)->map(fn ($k) => $hitung[$k] ?? 0)->all();

        return view('admin.dashboard', [
            'periode' => $periode,
            'labels' => $labels,
            'grafik' => $grafik,
            'hariIni' => Tamu::whereDate('check_in_at', today())->count(),
            'mingguIni' => Tamu::where('check_in_at', '>=', $now->copy()->startOfWeek())->count(),
            'bulanIni' => Tamu::where('check_in_at', '>=', $now->copy()->startOfMonth())->count(),
            'diTempat' => Tamu::whereNull('check_out_at')->latest('check_in_at')->get(),
            'topTujuan' => Tamu::select('tujuan', DB::raw('count(*) as total'))
                ->groupBy('tujuan')->orderByDesc('total')->limit(5)->get(),
        ]);
    }
}
