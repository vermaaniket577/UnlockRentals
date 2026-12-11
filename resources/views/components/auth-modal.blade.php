{{-- Universal Luxury Auth / Login Required Modal --}}
<div id="ur-auth-modal" class="fixed inset-0 z-[99999] flex items-center justify-center p-3 sm:p-4 bg-slate-950/75 backdrop-blur-sm sm:backdrop-blur-md transition-all duration-300 opacity-0 pointer-events-none pb-[env(safe-area-inset-bottom,0px)]" style="display: none;" role="dialog" aria-modal="true">
    
    {{-- Modal Card Container (Standard Modern Proportionate UI) --}}
    <div class="relative w-full max-w-md max-h-[92vh] flex flex-col bg-white dark:bg-slate-900 rounded-2xl sm:rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-2xl overflow-hidden transform scale-95 transition-all duration-300 my-auto" id="ur-auth-modal-card" style="max-width: 430px !important; width: 100% !important; margin: auto !important;">
        
        {{-- Close Button --}}
        <button type="button" onclick="window.closeAuthModal()" class="absolute top-3 right-3 z-20 w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-slate-100/90 text-slate-600 hover:text-slate-900 flex items-center justify-center transition-all hover:scale-105 active:scale-95 cursor-pointer" style="color: #475569 !important; -webkit-text-fill-color: #475569 !important; background-color: #f1f5f9 !important; border: 1px solid #e2e8f0 !important;" title="Close" aria-label="Close modal">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#475569" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>

        {{-- Top Header (Compact & Proportional) --}}
        <div class="flex-shrink-0 pt-4 pb-2.5 px-5 sm:px-6 text-center bg-gradient-to-b from-blue-50/70 dark:from-blue-950/30 to-transparent border-b border-slate-100 dark:border-slate-800/80">
            <div class="w-9 h-9 sm:w-10 sm:h-10 mx-auto rounded-xl bg-white dark:bg-slate-800 flex items-center justify-center p-1.5 shadow-xs ring-1 ring-slate-900/10 dark:ring-white/10 mb-1.5">
                <img src="{{ asset('images/logo-icon.png') }}" alt="UnlockRentals" title="UnlockRentals" class="w-full h-full object-contain" onerror="this.src='{{ asset('images/icons/icon-192x192.png') }}'">
            </div>
            <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white tracking-tight leading-snug" id="ur-auth-title">
                Unlock Full Access
            </h3>
            <p class="text-[12px] text-slate-500 dark:text-slate-400 mt-0.5 leading-normal max-w-xs mx-auto" id="ur-auth-subtitle">
                Sign in to view direct owner contact &amp; verified listings.
            </p>

            {{-- Primary Tab Switcher --}}
            <div class="grid grid-cols-2 p-1 mt-2.5 bg-slate-100 rounded-xl" style="background-color: #f1f5f9 !important;" role="tablist" aria-label="Authentication Options">
                <button type="button" role="tab" id="tab-btn-login" aria-selected="true" onclick="window.switchAuthTab('login')" class="py-2 text-[12.5px] font-semibold rounded-lg transition-all bg-white text-blue-600 shadow-xs cursor-pointer" style="color: #2563eb !important; -webkit-text-fill-color: #2563eb !important; background-color: #ffffff !important;">
                    Sign In
                </button>
                <button type="button" role="tab" id="tab-btn-register" aria-selected="false" onclick="window.switchAuthTab('register')" class="py-2 text-[12.5px] font-medium text-slate-600 rounded-lg transition-all hover:text-slate-900 cursor-pointer" style="color: #475569 !important; -webkit-text-fill-color: #475569 !important; background-color: transparent !important;">
                    Create Account
                </button>
            </div>
        </div>

        {{-- Forms Body --}}
        <div class="overflow-y-auto flex-1 p-3.5 sm:p-5 overscroll-contain" id="ur-auth-modal-body">
            
            {{-- Flash Alert Box --}}
            <div id="ur-auth-alert" class="hidden mb-3 p-2.5 rounded-xl text-xs font-semibold flex items-center gap-2"></div>

            {{-- ================================================================
                 TAB 1: SIGN IN (With Mobile OTP & Email Options)
                 ================================================================ --}}
            <div id="ur-modal-login-container">
                
                {{-- Sub-method selector: Mobile No. vs Email --}}
                <div class="grid grid-cols-2 p-1 mb-3 bg-slate-100/80 rounded-xl" style="background-color: #f1f5f9 !important;">
                    <button type="button" id="modal-login-type-phone" onclick="window.switchLoginMethod('phone')"
                            class="py-1.5 text-[12px] font-semibold rounded-lg transition-all bg-white text-emerald-600 shadow-xs flex items-center justify-center gap-1.5 cursor-pointer"
                            style="color: #059669 !important; -webkit-text-fill-color: #059669 !important; background-color: #ffffff !important;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <span style="color: inherit !important; -webkit-text-fill-color: inherit !important;">Mobile No.</span>
                    </button>
                    <button type="button" id="modal-login-type-email" onclick="window.switchLoginMethod('email')"
                            class="py-1.5 text-[12px] font-medium text-slate-600 rounded-lg transition-all hover:text-slate-900 flex items-center justify-center gap-1.5 cursor-pointer"
                            style="color: #475569 !important; -webkit-text-fill-color: #475569 !important; background-color: transparent !important;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        <span style="color: inherit !important; -webkit-text-fill-color: inherit !important;">Email &amp; Password</span>
                    </button>
                </div>

                {{-- A. Mobile Phone OTP Login Form --}}
                <div id="modal-login-panel-phone" class="space-y-3">
                    <div>
                        <label class="block text-[11.5px] font-medium text-slate-700 dark:text-slate-300 mb-1">Mobile Number <span class="text-rose-500">*</span></label>
                        <div class="flex gap-2">
                            <div class="relative flex-1">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 font-semibold text-[12.5px] select-none pointer-events-none">+91</span>
                                <input type="tel" id="modal-login-phone-input" maxlength="10" placeholder="98765 43210" autocomplete="tel"
                                       class="w-full pl-11 pr-3 py-2 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl text-[13.5px] font-normal text-slate-900 dark:text-white placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all"
                                       oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);"
                                       onkeydown="if(event.key==='Enter'){event.preventDefault();window.modalSendLoginOtp();}">
                            </div>
                            <button type="button" id="modal-login-send-otp-btn" onclick="window.modalSendLoginOtp()"
                                    class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white text-[12px] font-medium rounded-xl shadow-xs transition-all flex items-center gap-1.5 shrink-0 whitespace-nowrap cursor-pointer">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                                <span>Send OTP</span>
                            </button>
                        </div>
                        <p id="modal-login-phone-hint" class="text-[11px] text-slate-400 dark:text-slate-500 mt-1">We will send a 4-digit verification code to this phone.</p>
                    </div>

                    {{-- 4-Digit OTP Input Section --}}
                    <div id="modal-login-otp-section" class="hidden space-y-2.5 pt-2 border-t border-slate-100 dark:border-slate-800">
                        <label class="block text-center text-[11.5px] font-medium text-slate-700 dark:text-slate-300">Enter 4-Digit Verification Code</label>
                        <div id="modal-login-otp-digits" class="flex justify-center gap-2 sm:gap-2.5">
                            <input type="text" inputmode="numeric" maxlength="1" class="modal-otp-digit w-10 h-11 sm:w-11 sm:h-12 text-center text-xl font-bold bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-600 focus:ring-2 focus:ring-blue-600/15 focus:outline-none transition-all text-slate-900 dark:text-white" autofocus>
                            <input type="text" inputmode="numeric" maxlength="1" class="modal-otp-digit w-10 h-11 sm:w-11 sm:h-12 text-center text-xl font-bold bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-600 focus:ring-2 focus:ring-blue-600/15 focus:outline-none transition-all text-slate-900 dark:text-white">
                            <input type="text" inputmode="numeric" maxlength="1" class="modal-otp-digit w-10 h-11 sm:w-11 sm:h-12 text-center text-xl font-bold bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-600 focus:ring-2 focus:ring-blue-600/15 focus:outline-none transition-all text-slate-900 dark:text-white">
                            <input type="text" inputmode="numeric" maxlength="1" class="modal-otp-digit w-10 h-11 sm:w-11 sm:h-12 text-center text-xl font-bold bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-600 focus:ring-2 focus:ring-blue-600/15 focus:outline-none transition-all text-slate-900 dark:text-white">
                        </div>
                        <div class="flex items-center justify-between text-xs px-1">
                            <span id="modal-login-otp-timer" class="text-slate-400 font-mono text-[11px]">Resend in 30s</span>
                            <button type="button" id="modal-login-resend-btn" onclick="window.modalSendLoginOtp()" class="hidden text-emerald-600 dark:text-emerald-400 font-medium hover:underline cursor-pointer">Resend OTP</button>
                        </div>
                        <button type="button" id="modal-login-verify-btn" onclick="window.modalVerifyLoginOtp()"
                                class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-[13px] font-semibold rounded-xl shadow-md shadow-blue-500/20 hover:shadow-lg transition-all active:scale-[0.99] flex items-center justify-center gap-2 cursor-pointer">
                            <span>Verify &amp; Sign In</span>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>

                {{-- B. Email & Password Login Form --}}
                <form id="ur-modal-login-form" method="POST" action="{{ route('login') }}" class="space-y-3 hidden" onsubmit="handleModalAuthSubmit(event, 'login')">
                    @csrf
                    <input type="hidden" name="redirect" id="ur-login-redirect" value="">

                    <div>
                        <label class="block text-[11.5px] font-medium text-slate-700 dark:text-slate-300 mb-1">Email Address <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            <input type="email" name="email" required autocomplete="email"
                                   placeholder="you@example.com"
                                   class="ur-auth-input w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl text-[13.5px] font-normal text-slate-900 dark:text-white placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all">
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-[11.5px] font-medium text-slate-700 dark:text-slate-300">Password <span class="text-rose-500">*</span></label>
                            <a href="{{ route('password.request') }}" class="text-[11.5px] font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400 hover:underline" title="Forgot Password?">Forgot?</a>
                        </div>
                        <div class="relative">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"><circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/></svg>
                            <input type="password" name="password" id="ur-login-password-input" required autocomplete="current-password"
                                   placeholder="••••••••"
                                   class="ur-auth-input w-full pl-9 pr-9 py-2 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl text-[13.5px] font-normal text-slate-900 dark:text-white placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all">
                            <button type="button" onclick="window.toggleModalPassword('ur-login-password-input', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors cursor-pointer" title="Toggle password visibility">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-0.5">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                            <span class="text-[12px] font-normal text-slate-600 dark:text-slate-400">Remember me</span>
                        </label>
                    </div>

                    <button type="submit" id="ur-modal-login-submit" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-[13px] font-semibold rounded-xl shadow-md shadow-blue-500/20 hover:shadow-lg hover:shadow-blue-500/30 transition-all active:scale-[0.99] flex items-center justify-center gap-2 mt-1 cursor-pointer">
                        <span>Sign In</span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </button>
                </form>
            </div>

            {{-- ================================================================
                 TAB 2: CREATE ACCOUNT (Standard Modern Proportionate UI)
                 ================================================================ --}}
            <div id="ur-modal-register-container" class="hidden">
                <form id="ur-modal-register-unified-form" class="space-y-3" onsubmit="event.preventDefault(); window.modalSubmitRegisterWithMobile();">
                    
                    {{-- Full Name --}}
                    <div>
                        <label class="block text-[12px] font-medium text-slate-700 dark:text-slate-300 mb-1">
                            Full Name <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"><circle cx="12" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/></svg>
                            <input type="text" id="modal-reg-phone-name" name="name" required autocomplete="name"
                                   placeholder="e.g. Rahul Sharma"
                                   class="ur-auth-input w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl text-[13.5px] font-normal text-slate-900 dark:text-white placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all">
                        </div>
                    </div>

                    {{-- Mobile Number --}}
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-[12px] font-medium text-slate-700 dark:text-slate-300">
                                Mobile Number <span class="text-rose-500">*</span>
                            </label>
                            <span id="modal-reg-verified-badge" class="hidden text-emerald-600 dark:text-emerald-400 font-bold text-[11px] items-center gap-1">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Verified
                            </span>
                        </div>
                        <div class="flex gap-2">
                            <div class="relative flex-1">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 font-semibold text-[12.5px] select-none pointer-events-none">+91</span>
                                <input type="tel" id="modal-reg-phone-input" name="phone" maxlength="10" required autocomplete="tel"
                                       placeholder="98765 43210"
                                       class="w-full pl-11 pr-2 py-2 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl text-[13.5px] font-normal text-slate-900 dark:text-white placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all"
                                       oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);"
                                       onkeydown="if(event.key==='Enter'){event.preventDefault();window.modalSendRegisterOtp();}">
                            </div>
                            <button type="button" id="modal-reg-send-otp-btn" onclick="window.modalSendRegisterOtp()"
                                    class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white text-[12px] font-semibold rounded-xl shadow-xs transition-all flex items-center gap-1.5 shrink-0 whitespace-nowrap cursor-pointer">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                                <span>Send OTP</span>
                            </button>
                        </div>
                    </div>

                    {{-- Compact Inline OTP Verification Panel (reveals when OTP is requested) --}}
                    <div id="modal-reg-otp-section" class="hidden bg-slate-50 dark:bg-slate-800/70 border border-slate-200 dark:border-slate-700 rounded-xl p-2.5 space-y-2">
                        <div class="flex items-center justify-between text-[11.5px]">
                            <span class="font-medium text-slate-700 dark:text-slate-300 flex items-center gap-1.5">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" class="text-blue-600 dark:text-blue-400"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                Enter 4-Digit OTP Code
                            </span>
                            <div class="flex items-center gap-2">
                                <span id="modal-reg-otp-timer" class="text-slate-400 font-mono text-[11px]">Resend in 30s</span>
                                <button type="button" id="modal-reg-resend-btn" onclick="window.modalSendRegisterOtp()" class="hidden text-emerald-600 dark:text-emerald-400 font-semibold text-[11.5px] hover:underline cursor-pointer">Resend OTP</button>
                            </div>
                        </div>
                        <div id="modal-reg-otp-digits" class="flex justify-center items-center gap-2 sm:gap-2.5">
                            <input type="text" inputmode="numeric" maxlength="1" class="modal-otp-digit-reg w-10 h-11 sm:w-11 sm:h-11 text-center text-xl font-bold bg-white dark:bg-slate-900 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/15 focus:outline-none transition-all text-slate-900 dark:text-white">
                            <input type="text" inputmode="numeric" maxlength="1" class="modal-otp-digit-reg w-10 h-11 sm:w-11 sm:h-11 text-center text-xl font-bold bg-white dark:bg-slate-900 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/15 focus:outline-none transition-all text-slate-900 dark:text-white">
                            <input type="text" inputmode="numeric" maxlength="1" class="modal-otp-digit-reg w-10 h-11 sm:w-11 sm:h-11 text-center text-xl font-bold bg-white dark:bg-slate-900 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/15 focus:outline-none transition-all text-slate-900 dark:text-white">
                            <input type="text" inputmode="numeric" maxlength="1" class="modal-otp-digit-reg w-10 h-11 sm:w-11 sm:h-11 text-center text-xl font-bold bg-white dark:bg-slate-900 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/15 focus:outline-none transition-all text-slate-900 dark:text-white">
                        </div>
                    </div>

                    {{-- Email Address --}}
                    <div>
                        <label class="block text-[12px] font-medium text-slate-700 dark:text-slate-300 mb-1">
                            Email Address <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            <input type="email" id="modal-reg-phone-email" name="email" required autocomplete="email"
                                   placeholder="you@example.com"
                                   class="ur-auth-input w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl text-[13.5px] font-normal text-slate-900 dark:text-white placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all">
                        </div>
                    </div>

                    {{-- Password & Confirm Password in 2 columns --}}
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-[12px] font-medium text-slate-700 dark:text-slate-300 mb-1">
                                Password <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" id="modal-reg-phone-password" name="password" minlength="8" required autocomplete="new-password"
                                       placeholder="Min 8 chars"
                                       class="ur-auth-input-no-icon w-full pl-3 pr-8 py-2 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl text-[13.5px] font-normal text-slate-900 dark:text-white placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all">
                                <button type="button" onclick="window.toggleModalPassword('modal-reg-phone-password', this)" class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors cursor-pointer" title="Toggle password visibility">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[12px] font-medium text-slate-700 dark:text-slate-300 mb-1">
                                Confirm <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" id="modal-reg-phone-confirm" name="password_confirmation" minlength="8" required autocomplete="new-password"
                                       placeholder="Repeat"
                                       class="ur-auth-input-no-icon w-full pl-3 pr-8 py-2 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl text-[13.5px] font-normal text-slate-900 dark:text-white placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/10 transition-all">
                                <button type="button" onclick="window.toggleModalPassword('modal-reg-phone-confirm', this)" class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors cursor-pointer" title="Toggle password visibility">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Primary Submit Button --}}
                    <button type="submit" id="modal-reg-phone-submit"
                            class="w-full py-2.5 sm:py-3 px-4 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-[13.5px] font-semibold rounded-xl shadow-md shadow-blue-500/20 hover:shadow-lg transition-all active:scale-[0.99] flex items-center justify-center gap-2 mt-2 cursor-pointer">
                        <span>Create Free Account</span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

