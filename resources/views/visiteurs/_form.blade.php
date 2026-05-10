@csrf
<div class="glass-card rounded-2xl p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nom *</label>
        <input name="nom" value="{{ old('nom', $visiteur->nom ?? '') }}" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Prénom *</label>
        <input name="prenom" value="{{ old('prenom', $visiteur->prenom ?? '') }}" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Téléphone *</label>
        <input name="telephone" value="{{ old('telephone', $visiteur->telephone ?? '') }}" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email</label>
        <input type="email" name="email" value="{{ old('email', $visiteur->email ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Bien à visiter *</label>
        <select name="bien_id" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
            <option value="">— Sélectionner —</option>
            @foreach($biens as $b)
                <option value="{{ $b->id }}" @selected(old('bien_id', $visiteur->bien_id ?? '')==$b->id)>{{ $b->titre }} ({{ $b->ville }})</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Date *</label>
        <input type="date" name="date_visite" value="{{ old('date_visite', $visiteur->date_visite?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Heure *</label>
        <input type="time" name="heure_visite" value="{{ old('heure_visite', $visiteur ? substr($visiteur->heure_visite, 0, 5) : '10:00') }}" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Agent</label>
        <select name="agent_id" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
            <option value="">— Aucun —</option>
            @foreach($agents as $a)
                <option value="{{ $a->id }}" @selected(old('agent_id', $visiteur->agent_id ?? auth()->id())==$a->id)>{{ $a->nom_complet }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Statut *</label>
        <select name="statut" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
            @foreach(['planifiee','effectuee','annulee','converti'] as $s)
                <option value="{{ $s }}" @selected(old('statut', $visiteur->statut ?? 'planifiee')===$s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Notes</label>
        <textarea name="notes" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">{{ old('notes', $visiteur->notes ?? '') }}</textarea>
    </div>
</div>
<div class="flex gap-3 mt-5">
    <button class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-500 text-white font-semibold shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5 transition"><i class="bi bi-check2-circle"></i> Enregistrer</button>
    <a href="{{ route('visiteurs.index') }}" class="px-6 py-2.5 rounded-xl bg-white/70 border border-white/80 hover:bg-white font-semibold">Annuler</a>
</div>
