<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Layanan Konsultasi KUA Bandung Kulon</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans bg-slate-50 text-slate-900">
    
    <!-- Navbar -->
    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-lg font-black tracking-tighter">KUA BANDUNG KULON</span>
            </div>
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-slate-600 hover:text-green-700">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-bold text-red-600">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-bold text-slate-600 hover:text-green-700">Masuk</a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 bg-green-800 text-white text-xs font-bold uppercase rounded-full shadow-lg">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="pt-40 pb-24 text-center px-6 bg-white">
        <h1 class="text-5xl lg:text-7xl font-black tracking-tighter mb-6 text-slate-900">Konsultasi KUA <br><span class="text-green-800">Menjadi Lebih Mudah.</span></h1>
        <p class="text-lg text-slate-500 mb-10 max-w-2xl mx-auto">Sistem layanan terpadu untuk pendaftaran jadwal konsultasi pernikahan, bimbingan keluarga, dan layanan administratif KUA Bandung Kulon secara daring.</p>
        <div class="flex justify-center gap-4">
            <a href="{{ route('register') }}" class="px-8 py-4 bg-green-800 text-white font-bold rounded-2xl shadow-xl hover:bg-green-900 transition">Buat Jadwal Sekarang</a>
        </div>
    </header>

    <!-- Detailed Features -->
    <section class="py-20 max-w-7xl mx-auto px-6">
        <h2 class="text-3xl font-black mb-16 text-center">Jenis Layanan Kami</h2>
        <div class="grid md:grid-cols-2 gap-8">
            <div class="p-8 bg-white border border-slate-100 rounded-3xl shadow-sm">
                <h3 class="text-xl font-bold mb-3 text-green-800">Konsultasi Pranikah</h3>
                <p class="text-slate-600">Dapatkan pendampingan mengenai syarat administrasi pernikahan, alur pendaftaran di Simkah, serta persiapan mental dan spiritual bagi calon pengantin.</p>
            </div>
            <div class="p-8 bg-white border border-slate-100 rounded-3xl shadow-sm">
                <h3 class="text-xl font-bold mb-3 text-green-800">Bimbingan Perkawinan</h3>
                <p class="text-slate-600">Program wajib bagi calon pengantin untuk membekali diri dengan ilmu membangun keluarga yang sakinah, mawaddah, dan warahmah.</p>
            </div>
            <div class="p-8 bg-white border border-slate-100 rounded-3xl shadow-sm">
                <h3 class="text-xl font-bold mb-3 text-green-800">Legalisir Dokumen</h3>
                <p class="text-slate-600">Layanan pengesahan dokumen resmi seperti Buku Nikah yang rusak, hilang, atau untuk keperluan administratif kenegaraan/luar negeri.</p>
            </div>
            <div class="p-8 bg-white border border-slate-100 rounded-3xl shadow-sm">
                <h3 class="text-xl font-bold mb-3 text-green-800">Konsultasi Hukum Islam</h3>
                <p class="text-slate-600">Layanan tanya jawab mengenai hukum kewarisan, wakaf, dan permasalahan hukum Islam lainnya yang berkaitan dengan masyarakat.</p>
            </div>
        </div>
    </section>

    <!-- Footer dengan Kontak -->
    <footer class="py-20 bg-slate-900 text-white">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-12">
            <div>
                <h4 class="font-bold text-lg mb-4">KUA Bandung Kulon</h4>
                <p class="text-slate-400 text-sm leading-relaxed">Memberikan pelayanan prima bagi masyarakat dalam urusan keagamaan dengan integritas dan kemudahan akses digital.</p>
            </div>
            <div>
                <h4 class="font-bold text-lg mb-4">Informasi Kontak</h4>
                <ul class="text-slate-400 text-sm space-y-2">
                    <li>📍 Jl. Babakan Ciparay No. XX, Bandung</li>
                    <li>📞 Telp: (022) 1234567</li>
                    <li>✉️ Email: info@kuabandungkulon.go.id</li>
                    <li>🌐 Web: www.kuabandungkulon.go.id</li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-lg mb-4">Jam Operasional</h4>
                <p class="text-slate-400 text-sm">Senin - Kamis: 08.00 - 15.00</p>
                <p class="text-slate-400 text-sm">Jumat: 08.00 - 11.30</p>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-6 mt-12 pt-8 border-t border-slate-800 text-center text-slate-500 text-xs">
            &copy; {{ date('Y') }} KUA Kecamatan Bandung Kulon. Seluruh hak cipta dilindungi.
        </div>
    </footer>
</body>
</html>