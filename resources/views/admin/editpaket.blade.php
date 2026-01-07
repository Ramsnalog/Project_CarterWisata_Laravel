@extends('layouts.main')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-10 rounded-3xl shadow-xl border border-gray-100">
    <div class="mb-10">
        <h1 class="text-3xl font-black text-gray-800 tracking-tight">Edit Paket Wisata</h1>
        <p class="text-gray-500 font-medium">Lakukan penyesuaian harga atau detail untuk paket: <span class="text-blue-600">{{ $paket->nama_paket }}</span></p>
    </div>

    <form action="{{ route('admin.update', $paket->id) }}" method="POST" class="space-y-6">
        @csrf 
        @method('PUT') 
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <label class="block text-[10px] font-black uppercase text-gray-400 mb-2 tracking-widest">Nama Paket</label>
                <input type="text" name="nama_paket" value="{{ $paket->nama_paket }}" class="w-full p-4 border border-gray-100 bg-gray-50 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition" required>
            </div>

            <div>
                <label class="block text-[10px] font-black uppercase text-gray-400 mb-2 tracking-widest">Penyesuaian Armada</label>
                <select name="car_id" class="w-full p-4 border border-gray-100 bg-gray-50 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition cursor-pointer" required>
                    @foreach($mobil as $m)
                        <option value="{{ $m->id }}" {{ $m->id == $paket->car_id ? 'selected' : '' }}>
                            {{ $m->nama_mobil }} ({{ $m->kapasitas }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-[10px] font-black uppercase text-gray-400 mb-2 tracking-widest">Daftar Destinasi</label>
            <textarea name="destinasi" rows="3" class="w-full p-4 border border-gray-100 bg-gray-50 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition" required>{{ $paket->destinasi }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <label class="block text-[10px] font-black uppercase text-gray-400 mb-2 tracking-widest">Harga Baru (Rp)</label>
                <input type="number" name="harga" value="{{ $paket->harga }}" class="w-full p-4 border border-gray-100 bg-gray-50 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition" required>
            </div>
        </div>

        <div class="pt-8 flex gap-4 border-t border-gray-50">
            <button type="submit" class="bg-blue-600 text-white font-black py-4 px-10 rounded-2xl hover:bg-blue-700 transition shadow-lg shadow-blue-200 transform active:scale-95">
                Update Data
            </button>
            <a href="{{ route('admin.index') }}" class="bg-gray-100 text-gray-500 font-bold py-4 px-10 rounded-2xl hover:bg-gray-200 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection