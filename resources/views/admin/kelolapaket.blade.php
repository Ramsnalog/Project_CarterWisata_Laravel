@extends('layouts.main')

@section('content')
<div class="max-w-6xl mx-auto pt-24 px-4 py-8">

    <div class="flex justify-between items-center mb-10">
        <div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tight">Panel Kelola Paket</h1>
            <p class="text-gray-500 font-medium">Dashboard Admin Tiga Sekawan Travel</p>
        </div>
        <a href="{{ route('admin.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-2xl transition shadow-lg shadow-blue-200 transform active:scale-95">
            + Tambah Paket Baru
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-8 font-bold flex justify-between items-center">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-green-900">&times;</button>
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-separate border-spacing-y-3">
            <thead class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em]">
                <tr>
                    <th class="px-6 py-4">Informasi Paket</th>
                    <th class="px-6 py-4">Armada</th>
                    <th class="px-6 py-4">Harga Dasar</th>
                    <th class="px-6 py-4 text-center">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($semua_paket as $item)
                <tr class="bg-white hover:bg-blue-50/30 transition-colors group">
                    <td class="px-6 py-5 rounded-l-[1.5rem] border-y border-l border-slate-100 shadow-sm">
                        <div class="flex items-center gap-4">
                            <img src="{{ $item->foto_url }}" class="w-12 h-12 rounded-xl object-cover">
                            <span class="font-bold text-slate-700">{{ $item->nama_paket }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-5 border-y border-slate-100 shadow-sm">
                        <span class="bg-blue-100/50 text-blue-700 px-3 py-1 rounded-lg text-[10px] font-black">{{ $item->mobil->nama_mobil }}</span>
                    </td>
                    <td class="px-6 py-5 border-y border-slate-100 shadow-sm font-black text-slate-800">
                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-5 rounded-r-[1.5rem] border-y border-r border-slate-100 shadow-sm text-center">
                        <div class="flex justify-center gap-3">
                            <a href="{{ route('admin.edit', $item->id) }}" class="bg-slate-50 p-2 rounded-lg text-slate-400 hover:text-yellow-600 hover:bg-yellow-50 transition">✏️</a>
                            <form action="{{ route('admin.destroy', $item->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="bg-slate-50 p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition" onclick="return confirm('Hapus?')">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection