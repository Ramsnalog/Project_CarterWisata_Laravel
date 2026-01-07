@extends('layouts.main')

@section('content')
<div class="flex items-center justify-center min-h-[70vh]">
    <div class="w-full max-w-md bg-white p-10 rounded-3xl shadow-xl border border-gray-100">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-black text-gray-800">Admin Login</h1>
            <p class="text-gray-400 text-sm mt-2">Tiga Sekawan Travel Panel</p>
        </div>

        @if($errors->any())
            <div class="bg-red-100 text-red-600 p-4 rounded-xl mb-6 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/login" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-xs font-black uppercase text-gray-400 mb-2">Email Address</label>
                <input type="email" name="email" class="w-full p-4 border rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="admin@travel.com" required>
            </div>
            <div>
                <label class="block text-xs font-black uppercase text-gray-400 mb-2">Password</label>
                <input type="password" name="password" class="w-full p-4 border rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="w-full bg-blue-600 text-white font-black py-4 rounded-2xl hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                Masuk ke Dashboard
            </button>
        </form>
    </div>
</div>
@endsection