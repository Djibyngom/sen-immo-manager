@if(session('success'))
    <div data-flash class="mb-4 flex items-center gap-3 px-4 py-3 rounded-2xl glass-card border-l-4 border-emerald-500 text-emerald-900">
        <i class="bi bi-check-circle-fill text-emerald-500 text-xl"></i>
        <span class="font-medium">{{ session('success') }}</span>
    </div>
@endif
@if(session('error'))
    <div data-flash class="mb-4 flex items-center gap-3 px-4 py-3 rounded-2xl glass-card border-l-4 border-rose-500 text-rose-900">
        <i class="bi bi-exclamation-circle-fill text-rose-500 text-xl"></i>
        <span class="font-medium">{{ session('error') }}</span>
    </div>
@endif
@if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-2xl glass-card border-l-4 border-amber-500 text-amber-900">
        <div class="flex items-center gap-2 font-semibold"><i class="bi bi-exclamation-triangle-fill text-amber-500"></i> Veuillez corriger les erreurs suivantes :</div>
        <ul class="mt-2 ml-7 list-disc text-sm space-y-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif
