<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiga Sekawan Travel - Jogja</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</head>
<body class="bg-[#F8FAFC] text-slate-900 font-sans selection:bg-blue-100 selection:text-blue-700"></body>
<nav class="fixed w-full z-50 top-0 start-0 border-b border-white/40 bg-white/90 backdrop-blur-md transition-all duration-300 shadow-sm">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
        
        <a href="/" class="flex items-center space-x-1 rtl:space-x-reverse group">
            <div class="bg-orange-600 text-white p-1.5 rounded-lg shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                </svg>
            </div>
            <span class="self-center text-2xl font-extrabold whitespace-nowrap text-slate-900">
                SEKAWAN <span class="text-orange-600 italic">Tour n Travel</span>
            </span>
        </a>

        <div class="flex md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse">
            
            @auth
                <form action="{{ route('logout') }}" method="POST" class="hidden md:flex">
                    @csrf
                    <button type="submit" class="text-white bg-red-600 hover:bg-red-700 font-bold rounded-full text-sm px-5 py-2.5 flex items-center gap-2 shadow-lg shadow-red-500/30 transition-all hover:-translate-y-1">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Logout
                    </button>
                </form>
            @else
                <a href="https://wa.me/6287785115589" target="_blank" class="hidden md:flex text-white bg-orange-600 hover:bg-orange-700 font-medium rounded-full text-sm px-5 py-2.5 items-center gap-2 shadow-lg hover:-translate-y-1 transition-all">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                    Chat WA
                </a>
            @endauth

            <button onclick="document.getElementById('menu-hp').classList.toggle('hidden')" type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-slate-500 rounded-lg md:hidden hover:bg-orange-50 focus:outline-none focus:ring-2 focus:ring-orange-200">
                <span class="sr-only">Buka menu</span>
                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

       <div class="items-center justify-between hidden w-full md:flex md:w-auto md:order-1" id="menu-hp">
            <ul class="flex flex-col p-4 md:p-0 mt-4 font-medium border border-slate-100 rounded-lg bg-white md:bg-transparent md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0">
                
                @auth
                    <li>
                        <a href="{{ route('admin.index') }}" 
                           class="block py-2 px-3 font-bold rounded md:p-0 {{ Request::is('admin*') ? 'text-orange-600' : 'text-slate-700 hover:text-orange-600' }}">
                            Dashboard Paket
                        </a>
                    </li>
                    <li>
                        <a href="/" 
                           class="block py-2 px-3 font-bold rounded md:p-0 {{ Request::is('/') || Request::is('paket*') ? 'text-orange-600' : 'text-slate-700 hover:text-orange-600' }}">
                            Lihat Website
                        </a>
                    </li>
                @else
                    <li>
                        <a href="/#paket" class="block py-2 px-3 text-slate-700 rounded hover:bg-orange-50 md:hover:bg-transparent md:hover:text-orange-600 md:p-0 font-bold">
                            Paket Wisata
                        </a>
                    </li>
                    <li>
                        <a href="/#armada" class="block py-2 px-3 text-slate-700 rounded hover:bg-orange-50 md:hover:bg-transparent md:hover:text-orange-600 md:p-0 font-bold">
                            Armada
                        </a>
                    </li>
                    <li>
                        <a href="/#kontak" class="block py-2 px-3 text-slate-700 rounded hover:bg-orange-50 md:hover:bg-transparent md:hover:text-orange-600 md:p-0 font-bold">
                            Kontak Kami
                        </a>
                    </li>
                @endauth

                <li class="md:hidden mt-4 pt-4 border-t border-slate-100">
                    @auth
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="flex items-center justify-center gap-2 w-full text-white bg-red-600 font-bold rounded-lg px-5 py-3 shadow-md active:scale-95 transition-transform">
                                Logout System
                            </button>
                        </form>
                    @else
                        <a href="https://wa.me/628123456789" class="flex items-center justify-center gap-2 w-full text-white bg-green-500 font-bold rounded-lg px-5 py-3 shadow-md active:scale-95 transition-transform">
                            Hubungi via WhatsApp
                        </a>
                    @endauth
                </li>

            </ul>
        </div>
    </div>
</nav>
        @yield('content') 
    </main>

    @include('layouts.footer') 

</body>
</html>