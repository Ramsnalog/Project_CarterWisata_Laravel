@extends('layouts.main')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<style>
    .swiper-pagination-bullet-active {
        background-color: #f97316 !important; 
    }
</style>

<div class="w-full min-h-screen pb-20 pt-24 bg-cover bg-center bg-fixed" 
     style="background-image: linear-gradient(rgba(255, 255, 255, 0.82), rgba(255, 255, 255, 0.82)), url('img/bg-web.jpg');">     
    <div class="text-center mb-12 pt-10">
        <h3 class="text-4xl font-extrabold text-slate-900 mb-2">
            "Perjalanan <span class="text-orange-500 italic">Nyaman,</span>  Kenangan <span class="text-orange-500 italic">Tak Terlupakan</span>"
        </h3>
    </div>

    @if($semua_paket->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 px-4 md:px-10">    
            @foreach($semua_paket as $item)
            <div class="group bg-white rounded-[2rem] border border-orange-100 p-2 transition-all duration-500 hover:shadow-[0_20px_50px_rgba(249,_115,_22,_0.15)] hover:-translate-y-2">
                <div class="relative overflow-hidden rounded-[1.6rem] h-60">
                    
                    <img 
                        src="{{ asset('img/destinasi/' . $item->id . '.png') }}" 
                        class="w-full h-auto rounded-[1.8rem] object-cover aspect-video"
                        alt="{{ $item->nama_paket }}"
                        onerror="this.onerror=null; this.src='https://placehold.co/800x500?text=Foto+Tidak+Ada';"
                    >
                    
                </div>

                <div class="p-6">
                    <h3 class="text-xl font-black text-slate-800 mb-2 group-hover:text-orange-600 transition-colors">{{ $item->nama_paket }}</h3>
                    <p class="text-[11px] font-bold text-slate-800 uppercase tracking-tight">Destinasi:</p>
                    <p class="text-slate-600 font-medium text-sm mb-4 leading-relaxed line-clamp-2">{{ $item->destinasi }}</p>
                    
                    <div class="mb-5">
                        <p class="text-[11px] font-bold text-slate-800 uppercase tracking-tight">Include:</p>
                        <p class="text-sm text-slate-600 font-medium">Mobil + Driver + BBM</p>
                    </div>
                
                    <div class="flex items-center justify-between pt-5 border-t border-orange-50">
                        <div>
                            <p class="text-[10px] font-bold text-slate-500 uppercase">Mulai Dari</p>
                            <p class="text-xl font-black text-slate-900">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                        </div>
                        
                        <a href="{{ route('paket.show', $item->id) }}" class="bg-orange-50 text-orange-600 p-3 rounded-2xl hover:bg-orange-500 hover:text-white transition-all duration-300 shadow-sm hover:shadow-orange-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-10 text-gray-500">Belum ada paket tersedia.</div>
    @endif

    <hr class="border-orange-200 mb-16 mt-16 mx-10 opacity-50">

    <div class="text-center mb-8">
        <h2 class="text-4xl font-bold text-slate-800">Pilihan Armada Kami</h2>
    </div>

    <div class="swiper mySwiper w-full px-1 md:px-2 pb-10 max-w-[95%] mx-auto">  
        <div class="swiper-wrapper py-4">
            
            <div class="swiper-slide bg-white rounded-3xl shadow-lg p-6 flex flex-col items-center border border-orange-50 h-auto hover:shadow-xl transition-shadow duration-300">
                <div class="w-full h-48 mb-4 bg-orange-50/50 rounded-xl overflow-hidden flex items-center justify-center">
                    <img src="img/armada/calya.png" alt="Toyota Calya" class="w-full h-full object-contain hover:scale-110 transition-transform duration-500">
                </div>
                <h3 class="text-xl font-bold text-slate-800">TOYOTA CALYA</h3>
                <p class="text-slate-500 mt-1 text-sm">Maks. 6 Orang</p>
            </div>

            <div class="swiper-slide bg-white rounded-3xl shadow-lg p-6 flex flex-col items-center border border-orange-50 h-auto hover:shadow-xl transition-shadow duration-300">
                <div class="w-full h-48 mb-4 bg-orange-50/50 rounded-xl overflow-hidden flex items-center justify-center">
                    <img src="img/armada/sigra.png" alt="Daihatsu Sigra" class="w-full h-full object-contain hover:scale-110 transition-transform duration-500">
                </div>
                <h3 class="text-xl font-bold text-slate-800">DAIHATSU SIGRA</h3>
                <p class="text-slate-500 mt-2 text-sm">Kapasitas:Maks. 6 Orang</p>
            </div>

            <div class="swiper-slide bg-white rounded-3xl shadow-lg p-6 flex flex-col items-center border border-orange-50 h-auto hover:shadow-xl transition-shadow duration-300">
                <div class="w-full h-48 mb-4 bg-orange-50/50 rounded-xl overflow-hidden flex items-center justify-center">
                    <img src="img/armada/veloz.png" alt="Toyota Avanza" class="w-full h-full object-contain hover:scale-110 transition-transform duration-500">
                </div>
                <h3 class="text-xl font-bold text-slate-800">TOYOTA AVANZA VELOZ</h3>
                <p class="text-slate-500 mt-2 text-sm">Kapasitas: 7 Orang</p>
            </div>

            <div class="swiper-slide bg-white rounded-3xl shadow-lg p-6 flex flex-col items-center border border-orange-50 h-auto hover:shadow-xl transition-shadow duration-300">
                <div class="w-full h-48 mb-4 bg-orange-50/50 rounded-xl overflow-hidden flex items-center justify-center">
                    <img src="img/armada/innova.png" alt="Innova Reborn" class="w-full h-full object-contain hover:scale-110 transition-transform duration-500">
                </div>
                <h3 class="text-xl font-bold text-slate-800">TOYOTA INNOVA</h3>
                <p class="text-slate-500 mt-2 text-sm">Kapasitas: 7 Orang</p>
            </div>

            <div class="swiper-slide bg-white rounded-3xl shadow-lg p-6 flex flex-col items-center border border-orange-50 h-auto hover:shadow-xl transition-shadow duration-300">
                <div class="w-full h-48 mb-4 bg-orange-50/50 rounded-xl overflow-hidden flex items-center justify-center">
                        <img src="img/armada/hiace.png" alt="Toyota Hiace" class="w-full h-full object-contain hover:scale-110 transition-transform duration-500">
                </div>
                <h3 class="text-xl font-bold text-slate-800">TOYOTA HIACE</h3>
                <p class="text-slate-500 mt-2 text-sm">Kapasitas: 12-15 Orang</p>
            </div>

        </div>
        
        <div class="swiper-pagination !bottom-0"></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var swiper = new Swiper(".mySwiper", {
            autoplay: {
                delay: 2500,
                disableOnInteraction: false, 
            },
            loop: true,
            grabCursor: true,
            slidesPerView: 1, 
            spaceBetween: 20, 
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
                dynamicBullets: true,
            },
            breakpoints: {
                640: { slidesPerView: 2, spaceBetween: 20 },
                768: { slidesPerView: 3, spaceBetween: 30 },
                1024: { slidesPerView: 4, spaceBetween: 30 },
            },
        });
    });
</script>

@endsection