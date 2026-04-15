<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Invent App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }
        .scale-up-animation {
            animation: scaleUp 0.2s ease-out;
        }
        @keyframes scaleUp {
            from { transform: scale(0.95); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body class="bg-slate-50 font-sans">

    <div class="flex h-screen overflow-hidden">

        <aside class="w-64 bg-slate-900 text-white flex flex-col h-full shadow-xl z-20">
            <div class="p-6 text-xl font-bold bg-slate-950 flex-shrink-0 border-b border-slate-800 text-center">
                Invent App <span class="text-blue-500 text-sm ml-1">ADMIN</span>
            </div>

            <nav class="flex-1 overflow-y-auto p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block p-3 bg-blue-600 rounded-lg transition font-medium text-white shadow-lg shadow-blue-900/20">
                    Categories
                </a>

                <a href="{{ route('admin.items') }}" class="block p-3 hover:bg-slate-800 rounded-lg transition text-slate-300 hover:text-white">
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
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col h-full overflow-hidden" x-data="{ openAdd: false, openEdit: false, currName: '', currDiv: '', currId: '' }">

            <header class="bg-white h-16 shadow-sm flex items-center justify-between px-8 flex-shrink-0 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-800">Manajemen Kategori</h2>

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
                        Tambah Kategori
                    </button>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-8 bg-slate-50">

                @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-200 text-green-700 rounded-lg text-sm font-medium flex items-center gap-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    {{ session('success') }}
                </div>
                @endif

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Category Name</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Division</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Total Items</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 text-gray-700">
                            @forelse($categories as $cat)
                            <tr class="hover:bg-blue-50/30 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $cat->name }}</td>
                                <td class="px-6 py-4 text-sm">{{ $cat->division }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-black">
                                        {{ $cat->items_count ?? 0 }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">
                                        <button @click="openEdit = true; currName = '{{ $cat->name }}'; currDiv = '{{ $cat->division }}'; currId = '{{ $cat->id }}'"
                                                class="px-3 py-1 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white rounded-md transition font-bold text-xs uppercase border border-blue-100">
                                            Edit
                                        </button>

                                        <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white rounded-md transition font-bold text-xs uppercase border border-red-100">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-400 italic">Belum ada kategori.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </main>

            <div x-show="openAdd" x-cloak class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 z-50">
                <div @click.away="openAdd = false" class="bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl scale-up-animation">
                    <h2 class="text-2xl font-black mb-6 text-slate-800 uppercase tracking-tighter">Tambah Kategori</h2>
                    <form action="{{ route('admin.store') }}" method="POST">
                        @csrf
                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-black text-slate-500 uppercase mb-2">Nama Kategori</label>
                                <input list="category-options" name="name" required placeholder="Ketik atau pilih kategori..."
                                       class="w-full border border-slate-200 rounded-xl p-3 focus:ring-4 focus:ring-blue-500/10 outline-none transition font-medium">
                                <datalist id="category-options">
                                    @foreach($uniqueCategories as $option)
                                        <option value="{{ $option->name }}">
                                    @endforeach
                                </datalist>
                            </div>
                            <div>
                                <label class="block text-xs font-black text-slate-500 uppercase mb-2">Division</label>
                                <select name="division" required class="w-full border border-slate-200 rounded-xl p-3 focus:ring-4 focus:ring-blue-500/10 outline-none transition bg-white font-medium">
                                    <option value="" disabled selected>Pilih Divisi</option>
                                    <option value="sarpras">Sarpras</option>
                                    <option value="ATK">ATK</option>
                                    <option value="tata usaha">Tata Usaha</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-8 flex justify-end items-center gap-4">
                            <button type="button" @click="openAdd = false" class="text-slate-400 font-bold hover:text-slate-600 transition">BATAL</button>
                            <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-black shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition-all active:scale-95">SIMPAN</button>
                        </div>
                    </form>
                </div>
            </div>

            <div x-show="openEdit" x-cloak class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 z-50">
                <div @click.away="openEdit = false" class="bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl scale-up-animation">
                    <h2 class="text-2xl font-black mb-6 text-slate-800 uppercase tracking-tighter">Edit Kategori</h2>
                    <form :action="'{{ url('/admin/update') }}/' + currId" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-black text-slate-500 uppercase mb-2">Nama Kategori</label>
                                <input type="text" name="name" x-model="currName" required
                                       class="w-full border border-slate-200 rounded-xl p-3 focus:ring-4 focus:ring-blue-500/10 outline-none transition font-medium">
                            </div>
                            <div>
                                <label class="block text-xs font-black text-slate-500 uppercase mb-2">Division</label>
                                <select name="division" x-model="currDiv" required class="w-full border border-slate-200 rounded-xl p-3 focus:ring-4 focus:ring-blue-500/10 outline-none transition bg-white font-medium">
                                    <option value="sarpras">Sarpras</option>
                                    <option value="ATK">ATK</option>
                                    <option value="tata usaha">Tata Usaha</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-8 flex flex-col gap-2">
                            <button type="submit" class="bg-blue-600 text-white w-full py-3 rounded-xl font-black shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition-all active:scale-95">UPDATE DATA</button>
                            <button type="button" @click="openEdit = false" class="w-full py-2 text-slate-400 font-bold hover:text-slate-600 transition">BATALKAN</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</body>
</html>
