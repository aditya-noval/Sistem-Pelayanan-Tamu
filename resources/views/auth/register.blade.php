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
                    <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </div>
                <h1 class="text-xl font-semibold text-gray-800">Registrasi Warga</h1>
                <p class="text-xs text-gray-400 uppercase tracking-widest mt-1">KUA Bandung Kulon</p>
            </div>
            
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="space-y-4 mb-6">
                    <div>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama Lengkap" class="w-full px-4 py-3 bg-gray-100 border-none rounded-xl focus:ring-2 focus:ring-green-700 outline-none" required autofocus>
                        @error('name') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>
                    
                    <div>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Alamat Email" class="w-full px-4 py-3 bg-gray-100 border-none rounded-xl focus:ring-2 focus:ring-green-700 outline-none" required>
                        @error('email') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>
                    
                    <div>
                        <input type="password" name="password" placeholder="Kata Sandi" class="w-full px-4 py-3 bg-gray-100 border-none rounded-xl focus:ring-2 focus:ring-green-700 outline-none" required>
                        @error('password') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>
                    
                    <div>
                        <input type="password" name="password_confirmation" placeholder="Konfirmasi Kata Sandi" class="w-full px-4 py-3 bg-gray-100 border-none rounded-xl focus:ring-2 focus:ring-green-700 outline-none" required>
                        @error('password_confirmation') <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>
                </div>
                
                <button type="submit" class="w-full bg-green-800 hover:bg-green-900 text-white font-medium py-3 rounded-xl transition shadow-lg mb-6">
                    DAFTAR AKUN
                </button>
            </form>

            <div class="text-center text-xs">
                <span class="text-gray-500">Sudah punya akun?</span>
                <a href="{{ route('login') }}" class="font-bold text-green-800 hover:text-green-900 underline underline-offset-4 ml-1">
                    LOGIN DI SINI
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>