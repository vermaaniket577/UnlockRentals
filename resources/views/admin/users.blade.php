@extends('layouts.admin')

@section('title', 'User Directory & Management - Admin CRM')

@section('content')
<div class="space-y-6 pb-12">

    {{-- Breadcrumbs & Top Action Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-600 transition-colors">Admin CRM</a>
                <i class="ph-bold ph-caret-right text-[10px] text-slate-400"></i>
                <span class="font-semibold text-slate-800">User Directory</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                <span>User Directory</span>
                <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-600 border border-blue-200 text-xs font-bold">
                    {{ number_format($stats['total'] ?? $users->total()) }} Accounts
                </span>
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">Manage tenants, property owners, phone verifications, and subscription memberships.</p>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap">
            {{-- Post Property / Advertise on Behalf of User Modal Trigger --}}
            <button type="button" 
                    onclick="openPostAdvertiseModal()"
                    class="ur-admin-btn" 
                    style="background: linear-gradient(180deg, #ea580c 0%, #c2410c 100%) !important; color: #ffffff !important; border: 1px solid #9a3412 !important; cursor: pointer; padding: 0.5rem 0.95rem; border-radius: 0.75rem; box-shadow: 0 4px 12px rgba(234, 88, 12, 0.25);"
                    title="List a property advertisement on behalf of a user or client">
                <i class="ph-bold ph-megaphone text-base" style="color: #ffffff !important;"></i>
                <span style="color: #ffffff !important; font-weight: 700;">+ Post Advertise</span>
            </button>

            {{-- Add New User Modal Trigger --}}
            <button type="button" 
                    onclick="openAddUserModal()"
                    class="ur-admin-btn" 
                    style="background: linear-gradient(180deg, #4f46e5 0%, #4338ca 100%) !important; color: #ffffff !important; border: 1px solid #3730a3 !important; cursor: pointer; padding: 0.5rem 0.85rem; border-radius: 0.75rem;"
                    title="Add New User Directly">
                <i class="ph-bold ph-user-plus text-base" style="color: #ffffff !important;"></i>
                <span style="color: #ffffff !important; font-weight: 700;">+ Add New User</span>
            </button>

            {{-- Download Excel Sheet (Standard Executive Look) --}}
            <a href="{{ route('admin.users.export.excel', request()->all()) }}" 
               class="ur-admin-btn ur-admin-btn-excel" 
               style="background: linear-gradient(180deg, #059669 0%, #047857 100%) !important; color: #ffffff !important; border: 1px solid #047857 !important;"
               title="Download users in Excel sheet format (.csv)">
                <i class="ph-bold ph-file-xls text-base" style="color: #ffffff !important;"></i>
                <span style="color: #ffffff !important; font-weight: 600;">Download Excel Sheet</span>
            </a>

            {{-- Assign Plan Manually (Standard Primary Action) --}}
            <a href="{{ route('admin.subscriptions.assign') }}" 
               class="ur-admin-btn ur-admin-btn-primary" 
               style="background: linear-gradient(180deg, #2563eb 0%, #1d4ed8 100%) !important; color: #ffffff !important; border: 1px solid #1e40af !important;"
               title="Assign Plan Manually to a User">
                <i class="ph-bold ph-plus-circle text-base" style="color: #ffffff !important;"></i>
                <span style="color: #ffffff !important; font-weight: 600;">Assign Plan Manually</span>
            </a>

            {{-- Refresh Toolbar --}}
            <a href="{{ route('admin.users') }}" 
               class="ur-admin-btn ur-admin-btn-secondary" 
               style="background: #ffffff !important; color: #334155 !important; border: 1px solid #cbd5e1 !important;"
               title="Reset Filters">
                <i class="ph-bold ph-arrow-clockwise text-sm" style="color: #64748b !important;"></i>
                <span style="color: #334155 !important; font-weight: 600;">Refresh</span>
            </a>
        </div>
    </div>

    <style>
    /* ── Standard Enterprise Admin Button System ──────────────────────── */
    .ur-admin-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        height: 38px;
        padding: 0 0.95rem;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1;
        letter-spacing: -0.01em;
        text-decoration: none !important;
        white-space: nowrap;
        cursor: pointer;
        transition: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
        user-select: none;
        -webkit-user-select: none;
        box-sizing: border-box;
    }
    .ur-admin-btn:active {
        transform: scale(0.98);
    }

    /* Excel Export: Standard Executive Action */
    .ur-admin-btn-excel {
        background: linear-gradient(180deg, #059669 0%, #047857 100%) !important;
        color: #ffffff !important;
        border: 1px solid #047857 !important;
        box-shadow: 0 1px 2px 0 rgba(4, 120, 87, 0.25), inset 0 1px 0 0 rgba(255, 255, 255, 0.18) !important;
    }
    .ur-admin-btn-excel:hover {
        background: linear-gradient(180deg, #10b981 0%, #059669 100%) !important;
        border-color: #059669 !important;
        color: #ffffff !important;
        box-shadow: 0 2px 5px 0 rgba(4, 120, 87, 0.35), inset 0 1px 0 0 rgba(255, 255, 255, 0.22) !important;
    }
    .ur-admin-btn-excel * {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
    }

    /* Primary Action: Standard Enterprise Royal Blue */
    .ur-admin-btn-primary {
        background: linear-gradient(180deg, #2563eb 0%, #1d4ed8 100%) !important;
        color: #ffffff !important;
        border: 1px solid #1e40af !important;
        box-shadow: 0 1px 2px 0 rgba(37, 99, 235, 0.25), inset 0 1px 0 0 rgba(255, 255, 255, 0.18) !important;
    }
    .ur-admin-btn-primary:hover {
        background: linear-gradient(180deg, #3b82f6 0%, #2563eb 100%) !important;
        border-color: #2563eb !important;
        color: #ffffff !important;
        box-shadow: 0 2px 5px 0 rgba(37, 99, 235, 0.35), inset 0 1px 0 0 rgba(255, 255, 255, 0.22) !important;
    }
    .ur-admin-btn-primary * {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
    }

    /* Orange Action: Standard Enterprise Orange */
    .ur-admin-btn-orange {
        background: linear-gradient(180deg, #ea580c 0%, #c2410c 100%) !important;
        color: #ffffff !important;
        border: 1px solid #9a3412 !important;
        box-shadow: 0 1px 2px 0 rgba(194, 65, 12, 0.35), inset 0 1px 0 0 rgba(255, 255, 255, 0.2) !important;
    }
    .ur-admin-btn-orange:hover {
        background: linear-gradient(180deg, #f97316 0%, #ea580c 100%) !important;
        border-color: #c2410c !important;
        color: #ffffff !important;
        box-shadow: 0 2px 6px 0 rgba(194, 65, 12, 0.45), inset 0 1px 0 0 rgba(255, 255, 255, 0.25) !important;
    }
    .ur-admin-btn-orange * {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
    }

    /* Secondary / Refresh Action: Clean Neutral Slate */
    .ur-admin-btn-secondary {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%) !important;
        color: #334155 !important;
        border: 1px solid #cbd5e1 !important;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.04) !important;
    }
    .ur-admin-btn-secondary:hover {
        background: #f1f5f9 !important;
        color: #0f172a !important;
        border-color: #94a3b8 !important;
    }
    .ur-admin-btn-secondary * {
        color: #475569 !important;
    }
    .ur-admin-btn-secondary:hover * {
        color: #0f172a !important;
    }
    </style>

    {{-- KPI Summary Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        {{-- Total Users --}}
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-soft flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Users</p>
                <h3 class="text-2xl font-black text-slate-900 mt-1">{{ number_format($stats['total'] ?? 0) }}</h3>
                <span class="text-[11px] font-semibold text-slate-500 mt-0.5 block">All registered accounts</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shadow-xs">
                <i class="ph-bold ph-users"></i>
            </div>
        </div>

        {{-- Paid Members (LinkedIn Gold Style) --}}
        <a href="{{ route('admin.users', array_merge(request()->except(['page']), ['membership' => request('membership') === 'paid' ? null : 'paid'])) }}"
           class="p-4 rounded-2xl border transition-all flex items-center justify-between group cursor-pointer {{ request('membership') === 'paid' ? 'bg-gradient-to-br from-amber-500 to-yellow-500 text-white border-amber-400 shadow-md ring-2 ring-amber-300' : 'bg-gradient-to-br from-amber-50 to-yellow-50/70 border-amber-300/90 hover:border-amber-400 shadow-soft' }}"
           title="Click to filter Paid Members">
            <div>
                <div class="flex items-center gap-1.5">
                    <p class="text-[11px] font-bold uppercase tracking-wider {{ request('membership') === 'paid' ? 'text-amber-100' : 'text-amber-800' }}">Paid Members</p>
                    <span class="inline-flex items-center px-1.5 py-0.2 rounded-full {{ request('membership') === 'paid' ? 'bg-white text-amber-900' : 'bg-amber-200 text-amber-900' }} text-[9px] font-black">PRO</span>
                </div>
                <h3 class="text-2xl font-black mt-1 {{ request('membership') === 'paid' ? 'text-white' : 'text-amber-900' }}">{{ number_format($stats['paid'] ?? 0) }}</h3>
                <span class="text-[11px] font-semibold mt-0.5 block {{ request('membership') === 'paid' ? 'text-amber-100' : 'text-amber-700' }}">Active subscriptions</span>
            </div>
            <div class="w-11 h-11 rounded-2xl flex items-center justify-center text-xl shadow-xs group-hover:scale-105 transition-transform {{ request('membership') === 'paid' ? 'bg-white/20 text-white' : 'bg-gradient-to-tr from-amber-500 to-yellow-400 text-white ring-1 ring-amber-300' }}">
                <i class="ph-fill ph-crown"></i>
            </div>
        </a>

        {{-- Tenants / Property Searchers --}}
        <a href="{{ route('admin.users', ['filter' => request('filter') === 'searchers' ? null : 'searchers']) }}"
           class="p-4 rounded-2xl border transition-all flex items-center justify-between group {{ request('filter') === 'searchers' ? 'bg-indigo-600 text-white border-indigo-600 shadow-md ring-2 ring-indigo-300' : 'bg-white border-slate-200/80 shadow-soft hover:border-indigo-300 hover:bg-indigo-50/20' }}"
           title="Filter members searching for property">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider {{ request('filter') === 'searchers' ? 'text-indigo-100' : 'text-slate-400' }}">Property Seekers</p>
                <h3 class="text-2xl font-black mt-1 {{ request('filter') === 'searchers' ? 'text-white' : 'text-indigo-600' }}">{{ number_format($stats['searchers'] ?? $stats['tenants'] ?? 0) }}</h3>
                <span class="text-[11px] font-semibold mt-0.5 block {{ request('filter') === 'searchers' ? 'text-indigo-100' : 'text-slate-500' }}">Rent & Buy Searchers</span>
            </div>
            <div class="w-11 h-11 rounded-2xl flex items-center justify-center text-xl shadow-xs {{ request('filter') === 'searchers' ? 'bg-white/20 text-white' : 'bg-indigo-50 text-indigo-600' }}">
                <i class="ph-bold ph-magnifying-glass"></i>
            </div>
        </a>

        {{-- Owners / Landlords --}}
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-soft flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Owners / Hosts</p>
                <h3 class="text-2xl font-black text-indigo-600 mt-1">{{ number_format($stats['owners'] ?? 0) }}</h3>
                <span class="text-[11px] font-semibold text-slate-500 mt-0.5 block">Property posters</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shadow-xs">
                <i class="ph-bold ph-buildings"></i>
            </div>
        </div>

        {{-- Phone Verified --}}
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-soft flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Phone Verified</p>
                <h3 class="text-2xl font-black text-teal-600 mt-1">{{ number_format($stats['verified'] ?? 0) }}</h3>
                <span class="text-[11px] font-semibold text-slate-500 mt-0.5 block">Security verified</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-xl shadow-xs">
                <i class="ph-bold ph-shield-check"></i>
            </div>
        </div>
    </div>

    {{-- Filter & Search Toolbar --}}
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-soft space-y-3">
        <form method="GET" action="{{ route('admin.users') }}" class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            
            {{-- Search Bar --}}
            <div class="relative flex-1 max-w-md">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="ph-bold ph-magnifying-glass text-base"></i>
                </div>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search by name, email, or phone number..."
                       class="w-full pl-10 pr-10 py-2.5 bg-slate-50 hover:bg-slate-100/70 focus:bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all">
                @if(request('search'))
                    <a href="{{ route('admin.users', array_merge(request()->except('search'), ['search' => ''])) }}" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                        <i class="ph-bold ph-x-circle text-base"></i>
                    </a>
                @endif
            </div>

            {{-- Hidden preserve other query params --}}
            @if(request('role'))
                <input type="hidden" name="role" value="{{ request('role') }}">
            @endif
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            @if(request('membership'))
                <input type="hidden" name="membership" value="{{ request('membership') }}">
            @endif

            {{-- Filter Pills & Verification Selector --}}
            <div class="flex items-center gap-2 flex-wrap">
                {{-- Membership Filter Dropdown --}}
                <select name="membership" onchange="this.form.submit()" class="px-3 py-2 bg-amber-50/70 border border-amber-300 rounded-xl text-xs font-bold text-amber-900 focus:outline-none focus:border-amber-500 transition-all cursor-pointer">
                    <option value="">All Memberships</option>
                    <option value="paid" {{ request('membership') === 'paid' ? 'selected' : '' }}>👑 Paid Members Only ({{ $stats['paid'] ?? 0 }})</option>
                    <option value="free" {{ request('membership') === 'free' ? 'selected' : '' }}>Free Members Only ({{ $stats['free'] ?? 0 }})</option>
                    @if(isset($plans) && $plans->isNotEmpty())
                        <optgroup label="Filter by Plan">
                            @foreach($plans as $p)
                                <option value="{{ $p->id }}" {{ request('membership') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                            @endforeach
                        </optgroup>
                    @endif
                </select>

                {{-- Verification Status Dropdown --}}
                <select name="status" onchange="this.form.submit()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:border-blue-600 transition-all cursor-pointer">
                    <option value="">All Verifications</option>
                    <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>✓ Phone Verified Only</option>
                    <option value="unverified" {{ request('status') === 'unverified' ? 'selected' : '' }}>⚠ Unverified Only</option>
                </select>

                <button type="submit" class="px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition-all shadow-xs flex items-center gap-1.5 cursor-pointer">
                    <i class="ph-bold ph-funnel text-sm"></i>
                    <span>Filter</span>
                </button>

                @if(request()->hasAny(['search', 'role', 'status', 'membership']))
                    <a href="{{ route('admin.users') }}" class="px-3 py-2 bg-rose-50 text-rose-600 border border-rose-200 rounded-xl text-xs font-bold hover:bg-rose-100 transition-all flex items-center gap-1">
                        <i class="ph-bold ph-x text-xs"></i>
                        <span>Clear</span>
                    </a>
                @endif
            </div>
        </form>

        {{-- Role & Membership Tabs --}}
        <div class="pt-2 border-t border-slate-100 flex items-center gap-2 overflow-x-auto custom-scrollbar pb-1">
            <a href="{{ route('admin.users', request()->except(['role', 'membership', 'page'])) }}"
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 whitespace-nowrap {{ !request('role') && !request('membership') ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/25' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/80' }}">
                <span>All Users</span>
                <span class="px-1.5 py-0.2 rounded-md {{ !request('role') && !request('membership') ? 'bg-white/20 text-white' : 'bg-white text-slate-600' }} text-[10px]">{{ $stats['total'] ?? 0 }}</span>
            </a>

            {{-- Dedicated Paid Members Tab (LinkedIn Style) --}}
            <a href="{{ route('admin.users', array_merge(request()->except(['page']), ['membership' => request('membership') === 'paid' ? null : 'paid'])) }}"
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 whitespace-nowrap {{ request('membership') === 'paid' ? 'bg-gradient-to-r from-amber-600 via-amber-500 to-yellow-500 text-white shadow-sm shadow-amber-500/25 ring-2 ring-amber-300' : 'bg-amber-50 border border-amber-300/80 text-amber-900 hover:bg-amber-100/80' }}"
               title="Filter by Paid Members">
                <i class="ph-fill ph-crown text-xs {{ request('membership') === 'paid' ? 'text-white' : 'text-amber-600' }}"></i>
                <span>Paid Members</span>
                <span class="px-1.5 py-0.2 rounded-md {{ request('membership') === 'paid' ? 'bg-white/20 text-white' : 'bg-amber-200/90 text-amber-950 font-black' }} text-[10px]">{{ $stats['paid'] ?? 0 }}</span>
            </a>

            <a href="{{ route('admin.users', array_merge(request()->except(['page']), ['membership' => request('membership') === 'free' ? null : 'free'])) }}"
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 whitespace-nowrap {{ request('membership') === 'free' ? 'bg-slate-800 text-white shadow-sm shadow-slate-800/25' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/80' }}"
               title="Filter by Free Members">
                <span>Free Members</span>
                <span class="px-1.5 py-0.2 rounded-md {{ request('membership') === 'free' ? 'bg-white/20 text-white' : 'bg-white text-slate-600' }} text-[10px]">{{ $stats['free'] ?? 0 }}</span>
            </a>

            <div class="h-4 w-px bg-slate-200 mx-1"></div>

            {{-- Dedicated Property Searchers / Seekers Tab --}}
            <a href="{{ route('admin.users', array_merge(request()->except(['page']), ['filter' => request('filter') === 'searchers' ? null : 'searchers'])) }}"
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 whitespace-nowrap {{ request('filter') === 'searchers' ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/25 ring-2 ring-indigo-300' : 'bg-indigo-50 border border-indigo-200 text-indigo-800 hover:bg-indigo-100/80' }}"
               title="Filter members actively searching for properties">
                <i class="ph-bold ph-magnifying-glass text-xs"></i>
                <span>Property Searchers</span>
                <span class="px-1.5 py-0.2 rounded-md {{ request('filter') === 'searchers' ? 'bg-white/20 text-white' : 'bg-indigo-200 text-indigo-900 font-black' }} text-[10px]">{{ $stats['searchers'] ?? 0 }}</span>
            </a>

            <a href="{{ route('admin.users', array_merge(request()->except('page'), ['role' => 'tenant'])) }}"
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 whitespace-nowrap {{ request('role') === 'tenant' ? 'bg-emerald-600 text-white shadow-sm shadow-emerald-600/25' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/80' }}">
                <i class="ph-bold ph-user-circle text-xs"></i>
                <span>Tenants</span>
                <span class="px-1.5 py-0.2 rounded-md {{ request('role') === 'tenant' ? 'bg-white/20 text-white' : 'bg-white text-slate-600' }} text-[10px]">{{ $stats['tenants'] ?? 0 }}</span>
            </a>

            <a href="{{ route('admin.users', array_merge(request()->except('page'), ['role' => 'owner'])) }}"
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 whitespace-nowrap {{ request('role') === 'owner' ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/25' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/80' }}">
                <i class="ph-bold ph-buildings text-xs"></i>
                <span>Owners</span>
                <span class="px-1.5 py-0.2 rounded-md {{ request('role') === 'owner' ? 'bg-white/20 text-white' : 'bg-white text-slate-600' }} text-[10px]">{{ $stats['owners'] ?? 0 }}</span>
            </a>

            <a href="{{ route('admin.users', array_merge(request()->except('page'), ['role' => 'admin'])) }}"
               class="px-3 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 whitespace-nowrap {{ request('role') === 'admin' ? 'bg-amber-600 text-white shadow-sm shadow-amber-600/25' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/80' }}">
                <i class="ph-bold ph-shield-check text-xs"></i>
                <span>Admins</span>
                <span class="px-1.5 py-0.2 rounded-md {{ request('role') === 'admin' ? 'bg-white/20 text-white' : 'bg-white text-slate-600' }} text-[10px]">{{ $stats['admins'] ?? 0 }}</span>
            </a>
        </div>
    </div>

    {{-- Main Users Data Table Card --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-soft overflow-hidden">
        @if($users->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-5">User Profile</th>
                            <th class="py-3.5 px-4">Contact & Phone</th>
                            <th class="py-3.5 px-4">Role</th>
                            <th class="py-3.5 px-4">Membership Plan</th>
                            <th class="py-3.5 px-4">Property Search & Activity</th>
                            <th class="py-3.5 px-4">Joined On</th>
                            <th class="py-3.5 px-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($users as $user)
                            @php
                                $userActivePlan = $user->activePlan();
                                $planName = $userActivePlan?->plan?->name;
                                $isVerified = !empty($user->phone_verified_at);
                                
                                $latestSearch = $user->relationLoaded('visitorEvents') ? $user->visitorEvents->first() : $user->latestSearchEvent;
                                $searchesCount = $user->searches_count ?? ($user->relationLoaded('visitorEvents') ? $user->visitorEvents->count() : 0);
                                $unlocksCount = $user->contact_views_count ?? ($user->relationLoaded('contactViews') ? $user->contactViews->count() : 0);
                                $inquiriesCount = $user->inquiries_count ?? ($user->relationLoaded('inquiries') ? $user->inquiries->count() : 0);
                                $isSearcher = ($user->role === 'tenant') || ($searchesCount > 0) || ($unlocksCount > 0) || ($inquiriesCount > 0);

                                $memberSearches = ($user->visitorEvents ?? collect())->map(function($ev) {
                                    return [
                                        'target' => $ev->getTargetLocationDisplay(),
                                        'criteria' => $ev->getSearchCriteriaList(),
                                        'url' => $ev->page_url ?: $ev->url,
                                        'results_count' => $ev->getResultsCount(),
                                        'time_ago' => $ev->created_at ? $ev->created_at->diffForHumans() : '',
                                        'date' => $ev->created_at ? $ev->created_at->format('M d, H:i') : '',
                                    ];
                                })->values();

                                $memberUnlocks = ($user->contactViews ?? collect())->map(function($cv) {
                                    return [
                                        'title' => $cv->property?->title ?? 'Property #' . $cv->property_id,
                                        'location' => trim(($cv->property?->locality ? $cv->property->locality . ', ' : '') . ($cv->property?->city ?? 'Unknown location')),
                                        'price' => $cv->property ? '₹' . number_format($cv->property->price) . '/mo' : '',
                                        'phone' => $cv->property?->contact_phone ?: 'Unlocked',
                                        'date' => $cv->created_at ? $cv->created_at->format('M d, Y') : '',
                                    ];
                                })->values();

                                $memberInquiries = ($user->inquiries ?? collect())->map(function($inq) {
                                    return [
                                        'title' => $inq->property?->title ?? 'General Inquiry',
                                        'message' => $inq->message,
                                        'date' => $inq->created_at ? $inq->created_at->format('M d, Y') : '',
                                    ];
                                })->values();

                                $seekerData = [
                                    'id' => $user->id,
                                    'name' => $user->name,
                                    'email' => $user->email,
                                    'phone' => $user->formatted_phone ?: ($user->phone ?: 'No phone provided'),
                                    'raw_phone' => preg_replace('/[^0-9]/', '', $user->phone ?? ''),
                                    'is_verified' => $isVerified,
                                    'role' => $user->role,
                                    'joined_on' => $user->created_at->format('M d, Y'),
                                    'plan_name' => $planName ?: 'Free Member',
                                    'contacts_left' => $userActivePlan ? $userActivePlan->remaining_contacts : 0,
                                    'searches_count' => $searchesCount,
                                    'unlocks_count' => $unlocksCount,
                                    'inquiries_count' => $inquiriesCount,
                                    'searches' => $memberSearches,
                                    'unlocks' => $memberUnlocks,
                                    'inquiries' => $memberInquiries,
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors group">
                                
                                {{-- User Name & Email --}}
                                <td class="py-4 px-5">
                                    <div class="flex items-center gap-3">
                                        <div class="relative flex-shrink-0">
                                            <div class="w-10 h-10 rounded-2xl {{ $userActivePlan ? 'bg-gradient-to-br from-blue-600 via-indigo-600 to-amber-500 ring-2 ring-amber-400 ring-offset-2 ring-offset-white shadow-md shadow-amber-500/25' : 'bg-gradient-to-br from-blue-600 to-indigo-600 shadow-md shadow-blue-500/20' }} text-white font-black text-sm flex items-center justify-center">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            @if($userActivePlan)
                                                <span class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full bg-gradient-to-tr from-amber-600 via-yellow-400 to-amber-500 flex items-center justify-center text-white text-[8px] ring-1.5 ring-white shadow-xs" title="Paid Member">
                                                    <i class="ph-fill ph-crown"></i>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <a href="{{ route('admin.users.activity', $user) }}" class="font-bold text-slate-900 group-hover:text-blue-600 transition-colors block truncate hover:underline" title="{{ $user->name }}">
                                                    {{ $user->name }}
                                                </a>
                                                @if($userActivePlan)
                                                    <x-premium-badge size="xs" :plan="$userActivePlan" :showPlan="false" />
                                                @endif
                                            </div>
                                            <p class="text-[11px] text-slate-500 truncate flex items-center gap-1.5 mt-0.5">
                                                <span>{{ $user->email }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Contact & Verification --}}
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <div class="space-y-1">
                                        <p class="font-bold text-slate-900 flex items-center gap-1.5">
                                            <i class="ph-bold ph-phone text-slate-400 text-xs"></i>
                                            <span>{{ $user->formatted_phone ?: ($user->phone ?: 'No phone provided') }}</span>
                                        </p>
                                        @if($isVerified)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">
                                                <i class="ph-bold ph-check-circle text-xs"></i>
                                                <span>Phone Verified</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-semibold">
                                                <i class="ph-bold ph-warning-circle text-xs"></i>
                                                <span>Unverified</span>
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Role Badge --}}
                                <td class="py-4 px-4 whitespace-nowrap">
                                    @if($user->role === 'admin')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-gradient-to-r from-amber-500/15 to-orange-500/15 text-amber-800 border border-amber-300/60 font-bold text-xs">
                                            <i class="ph-bold ph-shield-check text-amber-600"></i>
                                            <span>Admin</span>
                                        </span>
                                    @elseif($user->role === 'owner')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-gradient-to-r from-indigo-500/15 to-blue-500/15 text-indigo-800 border border-indigo-300/60 font-bold text-xs">
                                            <i class="ph-bold ph-buildings text-indigo-600"></i>
                                            <span>Owner</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-slate-100 text-slate-700 border border-slate-200/80 font-bold text-xs">
                                            <i class="ph-bold ph-user-circle text-slate-500"></i>
                                            <span>Tenant</span>
                                        </span>
                                    @endif
                                </td>

                                {{-- Membership Plan --}}
                                <td class="py-4 px-4 whitespace-nowrap">
                                    @if($userActivePlan)
                                        <div class="space-y-1">
                                            <x-premium-badge size="xs" :plan="$userActivePlan" :showPlan="true" />
                                            <p class="text-[10px] text-slate-500 font-semibold flex items-center gap-1">
                                                <strong class="text-amber-800 font-bold">{{ $userActivePlan->remaining_contacts }}</strong> contacts left
                                            </p>
                                        </div>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg bg-slate-100 text-slate-500 text-[11px] font-semibold">
                                            <span>Free Member</span>
                                        </span>
                                    @endif
                                </td>

                                {{-- Property Search & Activity --}}
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <div class="space-y-1.5">
                                        @if($latestSearch)
                                            <div class="flex items-center gap-1.5 max-w-[240px]">
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-blue-50 text-blue-800 border border-blue-200 text-[11px] font-bold truncate">
                                                    <i class="ph-bold ph-map-pin text-rose-500 text-xs shrink-0"></i>
                                                    <span class="truncate">{{ $latestSearch->getTargetLocationDisplay() }}</span>
                                                </span>
                                            </div>
                                            @php
                                                $criteriaList = $latestSearch->getSearchCriteriaList();
                                            @endphp
                                            @if(!empty($criteriaList))
                                                <div class="flex items-center gap-1 flex-wrap">
                                                    @foreach(array_slice($criteriaList, 0, 2) as $c)
                                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200/80">
                                                            {{ $c['label'] }}: <strong>{{ $c['value'] }}</strong>
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @endif
                                            <div class="flex items-center gap-2 text-[10px] text-slate-500">
                                                <span class="font-bold text-blue-600 flex items-center gap-0.5"><i class="ph-bold ph-magnifying-glass"></i> {{ $searchesCount }} searches</span>
                                                <span>•</span>
                                                <span class="font-bold text-emerald-600 flex items-center gap-0.5"><i class="ph-bold ph-lock-key-open"></i> {{ $unlocksCount }} unlocks</span>
                                            </div>
                                        @elseif($isSearcher)
                                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800">
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 border border-indigo-200 text-[10px] font-bold">
                                                    <i class="ph-bold ph-user-focus"></i> Property Seeker
                                                </span>
                                            </div>
                                            <div class="flex items-center gap-2 text-[10px] text-slate-500">
                                                <span class="font-bold text-emerald-600 flex items-center gap-0.5"><i class="ph-bold ph-lock-key-open"></i> {{ $unlocksCount }} unlocks</span>
                                                <span>•</span>
                                                <span class="font-bold text-slate-600 flex items-center gap-0.5"><i class="ph-bold ph-chat-circle-dots"></i> {{ $inquiriesCount }} inquiries</span>
                                            </div>
                                        @elseif($user->role === 'owner')
                                            <div class="flex items-center gap-1.5 text-slate-700 font-semibold text-xs">
                                                <i class="ph-bold ph-house text-blue-600"></i>
                                                <span>{{ $user->properties_count }} Properties Listed</span>
                                            </div>
                                            <div class="flex items-center gap-1.5 text-slate-500 text-[11px]">
                                                <i class="ph-bold ph-chat-circle-dots text-slate-400"></i>
                                                <span>{{ $user->inquiries_count ?? 0 }} Inquiries Received</span>
                                            </div>
                                        @else
                                            <div class="text-xs text-slate-500 italic">No activity recorded</div>
                                        @endif
                                    </div>
                                </td>

                                {{-- Joined On --}}
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <p class="font-bold text-slate-800">{{ $user->created_at->format('M d, Y') }}</p>
                                    <p class="text-[10px] text-slate-400">{{ $user->created_at->diffForHumans() }}</p>
                                </td>

                                {{-- Action Buttons --}}
                                <td class="py-4 px-5 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5">
                                        @if(!empty($user->phone))
                                            @php
                                                $waDigits = preg_replace('/[^0-9]/', '', $user->phone);
                                                if (strlen($waDigits) === 10) {
                                                    $waDigits = '91' . $waDigits;
                                                }
                                                $waPayload = [
                                                    'name' => $user->name,
                                                    'phone' => $user->formatted_phone ?: $user->phone,
                                                    'waDigits' => $waDigits,
                                                    'role' => $user->role,
                                                ];
                                            @endphp
                                            <button type="button"
                                                    data-wa='@json($waPayload)'
                                                    onclick="openAdminWhatsappModal(JSON.parse(this.dataset.wa))"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white font-bold text-xs transition-all border border-emerald-200 hover:border-emerald-600 shadow-2xs cursor-pointer"
                                                    title="Send WhatsApp Message to {{ $user->name }}">
                                                <i class="ph-bold ph-whatsapp-logo text-xs"></i>
                                                <span>WhatsApp</span>
                                            </button>
                                        @endif

                                        {{-- Complete Search Information Modal Button --}}
                                        <button type="button"
                                                onclick='openMemberSearchModal(@json($seekerData))'
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-xs transition-all shadow-xs hover:shadow-md cursor-pointer"
                                                title="View Complete Search Requirements & Member Profile">
                                            <i class="ph-bold ph-magnifying-glass text-xs"></i>
                                            <span>Search Info</span>
                                        </button>

                                        @if($user->role === 'owner' || $user->role === 'admin' || $user->properties_count > 0)
                                            <a href="{{ route('properties.create', ['behalf_mode' => 'existing', 'behalf_user_id' => $user->id]) }}"
                                               class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-orange-700 hover:text-orange-800 font-bold text-xs transition-all border border-orange-200/80 hover:border-orange-300 shadow-2xs"
                                               title="Post Property / Advertise on behalf of {{ $user->name }}">
                                                <i class="ph-bold ph-megaphone text-xs text-orange-600"></i>
                                                <span>Post Ad</span>
                                            </a>
                                        @endif

                                        <a href="{{ route('admin.users.activity', $user) }}"
                                           class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-blue-600 font-bold text-xs transition-all border border-slate-200/80 hover:border-blue-300 shadow-2xs"
                                           title="View User Details & Activity">
                                            <span>Activity</span>
                                            <i class="ph-bold ph-arrow-right text-xs"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination Footer --}}
            <div class="p-4 border-t border-slate-200/80 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs text-slate-500">
                <div>
                    Showing <span class="font-bold text-slate-900">{{ $users->firstItem() ?? 0 }}</span> to <span class="font-bold text-slate-900">{{ $users->lastItem() ?? 0 }}</span> of <span class="font-bold text-slate-900">{{ $users->total() }}</span> users
                </div>
                <div>
                    {{ $users->links() }}
                </div>
            </div>
        @else
            {{-- Empty State --}}
            <div class="text-center py-16 px-4">
                <div class="w-16 h-16 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center text-3xl mx-auto mb-4">
                    <i class="ph-bold ph-user-circle-gear"></i>
                </div>
                <h3 class="text-base font-extrabold text-slate-900 mb-1">No users found</h3>
                <p class="text-xs text-slate-500 max-w-sm mx-auto mb-4">
                    @if(request()->hasAny(['search', 'role', 'status']))
                        No users match your active search or filters. Try clearing your search parameters.
                    @else
                        No user accounts have been registered on the platform yet.
                    @endif
                </p>
                @if(request()->hasAny(['search', 'role', 'status']))
                    <a href="{{ route('admin.users') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-600 text-white font-bold text-xs shadow-sm hover:bg-blue-700 transition-all">
                        <i class="ph-bold ph-arrow-clockwise text-sm"></i>
                        <span>Reset All Filters</span>
                    </a>
                @endif
            </div>
        @endif
    </div>

</div>

{{-- ========================================================================= --}}
{{-- ADD NEW USER MODAL POPUP DIALOG --}}
{{-- ========================================================================= --}}
<div id="addUserModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden transition-opacity duration-200 opacity-0" role="dialog" aria-modal="true">
    <div id="addUserModalCard" class="bg-white rounded-3xl border border-slate-200/90 shadow-2xl w-full max-w-lg p-6 sm:p-8 transform scale-95 transition-all duration-200 relative max-h-[92vh] overflow-y-auto">
        
        {{-- Close Button --}}
        <button type="button" onclick="closeAddUserModal()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600 p-1.5 rounded-full hover:bg-slate-100 transition-colors cursor-pointer" aria-label="Close modal">
            <i class="ph-bold ph-x text-lg"></i>
        </button>

        {{-- Header Icon & Title --}}
        <div class="flex items-center gap-3.5 mb-6">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl shadow-xs ring-4 ring-indigo-50/60">
                <i class="ph-bold ph-user-plus"></i>
            </div>
            <div>
                <h3 class="text-xl font-black text-slate-900 tracking-tight">Add New User Account</h3>
                <p class="text-xs text-slate-500 mt-0.5">Directly register a new tenant, property owner, or admin account.</p>
            </div>
        </div>

        {{-- Create Form --}}
        <form method="POST" action="{{ route('admin.users.store') }}" id="addUserForm" class="space-y-4">
            @csrf

            {{-- Full Name --}}
            <div>
                <label for="admin-user-name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Full Name <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <i class="ph-bold ph-user absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
                    <input type="text" name="name" id="admin-user-name" required placeholder="e.g. Ramesh Sharma"
                           class="w-full pl-10 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-all">
                </div>
            </div>

            {{-- Email Address --}}
            <div>
                <label for="admin-user-email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Email Address <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <i class="ph-bold ph-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
                    <input type="email" name="email" id="admin-user-email" required placeholder="e.g. ramesh@example.com"
                           class="w-full pl-10 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-all">
                </div>
            </div>

            {{-- Phone Number & Role (2 Columns) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="admin-user-phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Mobile Phone <span class="text-slate-400 font-normal lowercase text-[11px]">(Optional)</span>
                    </label>
                    <div class="relative">
                        <i class="ph-bold ph-phone absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
                        <input type="tel" name="phone" id="admin-user-phone" placeholder="e.g. 9876543210 (Optional)"
                               class="w-full pl-10 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-all">
                    </div>
                </div>

                <div>
                    <label for="admin-user-role" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Account Role <span class="text-rose-500">*</span>
                    </label>
                    <select name="role" id="admin-user-role" required
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-all">
                        <option value="tenant" selected>Tenant / Customer</option>
                        <option value="owner">Property Owner / Landlord</option>
                        <option value="admin">Platform Administrator</option>
                    </select>
                </div>
            </div>

            {{-- Password --}}
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="admin-user-password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Initial Password <span class="text-rose-500">*</span>
                    </label>
                    <button type="button" onclick="generateRandomPassword()" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 hover:underline cursor-pointer">
                        Generate Secure
                    </button>
                </div>
                <div class="relative">
                    <i class="ph-bold ph-key absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
                    <input type="text" name="password" id="admin-user-password" required minlength="8" placeholder="At least 8 characters"
                           class="w-full pl-10 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-all">
                </div>
            </div>

            {{-- Verification Toggle --}}
            <div class="pt-1">
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input type="checkbox" name="phone_verified" value="1" checked
                           class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500/20 accent-emerald-600 cursor-pointer">
                    <span class="text-xs font-semibold text-slate-700">
                        Mark mobile phone number as <strong class="text-emerald-600">Verified</strong> immediately
                    </span>
                </label>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeAddUserModal()"
                        class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs transition-colors cursor-pointer"
                        style="background-color: #ffffff !important; color: #334155 !important; border: 1px solid #cbd5e1 !important;">
                    Cancel
                </button>
                <button type="submit"
                        class="ur-admin-btn ur-admin-btn-primary px-5 py-2.5 rounded-xl font-bold text-xs shadow-md transition-all flex items-center gap-1.5 cursor-pointer"
                        style="background: linear-gradient(180deg, #2563eb 0%, #1d4ed8 100%) !important; color: #ffffff !important; border: 1px solid #1e40af !important; box-shadow: 0 2px 6px rgba(37, 99, 235, 0.35) !important;">
                    <i class="ph-bold ph-check text-sm" style="color: #ffffff !important;"></i>
                    <span style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important; font-weight: 700;">Create User</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ========================================================================= --}}
{{-- PROPER POST ADVERTISE MODAL (AUTO-CREATE OWNER ACCOUNT & POST)            --}}
{{-- ========================================================================= --}}
@include('admin.partials.post_advertise_modal')

<script>
function openAddUserModal() {
    const modal = document.getElementById('addUserModal');
    const card = document.getElementById('addUserModalCard');
    if (!modal || !card) return;
    modal.classList.remove('hidden');
    requestAnimationFrame(() => {
        modal.classList.remove('opacity-0');
        modal.classList.add('opacity-100');
        card.classList.remove('scale-95');
        card.classList.add('scale-100');
    });
    const nameInput = document.getElementById('admin-user-name');
    if (nameInput) setTimeout(() => nameInput.focus(), 100);
}

function closeAddUserModal() {
    const modal = document.getElementById('addUserModal');
    const card = document.getElementById('addUserModalCard');
    if (!modal || !card) return;
    modal.classList.remove('opacity-100');
    modal.classList.add('opacity-0');
    card.classList.remove('scale-100');
    card.classList.add('scale-95');
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 200);
}

// postAdvertiseModal functions included in post_advertise_modal partial

function generateRandomPassword() {
    const chars = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789!@#$%';
    let pass = '';
    for (let i = 0; i < 10; i++) {
        pass += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    const input = document.getElementById('admin-user-password');
    if (input) input.value = pass;
}

// =========================================================================
// MEMBER COMPLETE SEARCH INFORMATION MODAL
// =========================================================================
window.openMemberSearchModal = function(data) {
    const modal = document.getElementById('memberSearchModal');
    if (!modal) return;

    // Header info
    document.getElementById('msm-name').textContent = data.name;
    document.getElementById('msm-avatar').textContent = (data.name || 'U').charAt(0).toUpperCase();
    document.getElementById('msm-email').textContent = data.email;
    document.getElementById('msm-phone').textContent = data.phone;
    document.getElementById('msm-joined').textContent = 'Joined ' + data.joined_on;
    document.getElementById('msm-plan').textContent = data.plan_name;
    document.getElementById('msm-contacts-left').textContent = data.contacts_left + ' unlocks left';

    // Verification badge
    const verBadge = document.getElementById('msm-verified-badge');
    if (verBadge) {
        if (data.is_verified) {
            verBadge.className = 'inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold';
            verBadge.innerHTML = '<i class="ph-bold ph-check-circle text-xs"></i> Phone Verified';
        } else {
            verBadge.className = 'inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-semibold';
            verBadge.innerHTML = '<i class="ph-bold ph-warning-circle text-xs"></i> Unverified';
        }
    }

    // Role badge
    const roleBadge = document.getElementById('msm-role-badge');
    if (roleBadge) {
        roleBadge.textContent = data.role.toUpperCase();
    }

    // Counters
    document.getElementById('msm-searches-count').textContent = data.searches_count;
    document.getElementById('msm-unlocks-count').textContent = data.unlocks_count;
    document.getElementById('msm-inquiries-count').textContent = data.inquiries_count;

    // Direct Action Links
    const waBtn = document.getElementById('msm-wa-btn');
    if (waBtn) {
        if (data.raw_phone && data.raw_phone.length >= 10) {
            const cleanPhone = data.raw_phone.startsWith('91') ? data.raw_phone : '91' + data.raw_phone.slice(-10);
            waBtn.href = 'https://wa.me/' + cleanPhone + '?text=' + encodeURIComponent('Hello ' + data.name + ', greeting from UnlockRentals! Regarding your recent property search:');
            waBtn.classList.remove('hidden');
        } else {
            waBtn.classList.add('hidden');
        }
    }

    const callBtn = document.getElementById('msm-call-btn');
    if (callBtn) {
        if (data.raw_phone) {
            callBtn.href = 'tel:' + data.raw_phone;
            callBtn.classList.remove('hidden');
        } else {
            callBtn.classList.add('hidden');
        }
    }

    const assignPlanBtn = document.getElementById('msm-assign-plan-btn');
    if (assignPlanBtn) {
        assignPlanBtn.href = '/admin/subscriptions/assign?user_id=' + data.id;
    }

    const fullActivityBtn = document.getElementById('msm-full-activity-btn');
    if (fullActivityBtn) {
        fullActivityBtn.href = '/admin/users/' + data.id + '/activity';
    }

    // Render Searches List
    const searchContainer = document.getElementById('msm-searches-list');
    if (searchContainer) {
        if (data.searches && data.searches.length > 0) {
            let html = '<div class="space-y-3">';
            data.searches.forEach((s, idx) => {
                let critBadges = '';
                if (s.criteria && s.criteria.length > 0) {
                    critBadges = s.criteria.map(c => `
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold border ${c.badge || 'bg-slate-100 text-slate-700 border-slate-200'}">
                            <strong>${c.label}:</strong> ${c.value}
                        </span>
                    `).join('');
                }

                html += `
                    <div class="p-3.5 bg-slate-50 border border-slate-200/90 rounded-2xl space-y-1.5 hover:bg-slate-100/60 transition-colors">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-black text-slate-900 flex items-center gap-1.5">
                                <i class="ph-bold ph-map-pin text-rose-500 text-sm"></i>
                                ${s.target || 'General Search'}
                            </span>
                            <span class="text-[10px] font-semibold text-slate-400 whitespace-nowrap">${s.time_ago} (${s.date})</span>
                        </div>
                        ${critBadges ? `<div class="flex items-center gap-1.5 flex-wrap pt-0.5">${critBadges}</div>` : ''}
                        ${s.url ? `
                            <div class="pt-1 text-right">
                                <a href="${s.url}" target="_blank" class="text-[11px] font-bold text-blue-600 hover:underline inline-flex items-center gap-0.5">
                                    <span>View matching results (${s.results_count})</span>
                                    <i class="ph-bold ph-arrow-up-right text-xs"></i>
                                </a>
                            </div>
                        ` : ''}
                    </div>
                `;
            });
            html += '</div>';
            searchContainer.innerHTML = html;
        } else {
            searchContainer.innerHTML = `
                <div class="p-8 text-center bg-slate-50/70 border border-dashed border-slate-200 rounded-2xl">
                    <i class="ph-bold ph-magnifying-glass text-3xl text-slate-300 mx-auto mb-2"></i>
                    <p class="text-xs font-bold text-slate-700">No telemetry search events recorded yet</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">This member has registered as a ${data.role}. Search criteria will show up automatically when they filter listings.</p>
                </div>
            `;
        }
    }

    // Render Unlocked Properties List
    const unlocksContainer = document.getElementById('msm-unlocks-list');
    if (unlocksContainer) {
        if (data.unlocks && data.unlocks.length > 0) {
            let html = '<div class="space-y-2.5">';
            data.unlocks.forEach(u => {
                html += `
                    <div class="p-3 bg-emerald-50/60 border border-emerald-200/80 rounded-xl flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-900 truncate">${u.title}</p>
                            <p class="text-[10px] font-semibold text-slate-500">${u.location} • <strong class="text-emerald-700">${u.price}</strong></p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-bold">
                                <i class="ph-bold ph-phone text-xs"></i> ${u.phone}
                            </span>
                            <p class="text-[9px] text-slate-400 mt-0.5">${u.date}</p>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            unlocksContainer.innerHTML = html;
        } else {
            unlocksContainer.innerHTML = `
                <div class="p-6 text-center bg-slate-50/50 border border-dashed border-slate-200 rounded-xl">
                    <p class="text-xs text-slate-400 font-semibold">No property contacts unlocked yet.</p>
                </div>
            `;
        }
    }

    // Render Inquiries List
    const inquiriesContainer = document.getElementById('msm-inquiries-list');
    if (inquiriesContainer) {
        if (data.inquiries && data.inquiries.length > 0) {
            let html = '<div class="space-y-2.5">';
            data.inquiries.forEach(inq => {
                html += `
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-1">
                        <div class="flex items-center justify-between">
                            <p class="text-xs font-bold text-slate-900 truncate">${inq.title}</p>
                            <span class="text-[10px] text-slate-400">${inq.date}</span>
                        </div>
                        <p class="text-[11px] text-slate-600 italic leading-relaxed">"${inq.message || 'No message'}"</p>
                    </div>
                `;
            });
            html += '</div>';
            inquiriesContainer.innerHTML = html;
        } else {
            inquiriesContainer.innerHTML = `
                <div class="p-6 text-center bg-slate-50/50 border border-dashed border-slate-200 rounded-xl">
                    <p class="text-xs text-slate-400 font-semibold">No direct inquiries submitted yet.</p>
                </div>
            `;
        }
    }

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
};

window.closeMemberSearchModal = function() {
    const modal = document.getElementById('memberSearchModal');
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }
};

document.addEventListener('DOMContentLoaded', () => {
    const addModal = document.getElementById('addUserModal');
    if (addModal) {
        addModal.addEventListener('click', (e) => {
            if (e.target === addModal) closeAddUserModal();
        });
    }

    const adModal = document.getElementById('postAdvertiseModal');
    if (adModal) {
        adModal.addEventListener('click', (e) => {
            if (e.target === adModal) closePostAdvertiseModal();
        });
    }

    const searchModal = document.getElementById('memberSearchModal');
    if (searchModal) {
        searchModal.addEventListener('click', (e) => {
            if (e.target === searchModal) closeMemberSearchModal();
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAddUserModal();
            closePostAdvertiseModal();
            closeMemberSearchModal();
        }
    });
});
</script>

{{-- COMPLETE MEMBER & SEARCH INFORMATION MODAL DIALOG --}}
<div id="memberSearchModal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5 hidden">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-2xl max-h-[92vh] flex flex-col overflow-hidden animate-scale-up">
        
        {{-- Modal Header --}}
        <div class="p-5 bg-gradient-to-r from-slate-900 via-indigo-950 to-blue-950 text-white flex items-start justify-between gap-4 shrink-0">
            <div class="flex items-center gap-3.5">
                <div id="msm-avatar" class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-blue-500 to-indigo-500 text-white font-black text-lg flex items-center justify-center ring-2 ring-white/20 shadow-lg">
                    U
                </div>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 id="msm-name" class="text-base font-extrabold text-white">Member Name</h3>
                        <span id="msm-role-badge" class="px-2 py-0.5 rounded-full bg-white/15 text-white text-[10px] font-bold tracking-wider">TENANT</span>
                        <span id="msm-verified-badge" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-500/20 text-emerald-300 text-[10px] font-bold">
                            Phone Verified
                        </span>
                    </div>
                    <p class="text-xs text-white/70 flex items-center gap-3 mt-1">
                        <span id="msm-email">email@example.com</span>
                        <span>•</span>
                        <span id="msm-phone" class="font-bold text-white">+91 00000 00000</span>
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeMemberSearchModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors cursor-pointer" aria-label="Close">
                <i class="ph-bold ph-x text-sm"></i>
            </button>
        </div>

        {{-- Metrics Ribbon --}}
        <div class="grid grid-cols-4 divide-x divide-slate-100 bg-slate-50/80 border-b border-slate-200 text-center py-2.5 px-3 shrink-0 text-xs">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Searches</span>
                <strong id="msm-searches-count" class="text-base font-black text-blue-600">0</strong>
            </div>
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Unlocks</span>
                <strong id="msm-unlocks-count" class="text-base font-black text-emerald-600">0</strong>
            </div>
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Inquiries</span>
                <strong id="msm-inquiries-count" class="text-base font-black text-indigo-600">0</strong>
            </div>
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Membership</span>
                <strong id="msm-plan" class="text-xs font-black text-amber-700 block truncate">Free Member</strong>
                <span id="msm-contacts-left" class="text-[9px] text-slate-500 font-semibold block">0 left</span>
            </div>
        </div>

        {{-- Scrollable Content --}}
        <div class="p-5 overflow-y-auto space-y-6 flex-1 custom-scrollbar">
            
            {{-- Section 1: Property Search Requirements & History --}}
            <div>
                <div class="flex items-center justify-between mb-2.5">
                    <h4 class="text-xs font-black uppercase tracking-wider text-slate-800 flex items-center gap-1.5">
                        <i class="ph-bold ph-magnifying-glass text-blue-600 text-sm"></i>
                        <span>Property Searches & Requirements</span>
                    </h4>
                    <span class="text-[10px] text-slate-400 font-semibold">Latest queries by this member</span>
                </div>
                <div id="msm-searches-list">
                    {{-- Dynamically populated --}}
                </div>
            </div>

            {{-- Section 2: Properties Unlocked --}}
            <div>
                <div class="flex items-center justify-between mb-2.5">
                    <h4 class="text-xs font-black uppercase tracking-wider text-slate-800 flex items-center gap-1.5">
                        <i class="ph-bold ph-lock-key-open text-emerald-600 text-sm"></i>
                        <span>Unlocked Owner Contacts</span>
                    </h4>
                </div>
                <div id="msm-unlocks-list">
                    {{-- Dynamically populated --}}
                </div>
            </div>

            {{-- Section 3: Inquiries Sent --}}
            <div>
                <div class="flex items-center justify-between mb-2.5">
                    <h4 class="text-xs font-black uppercase tracking-wider text-slate-800 flex items-center gap-1.5">
                        <i class="ph-bold ph-chat-circle-dots text-indigo-600 text-sm"></i>
                        <span>Recent Inquiries Sent</span>
                    </h4>
                </div>
                <div id="msm-inquiries-list">
                    {{-- Dynamically populated --}}
                </div>
            </div>

        </div>

        {{-- Modal Footer with Direct Contact Actions --}}
        <div class="p-4 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2 shrink-0">
            <span id="msm-joined" class="text-[11px] text-slate-400 font-semibold">Joined Oct 24, 2026</span>
            
            <div class="flex items-center gap-2">
                <a id="msm-wa-btn" href="#" target="_blank"
                   class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition-all shadow-sm flex items-center gap-1.5">
                    <i class="ph-bold ph-whatsapp-logo text-sm"></i>
                    <span>WhatsApp</span>
                </a>
                <a id="msm-call-btn" href="#"
                   class="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs transition-all shadow-sm flex items-center gap-1.5">
                    <i class="ph-bold ph-phone-call text-sm"></i>
                    <span>Call Now</span>
                </a>
                <a id="msm-assign-plan-btn" href="#"
                   class="px-3.5 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs transition-all shadow-sm flex items-center gap-1.5">
                    <i class="ph-bold ph-crown text-sm"></i>
                    <span>Assign Plan</span>
                </a>
                <a id="msm-full-activity-btn" href="#"
                   class="px-3 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 font-bold text-xs transition-all">
                    <span>Full Activity →</span>
                </a>
            </div>
        </div>

    </div>
</div>

{{-- ===================================================================== --}}
{{-- SEND WHATSAPP MESSAGE MODAL                                           --}}
{{-- ===================================================================== --}}
<div id="adminWhatsappModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-lg overflow-hidden animate-in fade-in zoom-in-95 duration-200">
        <div class="p-5 bg-gradient-to-r from-emerald-600 to-teal-600 text-white flex items-center justify-between" style="background: linear-gradient(135deg, #059669 0%, #0d9488 100%); color: #ffffff;">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-white/20 flex items-center justify-center text-white">
                    <i class="ph-bold ph-whatsapp-logo text-xl"></i>
                </div>
                <div>
                    <h3 class="text-sm font-black tracking-tight text-white">Send WhatsApp Message</h3>
                    <p class="text-xs text-emerald-100" id="awa-recipient-info">Recipient</p>
                </div>
            </div>
            <button type="button" onclick="closeAdminWhatsappModal()" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center transition-colors cursor-pointer" aria-label="Close modal">
                <i class="ph-bold ph-x text-sm"></i>
            </button>
        </div>

        <div class="p-5 space-y-4">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-2">Quick Templates</p>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" onclick="setAdminWaTemplate('assist')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 text-[11px] font-bold border border-slate-200 transition-colors cursor-pointer">
                        + Greeting &amp; Assist
                    </button>
                    <button type="button" onclick="setAdminWaTemplate('matches')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 text-[11px] font-bold border border-slate-200 transition-colors cursor-pointer">
                        + Verified Matches
                    </button>
                    <button type="button" onclick="setAdminWaTemplate('owner')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 text-[11px] font-bold border border-slate-200 transition-colors cursor-pointer">
                        + Complete Property Ad
                    </button>
                    <button type="button" onclick="setAdminWaTemplate('plan')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 text-[11px] font-bold border border-slate-200 transition-colors cursor-pointer">
                        + Direct Contact Pass
                    </button>
                </div>
            </div>

            <div>
                <label for="awa-message-input" class="block text-xs font-bold text-slate-700 mb-1.5">Message</label>
                <textarea id="awa-message-input" rows="4" class="w-full rounded-2xl border border-slate-200 bg-slate-50 focus:bg-white p-3 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all" placeholder="Type your WhatsApp message..."></textarea>
            </div>
        </div>

        <div class="px-5 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2">
            <button type="button" onclick="closeAdminWhatsappModal()" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs transition-colors cursor-pointer">
                Cancel
            </button>
            <button type="button" onclick="sendAdminWhatsappMessage()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition-all cursor-pointer" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #ffffff;">
                <i class="ph-bold ph-whatsapp-logo text-sm"></i>
                <span>Open in WhatsApp</span>
            </button>
        </div>
    </div>
</div>

<script>
    let currentAdminWaTarget = { name: '', phone: '', waDigits: '', role: 'tenant' };

    function openAdminWhatsappModal(data) {
        currentAdminWaTarget = data || { name: 'User', phone: '', waDigits: '', role: 'tenant' };
        const infoEl = document.getElementById('awa-recipient-info');
        if (infoEl) {
            infoEl.textContent = `${currentAdminWaTarget.name} • ${currentAdminWaTarget.phone}`;
        }
        setAdminWaTemplate(currentAdminWaTarget.role === 'owner' ? 'owner' : 'assist');
        const modal = document.getElementById('adminWhatsappModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeAdminWhatsappModal() {
        const modal = document.getElementById('adminWhatsappModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    function setAdminWaTemplate(type) {
        const name = currentAdminWaTarget.name || 'there';
        const input = document.getElementById('awa-message-input');
        if (!input) return;

        const templates = {
            assist: `Hi ${name}, greetings from UnlockRentals! How can we assist you with your property search today?`,
            matches: `Hi ${name}, we have new zero-brokerage verified properties matching your requirements on UnlockRentals. Let us know your preferred locality & budget so we can share direct owner details!`,
            owner: `Hi ${name}, greetings from UnlockRentals! We can help you get verified tenants/buyers faster with zero brokerage. Let us know if you need any help updating your property listing.`,
            plan: `Hi ${name}, unlock direct owner contact numbers with 100% zero brokerage using our Direct Contact Passes on UnlockRentals: https://www.unlockrentals.com/plans`
        };
        input.value = templates[type] || templates.assist;
    }

    function sendAdminWhatsappMessage() {
        if (!currentAdminWaTarget.waDigits) return;
        const msg = (document.getElementById('awa-message-input')?.value || '').trim();
        const url = `https://wa.me/${currentAdminWaTarget.waDigits}` + (msg ? `?text=${encodeURIComponent(msg)}` : '');
        window.open(url, '_blank', 'noopener,noreferrer');
        closeAdminWhatsappModal();
    }
</script>
@endsection