{{-- Scoped Styles for Bulletproof Resilience Against Global Reset Conflicts --}}
<style>
#ur-auth-modal {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    box-sizing: border-box;
}
#ur-auth-modal-card {
    width: 100% !important;
    max-width: 430px !important;
    margin-left: auto !important;
    margin-right: auto !important;
}
#ur-auth-modal *:not(i):not([class*="ph-"]):not(svg):not(path) {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    box-sizing: border-box;
}
#ur-auth-modal .ph-bold,
#ur-auth-modal [class*="ph-bold"] {
    font-family: "Phosphor-Bold" !important;
    speak: never;
    font-style: normal;
    font-weight: normal;
    font-variant: normal;
    text-transform: none;
    line-height: 1;
    display: inline-block;
}
#ur-auth-modal .ph,
#ur-auth-modal [class*="ph-regular"] {
    font-family: "Phosphor" !important;
    speak: never;
    font-style: normal;
    font-weight: normal;
    font-variant: normal;
    text-transform: none;
    line-height: 1;
    display: inline-block;
}
#ur-auth-modal .ph-fill,
#ur-auth-modal [class*="ph-fill"] {
    font-family: "Phosphor-Fill" !important;
    speak: never;
    font-style: normal;
    font-weight: normal;
    font-variant: normal;
    text-transform: none;
    line-height: 1;
    display: inline-block;
}
#ur-auth-modal .ur-auth-input {
    padding-left: 2.35rem !important;
    padding-right: 0.75rem !important;
    padding-top: 0.5rem !important;
    padding-bottom: 0.5rem !important;
    height: 2.5rem !important;
    font-size: 13.5px !important;
    line-height: 1.4 !important;
}
#ur-auth-modal .ur-auth-input-phone {
    padding-left: 2.75rem !important;
    padding-right: 0.75rem !important;
    padding-top: 0.5rem !important;
    padding-bottom: 0.5rem !important;
    height: 2.5rem !important;
    font-size: 13.5px !important;
    line-height: 1.4 !important;
}
#ur-auth-modal .ur-auth-input-no-icon {
    padding-left: 0.75rem !important;
    padding-right: 2rem !important;
    padding-top: 0.5rem !important;
    padding-bottom: 0.5rem !important;
    height: 2.5rem !important;
    font-size: 13.5px !important;
    line-height: 1.4 !important;
}
#ur-auth-modal input::placeholder {
    color: #94a3b8 !important;
    font-size: 13px !important;
    font-weight: 400 !important;
    opacity: 1;
}
#ur-auth-modal label {
    font-family: 'Inter', sans-serif !important;
    font-size: 11.5px !important;
    font-weight: 500 !important;
    letter-spacing: 0.01em !important;
    text-transform: none !important;
}
#ur-auth-modal-body::-webkit-scrollbar {
    width: 5px;
}
#ur-auth-modal-body::-webkit-scrollbar-track {
    background: transparent;
}
#ur-auth-modal-body::-webkit-scrollbar-thumb {
    background: rgba(148, 163, 184, 0.4);
    border-radius: 9999px;
}
#ur-auth-modal-body {
    scrollbar-width: thin;
    scrollbar-color: rgba(148, 163, 184, 0.4) transparent;
}
#ur-auth-modal button[aria-label="Close modal"] {
    color: #475569 !important;
    background-color: #f1f5f9 !important;
    border: 1px solid #e2e8f0 !important;
}
#ur-auth-modal button[aria-label="Close modal"]:hover {
    color: #0f172a !important;
    background-color: #e2e8f0 !important;
}
#ur-auth-modal [role="tab"],
#ur-auth-modal #modal-login-type-phone,
#ur-auth-modal #modal-login-type-email {
    border: none !important;
    outline: none !important;
}
#ur-auth-modal button.text-slate-500 {
    color: #475569 !important;
    background-color: transparent !important;
}
#ur-auth-modal button.text-slate-500:hover {
    color: #0f172a !important;
}
#ur-auth-modal button.text-blue-600 {
    color: #2563eb !important;
    background-color: #ffffff !important;
}
#ur-auth-modal button.text-emerald-600 {
    color: #059669 !important;
}
#ur-auth-modal button.bg-white.text-emerald-600 {
    background-color: #ffffff !important;
}
</style>


