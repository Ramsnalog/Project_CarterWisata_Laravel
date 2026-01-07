@extends('layouts.main')

@section('content')

<div class="w-full min-h-screen pb-20 pt-24 bg-cover bg-center bg-fixed font-sans" 
     style="background-image: linear-gradient(rgba(255, 255, 255, 0.85), rgba(255, 255, 255, 0.85)), url('{{ asset('img/bg-web.jpg') }}');">     
    
    <div class="relative z-10 px-4 md:px-10 max-w-7xl mx-auto mt-6">
        
        <div class="flex items-center gap-4 mb-8">
            <a href="/" class="group flex items-center gap-2 text-slate-600 hover:text-white bg-white hover:bg-orange-600 px-5 py-2.5 rounded-full transition-all duration-300 shadow-md border border-slate-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span class="font-bold text-sm">Kembali</span>
            </a>
            
            <div class="hidden md:flex items-center text-sm text-slate-500">
                <span>Beranda</span>
                <span class="mx-2">/</span>
                <span>Paket Wisata</span>
                <span class="mx-2">/</span>
                <span class="text-orange-600 font-bold">{{ $paket->nama_paket }}</span>
            </div>
        </div>

        <div class="mb-10">
            <h1 class="text-4xl md:text-6xl font-black text-slate-900 drop-shadow-sm mb-2">
                {{ $paket->nama_paket }}
            </h1>
            <p class="text-slate-600 text-lg md:text-xl font-medium">
                Perjalanan seru & tak terlupakan menanti Anda.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2 space-y-8">
                
                <div class="bg-white p-2 rounded-[2rem] shadow-xl border border-orange-100">
                    <img 
                        src="{{ asset('img/destinasi/' . $paket->id . '.png') }}" 
                        class="w-full h-auto rounded-[1.8rem] object-cover aspect-video"
                        alt="{{ $paket->nama_paket }}"
                        onerror="this.onerror=null; this.src='https://placehold.co/800x500?text=Foto+Tidak+Ada';"
                    >
                </div>

                <div class="bg-white rounded-[2rem] shadow-lg border border-orange-50 p-6 md:p-8">
                    <div class="flex items-center gap-3 mb-6 border-b border-slate-100 pb-4">
                        <div class="bg-orange-100 p-2.5 rounded-xl">
                            <svg class="w-6 h-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-800">Rencana Perjalanan</h3>
                    </div>

                    <div class="relative overflow-x-auto rounded-xl border border-slate-200">
                        <table class="w-full text-sm text-left text-slate-600">
                            <thead class="text-xs text-orange-700 uppercase bg-orange-50">
                                <tr>
                                    <th scope="col" class="px-6 py-4 rounded-tl-xl">Urutan</th>
                                    <th scope="col" class="px-6 py-4">Destinasi / Aktivitas</th>
                                    <th scope="col" class="px-6 py-4 rounded-tr-xl">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $destinations = explode(',', $paket->destinasi ?? 'Hubungi Admin untuk Detail');
                                @endphp

                                @foreach($destinations as $index => $dest)
                                <tr class="bg-white border-b hover:bg-orange-50/30 transition-colors">
                                    <td class="px-6 py-4 font-bold text-orange-600">
                                        <span class="bg-orange-100 px-2 py-1 rounded-md">
                                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-slate-800 text-base">
                                        {{ trim($dest) }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-500 text-xs uppercase font-bold tracking-wide">
                                        Wisata Seru
                                    </td>
                                </tr>
                                @endforeach
                                
                                <tr class="bg-slate-50">
                                    <td class="px-6 py-4 font-bold text-slate-400">END</td>
                                    <td class="px-6 py-4 font-bold text-slate-600">Drop Off (Hotel / Pusat Oleh-oleh)</td>
                                    <td class="px-6 py-4 text-green-600 font-bold text-xs uppercase">Selesai</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="sticky top-28 space-y-6">
                    
                    <div class="bg-white rounded-[2rem] shadow-xl p-8 relative overflow-hidden border border-orange-100">
                        <div class="absolute -top-10 -right-10 w-32 h-32 bg-orange-50 rounded-full blur-2xl"></div>

                        <p class="text-slate-500 font-bold text-xs uppercase tracking-widest mb-1">Harga Mulai Dari</p>
                        <div class="flex items-center mb-6">
                            <span class="text-lg font-bold text-orange-600 mr-1">Rp</span>
                            <span class="text-4xl md:text-5xl font-black text-slate-900 tracking-tight">
                                {{ number_format($paket->harga, 0, ',', '.') }}
                            </span>
                        </div>

                        <hr class="border-dashed border-slate-200 mb-6">

                       <div class="bg-slate-50 p-4 rounded-xl border border-slate-100 mb-6">
                            <p class="text-xs text-slate-500 font-bold uppercase mb-1">Armada Dasar:</p>
                            <p class="text-lg font-bold text-slate-800 mb-3">Avanza / Calya / Sigra</p>
                            
                            <div class="flex gap-2 items-start bg-blue-50/50 border border-blue-100 p-2.5 rounded-lg">
                                <svg class="w-4 h-4 text-blue-600 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="text-[13px] text-slate-600 leading-snug font-large">
                                    Harga tertera berlaku untuk armada dasar tersebut<span class="text-slate-800 font-bold"> (Kapasitas 1-6 Orang).</span> 
                                    <br><br>
                                    <span class="text-orange-700 font-bold">Butuh Innova / Hiace?</span><br>
                                    Silakan hubungi admin untuk penyesuaian harga.
                                </p>
                            </div>
                        </div>

                        <a href="https://wa.me/62818189909?text=Halo%20admin%20Kawan%20Tour%20and%20Travel!,%20saya%20tertarik%20dengan%20paket:%20{{ urlencode($paket->nama_paket) }},%20berikan%20saya%20informasi%20lebih%20lanjut"                           class="group relative flex items-center justify-center gap-3 w-full bg-[#25D366] hover:bg-[#1ebc57] text-white font-bold py-4 rounded-xl shadow-lg shadow-green-500/30 transition-all hover:-translate-y-1 overflow-hidden">
                            <div class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:animate-[shimmer_1.5s_infinite]"></div>
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            Booking via WhatsApp
                        </a>
                    </div>
                    
                    <div class="bg-white rounded-[2rem] p-6 border border-slate-200 shadow-md">
                        <h4 class="font-bold text-slate-800 mb-4 text-lg border-b border-slate-100 pb-2">Fasilitas</h4>
                        
                        <ul class="space-y-3 text-sm font-medium text-slate-600">
                            <li class="flex items-center gap-3">
                                <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                </div>
                                <span>Mobil</span>
                            </li>

                            <li class="flex items-center gap-3">
                                <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                </div>
                                <span>Driver Berpengalaman</span>
                            </li>

                            <li class="flex items-center gap-3">
                                <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                </div>
                                <span>BBM</span>
                            </li>

                             <li class="flex items-center gap-3">
                                <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                                </div>
                                <span>Air Mineral</span>
                            </li>

                            <li class="flex items-center gap-3">
                                <div class="w-6 h-6 rounded-full bg-red-100 flex items-center justify-center text-red-600 shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" /></svg>
                                </div>
                                <span>Tiket Masuk Wisata & Parkir</span>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>

<!-- <div class="lg:col-span-1">
                <div class="sticky top-28 space-y-6">
                    
                    <div class="bg-white rounded-[2rem] shadow-xl p-8 relative overflow-hidden border border-orange-100">
                        <div class="absolute -top-10 -right-10 w-32 h-32 bg-orange-50 rounded-full blur-2xl"></div>

                        <p class="text-slate-500 font-bold text-xs uppercase tracking-widest mb-1">Harga Mulai Dari</p>
                        
                        <div class="flex items-center mb-6">
                            <span class="text-sm font-bold text-orange-600 mr-1">Rp</span>
                            <span class="text-4xl md:text-5xl font-black text-slate-900 tracking-tight">
                                {{ number_format($paket->harga, 0, ',', '.') }}
                            </span>
                        </div>

                        <hr class="border-dashed border-slate-200 mb-6">

                        <div class="flex items-center gap-3 mb-6 bg-slate-50 p-3 rounded-xl border border-slate-100">
                            <div class="bg-white p-2 rounded-lg shadow-sm text-2xl">🚗</div>
                            <div>
                                <p class="text-xs text-slate-500 font-bold uppercase">Armada</p>
                                <p class="text-sm font-bold text-slate-800">Toyota Avanza Veloz</p>
                            </div>
                        </div>

                        <a href="https://wa.me/628123456789?text=Halo%20Tiga%20Sekawan,%20saya%20tertarik%20booking%20paket:%20{{ urlencode($paket->nama_paket) }}" 
                           class="group relative flex items-center justify-center gap-3 w-full bg-[#25D366] hover:bg-[#1ebc57] text-white font-bold py-4 rounded-xl shadow-lg shadow-green-500/30 transition-all hover:-translate-y-1 overflow-hidden">
                            <div class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:animate-[shimmer_1.5s_infinite]"></div>
                            
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            Booking via WhatsApp
                        </a>
                    </div>
                    
                    <div class="bg-white rounded-[2rem] p-6 border border-slate-200 shadow-md">
                        <h4 class="font-bold text-slate-800 mb-3 flex items-center gap-2">
                            <span class="text-xl">ℹ️</span> Fasilitas
                        </h4>
                        <div class="text-sm text-slate-600 space-y-2">
                            <p><strong>Sudah Termasuk:</strong><br>Mobil, Driver Berpengalaman, BBM.</p>
                            <p class="text-slate-400"><strong>Belum Termasuk:</strong><br>Tiket Masuk Wisata & Parkir.</p>
                        </div>
                    </div>

                </div>
            </div> -->

            <!-- <div class="lg:col-span-1">
                <div class="sticky top-28 space-y-6">
                    
                    <div class="bg-white rounded-[2rem] shadow-xl p-8 relative overflow-hidden border border-orange-100">
                        <div class="absolute -top-10 -right-10 w-32 h-32 bg-orange-50 rounded-full blur-2xl"></div>

                        <p class="text-slate-500 font-bold text-xs uppercase tracking-widest mb-1">Total Biaya</p>
                        
                        <div class="flex items-center mb-6">
                            <span class="text-lg font-bold text-orange-600 mr-1">Rp</span>
                            <span class="text-4xl md:text-5xl font-black text-slate-900 tracking-tight">
                                {{ number_format($paket->harga, 0, ',', '.') }}
                            </span>
                        </div>

                        <hr class="border-dashed border-slate-200 mb-6">

                        <div class="flex items-center gap-3 mb-6 bg-slate-50 p-3 rounded-xl border border-slate-100">
                            <div class="bg-white p-2 rounded-lg shadow-sm text-2xl">🚗</div>
                            <div>
                                <p class="text-xs text-slate-500 font-bold uppercase">Armada</p>
                                <p class="text-sm font-bold text-slate-800">Avanza / Innova Reborn</p>
                            </div>
                        </div>

                        <a href="https://wa.me/628123456789?text=Halo%20Tiga%20Sekawan,%20saya%20tertarik%20booking%20paket:%20{{ urlencode($paket->nama_paket) }}" 
                           class="group relative flex items-center justify-center gap-3 w-full bg-[#25D366] hover:bg-[#1ebc57] text-white font-bold py-4 rounded-xl shadow-lg shadow-green-500/30 transition-all hover:-translate-y-1 overflow-hidden">
                            <div class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:animate-[shimmer_1.5s_infinite]"></div>
                            
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            Booking via WhatsApp
                        </a>
                    </div>
                    
                    <div class="bg-white rounded-[2rem] p-6 border border-slate-200 shadow-md">
                        <h4 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <span class="text-xl">📋</span> Fasilitas Paket
                        </h4>
                        <ul class="space-y-3 text-sm font-medium text-slate-600">
                            <li class="flex items-center gap-3">
                                <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600">✓</div>
                                <span>Private Car (AC Dingin)</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600">✓</div>
                                <span>Driver Berpengalaman</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600">✓</div>
                                <span>BBM (Bensin)</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <div class="w-6 h-6 rounded-full bg-red-100 flex items-center justify-center text-red-600">✕</div>
                                <span>Tiket Masuk & Parkir</span>
                            </li>
                        </ul>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
</div>

@endsection