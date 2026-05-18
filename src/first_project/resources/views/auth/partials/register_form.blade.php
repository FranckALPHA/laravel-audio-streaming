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
<h1 class="text-3xl font-extrabold font-headline tracking-tight text-white mb-2">{{ __('register.title') }}</h1>
<p class="text-on-surface-variant text-sm font-body">{{ __('register.subtitle') }}</p>
</div>
<!-- Toggle Switch -->
<div class="bg-surface-container-low p-1 rounded-full flex mb-8">
<a href="/auth/login" class="flex-1 py-2 text-center text-sm font-medium text-on-surface-variant hover:text-on-surface transition-all">{{ __('register.login_tab') }}</a>
<a href="/auth/register" class="flex-1 py-2 text-center text-sm font-semibold rounded-full bg-surface-variant text-on-surface transition-all">{{ __('register.register_tab') }}</a>
</div>
<!-- Form -->
<form method="POST" action="{{ route('register.post') }}" class="space-y-4">
@csrf
<div class="space-y-2">
<label class="text-xs font-semibold text-on-surface-variant uppercase tracking-widest ml-1">{{ __('register.full_name') }}</label>
<input class="w-full bg-surface-container border-none focus:ring-2 focus:ring-primary/50 @error('name') ring-2 ring-error/50 @enderror rounded-lg py-3 px-4 text-on-surface placeholder:text-outline-variant/60 transition-all" placeholder="John Doe" type="text" name="name" value="{{ old('name') }}" required/>
@error('name')
    <p class="text-error text-xs font-semibold ml-1 mt-1">{{ $message }}</p>
@enderror
</div>
<div class="space-y-2">
<label class="text-xs font-semibold text-on-surface-variant uppercase tracking-widest ml-1">{{ __('register.email') }}</label>
<input class="w-full bg-surface-container border-none focus:ring-2 focus:ring-primary/50 @error('email') ring-2 ring-error/50 @enderror rounded-lg py-3 px-4 text-on-surface placeholder:text-outline-variant/60 transition-all" placeholder="name@example.com" type="email" name="email" value="{{ old('email') }}" required/>
@error('email')
    <p class="text-error text-xs font-semibold ml-1 mt-1">{{ $message }}</p>
@enderror
</div>
<div class="space-y-2">
<label class="text-xs font-semibold text-on-surface-variant uppercase tracking-widest ml-1">{{ __('register.password') }}</label>
<input class="w-full bg-surface-container border-none focus:ring-2 focus:ring-primary/50 @error('password') ring-2 ring-error/50 @enderror rounded-lg py-3 px-4 text-on-surface placeholder:text-outline-variant/60 transition-all" placeholder="••••••••" type="password" name="password" required/>
@error('password')
    <p class="text-error text-xs font-semibold ml-1 mt-1">{{ $message }}</p>
@enderror
</div>
<div class="space-y-2">
<label class="text-xs font-semibold text-on-surface-variant uppercase tracking-widest ml-1">{{ __('register.confirm_password') }}</label>
<input class="w-full bg-surface-container border-none focus:ring-2 focus:ring-primary/50 rounded-lg py-3 px-4 text-on-surface placeholder:text-outline-variant/60 transition-all" placeholder="••••••••" type="password" name="password_confirmation" required/>
</div>
<div class="space-y-2">
<label class="flex items-start gap-3 text-xs text-on-surface-variant">
<input type="checkbox" name="accepted_privacy_policy" value="1" class="mt-0.5 rounded border-outline-variant/40 bg-surface-container-highest text-primary focus:ring-primary/50" {{ old('accepted_privacy_policy') ? 'checked' : '' }} required/>
<span>J'accepte la politique de confidentialité et les conditions d'utilisation.</span>
</label>
@error('accepted_privacy_policy')
    <p class="text-error text-xs font-semibold ml-1 mt-1">{{ $message }}</p>
@enderror
</div>
<button class="w-full gradient-primary text-on-primary-container font-bold py-4 mt-2 rounded-full hover:shadow-[0_0_20px_rgba(114,254,143,0.3)] transform hover:scale-[1.02] active:scale-[0.98] transition-all font-headline" type="submit">
            {{ __('register.create_account') }}
          </button>
</form>
<!-- Divider -->
<div class="relative flex items-center py-6">
<div class="flex-grow border-t border-outline-variant/10"></div>
<span class="flex-shrink mx-4 text-xs font-bold text-outline-variant/60 uppercase">{{ __('register.or') }}</span>
<div class="flex-grow border-t border-outline-variant/10"></div>
</div>
<!-- Social Buttons -->
<div class="grid grid-cols-2 gap-4">
<button class="flex items-center justify-center gap-3 bg-surface-container-high hover:bg-surface-variant py-3 rounded-xl border border-outline-variant/10 transition-colors">
<img alt="" class="w-5 h-5" data-alt="Google colorful letter G logo icon on transparent background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCxRvs13Wq52oyesND2ZDUVnYcWC7tQZkSDP_Mm8Yks6Zz57C2RzPOtfqL1WUybfr8FEu22ZV4Ed-MpK_IXDesnndcpHZ-ESSkxVRdt8a4yREDuaTw3NFQWclxw6U4eodG_YVvle7tl-5spH9xRqYz1VE2rPnkD79BtIFeVDSpiEuhMg-Rn3GcsQDHBH7DH4gyb6swAmLyzJiP7ieHIpuXzTDBtni9bFqCar_WRqhtkmB5DPtnSNQ9LR5pPVTjTDGiMV2OtD3sULN0"/>
<span class="text-sm font-semibold text-white">Google</span>
</button>
<button class="flex items-center justify-center gap-3 bg-surface-container-high hover:bg-surface-variant py-3 rounded-xl border border-outline-variant/10 transition-colors">
<i data-lucide="apple" class="text-white w-5 h-5 fill-current"></i>
<span class="text-sm font-semibold text-white">Apple</span>
</button>
</div>
</div>
</div>
</main>