<script>
window.authModalTargetUrl = '';
let loginCountdownTimer = null;
let regCountdownTimer = null;

/* ── Modal Open & Close ───────────────────────────────── */
window.openAuthModal = function(tab = 'login', redirectUrl = '') {
    if (window.URLoader && typeof window.URLoader.hide === 'function') {
        window.URLoader.hide();
    }

    const modal = document.getElementById('ur-auth-modal');
    const card = document.getElementById('ur-auth-modal-card');
    if (!modal || !card) return;

    window.authModalTargetUrl = redirectUrl || window.location.href;
    const loginRedirect = document.getElementById('ur-login-redirect');
    const regRedirect = document.getElementById('ur-register-redirect');
    if (loginRedirect) loginRedirect.value = window.authModalTargetUrl;
    if (regRedirect) regRedirect.value = window.authModalTargetUrl;



    window.switchAuthTab(tab);

    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    
    requestAnimationFrame(() => {
        modal.classList.remove('opacity-0', 'pointer-events-none');
        modal.classList.add('opacity-100');
        card.classList.remove('scale-95');
        card.classList.add('scale-100');
    });
};

window.closeAuthModal = function() {
    const modal = document.getElementById('ur-auth-modal');
    const card = document.getElementById('ur-auth-modal-card');
    if (!modal || !card) return;

    modal.classList.remove('opacity-100');
    modal.classList.add('opacity-0', 'pointer-events-none');
    card.classList.remove('scale-100');
    card.classList.add('scale-95');
    
    setTimeout(() => {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }, 250);
};

