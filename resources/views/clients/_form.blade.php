@csrf
<div class="glass-card rounded-2xl p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Type *</label>
        <div class="flex gap-2">
            <label class="flex-1 cursor-pointer">
                <input type="radio" name="type" value="particulier" @checked(old('type', $client->type ?? 'particulier')==='particulier') class="peer hidden">
                <div class="px-4 py-3 rounded-xl bg-white/60 border-2 border-white/80 peer-checked:bg-indigo-50 peer-checked:border-indigo-400 text-center font-semibold transition">
                    <i class="bi bi-person"></i> Particulier
                </div>
            </label>
            <label class="flex-1 cursor-pointer">
                <input type="radio" name="type" value="professionnel" @checked(old('type', $client->type ?? '')==='professionnel') class="peer hidden">
                <div class="px-4 py-3 rounded-xl bg-white/60 border-2 border-white/80 peer-checked:bg-indigo-50 peer-checked:border-indigo-400 text-center font-semibold transition">
                    <i class="bi bi-building"></i> Professionnel
                </div>
            </label>
        </div>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nom *</label>
        <input name="nom" value="{{ old('nom', $client->nom ?? '') }}" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Prénom</label>
        <input name="prenom" value="{{ old('prenom', $client->prenom ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Société (si professionnel)</label>
        <input name="societe" value="{{ old('societe', $client->societe ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Téléphone *</label>
        <input name="telephone" value="{{ old('telephone', $client->telephone ?? '') }}" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email</label>
        <input type="email" name="email" value="{{ old('email', $client->email ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Adresse</label>
        <textarea name="adresse" rows="2" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">{{ old('adresse', $client->adresse ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Ville</label>
        <input name="ville" value="{{ old('ville', $client->ville ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Code postal</label>
        <input name="code_postal" value="{{ old('code_postal', $client->code_postal ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Notes</label>
        <textarea name="notes" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">{{ old('notes', $client->notes ?? '') }}</textarea>
    </div>
</div>
<div class="flex gap-3 mt-5">
    <button class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-500 text-white font-semibold shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5 transition"><i class="bi bi-check2-circle"></i> Enregistrer</button>
    <a href="{{ route('clients.index') }}" class="px-6 py-2.5 rounded-xl bg-white/70 border border-white/80 hover:bg-white font-semibold">Annuler</a>
</div>
