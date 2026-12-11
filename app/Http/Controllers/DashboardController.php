<?php

namespace App\Http\Controllers;

use App\Models\WeightHistory;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $bmi = 0;
        $rekomendasi = [];

        if ($user->tinggi > 0 && $user->berat > 0) {
            $tinggiMeter = $user->tinggi / 100;
            $bmi = round($user->berat / ($tinggiMeter * $tinggiMeter), 1);

            if ($user->tujuan == 'diet') {
                $rekomendasi = [
                    'Kardio (Lari/Sepeda) 30-45 Menit',
                    'Defisit Kalori (Kurangi Porsi Makan)',
                    'Minum Air Putih Minimal 3 Liter/Hari'
                ];
            } elseif ($user->tujuan == 'bulking') {
                $rekomendasi = [
                    'Latihan Angkat Beban Berat',
                    'Surplus Kalori (Tambah Protein)',
                    'Tidur Cukup 7-8 Jam untuk Otot'
                ];
            } elseif ($user->tujuan == 'maintain') {
                $rekomendasi = [
                    'Gabungan Kardio & Beban Ringan',
                    'Pola Makan Gizi Seimbang',
                    'Target 10.000 Langkah Per Hari'
                ];
            } else {
                $rekomendasi = ['Silakan pilih tujuan fitness Anda'];
            }
        }

        $histories = $user->weightHistories()->orderBy('recorded_at', 'asc')->get();
        $labels = $histories->pluck('recorded_at')->map(function($date) {
            return Carbon::parse($date)->format('d M');
        })->toArray();
        $dataBerat = $histories->pluck('weight')->toArray();

        return view('dashboard', compact('bmi', 'rekomendasi', 'labels', 'dataBerat'));
    }

    public function progress()
    {
        $user = Auth::user();
        
        $histories = $user->weightHistories()->orderBy('recorded_at', 'asc')->get();
        $labels = $histories->pluck('recorded_at')->map(function($date) {
            return Carbon::parse($date)->format('d M');
        })->toArray();
        $dataBerat = $histories->pluck('weight')->toArray();

        return view('progress', compact('labels', 'dataBerat'));
    }

    public function analisis()
    {
        $user = Auth::user();
        $histories = $user->weightHistories()->orderBy('recorded_at', 'asc')->get();

        $totalData = $histories->count();
        $selisih = 0;
        $status = 'Belum ada data cukup';

        if ($totalData >= 2) {
            $awal = $histories->first()->weight;
            $akhir = $histories->last()->weight;
            $selisih = $akhir - $awal;

            if ($selisih < 0) {
                $status = "Turun " . abs($selisih) . " kg. Progres bagus!";
            } elseif ($selisih > 0) {
                $status = "Naik " . $selisih . " kg. Semangat lagi!";
            } else {
                $status = "Berat badan stabil.";
            }
        }

        return view('analisis', compact('status', 'selisih', 'totalData'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'tinggi' => 'required|numeric',
            'berat' => 'required|numeric',
            'tujuan' => 'required',
        ]);

        $user = Auth::user();
        
        $user->update([
            'tinggi' => $request->tinggi,
            'berat' => $request->berat,
            'tujuan' => $request->tujuan,
        ]);

        WeightHistory::updateOrCreate(
            [
                'user_id' => $user->id,
                'recorded_at' => Carbon::now()->toDateString(),
            ],
            [
                'weight' => $request->berat,
            ]
        );

        return redirect()->back()->with('success', 'Data tubuh berhasil diperbarui');
    }

    public function profile()
    {
        $user = Auth::user();
        $bmi = 0;

        if ($user->tinggi > 0 && $user->berat > 0) {
            $tinggiMeter = $user->tinggi / 100;
            $bmi = round($user->berat / ($tinggiMeter * $tinggiMeter), 1);
        }

        return view('dashboard', compact('bmi'));
    }
}