/* ── Tab Switching: Sign In vs Create Account ─────────── */
window.switchAuthTab = function(tab) {
    const loginContainer = document.getElementById('ur-modal-login-container');
    const regContainer = document.getElementById('ur-modal-register-container');
    const tabLogin = document.getElementById('tab-btn-login');
    const tabReg = document.getElementById('tab-btn-register');
    const alertBox = document.getElementById('ur-auth-alert');
    if (alertBox) alertBox.classList.add('hidden');

    if (tab === 'register') {
        const loginPhone = document.getElementById('modal-login-phone-input');
        const regPhone = document.getElementById('modal-reg-phone-input');
        if (loginPhone && regPhone && loginPhone.value && !regPhone.value) {
            regPhone.value = loginPhone.value;
        }
        if (loginContainer) loginContainer.classList.add('hidden');
        if (regContainer) regContainer.classList.remove('hidden');
        if (tabReg) {
            tabReg.className = "py-2.5 text-[13px] font-semibold rounded-lg transition-all bg-white text-blue-600 shadow-xs cursor-pointer";
            tabReg.style.setProperty('color', '#2563eb', 'important');
            tabReg.style.setProperty('-webkit-text-fill-color', '#2563eb', 'important');
            tabReg.style.setProperty('background-color', '#ffffff', 'important');
            tabReg.setAttribute('aria-selected', 'true');
        }
        if (tabLogin) {
            tabLogin.className = "py-2.5 text-[13px] font-medium text-slate-600 rounded-lg transition-all hover:text-slate-900 cursor-pointer";
            tabLogin.style.setProperty('color', '#475569', 'important');
            tabLogin.style.setProperty('-webkit-text-fill-color', '#475569', 'important');
            tabLogin.style.setProperty('background-color', 'transparent', 'important');
            tabLogin.setAttribute('aria-selected', 'false');
        }
    } else {
        const loginPhone = document.getElementById('modal-login-phone-input');
        const regPhone = document.getElementById('modal-reg-phone-input');
        if (loginPhone && regPhone && regPhone.value && !loginPhone.value) {
            loginPhone.value = regPhone.value;
        }
        if (regContainer) regContainer.classList.add('hidden');
        if (loginContainer) loginContainer.classList.remove('hidden');
        if (tabLogin) {
            tabLogin.className = "py-2.5 text-[13px] font-semibold rounded-lg transition-all bg-white text-blue-600 shadow-xs cursor-pointer";
            tabLogin.style.setProperty('color', '#2563eb', 'important');
            tabLogin.style.setProperty('-webkit-text-fill-color', '#2563eb', 'important');
            tabLogin.style.setProperty('background-color', '#ffffff', 'important');
            tabLogin.setAttribute('aria-selected', 'true');
        }
        if (tabReg) {
            tabReg.className = "py-2.5 text-[13px] font-medium text-slate-600 rounded-lg transition-all hover:text-slate-900 cursor-pointer";
            tabReg.style.setProperty('color', '#475569', 'important');
            tabReg.style.setProperty('-webkit-text-fill-color', '#475569', 'important');
            tabReg.style.setProperty('background-color', 'transparent', 'important');
            tabReg.setAttribute('aria-selected', 'false');
        }
    }
};

