<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Lamp;
use App\Models\PaymentTransaction;
use App\Models\Sale;
use App\Models\Supplier;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function login(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function dashboard(): View
    {
        $today = now()->toDateString();
        $monthlyLabels = collect([
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ]);

        $monthlySales = $this->monthlyTotalsByStatus('completed');
        $pendingMonthlySales = $this->monthlyTotalsByStatus('pending');

        $pendingSales = Sale::where('status', 'pending');
        $pendingToday = (clone $pendingSales)->whereDate('sale_date', $today);

        return view('admin.dashboard', [
            'totalLamp' => Lamp::count(),
            'totalStock' => (int) Lamp::sum('stock'),
            'todaySales' => Sale::whereDate('sale_date', $today)->where('status', 'completed')->count(),
            'todayRevenue' => (float) Sale::whereDate('sale_date', $today)->where('status', 'completed')->sum('total'),
            'todayPendingCount' => (int) $pendingToday->count(),
            'todayPendingAmount' => (float) $pendingToday->sum('total'),
            'totalSupplier' => Supplier::count(),
            'pendingPayments' => PaymentTransaction::status(PaymentTransaction::STATUS_PENDING)->count(),
            'pendingSalesCount' => (int) $pendingSales->count(),
            'pendingSalesAmount' => (float) $pendingSales->sum('total'),
            'paidTodayAmount' => (float) PaymentTransaction::status(PaymentTransaction::STATUS_SUCCESS)
                ->whereDate('paid_at', $today)
                ->sum('amount'),
            'paymentTerbaru' => PaymentTransaction::with('sale')->latest()->take(5)->get(),
            'totalKategori' => Category::count(),
            'totalMerk' => Lamp::distinct('brand')->count('brand'),
            'lowStockCount' => Lamp::lowStock()->count(),
            'lowStock' => Lamp::lowStock()->with('category')->orderBy('stock')->take(5)->get(),
            'lampTerbaru' => Lamp::with('category')->latest()->take(5)->get(),
            'salesTerbaru' => Sale::with('user')->latest('sale_date')->take(5)->get(),
            'monthlyLabels' => $monthlyLabels,
            'monthlySales' => $monthlySales,
            'pendingMonthlySales' => $pendingMonthlySales,
            'completedSalesThisYear' => (float) $monthlySales->sum(),
        ]);
    }

    /**
     * @return Collection<int, float>
     */
    private function monthlyTotalsByStatus(string $status): Collection
    {
        $monthlyTotals = Sale::whereYear('sale_date', now()->year)
            ->where('status', $status)
            ->get(['sale_date', 'total'])
            ->groupBy(fn (Sale $sale) => $sale->sale_date->month)
            ->map(fn ($sales) => (float) $sales->sum('total'));

        return collect(range(1, 12))
            ->mapWithKeys(fn (int $month) => [$month => (float) ($monthlyTotals->get($month, 0))]);
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginField = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([
            $loginField => $credentials['login'],
            'password' => $credentials['password'],
        ])) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->with('error', 'Username atau password salah!')->onlyInput('login');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
