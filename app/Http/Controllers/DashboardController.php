<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;

class DashboardController extends Controller
{
    public function index()
    {
        // --- 1. DATA EXISTING KAMU ---
        $totalBarang = Product::count();
        $totalStockIn = StockIn::sum('quantity');
        $totalStockOut = StockOut::sum('quantity');
        $stokRendah = Product::where('stock', '<', 10)->count();
        $stokTertinggi = Product::orderBy('stock', 'desc')->first();


        // --- 2. TAMBAHAN UNTUK CHART DINAMIS ---
        $tahunIni = date('Y');

        // Siapkan array kosong untuk 12 bulan (Bulan 1 - 12) dengan nilai awal 0
        $dataMasuk = array_fill(1, 12, 0);
        $dataKeluar = array_fill(1, 12, 0);

        // Query Barang Masuk per Bulan
        $stockMasukPerBulan = StockIn::selectRaw('MONTH(transaction_date) as bulan, SUM(quantity) as total')
            ->whereYear('transaction_date', $tahunIni)
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        // Timpa nilai 0 dengan data asli dari database (jika ada)
        foreach ($stockMasukPerBulan as $bulan => $total) {
            $dataMasuk[$bulan] = $total;
        }

        // Query Barang Keluar per Bulan
        $stockKeluarPerBulan = StockOut::selectRaw('MONTH(transaction_date) as bulan, SUM(quantity) as total')
            ->whereYear('transaction_date', $tahunIni)
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        // Timpa nilai 0 dengan data asli dari database (jika ada)
        foreach ($stockKeluarPerBulan as $bulan => $total) {
            $dataKeluar[$bulan] = $total;
        }

        // Ubah index array agar dimulai dari 0 (format ini yang dibaca oleh Chart.js)
        $chartDataMasuk = array_values($dataMasuk);
        $chartDataKeluar = array_values($dataKeluar);


        // --- 3. RETURN KE VIEW ---
        return view('dashboard', compact(
            'totalBarang',
            'totalStockIn',
            'totalStockOut',
            'stokRendah',
            'stokTertinggi',
            'chartDataMasuk',    // Variabel baru dikirim ke view
            'chartDataKeluar'    // Variabel baru dikirim ke view
        ));
    }
}