/* ── Sub-Method Switching (Login): Mobile No. vs Email ── */
window.switchLoginMethod = function(method) {
    const panelPhone = document.getElementById('modal-login-panel-phone');
    const formEmail = document.getElementById('ur-modal-login-form');
    const btnPhone = document.getElementById('modal-login-type-phone');
    const btnEmail = document.getElementById('modal-login-type-email');
    const alertBox = document.getElementById('ur-auth-alert');
    if (alertBox) alertBox.classList.add('hidden');

    if (method === 'email') {
        if (panelPhone) panelPhone.classList.add('hidden');
        if (formEmail) formEmail.classList.remove('hidden');
        if (btnEmail) {
            btnEmail.className = "py-2 text-[12.5px] font-semibold rounded-lg transition-all bg-white text-blue-600 shadow-xs flex items-center justify-center gap-1.5 cursor-pointer";
            btnEmail.style.setProperty('color', '#2563eb', 'important');
            btnEmail.style.setProperty('-webkit-text-fill-color', '#2563eb', 'important');
            btnEmail.style.setProperty('background-color', '#ffffff', 'important');
        }
        if (btnPhone) {
            btnPhone.className = "py-2 text-[12.5px] font-medium text-slate-600 rounded-lg transition-all hover:text-slate-900 flex items-center justify-center gap-1.5 cursor-pointer";
            btnPhone.style.setProperty('color', '#475569', 'important');
            btnPhone.style.setProperty('-webkit-text-fill-color', '#475569', 'important');
            btnPhone.style.setProperty('background-color', 'transparent', 'important');
        }
    } else {
        if (formEmail) formEmail.classList.add('hidden');
        if (panelPhone) panelPhone.classList.remove('hidden');
        if (btnPhone) {
            btnPhone.className = "py-2 text-[12.5px] font-semibold rounded-lg transition-all bg-white text-emerald-600 shadow-xs flex items-center justify-center gap-1.5 cursor-pointer";
            btnPhone.style.setProperty('color', '#059669', 'important');
            btnPhone.style.setProperty('-webkit-text-fill-color', '#059669', 'important');
            btnPhone.style.setProperty('background-color', '#ffffff', 'important');
        }
        if (btnEmail) {
            btnEmail.className = "py-2 text-[12.5px] font-medium text-slate-600 rounded-lg transition-all hover:text-slate-900 flex items-center justify-center gap-1.5 cursor-pointer";
            btnEmail.style.setProperty('color', '#475569', 'important');
            btnEmail.style.setProperty('-webkit-text-fill-color', '#475569', 'important');
            btnEmail.style.setProperty('background-color', 'transparent', 'important');
        }
    }
};

/* ── Sub-Method Switching (Register): Safe Unified Handler ── */
window.switchRegisterMethod = function(method) {
    // Single unified registration form; safe no-op
};

/* ── Helper: Get CSRF Token ──────────────────────────── */
function getModalCsrf() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '{{ csrf_token() }}';
}

