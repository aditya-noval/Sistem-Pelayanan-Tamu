<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center relative overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1519741497674-611481863552?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
                 class="w-full h-full object-cover" alt="Background">
            <div class="absolute inset-0 bg-green-950/80 mix-blend-multiply"></div> 
        </div>

        <div class="w-full max-w-sm z-10 p-8 bg-white/90 backdrop-blur-md rounded-3xl shadow-2xl border border-white/10">
            <div class="text-center mb-8">
                <div class="mb-4 text-green-800">
                    <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.252v13m3-3.514a3.5 3.5 0 11-6 0"/><circle cx="12" cy="12" r="10" stroke-width="1"/></svg>
                </div>
                <h1 class="text-xl font-semibold text-gray-800">Sistem Konsultasi</h1>
                <p class="text-xs text-gray-400 uppercase tracking-widest mt-1">Bandung Kulon</p>
            </div>
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="space-y-4 mb-6">
                    <input type="email" name="email" placeholder="Alamat Email" class="w-full px-4 py-3 bg-gray-100 border-none rounded-xl focus:ring-2 focus:ring-green-700 outline-none" required>
                    <input type="password" name="password" placeholder="Kata Sandi" class="w-full px-4 py-3 bg-gray-100 border-none rounded-xl focus:ring-2 focus:ring-green-700 outline-none" required>
                </div>
                
                <button type="submit" class="w-full bg-green-800 hover:bg-green-900 text-white font-medium py-3 rounded-xl transition shadow-lg mb-6">
                    MASUK
                </button>
            </form>

            <div class="text-center text-xs">
                <a href="{{ route('password.request') }}" class="text-gray-500 hover:text-green-800 underline underline-offset-4">Lupa kata sandi?</a>
                <span class="text-gray-300 mx-2">|</span>
                <a href="{{ route('register') }}" class="font-bold text-green-800 hover:text-green-900 underline underline-offset-4">
                    DAFTAR AKUN BARU
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>