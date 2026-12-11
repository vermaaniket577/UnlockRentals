{{-- Mobile Bottom Navigation Bar (Standard Native App Style) --}}
<nav class="md:hidden fixed bottom-0 left-0 right-0 z-50 bg-white/95 dark:bg-slate-950/95 backdrop-blur-2xl border-t border-slate-200/90 dark:border-slate-800/90 shadow-[0_-4px_25px_rgba(0,0,0,0.08)] transition-all duration-300 pb-[env(safe-area-inset-bottom,0px)]" id="mobile-bottom-nav" aria-label="Mobile Navigation">
    <div class="grid grid-cols-5 items-center h-16 max-w-lg mx-auto px-2">
        
        {{-- Home Tab --}}
        @php $isHomeActive = request()->routeIs('home'); @endphp
        <a href="{{ route('home') }}" class="group flex flex-col items-center justify-center py-1 rounded-xl transition-all duration-150 active:scale-95 {{ $isHomeActive ? 'text-blue-600 font-bold' : 'text-slate-600 font-medium' }}" style="color: {{ $isHomeActive ? '#2563eb' : '#475569' }} !important; -webkit-text-fill-color: {{ $isHomeActive ? '#2563eb' : '#475569' }} !important;" title="Home" aria-label="Home">
            <div class="relative flex items-center justify-center">
                <i class="{{ $isHomeActive ? 'ph-fill ph-house' : 'ph-bold ph-house' }} text-[22px] transition-transform duration-200 group-hover:scale-110" style="color: {{ $isHomeActive ? '#2563eb' : '#475569' }} !important; -webkit-text-fill-color: {{ $isHomeActive ? '#2563eb' : '#475569' }} !important;"></i>
                @if($isHomeActive)
                    <span class="absolute -bottom-1.5 w-1.5 h-1.5 bg-blue-600 rounded-full" style="background-color: #2563eb !important;"></span>
                @endif
            </div>
            <span class="text-[10px] tracking-tight mt-1" style="color: {{ $isHomeActive ? '#2563eb' : '#475569' }} !important; -webkit-text-fill-color: {{ $isHomeActive ? '#2563eb' : '#475569' }} !important;">Home</span>
        </a>

        {{-- Explore Tab --}}
        @php $isExploreActive = request()->routeIs('properties.*'); @endphp
        <a href="{{ route('properties.index') }}" class="group flex flex-col items-center justify-center py-1 rounded-xl transition-all duration-150 active:scale-95 {{ $isExploreActive ? 'text-blue-600 font-bold' : 'text-slate-600 font-medium' }}" style="color: {{ $isExploreActive ? '#2563eb' : '#475569' }} !important; -webkit-text-fill-color: {{ $isExploreActive ? '#2563eb' : '#475569' }} !important;" title="Explore Properties" aria-label="Explore">
            <div class="relative flex items-center justify-center">
                <i class="{{ $isExploreActive ? 'ph-fill ph-compass' : 'ph-bold ph-compass' }} text-[22px] transition-transform duration-200 group-hover:scale-110" style="color: {{ $isExploreActive ? '#2563eb' : '#475569' }} !important; -webkit-text-fill-color: {{ $isExploreActive ? '#2563eb' : '#475569' }} !important;"></i>
                @if($isExploreActive)
                    <span class="absolute -bottom-1.5 w-1.5 h-1.5 bg-blue-600 rounded-full" style="background-color: #2563eb !important;"></span>
                @endif
            </div>
            <span class="text-[10px] tracking-tight mt-1" style="color: {{ $isExploreActive ? '#2563eb' : '#475569' }} !important; -webkit-text-fill-color: {{ $isExploreActive ? '#2563eb' : '#475569' }} !important;">Explore</span>
        </a>

        {{-- Center Elevated Action: Post Ad --}}
        <div class="flex flex-col items-center justify-center -mt-6 mobile-post-ad-wrapper">
            @auth
                <a href="{{ route('properties.create') }}" class="group relative flex items-center justify-center w-13 h-13 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-600 text-white shadow-lg shadow-blue-500/35 border-2 border-white dark:border-slate-900 active:scale-90 transition-all duration-200 mobile-post-ad-btn" style="color: #ffffff !important;" title="Post Property" aria-label="Post Property" id="mobile-post-ad-btn">
                    <i class="ph-bold ph-plus text-xl transition-transform group-hover:rotate-90 duration-300" style="color: #ffffff !important; fill: #ffffff !important;"></i>
                    <span class="sr-only">Post Property</span>
                </a>
            @else
                <a href="{{ route('login') }}" onclick="event.preventDefault(); window.openAuthModal('login', '{{ route('properties.create') }}');" class="group relative flex items-center justify-center w-13 h-13 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-600 text-white shadow-lg shadow-blue-500/35 border-2 border-white dark:border-slate-900 active:scale-90 transition-all duration-200 mobile-post-ad-btn" style="color: #ffffff !important;" title="Post Property" aria-label="Post Property" id="mobile-post-ad-btn-guest">
                    <i class="ph-bold ph-plus text-xl transition-transform group-hover:rotate-90 duration-300" style="color: #ffffff !important; fill: #ffffff !important;"></i>
                    <span class="sr-only">Post Property</span>
                </a>
            @endauth
            <span class="text-[10px] font-bold text-slate-600 dark:text-slate-400 mt-1 tracking-tight">Post Ad</span>
        </div>

        {{-- Dashboard / Account Tab --}}
        @auth
            @php
                $mobileNavPlan = auth()->user()->activePlan();
                $isDashActive = request()->routeIs('dashboard*');
                $accColor = $mobileNavPlan ? '#d97706' : ($isDashActive ? '#2563eb' : '#475569');
            @endphp
            <a href="{{ route('dashboard') }}" onclick="if(typeof window.openUserAccountModal==='function'){event.preventDefault();window.openUserAccountModal();}" class="group flex flex-col items-center justify-center py-1 rounded-xl transition-all duration-150 active:scale-95 {{ $isDashActive ? 'text-blue-600 font-bold' : 'text-slate-600 font-medium' }}" style="color: {{ $accColor }} !important; -webkit-text-fill-color: {{ $accColor }} !important;" title="Account" aria-label="Account">
                <div class="relative flex items-center justify-center">
                    <i class="{{ $isDashActive ? 'ph-fill ph-user-circle' : 'ph-bold ph-user-circle' }} text-[22px] transition-transform duration-200 group-hover:scale-110 {{ $mobileNavPlan ? 'text-amber-500' : '' }}" style="color: {{ $accColor }} !important; -webkit-text-fill-color: {{ $accColor }} !important;"></i>
                    @if($mobileNavPlan)
                        <span class="absolute -top-1 -right-1.5 w-3.5 h-3.5 rounded-full bg-gradient-to-tr from-amber-500 via-amber-400 to-yellow-300 flex items-center justify-center text-white text-[7.5px] ring-2 ring-white shadow-xs" style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" title="Paid Member">
                            <i class="ph-fill ph-crown drop-shadow-[0_1px_1px_rgba(0,0,0,0.35)]" style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;"></i>
                        </span>
                    @endif
                    @if($isDashActive)
                        <span class="absolute -bottom-1.5 w-1.5 h-1.5 {{ $mobileNavPlan ? 'bg-amber-500' : 'bg-blue-600' }} rounded-full"></span>
                    @endif
                </div>
                <span class="text-[10px] tracking-tight mt-1 flex items-center gap-0.5 {{ $mobileNavPlan ? 'font-bold text-amber-600' : '' }}" style="color: {{ $accColor }} !important; -webkit-text-fill-color: {{ $accColor }} !important;">
                    @if($mobileNavPlan)
                        <span>PRO</span>
                    @else
                        <span>Account</span>
                    @endif
                </span>
            </a>
        @else
            <a href="{{ route('login') }}" onclick="event.preventDefault(); window.openAuthModal('login');" class="group flex flex-col items-center justify-center py-1 rounded-xl transition-all duration-150 active:scale-95 text-slate-600 font-medium" style="color: #475569 !important; -webkit-text-fill-color: #475569 !important;" title="Sign In" aria-label="Account">
                <div class="relative flex items-center justify-center">
                    <i class="ph-bold ph-user-circle text-[22px] transition-transform duration-200 group-hover:scale-110" style="color: #475569 !important; -webkit-text-fill-color: #475569 !important;"></i>
                </div>
                <span class="text-[10px] tracking-tight mt-1" style="color: #475569 !important; -webkit-text-fill-color: #475569 !important;">Account</span>
            </a>
        @endauth

        {{-- Services Tab (Local Professionals) --}}
        @php $isServicesActive = request()->is('services*'); @endphp
        <a href="{{ route('services.index') }}" class="group flex flex-col items-center justify-center py-1 rounded-xl transition-all duration-150 active:scale-95 {{ $isServicesActive ? 'text-blue-600 font-bold' : 'text-slate-600 font-medium' }}" style="color: {{ $isServicesActive ? '#2563eb' : '#475569' }} !important; -webkit-text-fill-color: {{ $isServicesActive ? '#2563eb' : '#475569' }} !important;" title="Services" aria-label="Services">
            <div class="relative flex items-center justify-center">
                <i class="{{ $isServicesActive ? 'ph-fill ph-toolbox' : 'ph-bold ph-toolbox' }} text-[22px] transition-transform duration-200 group-hover:scale-110" style="color: {{ $isServicesActive ? '#2563eb' : '#475569' }} !important; -webkit-text-fill-color: {{ $isServicesActive ? '#2563eb' : '#475569' }} !important;"></i>
                @if($isServicesActive)
                    <span class="absolute -bottom-1.5 w-1.5 h-1.5 bg-blue-600 rounded-full" style="background-color: #2563eb !important;"></span>
                @endif
            </div>
            <span class="text-[10px] tracking-tight mt-1" style="color: {{ $isServicesActive ? '#2563eb' : '#475569' }} !important; -webkit-text-fill-color: {{ $isServicesActive ? '#2563eb' : '#475569' }} !important;">Services</span>
        </a>

    </div>
