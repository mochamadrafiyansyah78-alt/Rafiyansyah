<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>AlloCuan — @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .sidebar-active { background: linear-gradient(135deg, #059669, #047857); }
        .emerald-gradient { background: linear-gradient(135deg, #059669 0%, #047857 50%, #065f46 100%); }
        .card-hover { transition: all 0.2s ease; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="h-full bg-gray-50 font-sans antialiased">

<div class="min-h-screen flex">

    {{-- ===================== SIDEBAR ===================== --}}
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-50 w-64 emerald-gradient shadow-2xl
                  transform -translate-x-full transition-transform duration-300 ease-in-out
                  lg:relative lg:translate-x-0 lg:flex lg:flex-col">

        {{-- Logo --}}
        <div class="flex items-center gap-3 px-6 py-6 border-b border-emerald-600/40">
            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-lg">
                <span class="text-emerald-700 font-black text-xl">A</span>
            </div>
            <div>
                <p class="text-white font-black text-xl leading-none tracking-tight">AlloCuan</p>
                <p class="text-emerald-200 text-xs mt-0.5">Kelola Bisnis, Cuan Lebih Cepat</p>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">

            <p class="text-emerald-300/70 text-xs font-semibold uppercase tracking-widest px-3 mb-4">
                Menu Utama
            </p>

            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium transition-all duration-200
                      {{ request()->routeIs('admin.dashboard') ? 'sidebar-active text-white shadow-lg' : 'text-emerald-100 hover:bg-white/10' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>

            {{-- Pesanan --}}
            <a href="{{ route('admin.pesanan.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium transition-all duration-200
                      {{ request()->routeIs('admin.pesanan.*') ? 'sidebar-active text-white shadow-lg' : 'text-emerald-100 hover:bg-white/10' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                Pesanan
                @php $pendingCount = \App\Models\Order::where('status','pending')->count(); @endphp
                @if($pendingCount > 0)
                    <span class="ml-auto bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-0.5 rounded-full">
                        {{ $pendingCount }}
                    </span>
                @endif
            </a>

            {{-- Inventaris --}}
            <a href="{{ route('admin.inventaris.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium transition-all duration-200
                      {{ request()->routeIs('admin.inventaris.*') ? 'sidebar-active text-white shadow-lg' : 'text-emerald-100 hover:bg-white/10' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                Inventaris
            </a>

            {{-- Laporan --}}
            <a href="{{ route('admin.laporan.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium transition-all duration-200
                      {{ request()->routeIs('admin.laporan.*') ? 'sidebar-active text-white shadow-lg' : 'text-emerald-100 hover:bg-white/10' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Laporan
            </a>

            <div class="pt-4 mt-4 border-t border-emerald-600/40">
                <p class="text-emerald-300/70 text-xs font-semibold uppercase tracking-widest px-3 mb-4">
                    Lainnya
                </p>
                {{-- Link ke Toko Publik --}}
                <a href="{{ route('shop.index') }}" target="_blank"
                   class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium
                          text-emerald-100 hover:bg-white/10 transition-all duration-200">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    Lihat Toko Publik
                </a>
            </div>

        </nav>

        {{-- User Info --}}
        <div class="px-4 py-4 border-t border-emerald-600/40">
            <div class="flex items-center gap-3 px-3 py-2 mb-2">
                <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                    <span class="text-white text-sm font-bold">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-white text-sm font-semibold truncate">{{ auth()->user()->name ?? '-' }}</p>
                    <p class="text-emerald-300 text-xs truncate">Administrator</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-2 px-3 py-2.5 rounded-xl text-emerald-200
                               hover:bg-white/10 hover:text-white text-sm transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>

    </aside>

    {{-- ===================== MAIN CONTENT ===================== --}}
    <div class="flex-1 flex flex-col min-w-0">

        {{-- TOPBAR --}}
        <header class="sticky top-0 z-40 bg-white border-b border-gray-200 shadow-sm">
            <div class="flex items-center justify-between px-4 sm:px-6 h-16">

                <div class="flex items-center gap-4">
                    <button id="sidebarToggle"
                            class="lg:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-gray-800 font-bold text-lg">@yield('title', 'Dashboard')</h1>
                        <p class="text-gray-400 text-xs hidden sm:block">@yield('subtitle', 'AlloCuan Admin Panel')</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:block text-right">
                        <p class="text-xs text-gray-500">{{ now()->translatedFormat('l, d F Y') }}</p>
                        <p class="text-xs text-emerald-600 font-medium">Sistem Aktif ✓</p>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-emerald-100 flex items-center justify-center">
                        <span class="text-emerald-700 text-sm font-bold">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </span>
                    </div>
                </div>

            </div>
        </header>

        {{-- Overlay Mobile --}}
        <div id="sidebarOverlay" class="fixed inset-0 z-40 bg-black/50 hidden lg:hidden"></div>

        {{-- PAGE CONTENT --}}
        <main class="flex-1 p-4 sm:p-6 overflow-auto">

            {{-- Flash Success --}}
            @if(session('success'))
                <div class="mb-5 flex items-center gap-3 bg-emerald-50 border border-emerald-200
                            text-emerald-800 text-sm px-4 py-3 rounded-xl shadow-sm">
                    <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                              d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                              clip-rule="evenodd"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Flash Error --}}
            @if(session('error'))
                <div class="mb-5 flex items-center gap-3 bg-red-50 border border-red-200
                            text-red-800 text-sm px-4 py-3 rounded-xl shadow-sm">
                    <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                              d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                              clip-rule="evenodd"/>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>
    </div>
</div>

<script>
    const sidebar   = document.getElementById('sidebar');
    const overlay   = document.getElementById('sidebarOverlay');
    const toggleBtn = document.getElementById('sidebarToggle');

    function openSidebar()  { sidebar.classList.remove('-translate-x-full'); overlay.classList.remove('hidden'); }
    function closeSidebar() { sidebar.classList.add('-translate-x-full');    overlay.classList.add('hidden');    }

    if (toggleBtn) toggleBtn.addEventListener('click', openSidebar);
    if (overlay)   overlay.addEventListener('click', closeSidebar);
</script>

</body>
</html>