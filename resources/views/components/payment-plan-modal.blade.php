{{-- Payment Plan Popup Modal (shown when a logged-in user without an active plan clicks View Contact Details) --}}
@php
    $modalPlans = collect();
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('plans')) {
            $modalPlans = \App\Models\Plan::public()->orderBy('sort_order')->orderBy('price')->get();
        }
    } catch (\Throwable $e) {
        $modalPlans = collect();
    }

    $modalRentPlans = $modalPlans->filter(fn($p) => in_array($p->purpose, ['rent', 'both', null], true))->values();
    $modalBuyPlans = $modalPlans->filter(fn($p) => in_array($p->purpose, ['buy', 'sale', 'both'], true))->values();
    if ($modalBuyPlans->isEmpty()) {
        $modalBuyPlans = $modalRentPlans;
    }
@endphp

<div id="ur-payment-plan-modal"
     class="fixed inset-0 z-[99999] flex items-center justify-center p-3 sm:p-4 bg-slate-950/75 backdrop-blur-sm sm:backdrop-blur-md transition-all duration-300 opacity-0 pointer-events-none"
     style="display: none;"
     role="dialog"
     aria-modal="true"
     aria-labelledby="ur-plan-modal-title">

    <div id="ur-payment-plan-card"
         class="relative w-full max-w-3xl max-h-[92vh] flex flex-col bg-white dark:bg-slate-900 rounded-2xl sm:rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-2xl overflow-hidden transform scale-95 transition-all duration-300">

        {{-- Close Button --}}
        <button type="button"
                onclick="window.closePaymentPlanModal()"
                class="absolute top-3.5 right-3.5 z-20 w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500 hover:text-slate-900 dark:hover:text-white flex items-center justify-center transition-all hover:scale-105 cursor-pointer"
                aria-label="Close payment plan modal">
            <i class="ph-bold ph-x text-sm"></i>
        </button>

        {{-- Header --}}
        <div class="px-5 sm:px-7 pt-5 pb-4 bg-gradient-to-b from-blue-50/80 dark:from-blue-950/30 to-transparent border-b border-slate-100 dark:border-slate-800 flex-shrink-0">
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 text-[10px] font-extrabold uppercase tracking-wider mb-1.5">
                <i class="ph-fill ph-crown text-amber-500"></i> Zero Brokerage Plan Required
            </div>
            <h3 id="ur-plan-modal-title" class="text-lg sm:text-xl font-black text-slate-900 dark:text-white tracking-tight pr-8">
                Choose a Plan to Unlock Direct Owner Contact
            </h3>
            <p class="text-xs sm:text-[13px] text-slate-500 dark:text-slate-400 mt-1">
                Pick a pass below to view verified owner phone numbers, WhatsApp, and schedule direct visits.
            </p>

            {{-- Purpose Switcher --}}
            <div class="inline-grid grid-cols-2 p-1 mt-3 bg-slate-100 dark:bg-slate-800 rounded-xl">
                <button type="button"
                        id="ur-plan-tab-rent"
                        onclick="window.switchPaymentPlanPurpose('rent')"
                        class="px-4 py-1.5 text-xs font-bold rounded-lg transition-all bg-white dark:bg-slate-900 text-blue-600 shadow-xs cursor-pointer">
                    Rental Plans
                </button>
                <button type="button"
                        id="ur-plan-tab-buy"
                        onclick="window.switchPaymentPlanPurpose('buy')"
                        class="px-4 py-1.5 text-xs font-semibold rounded-lg transition-all text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white cursor-pointer">
                    Buyer Pass (Sale)
                </button>
            </div>
        </div>

        {{-- Plans Grid --}}
        <div class="p-4 sm:p-6 overflow-y-auto flex-1 space-y-4">
            {{-- Rental Plans --}}
            <div id="ur-plan-grid-rent" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3.5">
                @forelse($modalRentPlans as $plan)
                    @php
                        $hasDiscount = $plan->original_price && (float)$plan->original_price > (float)$plan->price;
                        $isPopular = str_contains(strtolower($plan->name), 'gold') || str_contains(strtolower($plan->name), 'pro') || str_contains(strtolower($plan->name), 'popular');
                    @endphp
                    <div class="flex flex-col justify-between p-4 rounded-2xl border transition-all {{ $isPopular ? 'border-blue-500 ring-2 ring-blue-500/15 bg-blue-50/30 dark:bg-blue-950/20' : 'border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900' }}">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <span class="text-sm font-extrabold text-slate-900 dark:text-white">{{ $plan->name }}</span>
                                @if($isPopular)
                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase bg-blue-600 text-white">Popular</span>
                                @endif
                            </div>

                            <div class="flex items-baseline gap-2 mb-2">
                                <span class="text-2xl font-black text-slate-900 dark:text-white">{{ $plan->formatted_price }}</span>
                                @if($hasDiscount)
                                    <span class="text-xs text-slate-400 line-through">{{ $plan->formatted_original_price }}</span>
                                @endif
                            </div>

                            <p class="text-[11px] font-bold text-emerald-700 dark:text-emerald-400 mb-2.5 flex items-center gap-1">
                                <i class="ph-bold ph-phone-call"></i>
                                <span>{{ (int)$plan->contact_limit > 0 ? $plan->contact_limit . ' Owner Contacts' : 'Unlimited Contacts' }} • {{ $plan->duration_days }} Days</span>
                            </p>

                            @if(is_array($plan->features) && count($plan->features) > 0)
                                <ul class="space-y-1.5 mb-4">
                                    @foreach(array_slice($plan->features, 0, 3) as $feat)
                                        <li class="flex items-start gap-1.5 text-[11px] text-slate-600 dark:text-slate-300">
                                            <i class="ph-bold ph-check text-emerald-600 mt-0.5 shrink-0"></i>
                                            <span>{{ $feat }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <a href="{{ route('plans.checkout', ['plan' => $plan, 'billing' => 'monthly', 'direct' => 1]) }}"
                           class="w-full py-2.5 px-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold text-center shadow-xs transition-all flex items-center justify-center gap-1.5"
                           style="color: #ffffff !important;">
                            <span style="color: #ffffff !important;">Get Plan &amp; Unlock</span>
                            <i class="ph-bold ph-arrow-right text-xs" style="color: #ffffff !important;"></i>
                        </a>
                    </div>
                @empty
                    <div class="col-span-full text-center py-8 text-xs text-slate-500">
                        Explore membership plans on our plans page to unlock verified owner contacts.
                    </div>
                @endforelse
            </div>

            {{-- Buyer Plans --}}
            <div id="ur-plan-grid-buy" class="hidden grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3.5">
                @forelse($modalBuyPlans as $plan)
                    @php
                        $hasDiscount = $plan->original_price && (float)$plan->original_price > (float)$plan->price;
                        $isPopular = str_contains(strtolower($plan->name), 'gold') || str_contains(strtolower($plan->name), 'pro') || str_contains(strtolower($plan->name), 'popular');
                    @endphp
                    <div class="flex flex-col justify-between p-4 rounded-2xl border transition-all {{ $isPopular ? 'border-blue-500 ring-2 ring-blue-500/15 bg-blue-50/30 dark:bg-blue-950/20' : 'border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900' }}">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <span class="text-sm font-extrabold text-slate-900 dark:text-white">{{ $plan->name }}</span>
                                @if($isPopular)
                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase bg-blue-600 text-white">Popular</span>
                                @endif
                            </div>

                            <div class="flex items-baseline gap-2 mb-2">
                                <span class="text-2xl font-black text-slate-900 dark:text-white">{{ $plan->formatted_price }}</span>
                                @if($hasDiscount)
                                    <span class="text-xs text-slate-400 line-through">{{ $plan->formatted_original_price }}</span>
                                @endif
                            </div>

                            <p class="text-[11px] font-bold text-emerald-700 dark:text-emerald-400 mb-2.5 flex items-center gap-1">
                                <i class="ph-bold ph-phone-call"></i>
                                <span>{{ (int)$plan->contact_limit > 0 ? $plan->contact_limit . ' Seller Contacts' : 'Unlimited Contacts' }} • {{ $plan->duration_days }} Days</span>
                            </p>

                            @if(is_array($plan->features) && count($plan->features) > 0)
                                <ul class="space-y-1.5 mb-4">
                                    @foreach(array_slice($plan->features, 0, 3) as $feat)
                                        <li class="flex items-start gap-1.5 text-[11px] text-slate-600 dark:text-slate-300">
                                            <i class="ph-bold ph-check text-emerald-600 mt-0.5 shrink-0"></i>
                                            <span>{{ $feat }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <a href="{{ route('plans.checkout', ['plan' => $plan, 'billing' => 'yearly', 'direct' => 1]) }}"
                           class="w-full py-2.5 px-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold text-center shadow-xs transition-all flex items-center justify-center gap-1.5"
                           style="color: #ffffff !important;">
                            <span style="color: #ffffff !important;">Get Buyer Pass</span>
                            <i class="ph-bold ph-arrow-right text-xs" style="color: #ffffff !important;"></i>
                        </a>
                    </div>
                @empty
                    <div class="col-span-full text-center py-8 text-xs text-slate-500">
                        Explore buyer plans on our plans page to unlock seller contacts.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Footer --}}
        <div class="px-5 sm:px-7 py-3.5 bg-slate-50 dark:bg-slate-800/60 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between flex-wrap gap-2">
            <span class="text-[11px] text-slate-500 dark:text-slate-400">100% Verified Owner Contacts • 0% Brokerage</span>
            <a id="ur-plan-view-all-link"
               href="{{ route('plans.index') }}"
               class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                <span>Compare All Plans</span>
                <i class="ph-bold ph-arrow-right text-xs"></i>
            </a>
        </div>
    </div>
