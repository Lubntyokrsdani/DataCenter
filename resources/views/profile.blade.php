<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - DataCenter</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif']
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-100 font-sans min-h-screen flex flex-col md:flex-row">
    
    <!-- Sidebar & Header -->
    @include('layouts.sidebar')
    @include('layouts.header', ['title' => 'Profile'])

    <!-- Wrapper Konten Utama -->
    <div class="flex-1 md:ml-64 flex flex-col min-h-screen transition-all duration-300">
        

        <!-- Area Main Content -->
        <main class="p-4 sm:p-6 lg:p-8 flex-1">
            <div class="max-w-6xl mx-auto">
                
                <!-- Judul Halaman -->
                <div class="mb-6 sm:mb-8">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-800">
                        Pengaturan Profil 👤
                    </h2>
                    <p class="text-gray-500 text-sm sm:text-base mt-1">
                        Kelola informasi pribadi, foto profil, dan keamanan akun Anda.
                    </p>
                </div>

                <!-- FORM UTAMA INFORMASI PRIBADI & AVATAR -->
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Grid Layout Utama (1 Kolom di HP, 3 Kolom di Desktop) -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        
                        <!-- KIRI: Kartu Ringkasan Profil (1 Kolom) -->
                        <div class="lg:col-span-1 space-y-6">
                            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col items-center text-center">
                                
                                <!-- Foto / Avatar dengan Tombol Upload -->
                                <div class="relative group w-24 h-24">

                                    <!-- 1. Tampilan Gambar Avatar -->
                                    @if(Auth::user()->avatar)
                                        <img id="avatar-preview" src="{{ Storage::url(Auth::user()->avatar) }}" 
                                            class="w-24 h-24 rounded-full object-cover shadow-md border-4 border-white">
                                    @else
                                        <!-- Fallback Inisial Nama (Jika Belum Ada Foto) -->
                                        <div id="avatar-fallback" class="w-24 h-24 rounded-full bg-gray-800 text-white flex items-center justify-center text-3xl font-bold shadow-md border-4 border-white">
                                            {{ strtoupper(substr(Auth::user()->fullname ?? 'U', 0, 1)) }}
                                        </div>
                                        <!-- Element tersembunyi untuk preview gambar baru -->
                                        <img id="avatar-preview" class="hidden w-24 h-24 rounded-full object-cover shadow-md border-4 border-white">
                                    @endif

                                    <!-- 2. Tombol Kamera untuk Memicu Pop-up Pilih File -->
                                    <label for="avatar-input" title="Ubah Foto" 
                                        class="absolute bottom-0 right-0 p-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-full shadow-lg transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h0.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </label>

                                    <!-- 3. Input File Tersembunyi -->
                                    <input type="file" id="avatar-input" name="avatar" class="hidden" accept="image/*" onchange="previewImage(event)">

                                </div>

                                <!-- Pesan Error Validasi Avatar (jika file bukan gambar/terlalu besar) -->
                                @error('avatar')
                                    <p class="text-xs text-red-500 mt-2 font-medium">{{ $message }}</p>
                                @enderror

                                <!-- Detail User -->
                                <h3 class="font-bold text-gray-800 text-lg mt-4">
                                    {{ Auth::user()->fullname ?? 'User Name' }}
                                </h3>
                                <p class="text-sm text-gray-500">
                                    {{ Auth::user()->email ?? 'user@example.com' }}
                                </p>

                                <!-- Badge Role & Status -->
                                <div class="flex items-center gap-2 mt-3">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-600 capitalize">
                                        {{ $role }}
                                    </span>
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600 flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                </div>

                                <hr class="w-full my-6 border-gray-100">

                                <!-- Info Tambahan / Statistik Singkat -->
                                <div class="w-full text-left space-y-3 text-sm">
                                    <div class="flex justify-between text-gray-600">
                                        <span>Tipe Akun:</span>
                                        <span class="font-medium text-gray-800 capitalize">{{ $role }}</span>
                                    </div>
                                    <div class="flex justify-between text-gray-600">
                                        <span>Bergabung:</span>
                                        <span class="font-medium text-gray-800">{{ $created_at }}</span>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- KANAN: Form Edit Informasi (2 Kolom) -->
                        <div class="lg:col-span-2 space-y-6">
                            
                            <!-- Form Informasi Pribadi -->
                            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                                <h3 class="text-lg font-bold text-gray-800 mb-1">
                                    Informasi Pribadi
                                </h3>
                                <p class="text-xs text-gray-500 mb-6">
                                    Perbarui nama lengkap dan informasi email akun Anda.
                                </p>

                                <!-- Notifikasi Sukses Info Profil -->
                                @if (session('success_info') || session('success'))
                                    <div class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                                        {{ session('success_info') ?? session('success') }}
                                    </div>
                                @endif

                                <div class="space-y-4">
                                    <!-- INPUT DATA NAMA -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                        <input type="text" name="fullname" value="{{ old('fullname', Auth::user()->fullname) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm text-gray-800 transition">
                                        @error('fullname')
                                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- INPUT DATA EMAIL -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                        <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm text-gray-800 transition">
                                        @error('email')
                                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="flex justify-end pt-2">
                                        <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-xl transition shadow-sm">
                                            Simpan Perubahan
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </form>

                <!-- FORM UBAH PASSWORD (DIPISAH KARENA METHOD BERBEDA) -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
                    <div class="lg:col-start-2 lg:col-span-2">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                            <h3 class="text-lg font-bold text-gray-800 mb-1">
                                Keamanan & Password
                            </h3>
                            <p class="text-xs text-gray-500 mb-6">
                                Pastikan akun Anda menggunakan kata sandi yang kuat dan aman.
                            </p>

                            <!-- Notifikasi Sukses Password -->
                            @if (session('success_password'))
                                <div class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                                    {{ session('success_password') }}
                                </div>
                            @endif

                            <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-4">
                                @csrf
                                @method('PUT')

                                <!-- Password Saat Ini -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Password Saat Ini</label>
                                    <input type="password" name="current_password" 
                                        class="w-full px-4 py-2.5 rounded-xl border @error('current_password') border-red-500 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm text-gray-800 transition" 
                                        placeholder="••••••••">
                                    @error('current_password')
                                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Password Baru & Konfirmasi -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                                        <input type="password" name="password" 
                                            class="w-full px-4 py-2.5 rounded-xl border @error('password') border-red-500 @else border-gray-200 @enderror focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm text-gray-800 transition" 
                                            placeholder="••••••••">
                                        @error('password')
                                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                                        <input type="password" name="password_confirmation" 
                                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 text-sm text-gray-800 transition" 
                                            placeholder="••••••••">
                                    </div>
                                </div>

                                <div class="flex justify-end pt-2">
                                    <button type="submit" class="px-5 py-2.5 bg-gray-800 hover:bg-gray-900 text-white font-medium text-sm rounded-xl transition shadow-sm">
                                        Perbarui Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- Script Toggle Sidebar Mobile -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>

<script>
    function previewImage(event) {
        const input = event.target;
        
        // Cek apakah ada file yang dipilih
        if (input.files && input.files[0]) {
            // 1. Tampilkan preview gambar seketika
            const reader = new FileReader();
            reader.onload = function(e) {
                const output = document.getElementById('avatar-preview');
                const fallback = document.getElementById('avatar-fallback');
                
                output.src = e.target.result;
                output.classList.remove('hidden');
                
                if (fallback) {
                    fallback.classList.add('hidden');
                }
            };
            reader.readAsDataURL(input.files[0]);

            // 2. OTOMATIS SUBMIT FORM KE LARAVEL
            // Mencari form terdekat dari input file lalu mengirimkannya
            const form = input.closest('form');
            if (form) {
                form.submit();
            }
        }
    }
</script>

</body>
</html>