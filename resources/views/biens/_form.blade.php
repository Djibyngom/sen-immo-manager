@csrf
<div class="glass-card rounded-2xl p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Titre du bien *</label>
        <input name="titre" value="{{ old('titre', $bien->titre ?? '') }}" required
               class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Type *</label>
        <select name="type" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
            @foreach(['appartement','maison','villa','bureau','local','terrain'] as $t)
                <option value="{{ $t }}" @selected(old('type', $bien->type ?? '')===$t)>{{ ucfirst($t) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Transaction *</label>
        <select name="transaction" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
            @foreach(['location','vente'] as $t)
                <option value="{{ $t }}" @selected(old('transaction', $bien->transaction ?? '')===$t)>{{ ucfirst($t) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Superficie (m²) *</label>
        <input type="number" step="0.01" name="superficie" value="{{ old('superficie', $bien->superficie ?? '') }}" required
               class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Prix (€) *</label>
        <input type="number" step="0.01" name="prix" value="{{ old('prix', $bien->prix ?? '') }}" required
               class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Pièces</label>
        <input type="number" name="nombre_pieces" value="{{ old('nombre_pieces', $bien->nombre_pieces ?? '') }}"
               class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Chambres</label>
        <input type="number" name="nombre_chambres" value="{{ old('nombre_chambres', $bien->nombre_chambres ?? '') }}"
               class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Salles de bain</label>
        <input type="number" name="nombre_sdb" value="{{ old('nombre_sdb', $bien->nombre_sdb ?? '') }}"
               class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Adresse *</label>
        <textarea name="adresse" rows="2" required class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">{{ old('adresse', $bien->adresse ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Ville *</label>
        <input name="ville" value="{{ old('ville', $bien->ville ?? '') }}" required
               class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Code postal</label>
        <input name="code_postal" value="{{ old('code_postal', $bien->code_postal ?? '') }}"
               class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Statut *</label>
        <select name="statut" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
            @foreach(['disponible','reserve','loue','vendu','en_entretien'] as $s)
                <option value="{{ $s }}" @selected(old('statut', $bien->statut ?? 'disponible')===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Propriétaire</label>
        <select name="proprietaire_id" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
            <option value="">— Aucun —</option>
            @foreach($clients as $c)
                <option value="{{ $c->id }}" @selected(old('proprietaire_id', $bien->proprietaire_id ?? '')==$c->id)>{{ $c->nom_complet }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Description</label>
        <textarea name="description" rows="4" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">{{ old('description', $bien->description ?? '') }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Image principale</label>
        <input type="file" name="image_principale" accept="image/*" class="w-full px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 outline-none">
        @isset($bien)@if($bien->image_principale)<p class="text-xs text-slate-500 mt-1">Image actuelle : {{ basename($bien->image_principale) }}</p>@endif @endisset
    </div>
</div>

<div class="flex gap-3 mt-5">
    <button class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-500 text-white font-semibold shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5 transition">
        <i class="bi bi-check2-circle"></i> Enregistrer
    </button>
    <a href="{{ route('biens.index') }}" class="px-6 py-2.5 rounded-xl bg-white/70 border border-white/80 hover:bg-white font-semibold">Annuler</a>
</div>
