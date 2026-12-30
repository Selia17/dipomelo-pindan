@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
    <div class="max-w-md mx-auto mt-10">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <h1 class="text-2xl font-bold text-[#1F2937] mb-1">Daftar</h1>
            <p class="text-sm text-gray-500 mb-6">Buat akun baru untuk reservasi.</p>
            <form method="POST" action="{{ url('/register') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Nama</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5 focus:ring-2 focus:ring-primary" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5 focus:ring-2 focus:ring-primary" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Nomor HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5 focus:ring-2 focus:ring-primary" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Kata Sandi</label>
                    <input type="password" name="password" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5 focus:ring-2 focus:ring-primary" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5 focus:ring-2 focus:ring-primary" required>
                </div>
                <button type="submit" class="w-full bg-primary text-white py-2.5 rounded-lg font-medium hover:bg-primary-dark">Daftar</button>
            </form>
            <p class="text-sm mt-4 text-gray-600">Sudah punya akun? <a href="{{ url('/login') }}" class="text-primary font-medium">Masuk</a></p>
        </div>
    </div>
@endsection