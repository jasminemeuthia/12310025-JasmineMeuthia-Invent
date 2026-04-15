<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Page - Lending</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        html, body { height: 100%; margin: 0; overflow: hidden; }
    </style>
</head>
<body class="bg-gray-100 font-sans">

    <div class="flex h-screen overflow-hidden">

        <aside class="w-64 bg-slate-900 text-white flex flex-col flex-shrink-0 shadow-xl z-20">
            <div class="p-6 text-xl font-bold bg-slate-950 flex-shrink-0 border-b border-slate-800">
                Invent App <span class="text-blue-500 text-sm ml-1">Staff</span>
            </div>

            <nav class="flex-1 p-4 space-y-2">
                <a href="#" class="block p-3 rounded-lg bg-slate-800 text-blue-400 font-semibold">Lending List</a>
            </nav>

            <div class="p-4 border-t border-slate-800">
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

        <main class="flex-1 flex flex-col min-w-0 overflow-hidden"
                x-data="{
                    openAdd: false,
                    selectedItemStock: 0,
                    inputQty: 0,
                    items: {{ $items->toJson() }}
                }">

            <header class="bg-white border-b p-6 flex justify-between items-center shadow-sm">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Lending Records</h1>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('staff.export.lendings') }}" class="bg-green-600 text-white px-4 py-2 rounded shadow hover:bg-green-700 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Download Excel Lending
                    </a>
                    <button @click="openAdd = true" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-bold transition flex items-center gap-2 shadow-lg shadow-blue-200">
                        <span class="text-xl">+</span> Add Lending
                    </button>
                </div>
            </header>

            <div class="p-6 overflow-auto">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50 border-b">
                            <tr class="text-xs font-bold text-gray-600 uppercase tracking-wider">
                                <th class="px-6 py-4">Item</th>
                                <th class="px-6 py-4 text-center">Total</th>
                                <th class="px-6 py-4">Borrower Name</th>
                                <th class="px-6 py-4">Note</th>
                                <th class="px-6 py-4">Date</th>
                                <th class="px-6 py-4 text-center">Returned</th>
                                <th class="px-6 py-4">Edited By</th>
                                <th class="px-6 py-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($lendings as $l)
                            <tr class="hover:bg-gray-50 transition text-sm">
                                <td class="px-6 py-4 font-bold text-gray-900">{{ $l->item->name }}</td>
                                <td class="px-6 py-4 text-center font-semibold">{{ $l->quantity }}</td>
                                <td class="px-6 py-4 font-medium">{{ $l->borrower_name }}</td>
                                <td class="px-6 py-4 text-gray-500 truncate max-w-[150px]">{{ $l->note ?? '-' }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $l->lending_date }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $l->is_returned ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                                        {{ $l->is_returned ? 'YES' : 'NO' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 italic text-gray-400">
                                    {{ $l->edited_by ?? '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-3">
                                        @if(!$l->is_returned)
                                            <form action="{{ route('lending.return', $l->id) }}" method="POST">
                                                @csrf
                                                <button class="text-blue-600 hover:text-blue-800 font-bold transition">Return</button>
                                            </form>
                                        @endif
                                        <form action="{{ route('lending.delete', $l->id) }}" method="POST" onsubmit="return confirm('Delete this record?')">
                                            @csrf @method('DELETE')
                                            <button class="text-red-600 hover:text-red-800 font-bold transition">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div x-show="openAdd" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div @click="openAdd = false" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

                <div class="bg-white p-8 rounded-2xl w-full max-w-md relative shadow-2xl overflow-hidden"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100">

                    <h2 class="text-2xl font-bold mb-6 text-gray-800">Add New Lending</h2>

                    <form action="{{ route('lending.store') }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Item</label>
                                <select name="item_id" required class="w-full border p-2 rounded-lg"
                                    @change="selectedItemStock = Number($event.target.options[$event.target.selectedIndex].dataset.stock)">
                                    <option value="" disabled selected>-- Select Item --</option>
                                    @foreach($items as $item)
                                        @php
                                            $available = $item->total - $item->repair - $item->lending;
                                        @endphp
                                        <option value="{{ $item->id }}" data-stock="{{ $available }}">
                                            {{ $item->name }} (Available: {{ $available }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                               <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Quantity</label>
                                <input type="number" name="quantity" x-model="inputQty" required
                                       class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                                <template x-if="inputQty > selectedItemStock">
                                    <p class="text-red-500 text-xs mt-1 font-bold italic">⚠️ Quantity exceeds available stock!</p>
                                </template>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Borrower Name</label>
                                <input type="text" name="borrower_name" required
                                       class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-1">Date</label>
                                    <input type="date" name="lending_date" value="{{ date('Y-m-d') }}" required
                                           class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Note (Optional)</label>
                                <textarea name="note" rows="2" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Reason or condition..."></textarea>
                            </div>
                        </div>

                        <div class="mt-8 flex justify-end gap-3">
                            <button type="button" @click="openAdd = false" class="px-5 py-2.5 text-gray-500 hover:text-gray-700 font-semibold transition">Cancel</button>
                            <button type="submit" :disabled="inputQty > selectedItemStock || inputQty <= 0"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-bold shadow-lg shadow-blue-200 disabled:opacity-50 transition">
                                Save Record
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

</body>
</html>
