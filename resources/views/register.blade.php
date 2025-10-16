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
    <title>Merch Store - Register</title>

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
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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

        .register-container {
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

        .floating-input:focus ~ label,
        .floating-input:not(:placeholder-shown) ~ label {
            top: -10px;
            left: 10px;
            font-size: 0.75rem;
            background-color: white;
            padding: 0 5px;
            color: #3B82F6;
        }

        .register-icon {
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
        }

        .document {
            animation: float 3s ease-in-out infinite;
        }

        .pen {
            transform-origin: center;
            animation: write 4s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
            100% { transform: translateY(0px); }
        }

        @keyframes write {
            0% { transform: translateX(0) rotate(0deg); }
            25% { transform: translateX(5px) rotate(5deg); }
            50% { transform: translateX(0) rotate(0deg); }
            75% { transform: translateX(-5px) rotate(-5deg); }
            100% { transform: translateX(0) rotate(0deg); }
        }

        .checkmark {
            stroke-dasharray: 100;
            stroke-dashoffset: 100;
            animation: draw 2s ease-in-out forwards;
            animation-delay: 1s;
        }

        @keyframes draw {
            to {
                stroke-dashoffset: 0;
            }
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">
    @include('sweetalert::alert')

    <!-- Register Section -->
    <section class="py-12 md:py-20 hero-bg">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto register-container bg-white flex flex-col md:flex-row">

                <!-- Left Illustration Section -->
                <div class="md:w-1/2 bg-gradient-to-br from-secondary to-green-400 p-8 md:p-12 flex items-center justify-center">
                    <div class="text-center text-white">
                        <div class="register-icon mx-auto mb-6 w-48 h-48">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-full h-full">
                                <!-- Document -->
                                <path class="document" fill="rgba(255,255,255,0.9)"
                                      d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline class="document" points="14 2 14 8 20 8" fill="rgba(255,255,255,0.7)" />
                                <!-- Pen -->
                                <path class="pen" fill="rgba(59, 130, 246, 0.8)"
                                      d="M11.5 15.5L15 12l-3.5-3.5L8 12z" transform="rotate(45 12 12)" />
                                <line class="pen" x1="14" y1="10" x2="18" y2="6" stroke="white" stroke-width="1.5" />
                                <!-- Checkmark -->
                                <path class="checkmark" fill="none" stroke="white" stroke-width="2" d="M8 14l3 3 5-6" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold mb-2">Buat Akun</h3>
                        <p class="opacity-90">Ikuti kami hari ini juga dan jelajahi koleksi terbaru kami.</p>
                    </div>
                </div>

                <!-- Right Form Section -->
                <div class="md:w-1/2 p-8 md:p-12">
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-bold text-dark">Buat Akun Anda!</h2>
                        <p class="text-gray-600 mt-2">Mohon isi form dibawah ini untuk membuat akun.</p>
                    </div>

                    <form class="space-y-6" method="POST" action="{{ route('post.register') }}">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="name" id="name"
                                   class="floating-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                   placeholder="Nama">
                        </div>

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
                                <i class="fas fa-user-plus mr-2"></i>
                                Buat Akun
                            </button>
                        </div>
                    </form>

                    <div class="mt-6">
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-300"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-2 bg-white text-gray-500">Sudah punya akun?</span>
                            </div>
                        </div>

                        <div class="mt-4">
                            <a href="/"
                               class="w-full inline-flex justify-center items-center px-4 py-3 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                                <i class="fas fa-sign-in-alt mr-2"></i>
                                Masuk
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
            if (input.value !== '') {
                input.parentNode.classList.add('focus');
            }
        });
    </script>
</body>
</html>
