<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Invent App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 font-sans">

@section('content')
<div class="p-6" x-data="{ openAdd: false, openEdit: false, currName: '', currDiv: '', currId: '' }">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Categories</h1>
        <button @click="openAdd = true" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium text-sm transition shadow-md shadow-blue-200">
            + Tambah Kategori
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 uppercase tracking-wider">Division</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 uppercase tracking-wider text-center">Total Items</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 uppercase tracking-wider text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-gray-700">
                @forelse($categories as $cat)
                <tr class="hover:bg-blue-50/30 transition">
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $cat->name }}</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-2 py-1 rounded-md bg-slate-100 text-slate-600 font-bold text-[10px] uppercase">
                            {{ $cat->division }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-black">
                            {{ $cat->items_count ?? 0 }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <button @click="openEdit = true; currName = '{{ $cat->name }}'; currDiv = '{{ $cat->division }}'; currId = '{{ $cat->id }}'"
                                class="inline-flex items-center px-3 py-1 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white rounded-md transition font-bold text-xs uppercase tracking-tighter">
                            Edit
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-gray-400 italic">Belum ada data kategori.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div x-show="openAdd" x-cloak class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 z-50">
        <div @click.away="openAdd = false" class="bg-white rounded-xl w-full max-w-md p-6 shadow-2xl">
            <h2 class="text-xl font-bold mb-4 text-gray-800 uppercase tracking-tight">Tambah Kategori Baru</h2>
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nama Kategori</label>
                        <input list="category-list" name="name" required placeholder="Ketik atau pilih kategori..."
                               class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition font-medium">
                        <datalist id="category-list">
                            @foreach($uniqueCategories as $unique)
                                <option value="{{ $unique->name }}">
                            @endforeach
                        </datalist>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Division</label>
                        <select name="division" required class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none transition bg-white font-medium">
                            <option value="" disabled selected>Pilih Division</option>
                            <option value="sarpras">Sarpras</option>
                            <option value="ATK">ATK</option>
                            <option value="tata usaha">Tata Usaha</option>
                        </select>
                    </div>
                </div>
                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" @click="openAdd = false" class="px-4 py-2 text-gray-400 font-bold hover:text-gray-600 transition">Batal</button>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-xl font-black shadow-lg shadow-blue-200 hover:bg-blue-700 transition">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="openEdit" x-cloak class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 z-50">
        <div @click.away="openEdit = false" class="bg-white rounded-xl w-full max-w-md p-6">
            <h2 class="text-xl font-bold mb-4 text-gray-800 uppercase tracking-tight text-center">Edit Kategori</h2>
            <form :action="'/admin/categories/' + currId" method="POST">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nama Kategori</label>
                        <input type="text" name="name" x-model="currName" required
                               class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Division</label>
                        <select name="division" x-model="currDiv" required class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none bg-white font-medium">
                            <option value="sarpras">Sarpras</option>
                            <option value="ATK">ATK</option>
                            <option value="tata usaha">Tata Usaha</option>
                        </select>
                    </div>
                </div>
                <div class="mt-8 flex flex-col gap-2">
                    <button type="submit" class="bg-blue-600 text-white w-full py-3 rounded-xl font-black shadow-lg shadow-blue-200 hover:bg-blue-700 transition">Update</button>
                    <button type="button" @click="openEdit = false" class="w-full py-2 text-gray-400 font-bold hover:text-gray-600 transition text-sm">Batalkan</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

</body>
</html>
