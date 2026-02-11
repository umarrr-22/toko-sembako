<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\StokMasuk;
use App\Models\StokKeluar;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Basic statistics
        $totalBarang = Barang::count();
        $totalStokMasuk = StokMasuk::sum('jumlah');
        $totalStokKeluar = StokKeluar::sum('jumlah');
        $totalStokTersedia = Barang::sum('stok');
        
        // Recent activity
        $stokTerbaru = StokMasuk::with('barang')->latest()->take(5)->get();
        $stokKeluarTerbaru = StokKeluar::with('barang')->latest()->take(5)->get();
        
        // 30-day stock movement data
        $startDate = Carbon::now()->subDays(30);
        $endDate = Carbon::now();
        
        // Monthly totals
        $totalStokMasukBulanan = StokMasuk::whereBetween('tanggal_masuk', [$startDate, $endDate])->sum('jumlah');
        $totalStokKeluarBulanan = StokKeluar::whereBetween('tanggal_keluar', [$startDate, $endDate])->sum('jumlah');
        
        // Prepare chart data
        $chartData = $this->prepareChartData($startDate, $endDate);
        
        return view('dashboard', [
            'totalBarang' => $totalBarang,
            'totalStokMasuk' => $totalStokMasuk,
            'totalStokKeluar' => $totalStokKeluar,
            'totalStokTersedia' => $totalStokTersedia,
            'totalStokMasukBulanan' => $totalStokMasukBulanan,
            'totalStokKeluarBulanan' => $totalStokKeluarBulanan,
            'stokTerbaru' => $stokTerbaru,
            'stokKeluarTerbaru' => $stokKeluarTerbaru,
            'chartLabels' => $chartData['labels'],
            'chartStokMasuk' => $chartData['stokMasuk'],
            'chartStokKeluar' => $chartData['stokKeluar'],
        ]);
    }

    private function prepareChartData($startDate, $endDate)
    {
        $labels = [];
        $stokMasuk = [];
        $stokKeluar = [];
        
        // Initialize with 0 values for each day
        for ($i = 0; $i <= 30; $i++) {
            $date = $startDate->copy()->addDays($i);
            $dateString = $date->format('Y-m-d');
            
            $labels[] = $date->format('d M');
            $stokMasuk[$dateString] = 0;
            $stokKeluar[$dateString] = 0;
        }
        
        // Get actual stock movement data
        $masukData = StokMasuk::whereBetween('tanggal_masuk', [$startDate, $endDate])
            ->selectRaw('DATE(tanggal_masuk) as date, SUM(jumlah) as total')
            ->groupBy('date')
            ->pluck('total', 'date');
            
        $keluarData = StokKeluar::whereBetween('tanggal_keluar', [$startDate, $endDate])
            ->selectRaw('DATE(tanggal_keluar) as date, SUM(jumlah) as total')
            ->groupBy('date')
            ->pluck('total', 'date');
        
        // Merge actual data with initialized arrays
        foreach ($masukData as $date => $total) {
            $stokMasuk[$date] = $total;
        }
        
        foreach ($keluarData as $date => $total) {
            $stokKeluar[$date] = $total;
        }
        
        return [
            'labels' => $labels,
            'stokMasuk' => array_values($stokMasuk),
            'stokKeluar' => array_values($stokKeluar),
        ];
    }
}