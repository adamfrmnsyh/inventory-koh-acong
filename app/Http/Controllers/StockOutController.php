<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockOut;
use App\Models\Product;

class StockOutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stockOuts = StockOut::with('product')
            ->latest()
            ->get();


        return view('stock_outs.index', compact('stockOuts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();

        return view('stock_outs.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'product_id' => 'required',
            'transaction_date' => 'required|date',
            'quantity' => 'required|integer|min:1'
        ]);


        $product = Product::find($request->product_id);


        if ($request->quantity > $product->stock) {
            return back()
                ->with('error', 'Stok tidak mencukupi');
        }



        StockOut::create([

            'product_id' => $request->product_id,

            'user_id' => auth()->id(),

            'transaction_date' => $request->transaction_date,

            'quantity' => $request->quantity,

            'note' => $request->note

        ]);



        $product->stock -= $request->quantity;

        $product->save();



        return redirect()
            ->route('stock-outs.index')
            ->with('success', 'Barang keluar berhasil');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
