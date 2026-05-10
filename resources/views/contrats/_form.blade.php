@csrf
<div class="glass-card rounded-2xl p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Bien immobilier *</label>
        <select name="bien_id" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
            <option value="">— Sélectionner —</option>
            @foreach($biens as $b)
                <option value="{{ $b->id }}" @selected(old('bien_id', $contrat->bien_id ?? request('bien'))==$b->id)>{{ $b->titre }} ({{ $b->reference }})</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Locataire *</label>
        <select name="locataire_id" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
            <option value="">— Sélectionner —</option>
            @foreach($locataires as $l)
                <option value="{{ $l->id }}" @selected(old('locataire_id', $contrat->locataire_id ?? '')==$l->id)>{{ $l->nom_complet }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Agent en charge</label>
        <select name="agent_id" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
            <option value="">— Aucun —</option>
            @foreach($agents as $a)
                <option value="{{ $a->id }}" @selected(old('agent_id', $contrat->agent_id ?? auth()->id())==$a->id)>{{ $a->nom_complet }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Type *</label>
        <select name="type" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
            <option value="location" @selected(old('type', $contrat->type ?? '')==='location')>Location</option>
            <option value="vente" @selected(old('type', $contrat->type ?? '')==='vente')>Vente</option>
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Date de début *</label>
        <input type="date" name="date_debut" value="{{ old('date_debut', $contrat->date_debut?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Date de fin</label>
        <input type="date" name="date_fin" value="{{ old('date_fin', $contrat->date_fin?->format('Y-m-d') ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Montant (€) *</label>
        <input type="number" step="0.01" name="montant" value="{{ old('montant', $contrat->montant ?? '') }}" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Fréquence paiement *</label>
        <select name="frequence_paiement" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
            @foreach(['mensuel','trimestriel','semestriel','annuel'] as $f)
                <option value="{{ $f }}" @selected(old('frequence_paiement', $contrat->frequence_paiement ?? 'mensuel')===$f)>{{ ucfirst($f) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Caution (€)</label>
        <input type="number" step="0.01" name="caution" value="{{ old('caution', $contrat->caution ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Honoraires (€)</label>
        <input type="number" step="0.01" name="honoraires" value="{{ old('honoraires', $contrat->honoraires ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
    </div>
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">État *</label>
        <select name="etat" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
            @foreach(['actif','resilie','expire','en_attente'] as $e)
                <option value="{{ $e }}" @selected(old('etat', $contrat->etat ?? 'actif')===$e)>{{ ucfirst($e) }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Conditions particulières</label>
        <textarea name="conditions" rows="4" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">{{ old('conditions', $contrat->conditions ?? '') }}</textarea>
    </div>
</div>
<div class="flex gap-3 mt-5">
    <button class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-500 text-white font-semibold shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5 transition"><i class="bi bi-check2-circle"></i> Enregistrer</button>
    <a href="{{ route('contrats.index') }}" class="px-6 py-2.5 rounded-xl bg-white/70 border border-white/80 hover:bg-white font-semibold">Annuler</a>
</div>
