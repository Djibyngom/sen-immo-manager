@csrf
<div class="glass-card rounded-2xl p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nom *</label>
        <input name="nom" value="{{ old('nom', $user->nom ?? '') }}" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Prénom *</label>
        <input name="prenom" value="{{ old('prenom', $user->prenom ?? '') }}" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email *</label>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Rôle *</label>
        <select name="role" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
            @foreach(['admin','gestionnaire','agent'] as $r)
                <option value="{{ $r }}" @selected(old('role', $user->role ?? 'agent')===$r)>{{ ucfirst($r) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Mot de passe {{ isset($user) ? '(laisser vide pour ne pas changer)' : '*' }}</label>
        <input type="password" name="password" {{ isset($user) ? '' : 'required' }} class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Confirmer mot de passe</label>
        <input type="password" name="password_confirmation" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Téléphone</label>
        <input name="telephone" value="{{ old('telephone', $user->telephone ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div class="flex items-end">
        <label class="flex items-center gap-2 text-sm cursor-pointer">
            <input type="checkbox" name="actif" value="1" @checked(old('actif', $user->actif ?? true)) class="w-5 h-5 rounded text-indigo-500">
            Compte actif
        </label>
    </div>
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Adresse</label>
        <textarea name="adresse" rows="2" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">{{ old('adresse', $user->adresse ?? '') }}</textarea>
    </div>
</div>
<div class="flex gap-3 mt-5">
    <button class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-500 text-white font-semibold shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5 transition"><i class="bi bi-check2-circle"></i> Enregistrer</button>
    <a href="{{ route('users.index') }}" class="px-6 py-2.5 rounded-xl bg-white/70 border border-white/80 hover:bg-white font-semibold">Annuler</a>
</div>
