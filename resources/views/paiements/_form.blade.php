@csrf
<div class="glass-card rounded-2xl p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Contrat *</label>
        <select name="contrat_id" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
            <option value="">— Sélectionner —</option>
            @foreach($contrats as $c)
                <option value="{{ $c->id }}" @selected(old('contrat_id', $paiement->contrat_id ?? '')==$c->id)>{{ $c->reference }} — {{ $c->locataire?->nom_complet }} ({{ $c->bien?->titre }})</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Montant (€) *</label>
        <input type="number" step="0.01" name="montant" value="{{ old('montant', $paiement->montant ?? '') }}" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Date de paiement *</label>
        <input type="date" name="date_paiement" value="{{ old('date_paiement', $paiement->date_paiement?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Date d'échéance</label>
        <input type="date" name="date_echeance" value="{{ old('date_echeance', $paiement->date_echeance?->format('Y-m-d') ?? '') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Période</label>
        <input name="periode" value="{{ old('periode', $paiement->periode ?? '') }}" placeholder="ex: Janvier 2026" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Méthode *</label>
        <select name="methode" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
            @foreach(['especes','carte','virement','cheque','mobile_money'] as $m)
                <option value="{{ $m }}" @selected(old('methode', $paiement->methode ?? '')===$m)>{{ ucfirst(str_replace('_',' ',$m)) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Statut *</label>
        <select name="statut" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
            @foreach(['paye','en_attente','en_retard','annule'] as $s)
                <option value="{{ $s }}" @selected(old('statut', $paiement->statut ?? 'paye')===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Notes</label>
        <textarea name="notes" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">{{ old('notes', $paiement->notes ?? '') }}</textarea>
    </div>
</div>
<div class="flex gap-3 mt-5">
    <button class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-500 text-white font-semibold shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5 transition"><i class="bi bi-check2-circle"></i> Enregistrer</button>
    <a href="{{ route('paiements.index') }}" class="px-6 py-2.5 rounded-xl bg-white/70 border border-white/80 hover:bg-white font-semibold">Annuler</a>
</div>
