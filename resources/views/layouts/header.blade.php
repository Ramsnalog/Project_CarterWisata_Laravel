<header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-100">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">

    <a href="/" class="flex items-center gap-2 group">
            <div class="bg-blue-600 p-2 rounded-xl transition-transform group-hover:rotate-12">
                <span class="text-white">✈️</span>
            </div>
            <span class="text-xl font-black tracking-tighter text-slate-800 uppercase">SEKAWAN</span>
        </a>

        <nav class="flex items-center gap-8">
            <a href="/" class="text-sm font-bold text-slate-600 hover:text-blue-600 transition">Beranda</a>

            @auth
                <a href="{{ route('admin.index') }}" class="text-sm font-bold text-blue-600 hover:text-blue-800 transition">
                    Dashboard
                </a>
                
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-50 text-red-600 px-5 py-2 rounded-full text-sm font-bold hover:bg-red-100 transition shadow-sm">
                        Logout
                    </button>
                </form>
            @endauth
        </nav>
    </div>
</header>