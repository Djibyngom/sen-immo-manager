@csrf
<div class="glass-card rounded-2xl p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nom *</label>
        <input name="nom" value="{{ old('nom', $locataire->nom ?? '') }}" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Prénom *</label>
        <input name="prenom" value="{{ old('prenom', $locataire->prenom ?? '') }}" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Téléphone *</label>
        <input name="telephone" value="{{ old('telephone', $locataire->telephone ?? '') }}" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email</label>
        <input type="email" name="email" value="{{ old('email', $locataire->email ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Adresse</label>
        <textarea name="adresse" rows="2" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">{{ old('adresse', $locataire->adresse ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Ville</label>
        <input name="ville" value="{{ old('ville', $locataire->ville ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Code postal</label>
        <input name="code_postal" value="{{ old('code_postal', $locataire->code_postal ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Date de naissance</label>
        <input type="date" name="date_naissance" value="{{ old('date_naissance', $locataire->date_naissance?->format('Y-m-d') ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Profession</label>
        <input name="profession" value="{{ old('profession', $locataire->profession ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Revenu mensuel (€)</label>
        <input type="number" step="0.01" name="revenu_mensuel" value="{{ old('revenu_mensuel', $locataire->revenu_mensuel ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Pièce d'identité</label>
        <input name="piece_identite" value="{{ old('piece_identite', $locataire->piece_identite ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nom du garant</label>
        <input name="garant_nom" value="{{ old('garant_nom', $locataire->garant_nom ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Téléphone garant</label>
        <input name="garant_telephone" value="{{ old('garant_telephone', $locataire->garant_telephone ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Notes</label>
        <textarea name="notes" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">{{ old('notes', $locataire->notes ?? '') }}</textarea>
    </div>
</div>
<div class="flex gap-3 mt-5">
    <button class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-500 text-white font-semibold shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5 transition"><i class="bi bi-check2-circle"></i> Enregistrer</button>
    <a href="{{ route('locataires.index') }}" class="px-6 py-2.5 rounded-xl bg-white/70 border border-white/80 hover:bg-white font-semibold">Annuler</a>
</div>
