@extends('layouts.app')

@section('title', 'Tambah Warung')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Tambah Warung Baru</h1>
        <p class="text-gray-600">Buat warung baru dan akun penjual otomatis</p>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('warungs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
                    @foreach ($errors->all() as $error)
                        <span class="block">{{ $error }}</span>
                    @endforeach
                </div>
            @endif

            <!-- Warung Information -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Warung</h2>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="warung_name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Warung *
                        </label>
                        <input type="text" id="warung_name" name="warung_name" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500"
                               placeholder="Warung Nusantara">
                    </div>
                    <div>
                        <label for="warung_description" class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi
                        </label>
                        <textarea id="warung_description" name="warung_description" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500"
                                  placeholder="Menyediakan makanan khas Indonesia yang lezat"></textarea>
                    </div>
                </div>
            </div>

            <!-- Penjual Information -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Penjual</h2>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="penjual_name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Penjual *
                        </label>
                        <input type="text" id="penjual_name" name="penjual_name" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500"
                               placeholder="Ahmad Rizki">
                    </div>
                    <div>
                        <label for="penjual_email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email Penjual *
                        </label>
                        <input type="email" id="penjual_email" name="penjual_email" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500"
                               placeholder="penjual@warung.com">
                    </div>
                    <div>
                        <label for="penjual_password" class="block text-sm font-medium text-gray-700 mb-2">
                            Password Penjual *
                        </label>
                        <input type="password" id="penjual_password" name="penjual_password" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500"
                               placeholder="Minimal 8 karakter">
                    </div>
                    <div>
                        <label for="penjual_password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            Konfirmasi Password *
                        </label>
                        <input type="password" id="penjual_password_confirmation" name="penjual_password_confirmation" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500"
                               placeholder="Ulangi password">
                    </div>
                </div>
            </div>

            <!-- Images -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Gambar Warung</h2>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="logo" class="block text-sm font-medium text-gray-700 mb-2">
                            Logo Warung
                        </label>
                        <div class="flex items-center space-x-4">
                            <input type="file" id="logo" name="logo" accept="image/*"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500">
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF. Max: 2MB</p>
                    </div>
                    <div>
                        <label for="banner" class="block text-sm font-medium text-gray-700 mb-2">
                            Banner Warung
                        </label>
                        <div class="flex items-center space-x-4">
                            <input type="file" id="banner" name="banner" accept="image/*"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500">
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF. Max: 2MB</p>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between">
                <a href="{{ route('warungs.index') }}" class="text-gray-600 hover:text-gray-900">
                    Batal
                </a>
                <div class="space-x-4">
                    <button type="submit" 
                            class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition">
                        Buat Warung
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
// Password confirmation validation
document.querySelector('form').addEventListener('submit', function(e) {
    const password = document.getElementById('penjual_password').value;
    const confirmation = document.getElementById('penjual_password_confirmation').value;
    
    if (password !== confirmation) {
        e.preventDefault();
        alert('Password dan konfirmasi password tidak cocok!');
        return false;
    }
});
</script>
@endsection
