<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index()
    {
        $products = Product::select(
            'products.id',
            'products.code',
            'products.name',
            'products.minimum_stock',

            DB::raw('COALESCE(SUM(stock_ins.quantity),0) as total_in'),
            DB::raw('COALESCE(SUM(stock_outs.quantity),0) as total_out')
        )
        ->leftJoin('stock_ins', 'products.id', '=', 'stock_ins.product_id')
        ->leftJoin('stock_outs', 'products.id', '=', 'stock_outs.product_id')
        ->groupBy(
            'products.id',
            'products.code',
            'products.name',
            'products.minimum_stock'
        )
        ->get();

        return view('stock.index', compact('products'));
    }
}