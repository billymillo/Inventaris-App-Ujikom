<?php

namespace App\Exports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ItemsExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * Ambil koleksi data
    */
    public function collection()
    {
        // Ambil barang yang aktif (presence 1) beserta relasi kategorinya
        return Item::with('category')->where('presence', 1)->get();
    }

    /**
    * Tentukan Judul Kolom di Excel
    */
    public function headings(): array
    {
        return [
            'ID',
            'Kategori',
            'Nama Barang',
            'Total',
            'Dalam Perbaikan (Repair)',
            'Last Update',
        ];
    }

    /**
    * Map data agar sesuai dengan kolom (opsional tapi disarankan)
    */
    public function map($item): array
    {
        return [
            $item->id,
            $item->category->name ?? 'Tanpa Kategori',
            $item->name,
            $item->total,
            $item->repair ?? 0,
            $item->updated_at,
        ];
    }
}