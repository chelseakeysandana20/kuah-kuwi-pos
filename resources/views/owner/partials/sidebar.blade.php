<!-- Top Navbar -->
<header class="bg-white border-b border-gray-200 h-14 px-6 flex items-center justify-between shrink-0 z-30">
    <div class="flex items-center gap-8">
        <span class="text-2xl font-extrabold text-[#D21F2B] tracking-tight">kasir.in</span>
        <div class="flex items-center gap-2">
            <h1 class="text-base font-bold text-gray-900">{{ $pageTitle ?? 'Dashboard' }}</h1>
            <span class="hidden sm:inline-block text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-red-50 text-[#D21F2B]">
                Owner Panel
            </span>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <div class="flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-gray-300 text-xs font-semibold text-gray-700 bg-white">
            <svg class="w-4 h-4 text-[#D21F2B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            <span id="navbar-outlet-name">Kuah Kuwi</span>
        </div>

        <div class="w-8 h-8 rounded-full bg-[#D21F2B] text-white flex items-center justify-center font-bold text-xs shadow-sm">
            OW
        </div>

        <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit"
                        title="Keluar"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-red-200 bg-red-50/70 hover:bg-[#D21F2B] text-[#D21F2B] hover:text-white text-xs font-extrabold transition cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span class="hidden sm:inline">Keluar</span>
                </button>
            </form>
    </div>
</header>

<!-- Wrapper Body -->
<div class="flex flex-1 min-h-0">
    <!-- Sidebar Kiri (Marun Gelap) -->
    <aside class="w-56 bg-[#590D12] text-white flex flex-col justify-between py-4 px-3.5 shrink-0">
        <nav class="space-y-1.5">
            <a href="{{ route('owner.dashboard') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-full {{ request()->routeIs('owner.dashboard*') ? 'bg-[#D21F2B] text-white font-semibold shadow-md' : 'text-gray-300 hover:text-white hover:bg-white/10 font-medium' }} text-xs transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('owner.menu') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-full {{ request()->routeIs('owner.menu*') ? 'bg-[#D21F2B] text-white font-semibold shadow-md' : 'text-gray-300 hover:text-white hover:bg-white/10 font-medium' }} text-xs transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                <span>Kelola Menu</span>
            </a>

            <a href="{{ route('owner.riwayat') }}"
            class="flex items-center gap-3 px-4 py-2.5 rounded-full text-xs font-semibold transition {{ request()->routeIs('owner.riwayat') ? 'bg-[#D21F2B] text-white shadow-sm' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Riwayat</span>
            </a>

            <a href="{{ route('owner.stok') }}"
            class="flex items-center gap-3 px-4 py-2.5 rounded-full text-xs font-semibold transition {{ request()->routeIs('owner.stok') ? 'bg-[#D21F2B] text-white shadow-sm' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <span>Stok Bahan</span>
            </a>

            <a href="{{ route('owner.staff') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-full {{ request()->routeIs('owner.staff*') ? 'bg-[#D21F2B] text-white font-semibold shadow-md' : 'text-gray-300 hover:text-white hover:bg-white/10 font-medium' }} text-xs transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>Kelola Staff</span>
            </a>

            <a href="javascript:void(0)" onclick="openOwnerSettingModal()"
               class="flex items-center gap-3 px-4 py-2.5 rounded-full text-gray-300 hover:text-white hover:bg-white/10 font-medium text-xs transition">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>Setting</span>
            </a>
        </nav>
    </aside>