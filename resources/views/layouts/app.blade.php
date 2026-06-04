<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KantinKU')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        orange: {
                            500: '#ff6b35',
                            600: '#ea580c',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        * {
            scroll-behavior: smooth;
        }

        body {
            overflow-x: hidden;
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-thumb {
            background: #ff6b35;
            border-radius: 20px;
        }

        .glass {
            background: rgba(255,255,255,0.7);
            backdrop-filter: blur(20px);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-orange-50 via-white to-yellow-50 min-h-screen">

    <!-- NAVBAR -->
    <nav class="sticky top-0 z-50 bg-white/70 backdrop-blur-xl border-b border-orange-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-center justify-between h-20">

                <!-- LOGO -->
                <a href="/" class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-orange-500 to-yellow-400 flex items-center justify-center shadow-lg">
                        <span class="text-white text-xl font-black">K</span>
                    </div>

                    <div>
                        <h1 class="text-2xl font-extrabold bg-gradient-to-r from-orange-500 to-yellow-400 bg-clip-text text-transparent">
                            KantinKU
                        </h1>

                        <p class="text-xs text-gray-500">
                            Kantin Sekolah Modern
                        </p>
                    </div>
                </a>

                <!-- MENU -->
                @auth
                <div class="hidden md:flex items-center gap-3">

                    <a href="{{ route('dashboard') }}"
                        class="px-5 py-2 rounded-2xl hover:bg-orange-50 text-gray-700 hover:text-orange-500 transition">
                        Dashboard
                    </a>

                    <a href="{{ route('warungs.browse') }}"
                        class="px-5 py-2 rounded-2xl hover:bg-orange-50 text-gray-700 hover:text-orange-500 transition">
                        Warung
                    </a>

                    <a href="{{ route('menus.index') }}"
                        class="px-5 py-2 rounded-2xl hover:bg-orange-50 text-gray-700 hover:text-orange-500 transition">
                        Menu
                    </a>

                    <a href="{{ route('orders.create') }}"
                        class="px-5 py-2 rounded-2xl hover:bg-orange-50 text-gray-700 hover:text-orange-500 transition">
                        Keranjang
                    </a>

                    <a href="{{ route('orders.index') }}"
                        class="px-5 py-2 rounded-2xl hover:bg-orange-50 text-gray-700 hover:text-orange-500 transition">
                        Pesanan
                    </a>
                </div>

                <div class="flex items-center gap-4">

                    <div class="hidden md:block text-right">
                        <p class="font-semibold text-gray-800">
                            {{ Auth::user()->name }}
                        </p>

                        <p class="text-xs text-gray-500">
                            Siswa
                        </p>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button
                            class="bg-gradient-to-r from-orange-500 to-orange-400 text-white px-5 py-2 rounded-2xl shadow-lg hover:scale-105 transition">
                            Logout
                        </button>
                    </form>
                </div>
                @else
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}"
                        class="text-gray-700 hover:text-orange-500">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                        class="bg-gradient-to-r from-orange-500 to-yellow-400 text-white px-5 py-2 rounded-2xl shadow-lg hover:scale-105 transition">
                        Register
                    </a>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- FLASH MESSAGE -->
    <div class="max-w-7xl mx-auto px-6 mt-6">

        @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 px-5 py-4 rounded-2xl mb-4">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-100 border border-red-200 text-red-700 px-5 py-4 rounded-2xl mb-4">
            {{ session('error') }}
        </div>
        @endif
    </div>

    <!-- CONTENT -->
    <main class="max-w-7xl mx-auto px-6 py-8">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="mt-20 border-t border-orange-100 bg-white/60 backdrop-blur-xl">
        <div class="max-w-7xl mx-auto px-6 py-8 text-center">
            <h2 class="text-xl font-bold text-orange-500 mb-2">
                KantinKU
            </h2>

            <p class="text-gray-500 text-sm">
                Aplikasi kantin sekolah modern yang cepat, praktis, dan kekinian.
            </p>
        </div>
    </footer>

</body>
</html>