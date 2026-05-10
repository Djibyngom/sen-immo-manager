<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tableau de bord') · {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] },
                    colors: {
                        brand: {
                            50: '#eef4ff', 100: '#dae6ff', 200: '#bccdff', 300: '#8eabff',
                            400: '#5b7dff', 500: '#3955ff', 600: '#2436ed', 700: '#1d28c8',
                            800: '#1c26a1', 900: '#1c277f', 950: '#11154a',
                        },
                    },
                    animation: {
                        'blob': 'blob 18s infinite',
                        'fade-up': 'fadeUp 0.5s ease-out',
                    },
                    keyframes: {
                        blob: {
                            '0%, 100%': { transform: 'translate(0,0) scale(1)' },
                            '33%':      { transform: 'translate(40px,-50px) scale(1.1)' },
                            '66%':      { transform: 'translate(-30px,30px) scale(0.9)' },
                        },
                        fadeUp: {
                            '0%': { opacity: 0, transform: 'translateY(12px)' },
                            '100%': { opacity: 1, transform: 'translateY(0)' },
                        },
                    },
                },
            },
        };
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        .glass { background: rgba(255,255,255,0.55); backdrop-filter: blur(20px) saturate(180%); -webkit-backdrop-filter: blur(20px) saturate(180%); border: 1px solid rgba(255,255,255,0.7); }
        .glass-dark { background: rgba(17,21,74,0.65); backdrop-filter: blur(20px) saturate(180%); -webkit-backdrop-filter: blur(20px) saturate(180%); border: 1px solid rgba(255,255,255,0.12); }
        .glass-card { background: rgba(255,255,255,0.65); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(255,255,255,0.6); box-shadow: 0 8px 32px 0 rgba(31,38,135,0.1); }
        .scrollbar-thin::-webkit-scrollbar { width: 6px; height: 6px; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.15); border-radius: 999px; }
        .scrollbar-thin::-webkit-scrollbar-thumb:hover { background: rgba(0,0,0,0.25); }
        ::selection { background: #3955ff; color: white; }
    </style>
    @stack('head')
</head>
<body class="min-h-screen text-slate-800 antialiased">

    {{-- Background blobs --}}
    <div class="fixed inset-0 -z-10 overflow-hidden bg-gradient-to-br from-indigo-50 via-white to-purple-50">
        <div class="absolute top-0 -left-20 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob"></div>
        <div class="absolute top-40 -right-20 w-96 h-96 bg-brand-300 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob" style="animation-delay: 4s;"></div>
        <div class="absolute -bottom-20 left-1/3 w-96 h-96 bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob" style="animation-delay: 8s;"></div>
    </div>

    <div class="flex min-h-screen">
        @include('partials.sidebar')

        <div class="flex-1 flex flex-col min-w-0">
            @include('partials.navbar')

            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6 animate-fade-up">
                @include('partials.flash')
                @yield('content')
            </main>

            <footer class="px-6 py-4 text-center text-xs text-slate-500">
                © {{ date('Y') }} {{ config('app.name') }} — Tous droits réservés.
            </footer>
        </div>
    </div>

    <script>
        // Sidebar toggle on mobile
        const sidebar = document.getElementById('sidebar');
        const sidebarBackdrop = document.getElementById('sidebar-backdrop');
        const openBtn = document.getElementById('open-sidebar');
        const closeBtn = document.getElementById('close-sidebar');
        function openSidebar(){ sidebar.classList.remove('-translate-x-full'); sidebarBackdrop.classList.remove('hidden'); }
        function closeSidebar(){ sidebar.classList.add('-translate-x-full'); sidebarBackdrop.classList.add('hidden'); }
        openBtn?.addEventListener('click', openSidebar);
        closeBtn?.addEventListener('click', closeSidebar);
        sidebarBackdrop?.addEventListener('click', closeSidebar);

        // Auto-hide flash
        setTimeout(() => {
            document.querySelectorAll('[data-flash]').forEach(el => {
                el.style.transition = 'opacity .5s ease, transform .5s ease';
                el.style.opacity = '0'; el.style.transform = 'translateY(-10px)';
                setTimeout(() => el.remove(), 500);
            });
        }, 4000);
    </script>
    @stack('scripts')
</body>
</html>