</div>

<script>
window.switchPaymentPlanPurpose = function(purpose) {
    const isBuy = (purpose === 'buy' || purpose === 'sale');
    const rentGrid = document.getElementById('ur-plan-grid-rent');
    const buyGrid = document.getElementById('ur-plan-grid-buy');
    const rentTab = document.getElementById('ur-plan-tab-rent');
    const buyTab = document.getElementById('ur-plan-tab-buy');
    const viewAll = document.getElementById('ur-plan-view-all-link');

    if (rentGrid && buyGrid) {
        rentGrid.classList.toggle('hidden', isBuy);
        buyGrid.classList.toggle('hidden', !isBuy);
    }
    if (rentTab && buyTab) {
        rentTab.className = !isBuy
            ? 'px-4 py-1.5 text-xs font-bold rounded-lg transition-all bg-white dark:bg-slate-900 text-blue-600 shadow-xs cursor-pointer'
            : 'px-4 py-1.5 text-xs font-semibold rounded-lg transition-all text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white cursor-pointer';
        buyTab.className = isBuy
            ? 'px-4 py-1.5 text-xs font-bold rounded-lg transition-all bg-white dark:bg-slate-900 text-blue-600 shadow-xs cursor-pointer'
            : 'px-4 py-1.5 text-xs font-semibold rounded-lg transition-all text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white cursor-pointer';
    }
    if (viewAll) {
        viewAll.href = isBuy
            ? '{{ route('plans.index', ['billing' => 'yearly', 'purpose' => 'buy']) }}'
            : '{{ route('plans.index', ['billing' => 'monthly', 'purpose' => 'rent']) }}';
    }
};

