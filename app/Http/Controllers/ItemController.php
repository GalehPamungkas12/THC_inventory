<?php

namespace App\Http\Controllers;

use App\Http\Requests\ItemRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ItemController extends Controller
{
    protected $category;
    protected $item;

    public function __construct(Category $category, Item $item)
    {
        $this->category = $category;
        $this->item = $item;
        $this->middleware(['auth', 'verified'])->except(['indexPublic']);
    }

    // Halaman publik (guest)
    public function indexPublic(Request $request)
    {
        $query = $this->item->with('kategori')->where('status', 'tersedia');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_inventaris_barang', 'like', "%{$search}%")
                  ->orWhere('nama_barang', 'like', "%{$search}%");
            });
        }

        $items = $query->latest()->paginate(15);
        return view('public.guest', compact('items'));
    }

    // Halaman dashboard (admin/user)
    public function index(Request $request)
    {
        $query = $this->item->with('kategori');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_inventaris_barang', 'like', "%{$search}%")
                  ->orWhere('nama_barang', 'like', "%{$search}%");
            });
        }

        $items = $query->latest()->paginate(15);
        return view('dashboard.item.index', ['datas' => $items]);
    }

    public function create()
    {
        $categories = $this->category->all();
        return view('dashboard.item.create', compact('categories'));
    }

    public function store(ItemRequest $request)
    {
        $data = $request->validated();
        $this->item->create($data);

        return redirect()->route('item.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $item = $this->item->findOrFail($id);
        $categories = $this->category->all();
        return view('dashboard.item.edit', compact('item', 'categories'));
    }

    public function update(ItemRequest $request, $id)
    {
        $item = $this->item->findOrFail($id);
        $data = $request->validated();
        $item->update($data);

        return redirect()->route('item.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = $this->item->findOrFail($id);
        $item->delete();

        return redirect()->route('item.index')->with('success', 'Barang berhasil dihapus.');
    }

    public function download()
    {
        $items = $this->item->with('kategori')->get();
        $pdf = Pdf::loadView('dashboard.item.pdf', compact('items'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('data_barang.pdf');
    }

    public function show($id)
    {
        $item = $this->item->with('kategori')->findOrFail($id);
        return view('dashboard.item.show', compact('item'));
    }
}
