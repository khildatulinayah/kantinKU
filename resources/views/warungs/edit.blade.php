@extends('layouts.app')

@section('title', 'Edit Warung')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Edit Warung</h1>
        <p class="text-gray-600">Perbarui informasi warung dan penjual</p>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('warungs.update', $warung) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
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
                               value="{{ old('warung_name', $warung->name) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500">
                    </div>
                    <div>
                        <label for="warung_description" class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi
                        </label>
                        <textarea id="warung_description" name="warung_description" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500">{{ old('warung_description', $warung->description) }}</textarea>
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
                               value="{{ old('penjual_name', $warung->user->name) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500">
                    </div>
                    <div>
                        <label for="penjual_email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email Penjual *
                        </label>
                        <input type="email" id="penjual_email" name="penjual_email" required
                               value="{{ old('penjual_email', $warung->user->email) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500">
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
                        @if($warung->logo)
                            <div class="mb-2">
                                <img src="{{ asset('images/warungs/' . $warung->logo) }}" alt="Logo saat ini" 
                                     class="w-20 h-20 rounded-full object-cover border-2 border-gray-200">
                            </div>
                        @endif
                        <input type="file" id="logo" name="logo" accept="image/*"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500">
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF. Max: 2MB. Kosongkan jika tidak ingin mengubah.</p>
                    </div>
                    <div>
                        <label for="banner" class="block text-sm font-medium text-gray-700 mb-2">
                            Banner Warung
                        </label>
                        @if($warung->banner)
                            <div class="mb-2">
                                <img src="{{ asset('images/warungs/' . $warung->banner) }}" alt="Banner saat ini" 
                                     class="w-32 h-20 object-cover rounded border-2 border-gray-200">
                            </div>
                        @endif
                        <input type="file" id="banner" name="banner" accept="image/*"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500">
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF. Max: 2MB. Kosongkan jika tidak ingin mengubah.</p>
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
                        Update Warung
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
