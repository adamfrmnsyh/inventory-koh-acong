<?php

namespace App\Exports;

use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReportExport implements FromCollection, WithHeadings
{

    public function collection()
    {
        return Product::select(
            'products.code',
            'products.name',
            DB::raw('COALESCE(SUM(stock_ins.quantity),0) as total_in'),
            DB::raw('COALESCE(SUM(stock_outs.quantity),0) as total_out'),
            DB::raw('products.stock')
        )

        ->leftJoin(
            'stock_ins',
            'products.id',
            '=',
            'stock_ins.product_id'
        )

        ->leftJoin(
            'stock_outs',
            'products.id',
            '=',
            'stock_outs.product_id'
        )

        ->groupBy(
            'products.id',
            'products.code',
            'products.name',
            'products.stock'
        )

        ->get();
    }


    public function headings(): array
    {
        return [
            'Kode Barang',
            'Nama Barang',
            'Barang Masuk',
            'Barang Keluar',
            'Stok'
        ];
    }
}