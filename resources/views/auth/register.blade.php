@extends('layouts.app')

@section('title', 'Register')

@section('content')

<div class="min-h-screen flex items-center justify-center px-6 py-10 relative overflow-hidden">

    <!-- BACKGROUND -->
    <div class="absolute inset-0 -z-10 overflow-hidden">

        <div class="absolute top-0 left-0 w-96 h-96 bg-orange-300/30 rounded-full blur-3xl"></div>

        <div class="absolute bottom-0 right-0 w-[450px] h-[450px] bg-yellow-200/40 rounded-full blur-3xl"></div>

        <div class="absolute top-1/2 left-1/2 w-[350px] h-[350px] bg-pink-200/20 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>

    </div>

    <!-- CARD -->
    <div class="w-full max-w-md">

        <div class="bg-white/70 backdrop-blur-2xl border border-white/50 shadow-2xl rounded-[40px] p-8 md:p-10">

            <!-- LOGO -->
            <div class="text-center mb-8">

                <div class="w-24 h-24 mx-auto rounded-[30px] bg-gradient-to-br from-orange-500 to-yellow-400 flex items-center justify-center shadow-2xl mb-5">

                    <span class="text-white text-4xl font-black">
                        K
                    </span>

                </div>

                <h2 class="text-4xl font-black text-gray-900 mb-2">
                    Register
                </h2>

                <p class="text-gray-500">
                    Buat akun baru KantinKU
                </p>

            </div>

            <!-- ERROR -->
            @if ($errors->any())

            <div class="bg-red-100 border border-red-200 text-red-700 rounded-2xl p-4 mb-6">

                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach

            </div>

            @endif

            <!-- FORM -->
            <form action="{{ route('register') }}" method="POST" class="space-y-5">

                @csrf

                <!-- NAME -->
                <div>

                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Nama lengkap"
                        required
                        class="w-full bg-white/80 border border-gray-200 rounded-2xl px-5 py-4 focus:outline-none focus:ring-4 focus:ring-orange-200 focus:border-orange-400 transition"
                    >

                </div>

                <!-- EMAIL -->
                <div>

                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        required
                        class="w-full bg-white/80 border border-gray-200 rounded-2xl px-5 py-4 focus:outline-none focus:ring-4 focus:ring-orange-200 focus:border-orange-400 transition"
                    >

                </div>

                <!-- ROLE -->
                <div>

                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        Role
                    </label>

                    <select
                        name="role"
                        required
                        class="w-full bg-white/80 border border-gray-200 rounded-2xl px-5 py-4 focus:outline-none focus:ring-4 focus:ring-orange-200 focus:border-orange-400 transition"
                    >

                        <option value="">
                            Pilih Role
                        </option>

                        <option value="siswa">
                            Siswa
                        </option>

                        <option value="penjual">
                            Penjual Kantin
                        </option>

                        <option value="admin">
                            Admin Sekolah
                        </option>

                    </select>

                </div>

                <!-- PASSWORD -->
                <div>

                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        required
                        class="w-full bg-white/80 border border-gray-200 rounded-2xl px-5 py-4 focus:outline-none focus:ring-4 focus:ring-orange-200 focus:border-orange-400 transition"
                    >

                </div>

                <!-- PASSWORD CONFIRM -->
                <div>

                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        Konfirmasi Password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        required
                        class="w-full bg-white/80 border border-gray-200 rounded-2xl px-5 py-4 focus:outline-none focus:ring-4 focus:ring-orange-200 focus:border-orange-400 transition"
                    >

                </div>

                <!-- BUTTON -->
                <button
                    type="submit"
                    class="w-full bg-gradient-to-r from-orange-500 to-yellow-400 hover:scale-[1.02] transition-all duration-300 text-white font-black text-lg py-4 rounded-2xl shadow-2xl"
                >
                    Daftar Sekarang
                </button>

            </form>

            <!-- LOGIN -->
            <div class="mt-8 text-center">

                <p class="text-gray-500">
                    Sudah punya akun?
                </p>

                <a
                    href="{{ route('login') }}"
                    class="inline-block mt-3 text-orange-500 hover:text-orange-600 font-black"
                >
                    Login di sini →
                </a>

            </div>

        </div>

    </div>

</div>

@endsection