<?php

namespace App\Exports;

use App\Models\MasterItem;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MasterItemsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return MasterItem::orderBy('id')->get();
    }

    // Header sesuai permintaan: No, Nama Kategori, Nama Items, Nama Supplier, Harga, Laba, Harga Jual
    public function headings(): array
    {
        return [
            'No',
            'Nama Kategori',
            'Nama Items',
            'Nama Supplier',
            'Harga',
            'Laba',
            'Harga Jual',
        ];
    }

    public function map($item): array
    {
        $harga_jual = round($item->harga_beli + $item->harga_beli * $item->laba / 100);

        return [
            $item->id,
            $item->jenis,
            $item->nama,
            $item->supplier,
            $item->harga_beli,
            $item->laba,
            $harga_jual,
        ];
    }
}