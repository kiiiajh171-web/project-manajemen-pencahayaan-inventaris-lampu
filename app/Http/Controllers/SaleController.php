<?php

namespace App\Http\Controllers;

use App\Models\Lamp;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\StockTransaction;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index(): View
    {
        $sales = Sale::with('user')->latest('sale_date')->paginate(15);

        return view('sales.index', compact('sales'));
    }

    public function create(): View
    {
        $lamps = Lamp::where('stock', '>', 0)->orderBy('name')->get();

        return view('sales.create', compact('lamps'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:150'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'payment' => ['required', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.lamp_id' => ['required', 'integer', 'exists:lamps,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:10000'],
        ], [
            'items.required' => 'Minimal satu lampu harus ditambahkan.',
            'payment.required' => 'Jumlah pembayaran wajib diisi.',
        ]);

        $lowStockMessages = [];

        $sale = DB::transaction(function () use ($data, &$lowStockMessages) {
            $subtotal = 0;
            $preparedItems = [];

            foreach ($data['items'] as $item) {
                $lamp = Lamp::whereKey($item['lamp_id'])->lockForUpdate()->firstOrFail();

                if ($item['quantity'] > $lamp->stock) {
                    throw ValidationException::withMessages([
                        'items' => 'Stok '.$lamp->name.' tidak mencukupi.',
                    ]);
                }

                $lineSubtotal = $lamp->selling_price * $item['quantity'];
                $subtotal += $lineSubtotal;
                $preparedItems[] = [
                    'lamp' => $lamp,
                    'quantity' => $item['quantity'],
                    'price' => $lamp->selling_price,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $discount = (float) ($data['discount'] ?? 0);

            if ($discount > $subtotal) {
                throw ValidationException::withMessages([
                    'discount' => 'Diskon tidak boleh melebihi subtotal.',
                ]);
            }

            $total = $subtotal - $discount;

            if ((float) $data['payment'] < $total) {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran kurang dari total transaksi.',
                ]);
            }

            $sale = Sale::create([
                'invoice_number' => 'INV-'.now()->format('Ymd-His').'-'.strtoupper(str()->random(4)),
                'user_id' => auth()->id(),
                'sale_date' => now(),
                'customer_name' => $data['customer_name'] ?? null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'payment' => $data['payment'],
                'change' => $data['payment'] - $total,
                'status' => 'completed',
            ]);

            foreach ($preparedItems as $item) {
                $lamp = $item['lamp'];

                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'lamp_id' => $lamp->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $stockBefore = $lamp->stock;
                $stockAfter = $stockBefore - $item['quantity'];
                $lamp->update(['stock' => $stockAfter]);

                StockTransaction::create([
                    'lamp_id' => $lamp->id,
                    'user_id' => auth()->id(),
                    'type' => 'sale',
                    'quantity' => $item['quantity'],
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'description' => 'Penjualan '.$sale->invoice_number,
                    'transaction_date' => now(),
                ]);

                if ($stockAfter <= $lamp->minimum_stock) {
                    $lowStockMessages[] = sprintf(
                        'Stok %s tersisa %d pcs (minimum %d pcs).',
                        $lamp->name,
                        $stockAfter,
                        $lamp->minimum_stock
                    );
                }
            }

            return $sale;
        });

        $response = redirect()->route('sales.show', $sale)->with('success', 'Transaksi penjualan berhasil disimpan.');

        if ($lowStockMessages !== []) {
            $response->with('lowStockAlert', implode(' ', $lowStockMessages));
        }

        return $response;
    }

    public function show(Sale $sale): View
    {
        return view('sales.show', [
            'sale' => $sale->load(['details.lamp', 'user']),
        ]);
    }

    public function destroy(Sale $sale): RedirectResponse
    {
        $sale->update(['status' => 'cancelled']);

        return back()->with('success', 'Penjualan ditandai dibatalkan.');
    }
}
