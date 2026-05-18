<!-- TopNavBar Navigation Shell -->
<nav class="fixed top-0 w-full z-50 bg-[#0e0e0e]/70 backdrop-blur-xl transition-all duration-300">
<div class="flex justify-between items-center px-8 h-20 w-full">
<a href="/" class="text-xl font-bold tracking-tighter text-white font-['Plus_Jakarta_Sans']">
        AfroBit Style
      </a>
<div class="hidden md:flex items-center gap-8">
<a class="text-[#1DB954] font-bold border-b-2 border-[#1DB954] pb-1 font-['Plus_Jakarta_Sans'] tracking-tight transition-all duration-300" href="#discover">{{ __('landing.discover') }}</a>
<a class="text-gray-400 font-medium hover:text-white transition-colors font-['Plus_Jakarta_Sans'] tracking-tight" href="#curators">{{ __('landing.curators') }}</a>
<a class="text-gray-400 font-medium hover:text-white transition-colors font-['Plus_Jakarta_Sans'] tracking-tight" href="#premium">{{ __('landing.premium') }}</a>
</div>
<div class="flex items-center gap-4 mr-4">
    <a href="{{ route('lang.switch', 'fr') }}" class="text-xs font-bold {{ App::getLocale() == 'fr' ? 'text-primary' : 'text-gray-400' }} hover:text-white transition-colors">FR</a>
    <span class="text-gray-600 text-xs">|</span>
    <a href="{{ route('lang.switch', 'en') }}" class="text-xs font-bold {{ App::getLocale() == 'en' ? 'text-primary' : 'text-gray-400' }} hover:text-white transition-colors">EN</a>
</div>
<div class="flex items-center gap-6">
<a href="/auth/login" class="text-gray-400 font-medium hover:text-white transition-colors font-[Plus_Jakarta_Sans] tracking-tight">{{ __('landing.login') }}</a>
<a href="/auth/register" class="primary-gradient text-on-primary-container px-6 py-2.5 rounded-full font-bold font-['Plus_Jakarta_Sans'] tracking-tight hover:opacity-80 transition-all duration-300 scale-95 active:scale-90">
          {{ __('landing.get_started') }}
        </a>
</div>
</div>
</nav>
