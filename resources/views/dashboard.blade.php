<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - DataCenter</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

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

    <!-- Sidebar -->
    @include('layouts.sidebar')
@include('layouts.header', ['title' => 'Dashboard'])
    <!-- Wrapper Konten Utama -->
    <div class="flex-1 md:ml-64 flex flex-col min-h-screen transition-all duration-300">



        <!-- Area Konten Utama -->
        <main class="p-4 sm:p-6 lg:p-8 flex-1">
            <div class="max-w-7xl mx-auto">

                <!-- Header Welcome -->
                <div class="mb-6 sm:mb-8">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-800">
                        Selamat Datang 👋
                    </h2>
                    <p class="text-gray-500 text-sm sm:text-base mt-1">
                        Halo <span class="font-semibold text-gray-700">{{ Auth::user()->fullname ?? 'User' }}</span>,
                        semoga harimu menyenangkan.
                    </p>
                </div>

                <!-- Card Statistik (1 Kolom di HP, 2 di Tablet, 4 di Desktop) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-6">
                        <p class="text-gray-500 text-sm font-medium">Total Member</p>
                        <h3 class="text-3xl sm:text-4xl font-bold text-gray-800 mt-2">0</h3>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-6">
                        <p class="text-gray-500 text-sm font-medium">Total Admin</p>
                        <h3 class="text-3xl sm:text-4xl font-bold text-gray-800 mt-2">0</h3>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-6">
                        <p class="text-gray-500 text-sm font-medium">Status</p>
                        <h3 class="text-xl sm:text-2xl font-bold mt-2 text-emerald-500 flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            Active
                        </h3>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-6">
                        <p class="text-gray-500 text-sm font-medium">Role</p>
                        <h3 class="text-xl sm:text-2xl font-bold mt-2 text-indigo-600 capitalize">
                            {{ Auth::user()->role ?? 'Member' }}
                        </h3>
                    </div>
                </div>

                <!-- Menu Aksi Cepat (1 Kolom di HP, 2 di Tablet, 3 di Desktop) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mt-6 sm:mt-8">
                    <a href="#"
                        class="bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition duration-300 p-5 sm:p-6 block group">
                        <h3
                            class="font-semibold text-lg text-gray-800 group-hover:text-indigo-600 transition flex items-center gap-2">
                            👤 Account
                        </h3>
                        <p class="text-gray-500 text-sm mt-2">Kelola informasi profil dan akun pengguna Anda.</p>
                    </a>

                    <a href="#"
                        class="bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition duration-300 p-5 sm:p-6 block group">
                        <h3
                            class="font-semibold text-lg text-gray-800 group-hover:text-indigo-600 transition flex items-center gap-2">
                            💾 Backup
                        </h3>
                        <p class="text-gray-500 text-sm mt-2">Kelola cadangan database dan unduh berkas sistem.</p>
                    </a>

                    <a href="#"
                        class="bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition duration-300 p-5 sm:p-6 block group">
                        <h3
                            class="font-semibold text-lg text-gray-800 group-hover:text-indigo-600 transition flex items-center gap-2">
                            ⚙️ Settings
                        </h3>
                        <p class="text-gray-500 text-sm mt-2">Atur preferensi sistem dan konfigurasi DataCenter.</p>
                    </a>
                </div>

            </div>
        </main>
    </div>

    <!-- Script JavaScript Toggle Sidebar untuk Mobile -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            // Toggle posisi slide sidebar
            sidebar.classList.toggle('-translate-x-full');

            // Toggle overlay gelap
            overlay.classList.toggle('hidden');
        }
    </script>

</body>

</html>