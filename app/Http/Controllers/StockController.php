<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockTransactionRequest;
use App\Models\Lamp;
use App\Models\StockTransaction;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index(Request $request): View
    {
        $lamps = Lamp::with('category')->orderBy('name')->paginate(10);

        $transactions = StockTransaction::with(['lamp', 'user'])
            ->when($request->filled('lamp_id'), fn ($q) => $q->where('lamp_id', $request->lamp_id))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('transaction_date', '>=', $request->from))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('transaction_date', '<=', $request->to))
            ->latest('transaction_date')
            ->paginate(15, ['*'], 'transactions_page')
            ->withQueryString();

        return view('stock.index', [
            'lamps' => $lamps,
            'allLamps' => Lamp::orderBy('name')->get(),
            'transactions' => $transactions,
            'lowStockLamps' => Lamp::lowStock()->with('category')->orderBy('stock')->get(),
        ]);
    }

    public function store(StockTransactionRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $result = DB::transaction(function () use ($data, $request) {
            $lamp = Lamp::whereKey($data['lamp_id'])->lockForUpdate()->firstOrFail();

            $stockBefore = $lamp->stock;
            $quantity = (int) ($data['quantity'] ?? 0);

            $stockAfter = match ($data['type']) {
                'in' => $stockBefore + $quantity,
                'out' => $stockBefore - $quantity,
                'adjustment' => (int) $data['new_stock'],
            };

            // Double check setelah lock untuk menghindari stok negatif.
            if ($stockAfter < 0) {
                abort(422, 'Stok akhir tidak boleh negatif.');
            }

            $movement = $data['type'] === 'adjustment'
                ? abs($stockAfter - $stockBefore)
                : $quantity;

            $lamp->update(['stock' => $stockAfter]);

            StockTransaction::create([
                'lamp_id' => $lamp->id,
                'user_id' => $request->user()?->id,
                'type' => $data['type'],
                'quantity' => $movement,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'description' => $data['description'] ?? null,
                'transaction_date' => $data['transaction_date'],
            ]);

            return [
                'name' => $lamp->name,
                'stock_after' => $stockAfter,
                'minimum_stock' => $lamp->minimum_stock,
                'is_low' => $stockAfter <= $lamp->minimum_stock,
                'just_dropped' => $stockBefore > $lamp->minimum_stock && $stockAfter <= $lamp->minimum_stock,
            ];
        });

        $response = back()->with('success', 'Transaksi stok berhasil disimpan.');

        if ($result['is_low'] || $result['just_dropped']) {
            $response->with('lowStockAlert', sprintf(
                'Stok %s tersisa %d pcs (batas minimum %d pcs).',
                $result['name'],
                $result['stock_after'],
                $result['minimum_stock']
            ));
        }

        return $response;
    }
}
