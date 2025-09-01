<?php

namespace App\Http\Controllers;

use App\Http\Requests\Fault as RequestFault;
use Barryvdh\DomPDF\Facade\PDF;
use App\Models\Fault;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FaultController extends Controller
{
    private $item;
    private $fault;

    public function __construct(Item $item, Fault $fault)
    {
        $this->item = $item;
        $this->fault = $fault;

        // Semua method butuh login
        $this->middleware(['auth']);

        // Admin & Superadmin bisa akses semua method
        $this->middleware('checkRole:admin,superadmin');
    }

    /**
     * Form tambah barang rusak
     */
    public function create()
    {
        $goodItems = $this->item->goodCondition()
            ->select('id', 'kode_inventaris_barang', 'nama_barang', 'kategori_id')
            ->get();

        return view('dashboard.fault.add', [
            'datas' => $goodItems,
        ]);
    }

    /**
     * Daftar barang rusak
     */
    public function index()
    {
        $faultyItems = $this->fault->orderBy('id', 'desc')->paginate(15);

        return view('dashboard.fault.index', [
            'datas' => $faultyItems,
        ]);
    }

    /**
     * Simpan barang rusak baru
     */
    public function store(RequestFault $request)
    {
        $request->validate([
            'kode_barang' => 'required|exists:data_barang,kode_inventaris_barang',
        ]);

        $dataItem = $this->item->getDataByCode($request->kode_barang);

        if (!$dataItem) {
            return back()->withErrors(['kode_barang' => 'Barang tidak ditemukan'])->withInput();
        }

        if ($dataItem->kondisi !== 'baik') {
            return back()->withErrors(['kode_barang' => 'Barang ini tidak dalam kondisi baik'])->withInput();
        }

        if ($this->fault->where('kode_barang', $dataItem->kode_inventaris_barang)->exists()) {
            return back()->withErrors(['kode_barang' => 'Barang ini sudah tercatat sebagai rusak'])->withInput();
        }

        DB::transaction(function() use ($dataItem) {
            $this->fault->create([
                'name' => $dataItem->nama_barang,
                'jenis_barang' => $dataItem->kategori_id,
                'kondisi' => 'rusak',
                'kode_barang' => $dataItem->kode_inventaris_barang,
            ]);

            $this->item->updateData($dataItem->id, ['kondisi' => 'rusak']);
        });

        return redirect()->route('fault.index')->with('Pesan', 'Data sukses dikirim');
    }

    /**
     * Form edit barang rusak
     */
    public function edit(Fault $fault)
    {
        $goodItems = $this->item->goodCondition()
            ->select('id', 'kode_inventaris_barang', 'nama_barang', 'kategori_id')
            ->get();

        return view('dashboard.fault.edit', [
            'fault' => $fault,
            'datas' => $goodItems,
        ]);
    }

    /**
     * Update barang rusak
     */
    public function update(RequestFault $request, Fault $fault)
    {
        $request->validate([
            'kode_barang' => 'required|exists:data_barang,kode_inventaris_barang',
        ]);

        $dataItem = $this->item->getDataByCode($request->kode_barang);

        if (!$dataItem) {
            return back()->withErrors(['kode_barang' => 'Barang tidak ditemukan'])->withInput();
        }

        DB::transaction(function() use ($fault, $dataItem) {
            $fault->update([
                'name' => $dataItem->nama_barang,
                'jenis_barang' => $dataItem->kategori_id,
                'kode_barang' => $dataItem->kode_inventaris_barang,
            ]);

            $this->item->updateData($dataItem->id, ['kondisi' => 'rusak']);
        });

        return redirect()->route('fault.index')->with('Pesan', 'Data berhasil diupdate');
    }

    /**
     * Hapus barang rusak
     */
    public function destroy(Fault $fault)
    {
        DB::transaction(function() use ($fault) {
            $item = $this->item->getDataByCode($fault->kode_barang);
            if ($item) {
                $this->item->updateData($item->id, ['kondisi' => 'baik']);
            }

            $fault->delete();
        });

        return redirect()->route('fault.index')->with('Pesan', 'Data berhasil dihapus');
    }

    /**
     * Download PDF daftar barang rusak
     */
    public function downloadPdf()
    {
        $faultyItems = $this->fault->orderBy('id', 'desc')->get();

        $pdf = PDF::loadView('dashboard.fault.exportpdf', [
            'data' => $faultyItems,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('data-barang-rusak.pdf');
    }
}
