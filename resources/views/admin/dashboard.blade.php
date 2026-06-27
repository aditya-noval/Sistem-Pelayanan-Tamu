<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-gray-50 to-slate-100 py-12">
        <div class="max-w-7xl mx-auto px-6">
            
            <div class="mb-12 text-center">
                <h1 class="text-4xl font-black text-slate-900 tracking-tighter">Panel Administrasi</h1>
                <p class="text-xs text-green-700 font-bold uppercase tracking-[0.3em] mt-2">KUA BANDUNG KULON</p>
            </div>

            <div class="bg-white rounded-[2rem] shadow-2xl shadow-slate-200/50 border border-slate-100 overflow-hidden animate-in fade-in duration-700">
                <div class="p-8 border-b border-slate-100 flex justify-between items-center">
                    <div>
                        <h2 class="text-xl font-bold text-slate-800">Daftar Antrean Konsultasi</h2>
                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1 block">
                            {{ $jadwal_pending->count() }} Permohonan Perlu Tindakan
                        </span>
                    </div>
                    
                    <a href="{{ route('admin.riwayat') }}" 
                       class="flex items-center gap-2 px-6 py-3 bg-slate-900 hover:bg-green-800 text-white text-[11px] font-black uppercase tracking-widest rounded-2xl transition-all active:scale-95">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                        Lihat Riwayat
                    </a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50/50">
                            <tr>
                                <th class="px-8 py-6 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Pemohon</th>
                                <th class="px-8 py-6 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Jadwal</th>
                                <th class="px-8 py-6 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Layanan</th>
                                <th class="px-8 py-6 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">Status & Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($jadwal_pending as $item)
                            <tr class="group transition-all duration-300 hover:bg-slate-50/80">
                                <td class="px-8 py-8 font-bold text-slate-900">{{ $item->user->name ?? '-' }}</td>
                                <td class="px-8 py-8 text-sm text-slate-600 font-medium">
                                    {{ \Carbon\Carbon::parse($item->tanggal_konsultasi)->format('d M Y') }}
                                    <div class="text-green-700 font-bold text-xs mt-0.5">{{ \Carbon\Carbon::parse($item->jam_konsultasi)->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-8 py-8 text-sm text-slate-600 font-medium">
                                    {{ $item->jenisKonsultasi->nama_konsultasi ?? '-' }}
                                    <p class="text-[11px] text-slate-400 mt-1 italic">"{{ $item->keperluan }}"</p>
                                </td>
                                <td class="px-8 py-6">
                                    <form action="{{ route('admin.jadwal.update_status', $item->id) }}" method="POST" class="flex flex-col gap-2">
                                        @csrf
                                        <select name="status" class="w-full text-[11px] font-bold border-slate-200 rounded-2xl focus:ring-2 focus:ring-green-600 outline-none transition cursor-pointer bg-white">
                                            <option value="pending" {{ $item->status == 'pending' ? 'selected' : '' }}>⏳ PENDING</option>
                                            <option value="disetujui" {{ $item->status == 'disetujui' ? 'selected' : '' }}>✅ DISETUJUI</option>
                                            <option value="ditolak" {{ $item->status == 'ditolak' ? 'selected' : '' }}>❌ DITOLAK</option>
                                        </select>
                                        <input type="text" name="catatan_admin" placeholder="Catatan singkat..." value="{{ $item->catatan_admin }}" 
                                               class="w-full text-[11px] border-slate-200 rounded-2xl focus:ring-2 focus:ring-green-600 outline-none transition px-4 py-2">
                                        <button class="w-full bg-slate-900 hover:bg-green-800 text-white text-[10px] font-black tracking-widest py-3 rounded-2xl transition-all shadow-lg active:scale-95">
                                            UPDATE
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-12 text-slate-400 font-bold text-xs uppercase tracking-widest">
                                    Tidak ada permohonan pending saat ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>