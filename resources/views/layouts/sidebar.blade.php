<!-- Backdrop Overlay (Khusus Mobile saat Sidebar Terbuka) -->
<div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 z-40 hidden md:hidden transition-opacity duration-300" style="background-color: rgba(248, 248, 248, 0.8); backdrop-filter: blur(10px);"></div>

<!-- Sidebar Aside -->
<aside id="sidebar" class="fixed top-0 left-0 w-75 h-screen border-r border-gray-200 shadow-sm z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col justify-between" style="background-color: rgba(248, 248, 248, 0.8); backdrop-filter: blur(10px);">

    <div>
        <!-- Logo & Header Sidebar -->
        <div class="flex items-center justify-between px-6 py-5 border-b">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/Logo-yont.png') }}" class="w-14 h-14 object-contain brightness-0" alt="Logo Yont">
                <div>
                    <h1 class="font-bold text-lg text-gray-800 leading-tight">
                        DataCenter
                    </h1>
                    <p class="text-xs text-gray-500">
                        Personal Dashboard
                    </p>
                </div>
            </div>
            
            <!-- Tombol Close (Hanya Muncul di Mobile) -->
            <button onclick="toggleSidebar()" class="md:hidden text-gray-500 hover:text-gray-700 pl-8 p-1 rounded-lg focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>



<!-- Navigasi Menu -->
<nav class="px-4 py-4 space-y-1 overflow-y-auto max-h-[calc(100vh-280px)]">
    
    <!-- Menu Dashboard -->
    <a href="{{ route('dashboard') }}"
       class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->is('dashboard*') ? 'bg-gray-100 font-medium text-gray-800 shadow-sm' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-800' }}">
        <span>🏠</span> Dashboard
    </a>

    <!-- Menu Account / Profile -->
    <a href="/profile"
       class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->is('profile*') ? 'bg-gray-100 font-medium text-gray-800 shadow-sm' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-800' }}">
        <span>👤</span> Account
    </a>

    <!-- Menu Files -->
    <a href="#"
       class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->is('files*') ? 'bg-gray-100 font-medium text-gray-800 shadow-sm' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-800' }}">
        <span>📁</span> Files
    </a>

    <!-- Menu Password -->
    <a href="#"
       class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->is('password*') ? 'bg-gray-100 font-medium text-gray-800 shadow-sm' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-800' }}">
        <span>🔐</span> Password
    </a>

    <!-- Menu Settings -->
    <a href="#"
       class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->is('settings*') ? 'bg-gray-100 font-medium text-gray-800 shadow-sm' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-800' }}">
        <span>⚙️</span> Settings
    </a>

</nav>
    </div>

<!-- Area Bawah Sidebar: Ringkas Horizontal -->
<div class="border-t border-gray-200 p-4 bg-gray-50/50 flex items-center justify-between gap-3">
    
    <!-- Profil User -->
    <div class="flex items-center gap-3 overflow-hidden">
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
        <div class="overflow-hidden">
            <h2 class="font-semibold text-gray-800 text-sm truncate">
                {{ Auth::user()->fullname ?? 'User Name' }}
            </h2>
            <p class="text-xs text-gray-500 capitalize">
                {{ Auth::user()->role ?? 'Member' }}
            </p>
        </div>
    </div>

    <!-- Tombol Logout Icon Only -->
    <form action="{{ route('logout') }}" method="POST" class="shrink-0">
        @csrf
        <button type="submit" title="Logout" class="p-2.5 text-red-500 hover:bg-red-50 hover:text-red-600 rounded-xl transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
        </button>
    </form>

</div>

</aside>