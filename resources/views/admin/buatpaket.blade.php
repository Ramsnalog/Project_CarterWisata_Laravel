@extends('layouts.main')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-10 rounded-3xl shadow-xl border border-gray-100">
    <div class="mb-10">
        <h1 class="text-3xl font-black text-gray-800 tracking-tight">Tambah Paket Wisata</h1>
        <p class="text-gray-500 font-medium">Lengkapi formulir untuk menambah layanan Tiga Sekawan Travel</p>
    </div>

    <form action="{{ route('admin.store') }}" method="POST" class="space-y-6">
        @csrf 
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <label class="block text-[10px] font-black uppercase text-gray-400 mb-2 tracking-widest">Nama Paket</label>
                <input type="text" name="nama_paket" class="w-full p-4 border border-gray-100 bg-gray-50 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="Contoh: Paket 5: City Tour" required>
            </div>

            <div>
                <label class="block text-[10px] font-black uppercase text-gray-400 mb-2 tracking-widest">Pilihan Armada Utama</label>
                <select name="car_id" class="w-full p-4 border border-gray-100 bg-gray-50 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition cursor-pointer" required>
                    <option value="" disabled selected>Pilih Mobil...</option>
                    @foreach($mobil as $m)
                        <option value="{{ $m->id }}">{{ $m->nama_mobil }} ({{ $m->kapasitas }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-[10px] font-black uppercase text-gray-400 mb-2 tracking-widest">Daftar Destinasi</label>
            <textarea name="destinasi" rows="3" class="w-full p-4 border border-gray-100 bg-gray-50 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="Pisahkan dengan koma..." required></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <label class="block text-[10px] font-black uppercase text-gray-400 mb-2 tracking-widest">Harga Dasar (Rp)</label>
                <input type="number" name="harga" class="w-full p-4 border border-gray-100 bg-gray-50 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="500000" required>
            </div>

            <div>
                <label class="block text-[10px] font-black uppercase text-gray-400 mb-2 tracking-widest">Link Foto Wisata (ImgBB)</label>
                <input type="url" name="foto_url" class="w-full p-4 border border-gray-100 bg-gray-50 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="https://i.ibb.co/...">
            </div>
        </div>

        <div class="pt-8 flex gap-4">
            <button type="submit" class="bg-blue-600 text-white font-black py-4 px-10 rounded-2xl hover:bg-blue-700 transition shadow-lg shadow-blue-200 transform active:scale-95">
                Simpan Paket
            </button>
            <a href="{{ route('admin.index') }}" class="bg-gray-100 text-gray-500 font-bold py-4 px-10 rounded-2xl hover:bg-gray-200 transition text-center">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection