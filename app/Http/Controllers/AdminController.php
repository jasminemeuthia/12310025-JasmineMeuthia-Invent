<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use App\Models\Category;
// use App\Models\Item;

class AdminController extends Controller
{
    public function index()
    {
        $categories = \App\Models\Category::withCount('items')->get();
        $uniqueCategories = \App\Models\Category::select('name')->distinct()->get();
        return view('admin.dashboard', compact('categories', 'uniqueCategories'));
    }

    public function store(Request $request)
    {
    $request->validate([
        'name' => 'required|string|max:255',
        'division' => 'required|in:sarpras,ATK,tata usaha',
    ]);

    \App\Models\Category::create($request->all());

    return redirect()->route('admin.dashboard')->with('success', 'Data berhasil ditambah!');
    }

    public function update(Request $request, $id)
    {
    $request->validate([
        'name' => 'required|string|max:255',
        'division' => 'required',
    ]);

    $category = \App\Models\Category::findOrFail($id);
    $category->update([
        'name' => $request->name,
        'division' => $request->division,
    ]);

    return redirect()->route('admin.dashboard')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function items()
    {
        $items = \App\Models\Item::withCount('lendings')->get();
        $uniqueCategories = \App\Models\Category::select('name')->distinct()->get();
        return view('admin.items', compact('items', 'uniqueCategories'));
    }

    public function lendingDetails($id)
    {

        $item = \App\Models\Item::with(['lendings.user'])->findOrFail($id);

        return view('admin.lending_details', compact('item'));
    }

    public function storeItem(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'total' => 'required|integer',
        ]);

        \App\Models\Item::create([
            'name' => $request->name,
            'category' => $request->category,
            'total' => $request->total,
            'repair' => 0,
            'lending' => 0,
        ]);

        return redirect()->route('admin.items')->with('success', 'Barang berhasil ditambah!');
    }

    public function updateItem(Request $request, $id)
    {
        $item = \App\Models\Item::findOrFail($id);
        $newBroke = $request->input('new_broke_item', 0);

        $item->update([
            'name' => $request->name,
            'category' => $request->category, // UBAH: dari category_id ke category
            'total' => $request->total ?? $item->total,
            'repair' => $item->repair + $newBroke,
        ]);

        return redirect()->route('admin.items')->with('success', 'Data barang diperbarui!');
    }

    public function destroy($id)
    {
        $category = \App\Models\Category::findOrFail($id);
        $category->delete();

        return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
    }

    public function destroyItem($id)
    {
        $item = \App\Models\Item::findOrFail($id);
        $item->delete();

        return redirect()->back()->with('success', 'Barang berhasil dihapus dari inventaris!');
    }
}