</nav>

{{-- Safe spacing offset for mobile screens --}}
<style>
    body {
        padding-bottom: calc(4.25rem + env(safe-area-inset-bottom, 0px)) !important;
    }
    .is-mobile-app #mobile-bottom-nav {
        padding-bottom: 0 !important;
    }
    .is-mobile-app body {
        padding-bottom: 68px !important;
    }
    @media (min-width: 768px) {
        body {
            padding-bottom: 0 !important;
        }
    }
    #mobile-bottom-nav {
        background: rgba(255, 255, 255, 0.98) !important;
        border-top: 1px solid #e2e8f0 !important;
    }
    #mobile-bottom-nav > div {
        display: grid !important;
        grid-template-columns: repeat(5, minmax(0, 1fr)) !important;
        align-items: center !important;
    }
    #mobile-bottom-nav a:not(.mobile-post-ad-btn) {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        color: #475569 !important;
        opacity: 1 !important;
        visibility: visible !important;
        text-decoration: none !important;
    }
    #mobile-bottom-nav a:not(.mobile-post-ad-btn).text-blue-600 {
        color: #2563eb !important;
    }
    #mobile-bottom-nav a:not(.mobile-post-ad-btn) i,
    #mobile-bottom-nav a:not(.mobile-post-ad-btn) span {
        color: inherit !important;
        opacity: 1 !important;
        visibility: visible !important;
    }
    #mobile-bottom-nav a:not(.mobile-post-ad-btn) i.text-amber-500,
    #mobile-bottom-nav a:not(.mobile-post-ad-btn) span.text-amber-600 {
        color: #d97706 !important;
    }
    .mobile-post-ad-btn,
    .mobile-post-ad-btn *,
    .mobile-post-ad-btn i,
    #mobile-post-ad-btn,
    #mobile-post-ad-btn *,
    #mobile-post-ad-btn i,
    #mobile-post-ad-btn-guest,
    #mobile-post-ad-btn-guest *,
    #mobile-post-ad-btn-guest i {
        color: #ffffff !important;
        fill: #ffffff !important;
        opacity: 1 !important;
        visibility: visible !important;
    }
</style>

<script>
    function handleMobileSupportClick(event) {
        if (event && event.stopPropagation) event.stopPropagation();
        if (typeof window.toggleSupportChat === 'function') {
            window.toggleSupportChat(event);
        } else {
            const chatWindow = document.getElementById('chatWindow');
            if (chatWindow) {
                chatWindow.classList.toggle('active');
                if (chatWindow.classList.contains('active')) {
                    const input = document.getElementById('chatInput');
                    if (input) setTimeout(() => input.focus(), 180);
                }
            } else {
                window.location.href = "{{ route('home') }}?open-chat=1";
            }
        }
    }
</script>
