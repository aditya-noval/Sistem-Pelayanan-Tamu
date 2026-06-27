<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 shadow-sm border-t-[6px] border-t-green-800">
    <div class="max-w-7xl mx-auto px-6 sm:px-8">
        <div class="flex justify-between h-20">
            <!-- Branding (Sama untuk semua) -->
            <div class="flex items-center">
                <div class="flex flex-col">
                    <span class="text-xl font-black text-green-900 tracking-tighter uppercase">KUA Bandung Kulon</span>
                    <span class="text-[10px] font-bold text-green-700 uppercase tracking-[0.2em]">Sistem Informasi Konsultasi</span>
                </div>
            </div>

            <!-- Navigasi Eksklusif (Hanya tampil menu yang sesuai role) -->
            <div class="hidden sm:flex items-center">
                @if(Auth::user()->role === 'admin')
                    <span class="px-5 py-2 text-sm font-bold text-green-900 bg-gray-100 rounded-full border border-gray-200">
                        {{ __('MODE ADMINISTRATOR') }}
                    </span>
                @else
                    <span class="px-5 py-2 text-sm font-bold text-green-900 bg-gray-100 rounded-full border border-gray-200">
                        {{ __('DASHBOARD WARGA') }}
                    </span>
                @endif
            </div>

            <!-- User Menu -->
            <div class="flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center text-sm font-semibold text-gray-700 hover:text-green-800 transition">
                            <span class="mr-2">{{ Auth::user()->name }}</span>
                            <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-800 font-bold">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="text-xs font-bold uppercase tracking-widest">Profile</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" class="text-xs font-bold uppercase tracking-widest text-red-600"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>