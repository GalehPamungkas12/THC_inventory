<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\LoanCreatedNotification;
use Barryvdh\DomPDF\Facade\Pdf; // ✅ untuk export PDF
use Carbon\Carbon;

class LoanController extends Controller
{
    private $item;
    private $loan;

    public function __construct(Item $item, Loan $loan)
    {
        $this->item = $item;
        $this->loan = $loan;
        $this->middleware('auth');
    }

    /**
     * Form buat pinjaman (khusus admin/superadmin).
     */
    public function create()
    {
        $items = $this->item->where('status', 'tersedia')->get();
        $karyawans = Karyawan::all();
        return view('dashboard.loan.create', compact('items', 'karyawans'));
    }

    /**
     * Simpan peminjaman baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'email_karyawan'  => 'required|email|exists:karyawan,email',
            'kode_barang'     => 'required|array',
            'kode_barang.*'   => 'exists:data_barang,kode_inventaris_barang',
            'tanggal_mulai'   => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $karyawan = Karyawan::where('email', $request->email_karyawan)->first();
        $barangDipinjam = [];

        foreach ($request->kode_barang as $kodeBarang) {
            $item = $this->item->where('kode_inventaris_barang', $kodeBarang)->first();
            if (!$item || $item->status !== 'tersedia') continue;

            $loan = $this->loan->create([
                'karyawan_id'     => $karyawan->id,
                'peminjam'        => $karyawan->email,
                'user_id'         => Auth::id(),
                'kode_barang'     => $item->kode_inventaris_barang,
                'name'            => $item->nama_barang,
                'kondisi'         => $item->kondisi,
                'status'          => 'dipinjam',
                'tersedia'        => 'tidak',
                'tanggal_pinjam'  => $request->tanggal_mulai,
                'tanggal_kembali' => $request->tanggal_kembali,
            ]);

            $item->update(['status' => 'dipinjam']);
            $barangDipinjam[] = $item->nama_barang . ' (' . $item->kode_inventaris_barang . ')';
        }

        if (count($barangDipinjam) > 0) {
            $karyawan->notify(new LoanCreatedNotification(
                $barangDipinjam,
                $request->tanggal_mulai,
                $request->tanggal_kembali
            ));
        }

        return redirect()->route('loan.index')
            ->with('message', 'Data peminjaman berhasil disimpan dan email notifikasi dikirim.');
    }

    /**
     * Tampilkan semua data peminjaman (semua role bisa lihat).
     */
    public function index(Request $request)
    {
        $query = $this->loan->with(['item', 'karyawan', 'user']);

        // 🔍 Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('peminjam', 'like', "%$search%")
                  ->orWhere('name', 'like', "%$search%")
                  ->orWhereHas('karyawan', function ($q2) use ($search) {
                      $q2->where('nama_lengkap', 'like', "%$search%");
                  });
            });
        }

        // 📌 Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 📅 Filter tanggal pinjam
        if ($request->filled('tanggal_pinjam')) {
            $query->whereDate('tanggal_pinjam', $request->tanggal_pinjam);
        }

        $datas = $query->orderBy('tanggal_pinjam', 'desc')->get();

        // Grouping berdasarkan peminjam + tanggal pinjam
        $grouped = $datas->groupBy(function ($loan) {
            return $loan->peminjam . '_' . Carbon::parse($loan->tanggal_pinjam)->format('Y-m-d');
        });

        return view('dashboard.loan.index', compact('grouped'));
    }

    /**
     * Verifikasi peminjaman.
     */
    public function verify($id)
    {
        $loan = $this->loan->findOrFail($id);
        $item = $this->item->where('kode_inventaris_barang', $loan->kode_barang)->first();

        if ($item) {
            $item->update(['status' => 'dipinjam']);
        }

        $loan->update([
            'status'   => 'dipinjam',
            'tersedia' => 'tidak'
        ]);

        return redirect()->route('loan.index')->with('message', 'Peminjaman berhasil diverifikasi.');
    }

    /**
     * Form cari pengembalian by email.
     */
    public function kembaliEmailForm()
    {
        return view('dashboard.loan.kembali_email');
    }

    /**
     * Cari barang dipinjam berdasarkan email karyawan.
     */
    public function kembaliByEmail(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:karyawan,email']);
        $karyawan = Karyawan::where('email', $request->email)->first();

        $loans = $this->loan
            ->where('karyawan_id', $karyawan->id)
            ->where('status', 'dipinjam')
            ->get();

        if ($loans->isEmpty()) {
            return back()->with('error', 'Tidak ada barang dipinjam.');
        }

        return view('dashboard.loan.kembali_list', compact('karyawan', 'loans'));
    }

    /**
     * Proses pengembalian barang.
     */
    public function return(Request $request)
    {
        $request->validate([
            'id'              => 'required|exists:peminjaman_barang,id',
            'kondisi_kembali' => 'nullable|string|max:255',
        ]);

        $loan = $this->loan->findOrFail($request->id);

        $loan->update([
            'status'          => 'dikembalikan',
            'tersedia'        => 'selesai',
            'tanggal_kembali' => now(),
            'kondisi_kembali' => $request->kondisi_kembali ?? null,
        ]);

        $item = $this->item->where('kode_inventaris_barang', $loan->kode_barang)->first();
        if ($item) {
            $item->update(['status' => 'tersedia']);
        }

        return redirect()->route('loan.kembali.email')
            ->with('message', 'Pengembalian barang berhasil diproses.');
    }

    /**
     * Menyelesaikan pengembalian (status final).
     */
    public function completeReturn($id)
    {
        $loan = $this->loan->findOrFail($id);
        $loan->update([
            'status'   => 'selesai',
            'tersedia' => 'selesai'
        ]);

        return redirect()->route('loan.index')
            ->with('message', 'Pengembalian barang berhasil diselesaikan.');
    }

    /**
     * Export PDF peminjaman berdasarkan bulan & tahun.
     */
    public function exportPdf(Request $request)
    {
        $month = (int)($request->get('month', now()->month));
        $year  = (int)($request->get('year',  now()->year));

        if ($month < 1 || $month > 12) {
            $month = now()->month;
        }
        if ($year < 2000 || $year > (int)now()->format('Y') + 2) {
            $year = now()->year;
        }

        $loans = $this->loan
            ->with(['item','karyawan','user'])
            ->whereMonth('tanggal_pinjam', $month)
            ->whereYear('tanggal_pinjam', $year)
            ->orderBy('tanggal_pinjam', 'asc')
            ->get();

        $monthNames = [
            1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
            7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
        ];
        $periode = ($monthNames[$month] ?? $month) . ' ' . $year;

        $totalPeminjaman = $loans->count();
        $totalPeminjam   = $loans->groupBy('peminjam')->count();

        $pdf = Pdf::loadView('dashboard.loan.export_pdf', [
            'loans'            => $loans,
            'periode'          => $periode,
            'month'            => $month,
            'year'             => $year,
            'totalPeminjaman'  => $totalPeminjaman,
            'totalPeminjam'    => $totalPeminjam,
        ])->setPaper('a4', 'portrait');

        $filename = 'Laporan_Peminjaman_' . $year . '_' . str_pad($month, 2, '0', STR_PAD_LEFT) . '.pdf';
        return $pdf->download($filename);
    }
}
