@php
    $menu = [
        ['route' => 'dashboard',   'icon' => 'bi-speedometer2', 'label' => 'Tableau de bord'],
        ['route' => 'biens.index', 'icon' => 'bi-house-door',   'label' => 'Biens immobiliers', 'active' => 'biens.*'],
        ['route' => 'clients.index','icon' => 'bi-people',      'label' => 'Clients',           'active' => 'clients.*'],
        ['route' => 'locataires.index','icon' => 'bi-person-badge','label' => 'Locataires',     'active' => 'locataires.*'],
        ['route' => 'contrats.index','icon' => 'bi-file-earmark-text','label' => 'Contrats',     'active' => 'contrats.*'],
        ['route' => 'paiements.index','icon' => 'bi-cash-coin', 'label' => 'Paiements',         'active' => 'paiements.*'],
        ['route' => 'visiteurs.index','icon' => 'bi-calendar-event','label' => 'Visites',       'active' => 'visiteurs.*'],
    ];
    $adminMenu = [
        ['route' => 'users.index', 'icon' => 'bi-shield-lock', 'label' => 'Utilisateurs', 'active' => 'users.*'],
    ];
@endphp

<div id="sidebar-backdrop" class="hidden fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-30 lg:hidden"></div>

<aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-72 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-out">
    <div class="glass-dark text-white h-full flex flex-col rounded-r-3xl lg:rounded-none">
        <div class="px-6 py-6 flex items-center justify-between border-b border-white/10">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-brand-400 to-purple-500 flex items-center justify-center shadow-lg shadow-brand-500/30">
                    <i class="bi bi-buildings text-white text-xl"></i>
                </div>
                <div>
                    <div class="font-bold text-lg leading-tight">Immo Manager</div>
                    <div class="text-xs text-white/60">Gestion immobilière</div>
                </div>
            </a>
            <button id="close-sidebar" class="lg:hidden text-white/80 hover:text-white"><i class="bi bi-x-lg text-xl"></i></button>
        </div>

        <nav class="flex-1 overflow-y-auto scrollbar-thin px-3 py-4 space-y-1">
            <p class="px-3 mb-2 text-[11px] uppercase tracking-wider text-white/40 font-semibold">Navigation</p>
            @foreach($menu as $item)
                @php $isActive = isset($item['active']) ? request()->routeIs($item['active']) : request()->routeIs($item['route']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all
                          {{ $isActive ? 'bg-white/15 text-white shadow-inner' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <i class="bi {{ $item['icon'] }} text-lg {{ $isActive ? 'text-brand-300' : '' }}"></i>
                    <span>{{ $item['label'] }}</span>
                    @if($isActive)<span class="ml-auto w-1.5 h-1.5 rounded-full bg-brand-300"></span>@endif
                </a>
            @endforeach

            @auth
                @if(auth()->user()->isAdmin())
                    <p class="px-3 mt-6 mb-2 text-[11px] uppercase tracking-wider text-white/40 font-semibold">Administration</p>
                    @foreach($adminMenu as $item)
                        @php $isActive = request()->routeIs($item['active']); @endphp
                        <a href="{{ route($item['route']) }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all
                                  {{ $isActive ? 'bg-white/15 text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                            <i class="bi {{ $item['icon'] }} text-lg {{ $isActive ? 'text-brand-300' : '' }}"></i>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                @endif
            @endauth
        </nav>

        @auth
            <div class="m-3 p-3 rounded-2xl bg-white/5 border border-white/10 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-brand-400 to-purple-500 flex items-center justify-center font-bold text-sm">
                    {{ auth()->user()->initiales }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-semibold truncate">{{ auth()->user()->nom_complet }}</div>
                    <div class="text-xs text-white/50 capitalize">{{ auth()->user()->role }}</div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-white/60 hover:text-rose-300 transition" title="Se déconnecter">
                        <i class="bi bi-box-arrow-right text-lg"></i>
                    </button>
                </form>
            </div>
        @endauth
    </div>
</aside>
