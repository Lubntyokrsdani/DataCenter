<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DataCenter Yont</title>

    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Konfigurasi Tailwind Custom (Font & Warna) -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            start: '#4b4b4b',
                            end: '#616161',
                            focus: '#667eea'
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#929292] font-sans min-h-screen flex items-center justify-center p-4">

    <!-- Container Card -->
    <div class="bg-white rounded-2xl md:rounded-[1.5rem] shadow-[0_20px_40px_rgba(0,0,0,0.1)] w-full max-w-[700px] overflow-hidden flex flex-col md:flex-row">
        
        <!-- ===================== BAGIAN KIRI (BANNER) ===================== -->
        <div class="hidden md:flex md:w-5/12 bg-gradient-to-br from-brand-start to-brand-end text-white flex-col justify-center items-center p-12 text-center">
            <img src="{{ asset('images/Logo-yont.png') }}" alt="Logo Yont" class="mb-4 max-w-[150px] w-full object-contain ">
            <p class="text-2xl font-bold tracking-wide">Welcome!</p>
            <p class="text-sm font-medium mt-1 text-gray-200">Silakan kelola aktivitas Anda.</p>
        </div>

        <!-- ===================== BAGIAN KANAN (FORM) ===================== -->
        <div class="w-full md:w-7/12 p-8 sm:p-10 md:p-12">
            
            <h4 class="text-2xl font-bold text-center mb-6 md:hidden text-gray-800 tracking-wide">WELCOME</h4>

            <!-- Notifikasi Success -->
            @if(session('success'))
                <div class="alert-box bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 flex justify-between items-center">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="closeAlert(this)" class="text-green-700 hover:text-green-900 font-bold text-xl leading-none">&times;</button>
                </div>
            @endif

            <!-- Notifikasi Error -->
            @if($errors->any())
                <div class="alert-box bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 flex justify-between items-center">
                    <span>{{ $errors->first() }}</span>
                    <button type="button" onclick="closeAlert(this)" class="text-red-700 hover:text-red-900 font-bold text-xl leading-none">&times;</button>
                </div>
            @endif

            <!-- Tab Menu -->
            <div class="flex space-x-1 mb-8 bg-gray-100 p-1 rounded-xl">
                <button id="btn-login" onclick="switchTab('login')" class="flex-1 py-2.5 px-4 rounded-lg font-semibold transition-all duration-300 bg-gradient-to-r from-brand-start to-brand-end text-white shadow-md">
                    Login
                </button>
                <button id="btn-register" onclick="switchTab('register')" class="flex-1 py-2.5 px-4 rounded-lg font-semibold transition-all duration-300 text-gray-500 hover:text-gray-700 bg-transparent">
                    Register
                </button>
            </div>

            <!-- Tab Content Area -->
            <div class="relative">
                
                <!-- ===================== FORM LOGIN ===================== -->
                <div id="form-login" class="block">
                    <form method="POST" action="{{ url('/login') }}">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                            <input type="text" name="username" value="{{ old('username') }}" placeholder="Masukkan username" required 
                                class="w-full rounded-xl px-4 py-3 border border-gray-200 bg-[#fafafa] focus:bg-white focus:ring-2 focus:ring-brand-focus/20 focus:border-brand-focus outline-none transition-all">
                        </div>
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                            <div class="relative">
                                <input type="password" id="loginPassword" name="password" placeholder="Masukkan password" required 
                                    class="w-full rounded-xl px-4 py-3 border border-gray-200 bg-[#fafafa] focus:bg-white focus:ring-2 focus:ring-brand-focus/20 focus:border-brand-focus outline-none transition-all">
                                <button type="button" onclick="togglePassword('loginPassword', this)" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700 focus:outline-none">
                                    <svg class="h-5 w-5 eye-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="w-full rounded-xl px-4 py-3 font-semibold text-white bg-gradient-to-r from-brand-start to-brand-end hover:-translate-y-0.5 hover:shadow-lg hover:shadow-gray-500/30 transition-all duration-300">
                            LOGIN
                        </button>
                    </form>
                </div>

                <!-- ===================== FORM REGISTER ===================== -->
                <div id="form-register" class="hidden">
                    <form method="POST" action="{{ url('/register') }}">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="fullname" value="{{ old('fullname') }}" placeholder="Nama lengkap" required 
                                class="w-full rounded-xl px-4 py-3 border border-gray-200 bg-[#fafafa] focus:bg-white focus:ring-2 focus:ring-brand-focus/20 focus:border-brand-focus outline-none transition-all">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="Alamat email" required 
                                class="w-full rounded-xl px-4 py-3 border border-gray-200 bg-[#fafafa] focus:bg-white focus:ring-2 focus:ring-brand-focus/20 focus:border-brand-focus outline-none transition-all">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                            <input type="text" name="username" value="{{ old('username') }}" placeholder="Pilih username" required 
                                class="w-full rounded-xl px-4 py-3 border border-gray-200 bg-[#fafafa] focus:bg-white focus:ring-2 focus:ring-brand-focus/20 focus:border-brand-focus outline-none transition-all">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                            <div class="relative">
                                <input type="password" id="registerPassword" name="password" placeholder="Buat password" required 
                                    class="w-full rounded-xl px-4 py-3 border border-gray-200 bg-[#fafafa] focus:bg-white focus:ring-2 focus:ring-brand-focus/20 focus:border-brand-focus outline-none transition-all">
                                <button type="button" onclick="togglePassword('registerPassword', this)" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700 focus:outline-none">
                                    <svg class="h-5 w-5 eye-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                            <div class="relative">
                                <input type="password" id="registerPasswordConfirmation" name="password_confirmation" placeholder="Ulangi password" required 
                                    class="w-full rounded-xl px-4 py-3 border border-gray-200 bg-[#fafafa] focus:bg-white focus:ring-2 focus:ring-brand-focus/20 focus:border-brand-focus outline-none transition-all">
                                <button type="button" onclick="togglePassword('registerPasswordConfirmation', this)" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700 focus:outline-none">
                                    <svg class="h-5 w-5 eye-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="w-full rounded-xl px-4 py-3 font-semibold text-white bg-gradient-to-r from-brand-start to-brand-end hover:-translate-y-0.5 hover:shadow-lg hover:shadow-gray-500/30 transition-all duration-300">
                            DAFTAR SEKARANG
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- Javascript Interaktif -->
    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('.eye-icon');
            
            if (input.type === "password") {
                input.type = "text";
                // Ubah SVG menjadi icon mata tercoret (eye-slash)
                icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />`;
            } else {
                input.type = "password";
                // Ubah SVG kembali ke icon mata terbuka
                icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />`;
            }
        }

        function switchTab(tabName) {
            const formLogin = document.getElementById('form-login');
            const formRegister = document.getElementById('form-register');
            const btnLogin = document.getElementById('btn-login');
            const btnRegister = document.getElementById('btn-register');

            const activeClass = ['bg-gradient-to-r', 'from-brand-start', 'to-brand-end', 'text-white', 'shadow-md'];
            const inactiveClass = ['text-gray-500', 'hover:text-gray-700', 'bg-transparent'];

            if (tabName === 'login') {
                formLogin.classList.remove('hidden');
                formRegister.classList.add('hidden');

                btnLogin.classList.add(...activeClass);
                btnLogin.classList.remove(...inactiveClass);
                btnRegister.classList.add(...inactiveClass);
                btnRegister.classList.remove(...activeClass);
            } else {
                formRegister.classList.remove('hidden');
                formLogin.classList.add('hidden');

                btnRegister.classList.add(...activeClass);
                btnRegister.classList.remove(...inactiveClass);
                btnLogin.classList.add(...inactiveClass);
                btnLogin.classList.remove(...activeClass);
            }
        }

        function closeAlert(button) {
            button.closest('.alert-box').remove();
        }
    </script>
</body>
</html>