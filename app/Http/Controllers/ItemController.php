<?php

namespace App\Http\Controllers;
use App\Models\Item;
use App\Models\Category;
use App\Exports\ItemsExport;
use Maatwebsite\Excel\Facades\Excel;

use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::with('category')->where('presence', 1)->get();      
        return view('items.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('presence', 1)->get(); // Ambil kategori yang aktif
        return view('items.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'total' => 'required|integer|min:0'
        ]);

        \DB::transaction(function () use ($request) {
            Item::create($request->all());

            $category = Category::find($request->category_id);
            if ($category) {
                $category->increment('total_items', 1); 
                $category->increment('total_lending', 1);
            }
        });

        return redirect()->route('items.index')->with('success', 'Barang berhasil ditambahkan dan data kategori sinkron!');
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

        $items = Item::findOrFail($id);
        $categories = Category::where('presence', 1)->get();

        return view('items.edit', compact('items', 'categories'));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'total' => 'required|integer|min:0',
            'repair' => 'nullable|integer|min:0' // Tambahkan validasi repair
        ]);

        $item = Item::findOrFail($id);
        $item->update($request->except('repair'));

        if ($request->filled('repair') && $request->repair > 0) {
            $item->increment('repair', $request->repair);
        }

        return redirect()->route('items.index')->with('success', 'Barang berhasil diperbarui dan stok repair ditambahkan!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $items = Item::findOrFail($id);
        $items->update(['presence' => 0]);

        return redirect()->route('items.index')->with('success', 'Barang berhasil dinonaktifkan!');
    }

    public function exportExcel()
    {
        return Excel::download(new ItemsExport, 'daftar-barang-inventaris.xlsx');
    }
}
