<x-app-layout>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" type="text/css" href="https://npmcdn.com/flatpickr/dist/themes/airbnb.css">

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-gray-50 to-slate-100 py-12">
        <div class="max-w-6xl mx-auto px-6">
            
            <div class="mb-10 text-center">
                <h1 class="text-3xl font-black text-slate-900 tracking-tighter">Dashboard Warga</h1>
                <p class="text-[10px] text-green-700 font-bold uppercase tracking-[0.3em] mt-2">KUA BANDUNG KULON</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <div class="bg-white p-8 rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100">
                    <h3 class="text-lg font-bold text-slate-800 mb-6">Ajukan Jadwal Baru</h3>
                    <form action="{{ route('jadwal.store') }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <select name="jenis_konsultasi_id" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm font-medium" required>
                                <option value="">-- Pilih Jenis Layanan --</option>
                                @foreach(\App\Models\JenisKonsultasi::all() as $jk)
                                    <option value="{{ $jk->id }}">{{ $jk->nama_konsultasi }}</option>
                                @endforeach
                            </select>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <!-- Input Tanggal -->
                                <input type="text" id="tanggal" name="tanggal_konsultasi" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm cursor-pointer" placeholder="Pilih Tanggal" required>
                                
                                <!-- Input Jam dengan Tulisan WIB Permanen (Anti Hilang) -->
                                <div class="flex items-center w-full bg-slate-50 rounded-2xl focus-within:ring-2 focus-within:ring-green-800/20 transition-all">
                                    <input type="text" id="jam" name="jam_konsultasi" class="w-full !bg-transparent border-none p-4 text-sm cursor-pointer focus:ring-0" placeholder="Pilih Jam" required>
                                    <span class="pr-5 text-xs font-bold text-slate-400 uppercase tracking-widest pointer-events-none select-none">WIB</span>
                                </div>
                            </div>
                            
                            <textarea name="keperluan" rows="3" class="w-full bg-slate-50 border-none rounded-2xl p-4 text-sm" placeholder="Keperluan..." required></textarea>
                            <button type="submit" class="w-full bg-green-800 hover:bg-green-900 text-white font-black py-4 rounded-2xl">AJUKAN JADWAL</button>
                        </div>
                    </form>
                </div>

                <div class="space-y-6">
                    <h3 class="text-lg font-bold text-slate-800">Status & Tiket Antrean</h3>

                    @foreach(\App\Models\JadwalKonsultasi::where('user_id', auth()->id())->latest()->take(3)->get() as $item)
                    <div id="bukti-{{ $item->id }}" class="bg-white p-8 rounded-[2rem] border-2 border-slate-100 shadow-sm flex items-center justify-between print:block print:border-green-800 print:shadow-none">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $item->jenisKonsultasi->nama_konsultasi ?? '-' }}</p>
                            <p class="text-sm font-bold text-slate-900">{{ \Carbon\Carbon::parse($item->tanggal_konsultasi)->format('d M Y') }}</p>
                            
                            <p class="text-xs font-bold text-slate-600 mt-1">{{ \Carbon\Carbon::parse($item->jam_konsultasi)->format('H:i') }} WIB</p>
                            
                            <span class="inline-block mt-2 px-3 py-1 rounded-full text-[10px] font-bold {{ $item->status == 'disetujui' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ strtoupper($item->status) }}
                            </span>
                        </div>

                        @if($item->status == 'disetujui')
                            <div class="text-center bg-green-50 p-5 rounded-3xl border-2 border-green-100 min-w-[150px]">
                                <p class="text-[10px] font-bold text-green-700 uppercase">Antrean</p>
                                
                                <p class="text-6xl font-black text-green-900 my-2 tracking-tighter">
                                    {{ !empty($item->no_antrean) ? $item->no_antrean : '0' }}
                                </p>

                                <button onclick="printBukti('bukti-{{ $item->id }}')" 
                                        class="mt-2 text-[10px] font-black bg-green-800 text-white px-4 py-2 rounded-xl hover:bg-green-900 transition-colors shadow-lg print:hidden">
                                    CETAK/PDF
                                </button>
                            </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Inisialisasi Tanggal
            flatpickr("#tanggal", {
                locale: "id",
                dateFormat: "Y-m-d",
                minDate: "today",
                altInput: true,
                altFormat: "d F Y"
            });

            // Inisialisasi Jam (PASTIKAN 24 JAM)
            flatpickr("#jam", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true, // Mematikan AM/PM
                minTime: "08:00", // Contoh jam buka KUA
                maxTime: "15:00"  // Contoh jam tutup KUA
            });
        });

        function printBukti(id) {
            const originalContent = document.body.innerHTML;
            const printContent = document.getElementById(id).innerHTML;
            document.body.innerHTML = `<div style="padding:40px; font-family:sans-serif;">${printContent}</div>`;
            window.print();
            document.body.innerHTML = originalContent;
            window.location.reload(); 
        }
    </script>
</x-app-layout>