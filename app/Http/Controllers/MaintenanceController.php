<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\Item;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MaintenanceController extends Controller
{
    /**
     * Menampilkan daftar maintenance dengan pencarian, filter status, dan pagination
     */
    public function index(Request $request)
    {
        $query = Maintenance::with('item')->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('vendor_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'ongoing') {
                $query->where(function ($q) {
                    $q->whereNull('end_date')
                      ->orWhere('end_date', '>=', Carbon::today());
                });
            } elseif ($request->status === 'completed') {
                $query->where('end_date', '<', Carbon::today());
            }
        }

        $maintenances = $query->paginate(10)->appends($request->query());

        return view('maintenance.index', compact('maintenances'));
    }

    /**
     * Form untuk menambah maintenance baru
     */
    public function create()
    {
        $items = Item::all();
        return view('maintenance.create', compact('items'));
    }

    /**
     * Optional form create dengan item spesifik
     */
    public function createFromItem(Item $item)
    {
        $items = Item::all();
        return view('maintenance.create', compact('items', 'item'));
    }

    /**
     * Simpan data maintenance baru ke database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id'     => 'required|exists:data_barang,id',
            'title'       => 'required|string|max:255',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'vendor_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $maintenance = Maintenance::create($validated);

        $this->updateItemCondition($validated['item_id'], $validated['end_date']);

        return redirect()->route('maintenance.index')
            ->with('success', 'Data maintenance berhasil disimpan dan status barang diperbarui.');
    }

    /**
     * Form edit data maintenance
     */
    public function edit(Maintenance $maintenance)
    {
        $items = Item::all();
        return view('maintenance.edit', compact('maintenance', 'items'));
    }

    /**
     * Update data maintenance yang sudah ada
     */
    public function update(Request $request, Maintenance $maintenance)
    {
        $validated = $request->validate([
            'item_id'     => 'required|exists:data_barang,id',
            'title'       => 'required|string|max:255',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'vendor_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $maintenance->update($validated);

        $this->updateItemCondition($validated['item_id'], $validated['end_date']);

        return redirect()->route('maintenance.index')
            ->with('success', 'Data maintenance berhasil diperbarui dan status barang diperbarui.');
    }

    /**
     * Hapus data maintenance
     */
    public function destroy(Maintenance $maintenance)
    {
        $itemId = $maintenance->item_id;

        $maintenance->delete();

        if ($itemId) {
            // Cek apakah masih ada maintenance ongoing untuk item ini
            $ongoing = Maintenance::where('item_id', $itemId)
                ->where(function ($q) {
                    $q->whereNull('end_date')
                      ->orWhere('end_date', '>=', Carbon::today());
                })
                ->exists();

            // Jika tidak ada lagi maintenance ongoing, set kondisi jadi 'baik'
            if (!$ongoing) {
                Item::where('id', $itemId)->update(['kondisi' => 'baik']);
            }
        }

        return redirect()->route('maintenance.index')
            ->with('success', 'Data maintenance berhasil dihapus dan status barang diperbarui.');
    }

    /**
     * Update kondisi barang berdasarkan end_date maintenance
     */
    private function updateItemCondition($itemId, $endDate)
    {
        $today = Carbon::today();
        $status = 'baik';

        if (empty($endDate)) {
            $status = 'sedang maintenance';
        } else {
            $endDateParsed = Carbon::parse($endDate);
            if ($today->lessThanOrEqualTo($endDateParsed)) {
                $status = 'sedang maintenance';
            }
        }

        Item::where('id', $itemId)->update(['kondisi' => $status]);
    }

    /**
     * Menampilkan riwayat maintenance berdasarkan item_id
     */
    public function history($itemId)
    {
        $maintenances = Maintenance::where('item_id', $itemId)
            ->orderBy('start_date', 'desc')
            ->get();

        $item = Item::find($itemId);

        if (!$item) {
            return redirect()->route('maintenance.index')->with('error', 'Item tidak ditemukan.');
        }

        return view('maintenance.history', compact('maintenances', 'item'));
    }
}
   