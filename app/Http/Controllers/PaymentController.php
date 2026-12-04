<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Lamp;
use App\Models\PaymentTransaction;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\StockTransaction;
use App\PaymentGatewayResolver;
use App\PaymentProcessor;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentGatewayResolver $gateways,
        private readonly PaymentProcessor $processor,
    ) {}

    public function checkout(): View
    {
        $driver = (string) config('payments.driver', 'manual');

        return view('payments.checkout', [
            'lamps' => Lamp::where('stock', '>', 0)->orderBy('name')->get(),
            'methods' => config('payments.methods', []),
            'ewallets' => config('payments.ewallets', []),
            'banks' => config('payments.banks', []),
            'gatewayLabel' => $this->gateways->drivers()[$driver] ?? ucfirst($driver),
            'gatewayConfigured' => $this->gateways->isConfigured($driver),
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $payment = null;
        $lowStockMessages = [];

        try {
            $payment = DB::transaction(function () use ($data, &$lowStockMessages): PaymentTransaction {
                $preparedItems = [];
                $subtotal = 0;
                $paymentNumber = PaymentTransaction::generateNumber();

                foreach ($data['items'] as $item) {
                    $lamp = Lamp::query()->whereKey($item['lamp_id'])->lockForUpdate()->firstOrFail();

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
                $sale = Sale::create([
                    'invoice_number' => 'INV-'.now()->format('Ymd-His').'-'.strtoupper(str()->random(4)),
                    'user_id' => auth()->id(),
                    'sale_date' => now(),
                    'customer_name' => $data['customer_name'] ?? null,
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'total' => $total,
                    'payment' => 0,
                    'change' => 0,
                    'status' => 'pending',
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
                        'description' => 'Reservasi checkout '.$paymentNumber,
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

                return PaymentTransaction::create([
                    'payment_number' => $paymentNumber,
                    'sale_id' => $sale->id,
                    'method' => $data['method'],
                    'provider' => $data['provider'] ?? null,
                    'gateway' => (string) config('payments.driver', 'manual'),
                    'reference' => $paymentNumber,
                    'amount' => $total,
                    'status' => PaymentTransaction::STATUS_PENDING,
                    'expires_at' => now()->addMinutes((int) config('payments.expiry_minutes', 1440)),
                ]);
            });

            $result = $this->gateways->default()->create($payment->fresh());

            $payment->update([
                'reference' => $result['reference'],
                'checkout_url' => $result['checkout_url'],
                'instructions' => $result['instructions'],
                'metadata' => $result['metadata'],
                'expires_at' => $result['expires_at'],
            ]);
        } catch (Throwable $exception) {
            Log::error('Checkout pembayaran gagal', [
                'message' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString(),
            ]);

            if ($payment instanceof PaymentTransaction) {
                $this->processor->applyStatus($payment, PaymentTransaction::STATUS_FAILED, [
                    'error' => $exception->getMessage(),
                ]);
            }

            return back()->withInput()->with('error', 'Checkout gagal: '.$exception->getMessage());
        }

        $response = redirect()->route('payments.show', $payment)
            ->with('success', 'Checkout berhasil. Silakan selesaikan pembayaran Anda.');

        if ($lowStockMessages !== []) {
            $response->with('lowStockAlert', implode(' ', $lowStockMessages));
        }

        return $response;
    }

    public function index(Request $request): View
    {
        $query = PaymentTransaction::with('sale.user')->latest();

        if ($request->filled('status')) {
            $query->status((string) $request->input('status'));
        }

        if ($request->filled('method')) {
            $query->where('method', (string) $request->input('method'));
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->input('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->input('to'));
        }

        if ($request->filled('search')) {
            $search = '%'.$request->input('search').'%';
            $query->where(function ($query) use ($search): void {
                $query->where('payment_number', 'like', $search)
                    ->orWhere('reference', 'like', $search)
                    ->orWhereHas('sale', function ($saleQuery) use ($search): void {
                        $saleQuery->where('invoice_number', 'like', $search)
                            ->orWhere('customer_name', 'like', $search);
                    });
            });
        }

        $stats = [
            'all' => PaymentTransaction::count(),
            'pending' => PaymentTransaction::status(PaymentTransaction::STATUS_PENDING)->count(),
            'success' => PaymentTransaction::status(PaymentTransaction::STATUS_SUCCESS)->count(),
            'failed' => PaymentTransaction::status(PaymentTransaction::STATUS_FAILED)->count(),
            'expired' => PaymentTransaction::status(PaymentTransaction::STATUS_EXPIRED)->count(),
            'success_amount' => PaymentTransaction::status(PaymentTransaction::STATUS_SUCCESS)->sum('amount'),
        ];

        return view('payments.index', [
            'payments' => $query->paginate(15)->withQueryString(),
            'stats' => $stats,
            'methods' => config('payments.methods', []),
        ]);
    }

    public function show(PaymentTransaction $payment): View
    {
        return view('payments.show', [
            'payment' => $payment->load(['sale.details.lamp', 'sale.user', 'verifiedBy']),
            'isAdmin' => auth()->user()?->role === 'admin',
        ]);
    }

    public function status(PaymentTransaction $payment): JsonResponse
    {
        return response()->json([
            'status' => $payment->status,
            'status_label' => $payment->statusLabel(),
            'paid_at' => $payment->paid_at?->toIso8601String(),
        ]);
    }

    public function sync(PaymentTransaction $payment): RedirectResponse
    {
        if (! $payment->isPending()) {
            return back()->with('error', 'Status pembayaran ini sudah final.');
        }

        if ($payment->gateway === 'manual') {
            return back()->with('error', 'Pembayaran manual diverifikasi oleh administrator.');
        }

        try {
            $gatewayStatus = $this->gateways->for($payment->gateway)->fetchStatus($payment);
        } catch (Throwable $exception) {
            Log::warning('Sinkronisasi status pembayaran gagal', ['message' => $exception->getMessage()]);

            return back()->with('error', 'Gagal menghubungi gateway pembayaran.');
        }

        if ($gatewayStatus === null) {
            return back()->with('error', 'Gateway belum mengembalikan status untuk transaksi ini.');
        }

        $this->processor->applyStatus($payment, $gatewayStatus, ['source' => 'gateway_sync']);

        return back()->with('success', 'Status pembayaran berhasil disinkronkan.');
    }

    public function confirm(PaymentTransaction $payment, Request $request): RedirectResponse
    {
        abort_unless(auth()->user()?->role === 'admin', 403, 'Hanya administrator yang dapat memverifikasi pembayaran.');

        $note = $request->validate([
            'verification_note' => ['nullable', 'string', 'max:255'],
        ])['verification_note'] ?? null;

        $this->processor->applyStatus(
            $payment,
            PaymentTransaction::STATUS_SUCCESS,
            ['source' => 'manual_verification'],
            auth()->user(),
            $note
        );

        return back()->with('success', 'Pembayaran ditandai berhasil.');
    }

    public function fail(PaymentTransaction $payment, Request $request): RedirectResponse
    {
        abort_unless(auth()->user()?->role === 'admin', 403, 'Hanya administrator yang dapat memverifikasi pembayaran.');

        $note = $request->validate([
            'verification_note' => ['nullable', 'string', 'max:255'],
        ])['verification_note'] ?? null;

        $this->processor->applyStatus(
            $payment,
            PaymentTransaction::STATUS_FAILED,
            ['source' => 'manual_verification'],
            auth()->user(),
            $note
        );

        return back()->with('success', 'Pembayaran ditandai gagal dan stok dikembalikan.');
    }

    public function report(Request $request): View
    {
        $start = $request->input('start_date') ?: now()->startOfMonth()->toDateString();
        $end = $request->input('end_date') ?: now()->toDateString();

        $payments = PaymentTransaction::with('sale')
            ->whereBetween('created_at', [$start.' 00:00:00', $end.' 23:59:59'])
            ->latest()
            ->get();

        $successfulPayments = $payments->where('status', PaymentTransaction::STATUS_SUCCESS);

        $byStatus = $payments->groupBy('status')->map->count();
        $byMethod = $payments->groupBy('method')->map(fn ($items) => [
            'count' => $items->count(),
            'success_amount' => $items->where('status', PaymentTransaction::STATUS_SUCCESS)->sum('amount'),
        ]);

        return view('payments.report', [
            'payments' => $payments,
            'byStatus' => $byStatus,
            'byMethod' => $byMethod,
            'successAmount' => (float) $successfulPayments->sum('amount'),
            'transactionCount' => $payments->count(),
            'start' => $start,
            'end' => $end,
            'methods' => config('payments.methods', []),
        ]);
    }
}