/* ── Helper: Safe Fetch with Auto CSRF Renewal ─────────── */
async function modalFetch(url, options = {}) {
    options.headers = options.headers || {};
    options.headers['X-Requested-With'] = 'XMLHttpRequest';
    options.headers['Accept'] = 'application/json';
    if (!options.headers['X-CSRF-TOKEN']) {
        options.headers['X-CSRF-TOKEN'] = getModalCsrf();
    }

    let res;
    try {
        res = await fetch(url, options);
    } catch (e) {
        throw e;
    }

    // If CSRF token mismatch (419), silently fetch a fresh token and retry once
    if (res.status === 419) {
        try {
            const tokenRes = await fetch('{{ route("csrf.token") }}', {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (tokenRes.ok) {
                const tokenData = await tokenRes.json();
                if (tokenData && tokenData.csrf_token) {
                    const meta = document.querySelector('meta[name="csrf-token"]');
                    if (meta) meta.setAttribute('content', tokenData.csrf_token);
                    options.headers['X-CSRF-TOKEN'] = tokenData.csrf_token;
                    if (options.body instanceof FormData && options.body.has('_token')) {
                        options.body.set('_token', tokenData.csrf_token);
                    }
                    res = await fetch(url, options);
                }
            }
        } catch (e) {
            console.error('Failed to renew CSRF token:', e);
        }
    }

    return res;
}

function showModalAlert(msg, type = 'error') {
    const alertBox = document.getElementById('ur-auth-alert');
    if (!alertBox) return;
    alertBox.classList.remove('hidden');
    if (type === 'success') {
        alertBox.className = 'mb-4 p-3 rounded-xl text-xs font-semibold flex items-center gap-2 bg-emerald-50 text-emerald-800 border border-emerald-200 dark:bg-emerald-950/50 dark:text-emerald-300 dark:border-emerald-800';
        alertBox.innerHTML = `<i class="ph-bold ph-check-circle text-emerald-600 text-sm flex-shrink-0"></i> <span>${msg}</span>`;
    } else {
        alertBox.className = 'mb-4 p-3 rounded-xl text-xs font-semibold flex items-center gap-2 bg-rose-50 text-rose-800 border border-rose-200 dark:bg-rose-950/50 dark:text-rose-300 dark:border-rose-800';
        alertBox.innerHTML = `<i class="ph-bold ph-warning-circle text-rose-600 text-sm flex-shrink-0"></i> <span>${msg}</span>`;
    }
}

/* ── 1. SEND OTP FOR LOGIN ────────────────────────────── */
window.modalSendLoginOtp = async function() {
    const phoneInput = document.getElementById('modal-login-phone-input');
    const sendBtn = document.getElementById('modal-login-send-otp-btn');
    const otpSection = document.getElementById('modal-login-otp-section');
    const resendBtn = document.getElementById('modal-login-resend-btn');
    const timerEl = document.getElementById('modal-login-otp-timer');
    const phone = phoneInput ? phoneInput.value.trim() : '';

    if (!phone || phone.length !== 10) {
        showModalAlert('Please enter a valid 10-digit mobile number.');
        if (phoneInput) phoneInput.focus();
        return;
    }

    sendBtn.disabled = true;
    sendBtn.innerHTML = `<i class="ph-bold ph-spinner animate-spin text-sm"></i> Sending...`;

    try {
        const res = await modalFetch('{{ route("otp.send") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ phone: phone, purpose: 'login' })
        });

        const data = await res.json();

        if (res.ok && data.success) {
            showModalAlert(data.message || 'OTP sent successfully to your mobile number!', 'success');
            if (otpSection) otpSection.classList.remove('hidden');
            sendBtn.innerHTML = `<i class="ph-bold ph-check text-sm"></i> Sent`;
            
            // Focus first OTP input
            const firstDigit = document.querySelector('#modal-login-otp-digits .modal-otp-digit');
            if (firstDigit) setTimeout(() => firstDigit.focus(), 150);

            // Start countdown
            startTimer(timerEl, resendBtn, 'loginCountdownTimer');

            // Trigger Push Notification with large banner, audio chime, auto-fill, and auto-submit
            if (data.notification && window.OtpVerification) {
                setTimeout(() => {
                    window.OtpVerification.triggerPushNotification(data.notification);
                }, 100);
            }
        } else if (data.existing_otp) {
            showModalAlert(data.message || 'Active OTP already sent.', 'info');
            if (otpSection) otpSection.classList.remove('hidden');
            if (data.notification && window.OtpVerification) {
                setTimeout(() => {
                    window.OtpVerification.triggerPushNotification(data.notification);
                }, 100);
            }
        } else {
            let errorMsg = data.message || 'Unable to send OTP. Please check your number.';
            if (res.status === 422 && errorMsg.toLowerCase().includes('register')) {
                errorMsg = `No account found with this phone number. <a href="javascript:void(0)" onclick="window.switchAuthTab('register')" class="underline font-bold text-blue-600 dark:text-blue-400 hover:text-blue-800 ml-1">Create Account &rarr;</a>`;
            }
            showModalAlert(errorMsg);
            sendBtn.disabled = false;
            sendBtn.innerHTML = `<i class="ph-bold ph-paper-plane-tilt text-sm"></i> Send OTP`;
        }
    } catch (e) {
        showModalAlert('Connection error. Please try again.');
        sendBtn.disabled = false;
        sendBtn.innerHTML = `<i class="ph-bold ph-paper-plane-tilt text-sm"></i> Send OTP`;
    }
};

/* ── 2. VERIFY & SIGN IN VIA OTP ──────────────────────── */
window.modalVerifyLoginOtp = async function() {
    const phoneInput = document.getElementById('modal-login-phone-input');
    const verifyBtn = document.getElementById('modal-login-verify-btn');
    const digits = document.querySelectorAll('#modal-login-otp-digits .modal-otp-digit');
    const phone = phoneInput ? phoneInput.value.trim() : '';
    let otp = '';
    digits.forEach(d => otp += d.value.trim());

    if (!otp || otp.length !== 4) {
        showModalAlert('Please enter the complete 4-digit OTP.');
        return;
    }

    verifyBtn.disabled = true;
    verifyBtn.innerHTML = `<i class="ph-bold ph-spinner animate-spin text-sm"></i> Verifying...`;

    try {
        const res = await modalFetch('{{ route("otp.login") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ phone: phone, otp: otp, redirect: window.authModalTargetUrl || '' })
        });

        const data = await res.json();

        if (res.ok && data.success) {
            showModalAlert(data.message || 'Signed in successfully! Redirecting...', 'success');
            setTimeout(() => {
                window.location.href = data.redirect || window.authModalTargetUrl || '/';
            }, 600);
        } else {
            showModalAlert(data.message || 'Invalid OTP code. Please try again.');
            verifyBtn.disabled = false;
            verifyBtn.innerHTML = `<span>Verify & Sign In</span> <i class="ph-bold ph-arrow-right text-xs"></i>`;
        }
    } catch (e) {
        showModalAlert('Verification failed. Please try again.');
        verifyBtn.disabled = false;
        verifyBtn.innerHTML = `<span>Verify & Sign In</span> <i class="ph-bold ph-arrow-right text-xs"></i>`;
    }
};

