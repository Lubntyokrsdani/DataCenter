        <!-- Header Mobile (Hanya muncul di layar HP / < md) -->
        <header
            class="md:hidden bg-white border-b border-gray-200 px-4 py-3 flex items-center justify-between sticky top-0 z-30 shadow-sm">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()"
                    class="p-2 text-gray-600 hover:text-gray-900 focus:outline-none rounded-lg bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <span class="font-bold text-gray-800 text-base">
        {{ $title ?? 'DataCenter' }}
    </span>
            </div>

            <!-- Profil User (Avatar di Kanan) -->
            <div class="flex items-center justify-end gap-3 overflow-hidden">

                <!-- Nama & Role (Rata Kanan) -->
                <div class="flex flex-col items-end text-right min-w-0 overflow-hidden">
                    <h2 class="font-semibold text-gray-800 text-sm truncate w-full">
                        {{ Auth::user()->fullname ?? 'User Name' }}
                    </h2>
                    <p class="text-xs text-gray-500 capitalize truncate w-full">
                        {{ Auth::user()->role ?? 'Member' }}
                    </p>
                </div>

                <!-- Link Avatar -->
<a href="/profile" title="Lihat Profil" class="relative block w-10 h-10 rounded-full overflow-hidden bg-gray-800 text-white shadow-sm transition hover:opacity-90 shrink-0">
    @if(Auth::user()->avatar)
        <!-- Jika sudah ada foto profil -->
        <img src="{{ Storage::url(Auth::user()->avatar) }}" 
             class="w-full h-full object-cover">
    @else
        <!-- Jika belum ada foto, tampilkan inisial nama -->
        <div class="w-full h-full bg-gray-800 flex items-center justify-center text-sm font-bold">
            {{ strtoupper(substr(Auth::user()->fullname ?? 'U', 0, 1)) }}
        </div>
    @endif
</a>

            </div>

        </header>