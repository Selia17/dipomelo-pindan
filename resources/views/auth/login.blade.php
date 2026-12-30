@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <div class="min-h-[calc(100vh-4rem)] flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-md">
            <h2 class="text-center text-lg font-bold text-[#1F2937] mb-4">Dipomelo Pindan</h2>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                <h1 class="text-2xl font-bold text-[#1F2937] mb-4">Masuk</h1>
                @if($errors->has('email'))
                    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-red-800 text-sm">{{ $errors->first('email') }}</div>
                @endif
                <form method="POST" action="{{ url('/login') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5 focus:ring-2 focus:ring-primary" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Kata Sandi</label>
                        <input type="password" name="password" class="w-full rounded-lg bg-[#EEF3FF] border-0 px-4 py-2.5 focus:ring-2 focus:ring-primary" required>
                    </div>
                    <button type="submit" class="w-full bg-primary text-white py-2.5 rounded-lg font-medium hover:bg-primary-dark">Masuk</button>
                </form>
                <p class="text-sm mt-4 text-gray-600">Belum punya akun? <a href="{{ url('/register') }}" class="text-primary font-medium">Daftar</a></p>
            </div>
        </div>
    </div>
@endsection