/* ── 3. SEND OTP FOR REGISTRATION ─────────────────────── */
window.modalSendRegisterOtp = async function() {
    const phoneInput = document.getElementById('modal-reg-phone-input');
    const sendBtn = document.getElementById('modal-reg-send-otp-btn');
    const otpSection = document.getElementById('modal-reg-otp-section');
    const resendBtn = document.getElementById('modal-reg-resend-btn');
    const timerEl = document.getElementById('modal-reg-otp-timer');
    const phone = phoneInput ? phoneInput.value.trim() : '';

    if (!phone || phone.length !== 10) {
        showModalAlert('Please enter a valid 10-digit mobile number.');
        if (phoneInput) phoneInput.focus();
        return;
    }

    sendBtn.disabled = true;
    sendBtn.innerHTML = `<i class="ph-bold ph-spinner animate-spin text-sm"></i> Sending...`;

    try {
        const res = await modalFetch('{{ route("otp.send") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ phone: phone, purpose: 'register' })
        });

        const data = await res.json();

        if (res.ok && data.success) {
            showModalAlert(data.message || 'Verification code sent to your mobile!', 'success');
            if (otpSection) otpSection.classList.remove('hidden');
            sendBtn.innerHTML = `<i class="ph-bold ph-check text-sm"></i> Sent`;

            const firstDigit = document.querySelector('#modal-reg-otp-digits .modal-otp-digit-reg');
            if (firstDigit) setTimeout(() => firstDigit.focus(), 150);

            startTimer(timerEl, resendBtn, 'regCountdownTimer');

            // Trigger Push Notification with large banner, audio chime, auto-fill, and auto-submit
            if (data.notification && window.OtpVerification) {
                setTimeout(() => {
                    window.OtpVerification.triggerPushNotification(data.notification);
                }, 100);
            }
        } else if (data.existing_otp) {
            showModalAlert(data.message || 'Active OTP already sent.', 'info');
            if (otpSection) otpSection.classList.remove('hidden');
            if (data.notification && window.OtpVerification) {
                setTimeout(() => {
                    window.OtpVerification.triggerPushNotification(data.notification);
                }, 100);
            }
        } else {
            showModalAlert(data.message || 'Unable to send OTP. Number may already be registered.');
            sendBtn.disabled = false;
            sendBtn.innerHTML = `<i class="ph-bold ph-paper-plane-tilt text-sm"></i> Send OTP`;
        }
    } catch (e) {
        showModalAlert('Connection error. Please try again.');
        sendBtn.disabled = false;
        sendBtn.innerHTML = `<i class="ph-bold ph-paper-plane-tilt text-sm"></i> Send OTP`;
    }
};

window.regOtpVerifiedPhone = '';

window.markRegisterPhoneVerifiedUI = function(phone) {
    const badge = document.getElementById('modal-reg-verified-badge');
    if (badge) {
        badge.classList.remove('hidden');
        badge.classList.add('inline-flex');
    }
    const sendBtn = document.getElementById('modal-reg-send-otp-btn');
    if (sendBtn) {
        sendBtn.innerHTML = `<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> <span>Verified</span>`;
        sendBtn.className = 'px-2.5 py-2 bg-emerald-600 text-white text-[11.5px] font-semibold rounded-xl shadow-xs transition-all flex items-center gap-1 shrink-0 whitespace-nowrap cursor-default pointer-events-none';
    }
    const otpSection = document.getElementById('modal-reg-otp-section');
    if (otpSection) {
        otpSection.classList.add('bg-emerald-50/70', 'dark:bg-emerald-950/30', 'border-emerald-300', 'dark:border-emerald-700/60');
    }
};

window.modalVerifyOnlyRegisterOtp = async function() {
    const phoneInput = document.getElementById('modal-reg-phone-input');
    const digits = document.querySelectorAll('#modal-reg-otp-digits .modal-otp-digit-reg');
    const phone = phoneInput ? phoneInput.value.trim() : '';
    let otp = '';
    digits.forEach(d => otp += d.value.trim());

    if (!phone || phone.length !== 10 || !otp || otp.length !== 4) return;
    if (window.regOtpVerifiedPhone === phone) return;

    try {
        const verifyRes = await modalFetch('{{ route("otp.verify") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ phone: phone, otp: otp, purpose: 'register' })
        });
        const verifyData = await verifyRes.json();
        if (verifyRes.ok && verifyData.success) {
            window.regOtpVerifiedPhone = phone;
            window.markRegisterPhoneVerifiedUI(phone);
            showModalAlert('Mobile number verified successfully! You can now finish creating your account.', 'success');
        }
    } catch (e) {}
};

/* ── 4. VERIFY OTP & CREATE ACCOUNT WITH MOBILE ───────── */
window.modalSubmitRegisterWithMobile = async function() {
    const nameInput = document.getElementById('modal-reg-phone-name');
    const phoneInput = document.getElementById('modal-reg-phone-input');
    const emailInput = document.getElementById('modal-reg-phone-email');
    const pwdInput = document.getElementById('modal-reg-phone-password');
    const confirmInput = document.getElementById('modal-reg-phone-confirm');
    const submitBtn = document.getElementById('modal-reg-phone-submit');
    const digits = document.querySelectorAll('#modal-reg-otp-digits .modal-otp-digit-reg');

    const name = nameInput ? nameInput.value.trim() : '';
    const phone = phoneInput ? phoneInput.value.trim() : '';
    const email = emailInput ? emailInput.value.trim() : '';
    const password = pwdInput ? pwdInput.value : '';
    const password_confirmation = confirmInput ? confirmInput.value : '';

    if (!name) {
        showModalAlert('Please enter your full name.');
        if (nameInput) nameInput.focus();
        return;
    }
    if (!phone || phone.length !== 10) {
        showModalAlert('Please enter a valid 10-digit mobile number.');
        if (phoneInput) phoneInput.focus();
        return;
    }
    if (!email || !email.includes('@')) {
        showModalAlert('Please enter a valid email address.');
        if (emailInput) emailInput.focus();
        return;
    }
    if (!password || password.length < 8) {
        showModalAlert('Password must be at least 8 characters.');
        if (pwdInput) pwdInput.focus();
        return;
    }
    if (password !== password_confirmation) {
        showModalAlert('Password confirmation does not match.');
        if (confirmInput) confirmInput.focus();
        return;
    }

    const otpSection = document.getElementById('modal-reg-otp-section');
    const isOtpActive = otpSection && !otpSection.classList.contains('hidden');

    submitBtn.disabled = true;

    try {
        // If user requested an OTP verification and hasn't been verified yet, verify the code
        if (isOtpActive && window.regOtpVerifiedPhone !== phone) {
            let otp = '';
            digits.forEach(d => otp += d.value.trim());
            if (!otp || otp.length !== 4) {
                showModalAlert('Please enter the 4-digit verification code sent to your mobile.');
                submitBtn.disabled = false;
                return;
            }

            submitBtn.innerHTML = `<i class="ph-bold ph-spinner animate-spin text-sm"></i> Verifying code...`;

            const verifyRes = await modalFetch('{{ route("otp.verify") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ phone: phone, otp: otp, purpose: 'register' })
            });

            const verifyData = await verifyRes.json();
            if (!verifyRes.ok || !verifyData.success) {
                showModalAlert(verifyData.message || 'Invalid OTP code. Please enter the correct code.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = `<span>Create Free Account</span> <i class="ph-bold ph-arrow-right text-xs"></i>`;
                return;
            }

            window.regOtpVerifiedPhone = phone;
            window.markRegisterPhoneVerifiedUI(phone);
        }

        submitBtn.innerHTML = `<i class="ph-bold ph-spinner animate-spin text-sm"></i> Creating account...`;

        // Register account
        const regRes = await modalFetch('{{ route("register") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                name: name,
                phone: phone,
                email: email,
                password: password,
                password_confirmation: password_confirmation,
                role: 'tenant',
                redirect: window.authModalTargetUrl || ''
            })
        });

        const regData = await regRes.json();

        if (regRes.ok && regData.success) {
            showModalAlert('Account created successfully! Welcome to UnlockRentals.', 'success');
            setTimeout(() => {
                window.location.href = regData.redirect || window.authModalTargetUrl || '/';
            }, 600);
        } else {
            let errorMsg = regData.message || 'Registration failed. Please check your details.';
            if (regData.errors) {
                const firstKey = Object.keys(regData.errors)[0];
                errorMsg = regData.errors[firstKey][0];
            }
            showModalAlert(errorMsg);
            submitBtn.disabled = false;
            submitBtn.innerHTML = `<span>Create Free Account</span> <i class="ph-bold ph-arrow-right text-xs"></i>`;
        }
    } catch (e) {
        showModalAlert('Network error during registration. Please try again.');
        submitBtn.disabled = false;
        submitBtn.innerHTML = `<span>Create Free Account</span> <i class="ph-bold ph-arrow-right text-xs"></i>`;
    }
};

