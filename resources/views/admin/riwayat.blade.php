<x-app-layout>
    <div class="py-12 px-6">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-2xl font-black mb-6">Riwayat Konsultasi</h1>
            
            <div class="bg-white rounded-2xl shadow overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="p-4 text-xs font-bold uppercase">Nama Warga</th>
                            <th class="p-4 text-xs font-bold uppercase">Layanan</th>
                            <th class="p-4 text-xs font-bold uppercase">Tanggal</th>
                            <th class="p-4 text-xs font-bold uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($riwayat as $item)
                        <tr class="border-b">
                            <td class="p-4">{{ $item->user->name }}</td>
                            <td class="p-4">{{ $item->jenisKonsultasi->nama_konsultasi }}</td>
                            <td class="p-4">{{ $item->tanggal_konsultasi }}</td>
                            <td class="p-4">
                                <span class="px-2 py-1 rounded-full text-[10px] font-bold 
                                    {{ $item->status == 'hadir' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100' }}">
                                    {{ strtoupper($item->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>