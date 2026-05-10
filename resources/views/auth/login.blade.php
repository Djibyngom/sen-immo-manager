<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion · {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        .glass { background: rgba(255,255,255,0.55); backdrop-filter: blur(24px) saturate(180%); -webkit-backdrop-filter: blur(24px) saturate(180%); border: 1px solid rgba(255,255,255,0.7); }
        @keyframes blob { 0%,100%{transform:translate(0,0) scale(1)} 33%{transform:translate(60px,-50px) scale(1.15)} 66%{transform:translate(-40px,30px) scale(.9)} }
        .animate-blob { animation: blob 18s infinite; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 bg-gradient-to-br from-indigo-100 via-purple-50 to-pink-100 relative overflow-hidden">

    <div class="absolute top-0 -left-20 w-[28rem] h-[28rem] bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
    <div class="absolute top-32 -right-20 w-[28rem] h-[28rem] bg-indigo-300 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob" style="animation-delay:4s;"></div>
    <div class="absolute -bottom-20 left-1/3 w-[28rem] h-[28rem] bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob" style="animation-delay:8s;"></div>

    <div class="relative w-full max-w-md">
        <div class="glass rounded-3xl p-8 shadow-2xl shadow-indigo-500/10">
            <div class="text-center mb-8">
                <div class="inline-flex w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-500 items-center justify-center shadow-lg shadow-indigo-500/40 mb-4">
                    <i class="bi bi-buildings text-white text-3xl"></i>
                </div>
                <h1 class="text-2xl font-bold text-slate-800">Bon retour 👋</h1>
                <p class="text-sm text-slate-500 mt-1">Connectez-vous à votre espace Immo Manager</p>
            </div>

            @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-50/80 border border-emerald-200 text-emerald-700 text-sm flex items-center gap-2">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 px-4 py-3 rounded-xl bg-rose-50/80 border border-rose-200 text-rose-700 text-sm flex items-center gap-2">
                    <i class="bi bi-exclamation-circle-fill"></i> {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5 ml-1">Adresse email</label>
                    <div class="relative">
                        <i class="bi bi-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                               class="w-full pl-11 pr-4 py-3 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 outline-none transition placeholder-slate-400"
                               placeholder="admin@immo-manager.com">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5 ml-1">Mot de passe</label>
                    <div class="relative">
                        <i class="bi bi-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input type="password" name="password" required
                               class="w-full pl-11 pr-11 py-3 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 outline-none transition"
                               placeholder="••••••••" id="pwd">
                        <button type="button" onclick="const p=document.getElementById('pwd');p.type=p.type==='password'?'text':'password';this.querySelector('i').classList.toggle('bi-eye');this.querySelector('i').classList.toggle('bi-eye-slash');"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded text-indigo-500 focus:ring-indigo-300 border-slate-300">
                    Se souvenir de moi
                </label>

                <button type="submit"
                        class="w-full py-3 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-500 text-white font-semibold shadow-lg shadow-indigo-500/30 hover:shadow-xl hover:-translate-y-0.5 transition">
                    <i class="bi bi-box-arrow-in-right mr-1"></i> Se connecter
                </button>
            </form>

            <div class="mt-6 pt-6 border-t border-white/40 text-center text-xs text-slate-500">
                <p>Compte démo : <span class="font-mono font-semibold text-slate-700">admin@immo-manager.com</span></p>
                <p>Mot de passe : <span class="font-mono font-semibold text-slate-700">Admin123!</span></p>
            </div>
        </div>

        <p class="text-center text-xs text-slate-500 mt-6">
            © {{ date('Y') }} {{ config('app.name') }} — Gestion immobilière simple et élégante.
        </p>
    </div>

</body>
</html>
