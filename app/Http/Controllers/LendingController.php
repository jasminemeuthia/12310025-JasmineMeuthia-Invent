<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Lending;

class LendingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::all();

    // 2. Ambil semua data peminjaman untuk isi tabel
    $lendings = Lending::with('item')->get();

    // 3. Kirim kedua variabel ke view
    return view('staff.lending', compact('items', 'lendings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $item = Item::findOrFail($request->item_id);

        // Validasi: Apakah stok cukup? (Total - Repair - Lending yang sudah ada)
        $available = $item->total - $item->repair - $item->lending;

        if ($request->quantity > $available) {
            return redirect()->back()->withErrors(['quantity' => 'Total item more than available']);
        }

        Lending::create([
            'item_id' => $request->item_id,
            'quantity' => $request->quantity,
            'borrower_name' => $request->borrower_name,
            'note' => $request->note,
            'lending_date' => $request->lending_date,
            'edited_by' => auth()->user()->name, // Mengambil nama user yang login
        ]);

        // Update jumlah lending di tabel items
        $item->increment('lending', $request->quantity);

        return redirect()->back()->with('success', 'Peminjaman berhasil dicatat!');
    }

    public function returnItem($id)
    {
        $lending = Lending::findOrFail($id);
        if (!$lending->is_returned) {
            $lending->update(['is_returned' => true]);
            // Kurangi jumlah lending di tabel items karena barang sudah kembali
            $lending->item->decrement('lending', $lending->quantity);
        }
        return redirect()->back();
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lending = Lending::findOrFail($id);
        $lending->delete();

        return redirect()->back()->with('success', 'Data peminjaman berhasil dihapus!');
    }
}
