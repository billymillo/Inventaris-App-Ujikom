<?php

namespace App\Http\Controllers;
use App\Models\Lending;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LendingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Memulai query dengan eager loading 'item'
        $query = Lending::with('item')->where('presence', 1);
        if ($request->has('item_id')) {
            $query->where('item_id', $request->item_id);
        }
        $lendings = $query->get();
        return view('lendings.index', compact('lendings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $items = Item::where('presence', 1)->get(); // Ambil kategori yang aktif
        return view('lendings.create', compact('items'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        // 1. Validasi Input Dasar
        $request->validate([
            'borrower' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.total' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        // 2. Cek Stok Secara Manual
        $stokErrors = [];
        foreach ($request->items as $index => $itemData) {
            $item = Item::find($itemData['item_id']);
            if ($item && $item->total < $itemData['total']) {
                // Simpan pesan error ke dalam array dengan format input Laravel
                $stokErrors["items.{$index}.total"] = "Stok {$item->name} hanya sisa {$item->total}!";
            }
        }

        // 3. Jika ada error stok, lempar balik ke halaman sebelumnya
        if (!empty($stokErrors)) {
            return back()->withErrors($stokErrors)->withInput();
        }

        // 4. Jika semua oke, baru jalankan transaksi database
        DB::transaction(function () use ($request) {
            foreach ($request->items as $itemData) {
                $item = Item::findOrFail($itemData['item_id']);
                
                Lending::create([
                    'borrower' => $request->borrower,
                    'item_id' => $itemData['item_id'],
                    'total' => $itemData['total'],
                    'description' => $request->description,
                    'presence' => 1,
                ]);

                $item->increment('lending', 1);
                $item->decrement('total', $itemData['total']);
            }
        });

        return redirect()->route('lendings.index')->with('success', 'Peminjaman berhasil!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|string|in:borrowed,returned',
        ]);

        $lendings = Lending::findOrFail($id);

        if ($lendings->status !== 'returned' && $request->status === 'returned') {
            $item = Item::find($lendings->item_id);
            if ($item) {
                $item->update([
                    'total' => $item->total + $lendings->total, // Tambah kembali stoknya
                    'lending' => $item->lending > 0 ? $item->lending - 1 : 0 
                ]);
            }
        }
        $lendings->update([
            'status' => $request->status,
        ]);
        return redirect()->route('lendings.index')->with('success', 'Barang Telah Kembali Dibalikan!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lendings = Lending::findOrFail($id);
        if ($lendings->status !== 'returned') {
            $item = Item::find($lendings->item_id);
            if ($item) {
                $item->update([
                    'total' => $item->total + $lendings->total // Tambah kembali stoknya
                ]);
            }
        }
        $lendings->update(['presence' => 0]);

        return redirect()->route('lendings.index')->with('success', 'Barang berhasil dinonaktifkan!');
    }
}

