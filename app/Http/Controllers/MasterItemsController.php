<?php

namespace App\Http\Controllers;

use App\Models\MasterItem;
use Illuminate\Http\Request;

class MasterItemsController extends Controller
{
    public function index()
    {
        $data = MasterItem::orderBy('id')->get();
        return view('master_items.index.index', compact('data'));
    }

    public function search(Request $request)
    {
         $data_search = MasterItem::query();
        if (!empty($request->kode)) $data_search->where('kode', $request->kode);
        if (!empty($request->nama)) $data_search->where('nama', 'LIKE', '%' . $request->nama . '%');
        if (!empty($request->hargamin)) $data_search->where('harga_beli', '>=', $request >hargamin);
        if (!empty($request->hargamax)) $data_search->where('harga_beli', '<=', $request > hargamax);
        $data_search = $data_search->select('id','kode','nama','jenis','harga_beli','laba','supplier')->orderBy('id')->get();
        return response()->json(['status' => 200, 'data' => $data_search]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') { $item = new MasterItem; }
        else { $item = MasterItem::findOrFail($id); }
        return view('master_items.form.index', ['item' => $item, 'method' => $method]);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::where('kode', $kode)->first();
        return view('master_items.single.index', $data);
    }
    // Mapping Kode Kategori, karena tidak ada tabel kategori
private function getKodeKategori($jenis)
{
    $map = [
        'Obat' => 'KAT-001',
        'Alkes' => 'KAT-002',
        'Matkes' => 'KAT-003',
        'Umum' => 'KAT-004',
        'ATK' => 'KAT-005',
    ];
    return $map[$jenis] ?? 'KAT-000';
}

// 4. Download PDF per 1 Kategori (per 1 Jenis)
public function downloadPdf($jenis)
{
    $items = MasterItem::where('jenis', $jenis)->orderBy('id')->get();

    if($items->isEmpty()){
        return redirect('master-items')->with('success', 'Tidak ada data untuk kategori ' . $jenis);
    }

    $data = [
        'nama_kategori' => $jenis,
        'kode_kategori' => $this->getKodeKategori($jenis),
        'items' => $items,
        'tanggal_cetak' => now()->format('d-m-Y H:i:s'),
    ];

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('master_items.pdf', $data);
    $pdf->setPaper('A4', 'portrait');

    return $pdf->download('master-items-' . $jenis . '.pdf');
}

// 5. Download Excel semua Master Items
public function downloadExcel()
{
    return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\MasterItemsExport, 'master-items.xlsx');
}

    public function formSubmit(Request $request, $method, $id = 0)
    {
         $validated = $request->validate(['nama' => 'required|string|max:255','harga_beli' => 'required|integer|min:0','laba' => 'required|integer|min:0|max:100','supplier' => 'required|in:Tokopaedi,Bukulapuk,TokoBagas,E Commurz,Blublu','jenis' => 'required|in:Obat,Alkes,Matkes,Umum,ATK']);
        if ($method == 'new') {
            $data_item = new MasterItem;
            $lastId = (int) MasterItem::withTrashed()->max('id');
            $kode = str_pad($lastId + 1, 5, '0', STR_PAD_LEFT);
            // sleep(3) DIHAPUS
        } else {
            $data_item = MasterItem::findOrFail($id);
            $kode = $data_item->kode;
        }
        $data_item->fill($validated);
        $data_item->kode = $kode;
        $data_item->save();
        return redirect('master-items')->with('success', 'Data berhasil disimpan.');
    }

    public function delete($id)
    {
         $item = MasterItem::findOrFail($id);
        $item->delete();
        return redirect('master-items')->with('success', 'Data berhasil dihapus.');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();
        foreach($data as $item) {
            $item->harga_beli = rand(100, 1000000);
            $item->laba = rand(10, 99);
            $item->kode = str_pad($item->id, 5, '0', STR_PAD_LEFT);
            $item->supplier = $this->getRandomSupplier();
        }
            $item->jenis = $this->getRandomJenis();
            $item->save();
        return redirect('master-items')->with('success', 'Data acak berhasil diperbarui.');
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi','Bukulapuk','TokoBagas','E Commurz','Blublu'];
        $random = rand(0,4);
        return $array[$random];
    }

    private function getRandomJenis()
    {
        $array = ['Obat','Alkes','Matkes','Umum','ATK'];
        $random = rand(0,4);
        return $array[$random];
    }
}
