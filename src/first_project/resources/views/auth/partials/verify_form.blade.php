<!-- Main Content Canvas -->
<main class="flex-grow flex items-center justify-center pt-24 pb-12 gradient-bg relative overflow-hidden">
<!-- Abstract Ambient Glows -->
<div class="absolute top-1/4 -left-24 w-96 h-96 bg-primary/10 rounded-full blur-[128px]"></div>
<div class="absolute bottom-1/4 -right-24 w-96 h-96 bg-tertiary/10 rounded-full blur-[128px]"></div>
<div class="w-full max-w-md px-6 z-10">
<!-- Auth Card -->
<div class="glass-effect rounded-xl p-8 border border-outline-variant/10 shadow-2xl">
<!-- Identity Section -->
<div class="text-center mb-8">
<h1 class="text-3xl font-extrabold font-headline tracking-tight text-white mb-2">Vérification</h1>
<p class="text-on-surface-variant text-sm font-body">Entrez le code à 6 chiffres envoyé à votre adresse email.</p>
</div>

@if(session('verification_code_fallback'))
<div class="mb-5 rounded-xl border border-primary/30 bg-primary/10 px-4 py-3 text-primary text-sm font-semibold text-center">
{{ session('verification_code_fallback') }}
</div>
@endif
<!-- Form -->
<form method="POST" action="{{ route('verification.verify') }}" class="space-y-6">
@csrf
<div class="space-y-2">
<label class="text-xs font-semibold text-on-surface-variant uppercase tracking-widest ml-1">Code de Vérification</label>
<input class="w-full bg-surface-container border-none focus:ring-2 focus:ring-primary/50 @error('code') ring-2 ring-error/50 @enderror rounded-lg py-3 px-4 text-on-surface placeholder:text-outline-variant/60 transition-all text-center text-2xl tracking-widest" placeholder="••••••" type="text" name="code" maxlength="6" required/>
@error('code')
    <p class="text-error text-xs font-semibold ml-1 mt-1">{{ $message }}</p>
@enderror
</div>
<button class="w-full gradient-primary text-on-primary-container font-bold py-4 rounded-full hover:shadow-[0_0_20px_rgba(114,254,143,0.3)] transform hover:scale-[1.02] active:scale-[0.98] transition-all font-headline" type="submit">
            Vérifier
          </button>
</form>

<p class="mt-8 text-center text-xs text-on-surface-variant leading-relaxed">
    Si vous n'avez pas reçu le code, vérifiez vos spams.
</p>
</div>
</div>
</main>
