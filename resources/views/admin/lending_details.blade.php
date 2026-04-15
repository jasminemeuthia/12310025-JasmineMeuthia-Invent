<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lending Details - {{ $item->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 p-8">
    <div class="max-w-6xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Riwayat Peminjam: <span class="text-blue-600">{{ $item->name }}</span></h2>
            <a href="{{ route('admin.items') }}" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm">Kembali</a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Item</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Total Dipinjam</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Peminjam</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Note</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Edited By</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($item->lendings as $lending)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm">{{ $item->name }}</td>
                        <td class="px-6 py-4 text-sm font-bold">{{ $lending->quantity }}</td>
                        <td class="px-6 py-4 text-sm">{{ $lending->borrower_name }}</td>
                        <td class="px-6 py-4 text-sm">{{ $lending->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $lending->note ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm">
                            @if($lending->is_returned)
                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">Returned</span>
                            @else
                                <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-bold">Pending</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm italic text-gray-400">
                            {{ $lending->user->name ?? 'System' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-gray-400 italic">Belum ada riwayat peminjaman.</td>
                    </tr>
                    
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