/* ── Timer Helper ─────────────────────────────────────── */
function startTimer(timerEl, resendBtn, timerVarName) {
    let timeLeft = 30;
    if (timerEl) {
        timerEl.classList.remove('hidden');
        timerEl.textContent = `Resend in ${timeLeft}s`;
    }
    if (resendBtn) resendBtn.classList.add('hidden');

    if (window[timerVarName]) clearInterval(window[timerVarName]);

    window[timerVarName] = setInterval(() => {
        timeLeft--;
        if (timeLeft <= 0) {
            clearInterval(window[timerVarName]);
            if (timerEl) timerEl.classList.add('hidden');
            if (resendBtn) resendBtn.classList.remove('hidden');
        } else {
            if (timerEl) timerEl.textContent = `Resend in ${timeLeft}s`;
        }
    }, 1000);
}

/* ── Toggle Password Visibility ──────────────────────── */
window.toggleModalPassword = function(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const eyeSvg = `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>`;
    const eyeSlashSvg = `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>`;

    if (input.type === 'password') {
        input.type = 'text';
        btn.innerHTML = eyeSlashSvg;
    } else {
        input.type = 'password';
        btn.innerHTML = eyeSvg;
    }
};

/* ── Setup OTP Digits Auto-Advance ────────────────────── */
function setupOtpDigitInputs(containerSelector) {
    const container = document.querySelector(containerSelector);
    if (!container) return;
    const inputs = container.querySelectorAll('input');

    inputs.forEach((input, index) => {
        input.addEventListener('input', (e) => {
            const val = input.value.replace(/[^0-9]/g, '');
            input.value = val ? val[0] : '';
            if (input.value && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }

            let fullOtp = '';
            inputs.forEach(i => fullOtp += i.value.trim());
            if (fullOtp.length === inputs.length) {
                if (containerSelector.includes('reg') && typeof window.modalVerifyOnlyRegisterOtp === 'function') {
                    window.modalVerifyOnlyRegisterOtp();
                } else if (containerSelector.includes('login') && typeof window.modalVerifyLoginOtp === 'function') {
                    window.modalVerifyLoginOtp();
                }
            }
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !input.value && index > 0) {
                inputs[index - 1].focus();
            }
        });

        input.addEventListener('paste', (e) => {
            const text = (e.clipboardData || window.clipboardData)?.getData('text')?.replace(/[^0-9]/g, '') || '';
            if (!text) return;
            setTimeout(() => {
                for (let i = 0; i < inputs.length; i++) {
                    if (i < text.length) {
                        inputs[i].value = text[i];
                    }
                }
                const targetIdx = Math.min(text.length, inputs.length - 1);
                if (inputs[targetIdx]) inputs[targetIdx].focus();

                let fullOtp = '';
                inputs.forEach(i => fullOtp += i.value.trim());
                if (fullOtp.length === inputs.length) {
                    if (containerSelector.includes('reg') && typeof window.modalVerifyOnlyRegisterOtp === 'function') {
                        window.modalVerifyOnlyRegisterOtp();
                    } else if (containerSelector.includes('login') && typeof window.modalVerifyLoginOtp === 'function') {
                        window.modalVerifyLoginOtp();
                    }
                }
            }, 0);
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('ur-auth-modal');
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) window.closeAuthModal();
        });
    }
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') window.closeAuthModal();
    });

    setupOtpDigitInputs('#modal-login-otp-digits');
    setupOtpDigitInputs('#modal-reg-otp-digits');
});

/* ── Fallback Standard Email Form Handler ─────────────── */
async function handleModalAuthSubmit(event, type) {
    event.preventDefault();
    const form = event.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;

    submitBtn.disabled = true;
    submitBtn.innerHTML = `<i class="ph-bold ph-spinner animate-spin text-sm"></i> Please wait...`;

    try {
        const formData = new FormData(form);
        const response = await modalFetch(form.action, {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (response.ok && data.success) {
            showModalAlert(data.message || 'Success! Redirecting...', 'success');
            setTimeout(() => {
                window.location.href = data.redirect || window.authModalTargetUrl || '/';
            }, 600);
        } else {
            let errorMsg = data.message || 'Authentication failed. Please check your credentials.';
            if (data.errors) {
                const firstKey = Object.keys(data.errors)[0];
                errorMsg = data.errors[firstKey][0];
            }
            showModalAlert(errorMsg);
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    } catch (err) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
        showModalAlert('Network or session error. Please try again.');
    }
}
</script>
<script>
if (typeof window.OtpVerification === 'undefined') {
    const otpScript = document.createElement('script');
    otpScript.src = "{{ asset('js/otp-verification-v2.js') }}?v=20261109v2";
    document.head.appendChild(otpScript);
}
</script>
