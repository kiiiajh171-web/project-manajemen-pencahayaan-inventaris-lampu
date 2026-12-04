<?php

namespace App\Http\Controllers;

use App\Models\Lamp;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\StockTransaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->start_date ?: now()->startOfMonth()->toDateString();
        $end = $request->end_date ?: now()->toDateString();

        $sales = Sale::with('details')
            ->where('status', 'completed')
            ->whereBetween('sale_date', [$start.' 00:00:00', $end.' 23:59:59'])
            ->latest('sale_date')
            ->get();

        $pendingSales = Sale::with('details')
            ->where('status', 'pending')
            ->whereBetween('sale_date', [$start.' 00:00:00', $end.' 23:59:59'])
            ->latest('sale_date')
            ->get();

        $stockTransactions = StockTransaction::with('lamp')
            ->whereBetween('transaction_date', [$start.' 00:00:00', $end.' 23:59:59'])
            ->latest('transaction_date')
            ->get();

        $bestSelling = SaleDetail::selectRaw('lamp_id, SUM(quantity) as total_quantity, SUM(subtotal) as revenue')
            ->whereHas('sale', function ($query) use ($start, $end) {
                $query->where('status', 'completed')
                    ->whereBetween('sale_date', [$start.' 00:00:00', $end.' 23:59:59']);
            })
            ->with('lamp')
            ->groupBy('lamp_id')
            ->orderByDesc('total_quantity')
            ->take(10)
            ->get();

        return view('reports.index', [
            'sales' => $sales,
            'pendingSales' => $pendingSales,
            'completedCount' => $sales->count(),
            'completedRevenue' => (float) $sales->sum('total'),
            'pendingCount' => $pendingSales->count(),
            'pendingAmount' => (float) $pendingSales->sum('total'),
            'stockTransactions' => $stockTransactions,
            'bestSelling' => $bestSelling,
            'start' => $start,
            'end' => $end,
        ]);
    }

    public function stock()
    {
        $lamps = Lamp::with('category')->orderBy('name')->get();

        return view('reports.stock', compact('lamps'));
    }
}