window.openPaymentPlanModal = function(purpose = 'rent') {
    if (window.URLoader && typeof window.URLoader.hide === 'function') {
        window.URLoader.hide();
    }
    const modal = document.getElementById('ur-payment-plan-modal');
    const card = document.getElementById('ur-payment-plan-card');
    if (!modal || !card) {
        window.location.href = (purpose === 'buy' || purpose === 'sale')
            ? '{{ route('plans.index', ['billing' => 'yearly', 'purpose' => 'buy']) }}'
            : '{{ route('plans.index', ['billing' => 'monthly', 'purpose' => 'rent']) }}';
        return;
    }

    window.switchPaymentPlanPurpose(purpose);
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';

    requestAnimationFrame(() => {
        modal.classList.remove('opacity-0', 'pointer-events-none');
        modal.classList.add('opacity-100');
        card.classList.remove('scale-95');
        card.classList.add('scale-100');
    });
};

window.closePaymentPlanModal = function() {
    const modal = document.getElementById('ur-payment-plan-modal');
    const card = document.getElementById('ur-payment-plan-card');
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

document.addEventListener('DOMContentLoaded', () => {
    const planModal = document.getElementById('ur-payment-plan-modal');
    if (planModal) {
        planModal.addEventListener('click', (e) => {
            if (e.target === planModal) window.closePaymentPlanModal();
        });
    }
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && planModal && planModal.style.display === 'flex') {
            window.closePaymentPlanModal();
        }
    });
});
</script>
