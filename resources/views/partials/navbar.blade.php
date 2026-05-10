<header class="sticky top-0 z-20 px-4 sm:px-6 lg:px-8 pt-4">
    <div class="glass rounded-2xl px-4 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3">
            <button id="open-sidebar" class="lg:hidden p-2 -ml-2 rounded-lg hover:bg-white/50">
                <i class="bi bi-list text-2xl"></i>
            </button>
            <div>
                <h1 class="text-lg sm:text-xl font-bold text-slate-800">@yield('title', 'Tableau de bord')</h1>
                @hasSection('subtitle')
                    <p class="text-xs text-slate-500">@yield('subtitle')</p>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-2 sm:gap-3">
            <div class="hidden md:flex items-center gap-2 px-3 py-2 rounded-xl bg-white/40 border border-white/60">
                <i class="bi bi-calendar3 text-slate-500"></i>
                <span class="text-sm text-slate-600">{{ now()->translatedFormat('D d M Y') }}</span>
            </div>
            @auth
                <a href="{{ route('biens.create') }}" class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-brand-500 to-purple-500 text-white text-sm font-semibold shadow-lg shadow-brand-500/30 hover:shadow-xl hover:-translate-y-0.5 transition">
                    <i class="bi bi-plus-lg"></i> Nouveau bien
                </a>
            @endauth
        </div>
    </div>
</header>
