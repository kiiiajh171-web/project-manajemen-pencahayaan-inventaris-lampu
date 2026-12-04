<?php

namespace App\Http\Controllers;

use App\Models\PaymentTransaction;
use App\PaymentGatewayResolver;
use App\PaymentProcessor;
use App\PaymentVerificationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class PaymentWebhookController extends Controller
{
    public function __construct(
        private readonly PaymentGatewayResolver $gateways,
        private readonly PaymentProcessor $processor,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $driver = (string) $request->query('gateway', config('payments.driver', 'manual'));

        if (! array_key_exists($driver, $this->gateways->drivers())) {
            return response()->json(['message' => 'Gateway tidak dikenal.'], 400);
        }

        try {
            $event = $this->gateways->for($driver)->parseWebhook($request);
        } catch (PaymentVerificationException $exception) {
            Log::warning('Webhook pembayaran ditolak', [
                'gateway' => $driver,
                'message' => $exception->getMessage(),
            ]);

            return response()->json(['message' => $exception->getMessage()], 401);
        } catch (Throwable $exception) {
            Log::error('Webhook pembayaran gagal diproses', [
                'gateway' => $driver,
                'message' => $exception->getMessage(),
            ]);

            return response()->json(['message' => 'Webhook gagal diproses.'], 500);
        }

        if ($event === null) {
            return response()->json(['message' => 'Format webhook tidak dikenal.'], 422);
        }

        $payment = PaymentTransaction::query()
            ->where('reference', $event['reference'])
            ->first();

        if ($payment === null) {
            Log::warning('Webhook pembayaran untuk transaksi tidak ditemukan', [
                'gateway' => $driver,
                'reference' => $event['reference'],
            ]);

            return response()->json(['message' => 'Transaksi tidak ditemukan.'], 404);
        }

        $this->processor->applyStatus($payment, $event['status'], $event['payload']);

        return response()->json([
            'message' => 'Webhook diproses.',
            'status' => $payment->fresh()?->status,
        ]);
    }
}
