<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Lending;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\InventoryExport;
use Carbon\Carbon;

class AccountController extends Controller
{
    public function adminIndex()
    {
        return view('admin.adminacc');
    }

    public function staffIndex()
    {
        return view('admin.staffacc');
    }

    public function exportCategories() {
        $data = Category::all()->map(function($cat) {
            return [
                'id'         => $cat->id,
                'name'       => $cat->name,
                'created_at' => $cat->created_at ? $cat->created_at->format('Y-m-d') : '-',
            ];
        });

        $headings = ['ID Kategori', 'Nama Kategori', 'Tanggal Dibuat'];

        if (ob_get_contents()) ob_end_clean();
        return Excel::download(new InventoryExport($data, $headings), 'Laporan_Kategori.xlsx');
    }

    public function exportItems() {
        // Mengambil data item beserta hitungan jumlah lending
        $data = Item::withCount('lendings')->get()->map(function($item) {
            return [
                'category' => $item->category,
                'name'     => $item->name,
                'total'    => $item->total,
                'repair'   => $item->repair,
                // Mengganti status menjadi jumlah orang yang meminjam (Lending)
                'lending'  => $item->lendings_count . ' Orang',
            ];
        });

        $headings = ['Kategori', 'Nama Barang', 'Total Stok', 'Repair', 'Lending'];

        if (ob_get_contents()) ob_end_clean();
        return Excel::download(new InventoryExport($data, $headings), 'Laporan_Semua_Barang.xlsx');
    }

    public function exportLendings() {
        $data = Lending::with(['item'])->get()->map(function($l) {
            return [
                'item'     => $l->item->name ?? 'N/A',
                'quantity' => $l->quantity,
                'borrower' => $l->borrower_name,
                'note'     => $l->note ?? '-',
                'date'     => $l->lending_date,
                'status'   => $l->is_returned ? 'Sudah Dikembalikan' : 'Dipinjam',
            ];
        });

        $headings = ['Nama Barang', 'Jumlah', 'Peminjam', 'Catatan', 'Tanggal Pinjam', 'Status'];

        if (ob_get_contents()) ob_end_clean();
        return Excel::download(new InventoryExport($data, $headings), 'Laporan_Peminjaman.xlsx');
    }
}
