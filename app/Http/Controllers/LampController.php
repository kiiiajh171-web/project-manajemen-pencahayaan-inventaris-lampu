<?php

namespace App\Http\Controllers;

use App\Http\Requests\LampRequest;
use App\Models\Category;
use App\Models\Lamp;
use App\Models\Supplier;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LampController extends Controller
{
    public function index(Request $request): View
    {
        $lamps = Lamp::with(['category', 'supplier'])
            ->search($request->string('search')->toString())
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->category_id))
            ->when($request->filled('supplier_id'), fn ($q) => $q->where('supplier_id', $request->supplier_id))
            ->when($request->boolean('low_stock'), fn ($q) => $q->lowStock())
            ->when($request->input('sort') === 'name', fn ($q) => $q->orderBy('name'), fn ($q) => $q->latest())
            ->paginate(10)
            ->withQueryString();

        return view('lamps.index', [
            'lamps' => $lamps,
            'categories' => Category::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
            'totalLamp' => Lamp::count(),
            'totalMerk' => Lamp::distinct('brand')->count('brand'),
            'totalKategori' => Category::count(),
            'lowStockCount' => Lamp::lowStock()->count(),
        ]);
    }

    public function create(): View
    {
        return view('lamp.create', [
            'categories' => Category::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function store(LampRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('lamps', 'public');
        }

        Lamp::create($data);

        return redirect()->route('lamps.index')->with('success', 'Lampu berhasil ditambahkan.');
    }

    public function show(Lamp $lamp): View
    {
        return view('lamp.show', [
            'lamp' => $lamp->load(['category', 'supplier']),
            'recentTransactions' => $lamp->stockTransactions()->with('user')->take(5)->get(),
        ]);
    }

    public function edit(Lamp $lamp): View
    {
        return view('lamp.edit', [
            'lamp' => $lamp,
            'categories' => Category::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function update(LampRequest $request, Lamp $lamp): RedirectResponse
    {
        $data = $request->validated();
        $oldPhoto = $lamp->photo;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('lamps', 'public');
        }

        DB::transaction(fn () => $lamp->update($data));

        if (! empty($data['photo']) && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()->route('lamps.index')->with('success', 'Lampu berhasil diperbarui.');
    }

    public function destroy(Lamp $lamp): RedirectResponse
    {
        if ($lamp->saleDetails()->exists()) {
            return back()->with('error', 'Lampu tidak dapat dihapus karena sudah memiliki riwayat penjualan.');
        }

        DB::transaction(function () use ($lamp) {
            if ($lamp->photo) {
                Storage::disk('public')->delete($lamp->photo);
            }

            $lamp->delete();
        });

        return redirect()->route('lamps.index')->with('success', 'Lampu berhasil dihapus.');
    }

    public function compare(Request $request): View
    {
        $ids = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:4'],
            'ids.*' => ['integer', 'exists:lamps,id'],
        ])['ids'];

        $lamps = Lamp::whereIn('id', $ids)->with(['category', 'supplier'])->get();

        return view('lamp.compare', ['lamp' => $lamps, 'lamps' => $lamps]);
    }
}
