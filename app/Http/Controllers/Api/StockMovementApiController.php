<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMovementApiController extends Controller
{
    // Menampilkan semua transaksi stok
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Data barang masuk dan keluar berhasil ditampilkan',
            'data' => StockMovement::with('product')->latest()->get()
        ]);
    }

    // Menampilkan detail transaksi
    public function show($id)
    {
        $movement = StockMovement::with('product')->find($id);

        if (!$movement) {
            return response()->json([
                'success' => false,
                'message' => 'Data transaksi tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail transaksi berhasil ditampilkan',
            'data' => $movement
        ]);
    }

    // Menambahkan barang masuk atau keluar
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:masuk,keluar',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
            'description' => 'nullable|string'
        ]);

        $movement = DB::transaction(function () use ($validated) {
            $product = Product::where('id', $validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($validated['type'] === 'keluar' &&
                ! \App\Support\AturanStok::cukup((int) $product->stock, (int) $validated['quantity'])) {
                abort(422, 'Stok barang tidak mencukupi');
            }

            if ($validated['type'] === 'masuk') {
                $product->increment('stock', $validated['quantity']);
            } else {
                $product->decrement('stock', $validated['quantity']);
            }

            return StockMovement::create($validated);
        });

        return response()->json([
            'success' => true,
            'message' => 'Transaksi barang berhasil ditambahkan',
            'data' => $movement
        ], 201);
    }
}