<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Items - Invent App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-slate-50 font-sans" x-data="{
    openAdd: false,
    openEdit: false,
    currId: '',
    currName: '',
    currCat: '',
    currTotal: '',
    currRepair: 0,
    currLending: 0
}">

    <div class="flex h-screen overflow-hidden">

        <aside class="w-64 bg-slate-900 text-white flex flex-col h-full shadow-xl z-20">
            <div class="p-6 text-xl font-bold bg-slate-950 flex-shrink-0 border-b border-slate-800 text-center">
                Invent App <span class="text-blue-500 text-sm ml-1 uppercase">Admin</span>
            </div>

            <nav class="flex-1 overflow-y-auto p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block p-3 hover:bg-slate-800 rounded-lg transition font-medium text-slate-300">
                    Categories
                </a>
                <a href="{{ route('admin.items') }}" class="block p-3 bg-blue-600 rounded-lg transition font-medium text-white shadow-lg">
                    All Items
                </a>

                <div x-data="{ openAcc: false }">
                    <div @click="openAcc = !openAcc" class="flex items-center justify-between p-3 hover:bg-slate-800 rounded-lg cursor-pointer transition text-slate-300 hover:text-white group">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-slate-500 group-hover:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            <span class="font-medium">Accounts</span>
                        </div>
                        <svg :class="openAcc ? 'rotate-180' : ''" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>

                    <div x-show="openAcc"
                         x-cloak
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="mt-1 ml-9 space-y-1 border-l border-slate-700">
                        <a href="{{ route('admin.adminacc') }}" class="block p-2 pl-4 text-sm text-slate-400 hover:text-white hover:bg-slate-800 rounded-r-lg transition">
                            Admin Accounts
                        </a>
                        <a href="{{ route('admin.staffacc') }}" class="block p-2 pl-4 text-sm text-slate-400 hover:text-white hover:bg-slate-800 rounded-r-lg transition">
                            Staff Accounts
                        </a>
                    </div>
                </div>

            </nav>

            <div class="p-4 border-t border-slate-800 flex-shrink-0">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left p-3 text-red-400 hover:bg-red-500/10 rounded-lg transition font-semibold text-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 overflow-y-auto p-8 bg-slate-50">

            <header class="bg-white h-16 shadow-sm flex items-center justify-between px-8 flex-shrink-0 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-800">Items</h2>

                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.export.categories') }}"
                    class="flex items-center gap-2 bg-emerald-50 text-emerald-700 border border-emerald-200 px-4 py-2 rounded-lg font-semibold text-sm hover:bg-emerald-600 hover:text-white transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Excel
                    </a>

                    <button @click="openAdd = true"
                            class="flex items-center gap-2 bg-blue-600 text-white px-5 py-2 rounded-lg font-semibold text-sm hover:bg-blue-700 transition-all shadow-md shadow-blue-200 active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v8m0 0v8m0-8h8m-8 0H4"></path>
                        </svg>
                        Tambah Item
                    </button>
                </div>
            </header>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Total</th>
                            <th class="px-6 py-4 text-xs font-bold text-red-500 uppercase tracking-wider text-center">Repair</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Lending</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        @forelse($items as $item)
                        <tr class="hover:bg-blue-50/30 transition">
                            <td class="px-6 py-4 text-sm font-medium text-slate-600">{{ $item->category }}</td>
                            <td class="px-6 py-4 font-bold text-slate-900">{{ $item->name }}</td>
                            <td class="px-6 py-4 text-center font-medium">{{ $item->total }}</td>
                            <td class="px-6 py-4 text-center text-red-600 font-black">{{ $item->repair }}</td>
                            <td class="px-6 py-4 text-center font-medium">
                                <a href="{{ route('admin.items.lending-details', $item->id) }}"
                                class="text-blue-600 hover:underline font-bold decoration-2 underline-offset-4">
                                    {{ $item->lendings_count }} Orang
                                </a>
                            </td>
                            <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-3">

                                <button @click="openEdit = true; currId = '{{ $item->id }}'; currName = '{{ $item->name }}'; currCat = '{{ $item->category }}'; currTotal = '{{ $item->total }}'; currRepair = '{{ $item->repair }}'"
                                        class="px-4 py-1.5 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white rounded-lg transition-all duration-200 font-bold text-xs uppercase tracking-tight border border-blue-100 shadow-sm">
                                    Edit
                                </button>

                                <form action="{{ route('admin.items.destroy', $item->id) }}"
                                    method="POST"
                                    class="inline-block"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ({{ $item->name }}) ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-4 py-1.5 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white rounded-lg transition-all duration-200 font-bold text-xs uppercase tracking-tight border border-red-100 shadow-sm">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">
                                Belum ada data barang yang terdaftar.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>

        <div x-show="openAdd" x-cloak class="fixed inset-0 bg-slate-950/40 backdrop-blur-sm flex items-center justify-center z-50">
            <div class="bg-white rounded-3xl p-8 w-full max-w-md shadow-2xl transition-all" @click.away="openAdd = false">
                <h2 class="text-2xl font-black text-slate-800 mb-6 uppercase tracking-tighter">Add New Item</h2>
                <form action="{{ route('items.store') }}" method="POST">
                    @csrf
                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase mb-2">Nama Barang</label>
                            <input type="text" name="name" required class="w-full border border-slate-200 rounded-xl p-3 focus:ring-4 focus:ring-blue-500/10 outline-none transition font-medium">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase mb-2">Kategori</label>
                            <select name="category" required class="w-full border border-slate-200 rounded-xl p-3 focus:ring-4 focus:ring-blue-500/10 outline-none transition font-medium">
                                <option value="" disabled selected>-- Pilih Kategori --</option>
                                <option value="Alat Dapur">Alat Dapur</option>
                                <option value="Komputer">Komputer</option>
                                <option value="Alat Bantu">Alat Bantu</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase mb-2">Total Barang</label>
                            <input type="number" name="total" required class="w-full border border-slate-200 rounded-xl p-3 focus:ring-4 focus:ring-blue-500/10 outline-none transition font-medium">
                        </div>
                    </div>
                    <div class="mt-8 flex justify-end items-center gap-4">
                        <button type="button" @click="openAdd = false" class="text-slate-400 font-bold hover:text-slate-600 transition">BATAL</button>
                        <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-black shadow-lg shadow-blue-500/30 hover:bg-blue-700 active:scale-95 transition-all">SIMPAN DATA</button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="openEdit" x-cloak class="fixed inset-0 bg-slate-950/40 backdrop-blur-sm flex items-center justify-center z-50">
            <div class="bg-white rounded-3xl p-8 w-full max-w-md shadow-2xl transition-all" @click.away="openEdit = false">
                <h2 class="text-2xl font-black text-slate-800 mb-6 uppercase tracking-tighter">Edit Item</h2>
                <form :action="'/admin/items/update/' + currId" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase mb-2">Nama Barang</label>
                            <input type="text" name="name" x-model="currName" required class="w-full border border-slate-200 rounded-xl p-3 outline-none focus:ring-4 focus:ring-blue-500/10 font-medium">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase mb-2">Kategori</label>
                            <select name="category" x-model="currCat" required class="w-full border border-slate-200 rounded-xl p-3 outline-none focus:ring-4 focus:ring-blue-500/10 font-medium">
                                <option value="Alat Dapur">Alat Dapur</option>
                                <option value="Komputer">Komputer</option>
                                <option value="Alat Bantu">Alat Bantu</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold">Total</label>
                            <input type="number" name="total" x-model.number="inputQty" required class="w-full border p-2 rounded-lg">

                            <template x-if="inputQty > selectedItemStock">
                                <p class="text-red-500 text-xs mt-1 font-bold italic text-uppercase">
                                    Total item more than available (Max: <span x-text="selectedItemStock"></span>)
                                </p>
                            </template>
                        </div>

                        <div class="bg-amber-50 p-5 rounded-2xl border border-amber-200">
                            <label class="block text-xs font-black text-amber-900 uppercase mb-1">
                                New Broke Item <span class="text-amber-500 font-bold lowercase ml-1" x-text="'(currently: ' + currRepair + ')'"></span>
                            </label>
                            <input type="number" name="new_broke_item" placeholder="0"
                                class="w-full mt-2 border border-amber-300 rounded-xl p-3 focus:ring-4 focus:ring-amber-500/20 outline-none font-bold text-amber-700">
                            <p class="text-[10px] text-amber-600 mt-2 font-medium italic">*Input angka untuk menambah jumlah Repair saat ini.</p>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end items-center gap-4">
                        <button type="button" @click="openEdit = false" class="text-slate-400 font-bold hover:text-slate-600 transition">BATAL</button>
                        <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-black shadow-lg shadow-blue-500/30 hover:bg-blue-700 active:scale-95 transition-all">UPDATE DATA</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</body>
</html>
