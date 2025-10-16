<!DOCTYPE html>
<html lang="zxx" class="no-js">
<head>
    <!-- Mobile Specific Meta -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/templates/user/img/fav.png') }}">

    <!-- Author Meta -->
    <meta name="author" content="CodePixar">

    <!-- Meta Description -->
    <meta name="description" content="">

    <!-- Meta Keyword -->
    <meta name="keywords" content="">

    <!-- Meta Character Set -->
    <meta charset="UTF-8">

    <!-- Site Title -->
    <title>Merch Store - Login</title>

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3B82F6',
                        secondary: '#10B981',
                        accent: '#F59E0B',
                        dark: '#1F2937',
                        light: '#F9FAFB',
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .hero-bg {
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        }
        .navbar {
            backdrop-filter: blur(8px);
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .login-container {
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            overflow: hidden;
        }
        .password-toggle {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .password-toggle:hover {
            color: #3B82F6;
        }
        .input-group {
            position: relative;
        }
        .floating-label {
            position: absolute;
            pointer-events: none;
            left: 12px;
            top: 12px;
            transition: 0.2s ease all;
            color: #9CA3AF;
            font-size: 0.875rem;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">
    @include('sweetalert::alert')

    <!-- Login Section -->
    <section class="py-12 md:py-20 hero-bg">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto login-container bg-white flex flex-col md:flex-row">

                <!-- Left Side (Illustration) -->
                <div class="md:w-1/2 bg-gradient-to-br from-primary to-blue-400 p-8 md:p-12 flex items-center justify-center">
                    <div class="text-center text-white">
                        <div class="security-icon mx-auto mb-6 w-48 h-48">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-full h-full">
                                <!-- Shield Background -->
                                <path fill="rgba(255,255,255,0.9)" d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z" />
                                <!-- Lock Body -->
                                <rect x="9" y="11" width="6" height="7" rx="1"
                                      fill="rgba(59, 130, 246, 0.8)" stroke="white" stroke-width="1.5" />
                                <!-- Keyhole -->
                                <circle cx="12" cy="14" r="1.5" fill="white" />
                                <!-- Lock Top -->
                                <path d="M11 9h2v2h-2z" fill="rgba(59, 130, 246, 0.8)" stroke="white" stroke-width="1.5" />
                                <rect x="8.5" y="7.5" width="7" height="3" rx="1.5" fill="none" stroke="white" stroke-width="1.5" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold mb-2">Selamat Datang!</h3>
                        <p class="opacity-90">Masuk untuk mengakses fitur website kami.</p>
                    </div>
                </div>

                <!-- Right Side (Login Form) -->
                <div class="md:w-1/2 p-8 md:p-12">
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-bold text-dark">Masuk ke akun anda!</h2>
                        <p class="text-gray-600 mt-2">Masukkan kredensial akun anda untuk melakukan autentikasi.</p>
                    </div>

                    <form class="space-y-6" method="POST" action="/post-login">
                        @csrf
                        <div class="input-group">
                            <input type="email" name="email" id="email"
                                   class="floating-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                   placeholder="Alamat Email">
                        </div>

                        <div class="input-group relative">
                            <input type="password" name="password" id="password"
                                   class="floating-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                   placeholder="Password">
                            <span class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <i class="password-toggle far fa-eye text-gray-400" id="togglePassword"></i>
                            </span>
                        </div>

                        <div>
                            <button type="submit"
                                    class="w-full bg-primary hover:bg-primary/90 text-white font-medium py-3 px-4 rounded-lg transition shadow-md flex items-center justify-center">
                                Masuk
                                <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </form>

                    <div class="mt-6">
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-300"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-2 bg-white text-gray-500">Belum punya akun?</span>
                            </div>
                        </div>

                        <div class="mt-4">
                            <a href="{{ route('register') }}"
                               class="w-full inline-flex justify-center items-center px-4 py-3 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                                <i class="fas fa-user-plus mr-2"></i>
                                Buat Akun Baru
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        document.querySelectorAll('.floating-input').forEach(input => {
            input.addEventListener('focus', () => {
                input.parentNode.classList.add('focus');
            });
            input.addEventListener('blur', () => {
                if (input.value === '') {
                    input.parentNode.classList.remove('focus');
                }
            });
        });
    </script>
</body>
</html>
