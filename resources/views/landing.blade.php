<!DOCTYPE html>
<html lang="en" id="html-root" class="light" style="scroll-behavior: smooth;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="version" content="2.1.0-mobile-swipe">
    <title>Vector • Global Cargo Visibility &amp; Intelligent Tracking</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    

    <!-- Leaflet.js CSS & JS for OpenStreetMap Radar (100% Free & No API Key Needed) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#F0FDF4',
                            100: '#DCFCE7',
                            200: '#BBF7D0',
                            500: '#10B981',
                            600: '#059669',
                            700: '#047857',
                            800: '#166534',
                            900: '#14532D',
                        },
                        navy: {
                            900: '#0F172A',
                            950: '#090D16',
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .scrollbar-none::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-none {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        /* Pulse Radar Animation */
        @keyframes radar-pulse {
            0% { transform: scale(0.9); opacity: 0.9; }
            70% { transform: scale(2.4); opacity: 0; }
            100% { transform: scale(0.9); opacity: 0; }
        }
        .radar-pulse-dot {
            position: relative;
        }
        .radar-pulse-dot::after {
            content: '';
            position: absolute;
            inset: -6px;
            border-radius: 9999px;
            background: currentColor;
            opacity: 0.75;
            animation: radar-pulse 2s cubic-bezier(0, 0, 0.2, 1) infinite;
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased selection:bg-emerald-500 selection:text-white min-h-screen flex flex-col">

    <!-- Top Navigation Header -->
    <header class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 sm:py-5 flex items-center justify-between sticky top-0 bg-[#F8FAFC]/95 backdrop-blur-md z-40 border-b border-slate-200/60">
        
        <!-- Left Side: Mobile Hamburger Button + Logo -->
        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
            <!-- Mobile Hamburger Toggle Button (Positioned Beside Vector Logo) -->
            <button type="button" onclick="toggleLandingMenu()" 
                    class="md:hidden w-9 h-9 rounded-xl bg-white hover:bg-emerald-50 border border-slate-200 text-slate-700 hover:text-emerald-600 flex items-center justify-center transition shadow-2xs shrink-0"
                    aria-label="Toggle Navigation">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>

            <!-- Logo (Freestanding Vector Logo) -->
            <a href="/" class="flex items-center gap-2 sm:gap-3 group shrink-0">
                <img src="/images/vector-logo-icon.png" alt="Vector Logo" class="w-8 h-8 sm:w-9 sm:h-9 object-contain group-hover:scale-105 transition transform">
                <div class="flex flex-col">
                    <span class="text-base sm:text-xl font-extrabold tracking-tight text-slate-900 flex items-center gap-1 sm:gap-1.5">
                        VECTOR <span class="text-emerald-700 text-[10px] sm:text-xs px-1.5 sm:px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 uppercase font-mono font-bold tracking-wider">CARGOTRACE</span>
                    </span>
                    <span class="text-[10px] text-slate-400 font-medium tracking-wide hidden sm:block">Global Shipment Visibility Platform</span>
                </div>
            </a>
        </div>

        <!-- Middle Navigation Links (Fully Clickable with Smooth Scroll) -->
        <nav class="hidden md:flex items-center gap-8 text-xs font-bold text-slate-600">
            <a href="#about" class="hover:text-emerald-600 transition">About</a>
            <a href="#corridors" class="hover:text-emerald-600 transition">Corridors</a>
            <a href="#features" class="hover:text-emerald-600 transition">Fitur</a>
            <a href="#tracking" class="hover:text-emerald-600 transition">Tracking</a>
            <a href="{{ route('dashboard') }}" class="hover:text-emerald-600 transition flex items-center gap-1.5"><span>Control Room</span><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg></a>
        </nav>

        <!-- Right Action Buttons -->
        <div class="flex items-center gap-2 sm:gap-3">
            @auth
                <a href="{{ route('dashboard') }}" class="px-4 sm:px-5 py-2 sm:py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-full shadow-sm hover:shadow transition flex items-center gap-1.5 sm:gap-2">
                    <span>Control Room</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            @else
                <a href="{{ route('register') }}" class="hidden sm:inline-block text-xs font-bold text-slate-700 hover:text-emerald-600 transition px-3 py-2">
                    Sign Up
                </a>
                <a href="{{ route('login') }}" class="px-4 sm:px-5 py-2 sm:py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-full shadow-sm hover:shadow transition flex items-center gap-1.5 sm:gap-2">
                    <span>Sign In</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            @endauth
        </div>
    </header>

    <!-- Mobile Slide-Over Navigation Drawer Backdrop -->
    <div id="landing-nav-backdrop" onclick="closeLandingMenu()" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-xs transition-opacity duration-300"></div>

    <!-- Mobile Slide-Over Navigation Drawer Panel (Slides in from LEFT side) -->
    <aside id="landing-nav-drawer" class="fixed top-0 left-0 bottom-0 z-50 w-[82%] max-w-xs bg-white border-r border-slate-200 shadow-2xl flex flex-col justify-between transform -translate-x-full transition-transform duration-300 ease-in-out overflow-y-auto">
        <div class="p-5 border-b border-slate-100">
            <div class="flex items-center justify-between">
                <a href="/" class="flex items-center gap-2.5" onclick="closeLandingMenu()">
                    <img src="/images/vector-logo-icon.png" alt="Vector Logo" class="w-7 h-7 object-contain">
                    <span class="text-sm font-black tracking-tight text-slate-900">
                        VECTOR <span class="text-emerald-700 text-[10px] px-1.5 py-0.5 rounded bg-emerald-50 border border-emerald-200 font-mono font-bold">CARGOTRACE</span>
                    </span>
                </a>
                <button type="button" onclick="closeLandingMenu()" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:text-slate-900 flex items-center justify-center font-bold text-lg transition" aria-label="Tutup Menu">
                    &times;
                </button>
            </div>
        </div>

        <div class="p-5 flex-1 space-y-2">
            <span class="text-[10px] font-mono font-bold uppercase tracking-wider text-slate-400 block mb-2">Menu Halaman</span>
            <a href="#about" onclick="closeLandingMenu()" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                <span>About &amp; Overview</span>
            </a>
            <a href="#corridors" onclick="closeLandingMenu()" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                <span>Global Corridors</span>
            </a>
            <a href="#features" onclick="closeLandingMenu()" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                <span>Multimodal Features</span>
            </a>
            <a href="#tracking" onclick="closeLandingMenu()" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                <span>Direct Radar Tracking</span>
            </a>
            <div class="pt-3 border-t border-slate-100">
                <a href="{{ route('dashboard') }}" onclick="closeLandingMenu()" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200/80 transition">
                    <span>Control Room Portal</span>
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>

        <div class="p-5 border-t border-slate-100 space-y-2">
            @auth
                <a href="{{ route('dashboard') }}" class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center justify-center gap-2">
                    <span>Masuk ke Control Room</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            @else
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('login') }}" class="py-2.5 px-3 text-center bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-xl shadow-xs transition">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="py-2.5 px-3 text-center bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold rounded-xl transition">
                        Register
                    </a>
                </div>
            @endauth
        </div>
    </aside>

    <!-- Main Content Container -->
    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16 sm:space-y-24 py-4 sm:py-8">

        <!-- 1. HERO & ABOUT SECTION (Vector Emerald Palette) -->
        <section id="about" class="relative bg-gradient-to-br from-[#DCFCE7]/70 via-[#F0FDF4] to-[#E2E8F0]/40 rounded-[2.5rem] p-6 sm:p-10 lg:p-14 overflow-hidden border border-emerald-100 shadow-sm scroll-mt-24">
            
            <!-- Background Decorative Wave -->
            <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-emerald-200/40 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-green-100/50 blur-3xl pointer-events-none"></div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center relative z-10">
                
                <!-- Left Hero Content -->
                <div class="lg:col-span-6 space-y-6">
                    
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/95 border border-emerald-200 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                        <span class="text-[11px] font-bold text-emerald-900 tracking-wider uppercase font-mono">
                            GLOBAL MULTIMODAL VISIBILITY
                        </span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-[1.15]">
                        Experience The Magic Of Global Cargo Visibility!
                    </h1>

                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-xl">
                        Monitor container ships and air freight across international maritime corridors and skyways with sub-hour AIS/ADS-B telemetry, automated ETA recalculation, and predictive delay intelligence.
                    </p>

                    <!-- Instant Waybill Tracking Search Box (No Login Required) -->
                    <div id="tracking" class="pt-2 scroll-mt-28">
                        <form id="public-tracking-form" action="{{ route('public.track') }}" method="GET" onsubmit="event.preventDefault(); submitPublicTracking();" class="bg-white p-2 rounded-2xl shadow-md border border-slate-200 flex flex-col sm:flex-row items-center gap-2 max-w-lg">
                            <div class="flex items-center gap-3 px-3 py-2 w-full">
                                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <input type="text" id="public-tracking-input" name="search" placeholder="Masukkan Nomor Resi / B/L (e.g. AT-2026-B8910)" 
                                       class="w-full text-xs font-mono font-medium text-slate-800 placeholder-slate-400 bg-transparent focus:outline-none"
                                       autocomplete="off" value="{{ $initialSearch ?? request('search', request('code', '')) }}">
                            </div>
                            <button type="submit" id="public-tracking-btn" class="w-full sm:w-auto px-6 py-3 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs rounded-xl shadow transition shrink-0 flex items-center justify-center gap-2">
                                <span id="public-tracking-btn-text">Lacak Konsinyasi</span>
                                <svg id="public-tracking-btn-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                <svg id="public-tracking-btn-spinner" class="w-4 h-4 animate-spin hidden" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                            </button>
                        </form>

                        <!-- Error Alert Banner -->
                        <div id="tracking-error-alert" class="hidden mt-2.5 p-3 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 flex items-start gap-2.5 shadow-2xs">
                            <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <div class="flex-1">
                                <span id="tracking-error-text" class="font-medium">Resi tidak ditemukan.</span>
                                <div class="mt-1 font-mono text-[11px] text-amber-800">
                                    Coba resi demo aktif: 
                                    <button type="button" onclick="quickTrack('AT-2026-B8910')" class="font-bold underline text-emerald-700 hover:text-emerald-800 cursor-pointer">AT-2026-B8910</button> (Kapal Maersk) atau 
                                    <button type="button" onclick="quickTrack('AT-2026-A1042')" class="font-bold underline text-emerald-700 hover:text-emerald-800 cursor-pointer">AT-2026-A1042</button> (Kargo Udara Qatar)
                                </div>
                            </div>
                        </div>

                        <!-- Popular Tracks Quick Chips -->
                        <div class="flex items-center gap-3 mt-2.5 px-2 text-[11px] text-slate-500 font-mono">
                            <span class="font-bold text-slate-400">Resi populer:</span>
                            <button type="button" onclick="quickTrack('AT-2026-B8910')" class="text-emerald-600 hover:text-emerald-700 hover:underline font-semibold cursor-pointer">AT-2026-B8910</button>
                            <span>•</span>
                            <button type="button" onclick="quickTrack('AT-2026-A1042')" class="text-emerald-600 hover:text-emerald-700 hover:underline font-semibold cursor-pointer">AT-2026-A1042</button>
                        </div>
                    </div>

                    <!-- Fast Feature Pills -->
                    <div class="flex flex-wrap items-center gap-3 pt-2 text-xs font-semibold text-slate-700">
                        <div class="flex items-center gap-1.5 bg-white/80 px-3 py-1.5 rounded-xl border border-slate-200/80 shadow-2xs">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Live OpenStreetMap Radar</span>
                        </div>
                        <div class="flex items-center gap-1.5 bg-white/80 px-3 py-1.5 rounded-xl border border-slate-200/80 shadow-2xs">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Audit &amp; Compliance Trail</span>
                        </div>
                        <div class="flex items-center gap-1.5 bg-white/80 px-3 py-1.5 rounded-xl border border-slate-200/80 shadow-2xs">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>RESTful Sanctum API</span>
                        </div>
                    </div>

                </div>

                <!-- Right Hero Imagery (Large Container Cargo Ship) -->
                <div class="lg:col-span-6 relative">
                    
                    <!-- Main Large Container Cargo Ship Image Card -->
                    <div class="relative w-full h-72 sm:h-96 rounded-3xl overflow-hidden shadow-xl border-4 border-white group">
                        <img src="/images/hero-cargo-ship.jpg" alt="Large Container Cargo Ship" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/70 via-slate-900/20 to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4 text-white flex items-center justify-between">
                            <div>
                                <span class="text-[10px] uppercase font-mono tracking-wider text-emerald-300 block font-bold">Ocean Freight Lead • ULCV</span>
                                <span class="text-sm font-extrabold">Maersk Mc-Kinney Møller • 18,270 TEU</span>
                            </div>
                            <span class="px-2.5 py-1 bg-white/20 backdrop-blur-md rounded-lg text-xs font-mono font-bold">21.4 KTS</span>
                        </div>
                    </div>

                    <!-- Floating Secondary Container Ship Card -->
                    <div class="sm:absolute -bottom-8 -left-8 sm:w-72 bg-white p-3 rounded-2xl shadow-2xl border border-slate-100 mt-4 sm:mt-0 flex items-center gap-3">
                        <img src="/images/hero-ship.jpg" alt="Container Vessel Port" class="w-16 h-16 rounded-xl object-cover shrink-0">
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider font-mono">Ocean Lead</span>
                            </div>
                            <h4 class="text-xs font-bold text-slate-900 truncate">Maersk Mc-Kinney</h4>
                            <p class="text-[11px] text-slate-500 font-mono">31,900 KG • In Transit</p>
                        </div>
                    </div>

                    <!-- Floating Pill Tag -->
                    <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-md px-3.5 py-1.5 rounded-full shadow-lg border border-slate-200 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span class="text-xs font-extrabold text-slate-800 font-mono">AIS + ADS-B ACTIVE</span>
                    </div>

                </div>

            </div>

        </section>

        <!-- ==========================================
             LIVE PUBLIC RADAR & ROUTE TRACKING RESULTS PANEL (INSTANT MAP, NO LOGIN)
             ========================================== -->
        <section id="public-tracking-panel" class="hidden scroll-mt-24 bg-white rounded-[2.5rem] p-5 sm:p-8 lg:p-10 border-2 border-emerald-500/30 shadow-2xl space-y-6 transition-all duration-500">
            
            <!-- Panel Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                <div class="space-y-1">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-[10px] font-mono font-bold tracking-wider uppercase">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                        <span id="track-mode-badge">AIS TELEMETRI MARITIM AKTIF</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <h2 id="track-shipment-number" class="text-2xl sm:text-3xl font-black font-mono tracking-tight text-slate-900">
                            AT-2026-B8910
                        </h2>
                        <button type="button" onclick="copyTrackingCode()" class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 transition cursor-pointer" title="Salin Nomor Resi">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        </button>
                    </div>
                    <p id="track-carrier-vessel" class="text-xs sm:text-sm text-slate-500 font-medium">
                        Maersk Line • Maersk Mc-Kinney Møller (ULCV 18,270 TEU)
                    </p>
                </div>

                <div class="flex items-center gap-2 sm:gap-3 flex-wrap">
                    <span id="track-status-pill" class="px-3 py-1.5 rounded-full text-xs font-bold font-mono bg-cyan-100 text-cyan-800 border border-cyan-300">
                        IN TRANSIT
                    </span>
                    <span id="track-delay-pill" class="px-3 py-1.5 rounded-full text-xs font-bold font-mono bg-amber-100 text-amber-800 border border-amber-300">
                        TUNDA: +28J
                    </span>
                    <button type="button" onclick="closeTrackingPanel()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-base transition ml-2 cursor-pointer" title="Tutup Pelacakan">
                        &times;
                    </button>
                </div>
            </div>

            <!-- Route Origin -> Current -> Destination Strip -->
            <div class="bg-gradient-to-r from-slate-50 via-emerald-50/40 to-slate-50 rounded-2xl p-4 sm:p-5 border border-slate-200/80">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                    
                    <!-- Origin Node -->
                    <div class="md:col-span-4 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-600 text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-md">
                            <span id="track-origin-code">IDTPP</span>
                        </div>
                        <div class="min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 font-mono block">Pelabuhan Asal</span>
                            <div id="track-origin-name" class="text-xs sm:text-sm font-extrabold text-slate-900 truncate">Port of Tanjung Priok</div>
                            <div id="track-dep-time" class="text-[11px] text-slate-500 font-mono">Berangkat: 12 Hari lalu</div>
                        </div>
                    </div>

                    <!-- Middle Progress Arrow -->
                    <div class="md:col-span-4 flex flex-col items-center justify-center text-center px-2">
                        <div class="flex items-center gap-2 text-xs font-mono font-bold text-emerald-700">
                            <span id="track-current-loc-short" class="truncate max-w-[200px]">Terusan Suez (Mesir)</span>
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        </div>
                        <div class="w-full flex items-center gap-1 my-1">
                            <div class="h-1 flex-1 bg-emerald-500 rounded-full"></div>
                            <div class="w-3 h-3 rounded-full bg-emerald-600 border-2 border-white shadow-xs shrink-0"></div>
                            <div class="h-1 flex-1 bg-slate-200 rounded-full"></div>
                        </div>
                        <span id="track-stage-label" class="text-[10px] text-slate-400 font-mono">Tahap 3 dari 4 • Sedang Berlayar</span>
                    </div>

                    <!-- Destination Node -->
                    <div class="md:col-span-4 flex items-center justify-start md:justify-end gap-3 text-left md:text-right">
                        <div class="min-w-0 order-2 md:order-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 font-mono block">Pelabuhan Tujuan</span>
                            <div id="track-dest-name" class="text-xs sm:text-sm font-extrabold text-slate-900 truncate">Port of Rotterdam</div>
                            <div id="track-arr-time" class="text-[11px] text-emerald-700 font-mono font-bold">Estimasi: 23 Nov 2026</div>
                        </div>
                        <div class="w-10 h-10 rounded-2xl bg-slate-900 text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-md order-1 md:order-2">
                            <span id="track-dest-code">NLRTM</span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Leaflet Radar Map Container -->
            <div class="relative w-full h-[320px] sm:h-[460px] rounded-3xl overflow-hidden shadow-xl border-4 border-white bg-slate-100">
                <div id="public-radar-map" class="w-full h-full z-10"></div>

                <!-- Map Overlay Top-Left: Active Status -->
                <div class="absolute top-3 left-3 z-[500] inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-900/90 text-white backdrop-blur-md border border-white/20 shadow-md font-mono text-[9px] sm:text-[10px] font-bold">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span id="map-radar-active-label">RADAR LIVE OPENSTREETMAP • TELEMETRI AIS AKTIF</span>
                </div>

                <!-- Map Overlay Top-Right: Speed & Telemetry Badges -->
                <div class="absolute top-3 right-3 z-[500] flex items-center gap-1.5 font-mono text-[9px] sm:text-[10px] font-bold">
                    <span id="map-speed-badge" class="px-2.5 py-1 rounded-full bg-white/95 text-emerald-800 shadow-md border border-slate-200">
                        KECEPATAN: 21.4 KTS
                    </span>
                    <span id="map-delay-badge" class="px-2.5 py-1 rounded-full bg-amber-500 text-white shadow-md">
                        TUNDA: +28J
                    </span>
                </div>

                <!-- Map Overlay Bottom: Recenter Button -->
                <div class="absolute bottom-3 right-3 z-[500]">
                    <button type="button" onclick="fitPublicMapRoute()" class="px-3 py-1.5 rounded-xl bg-white/95 hover:bg-white text-slate-800 text-[10px] font-bold font-mono shadow-md border border-slate-200 flex items-center gap-1.5 transition cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                        <span>Fokuskan Seluruh Rute</span>
                    </button>
                </div>
            </div>

            <!-- Telemetry Metrics 4-Cards Grid -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                
                <!-- Metric 1: Posisi Koordinat GPS -->
                <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-4 flex flex-col justify-between">
                    <span class="text-[10px] font-bold uppercase font-mono text-slate-400">Koordinat GPS Terkini</span>
                    <div id="track-gps-coord" class="text-sm font-extrabold text-slate-900 font-mono mt-1">29.93° N, 32.56° E</div>
                    <span id="track-gps-loc" class="text-[11px] text-slate-500 truncate mt-0.5">Suez Anchorage, Mesir</span>
                </div>

                <!-- Metric 2: Speed / Velocity -->
                <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-4 flex flex-col justify-between">
                    <span class="text-[10px] font-bold uppercase font-mono text-slate-400">Kecepatan &amp; Mesin</span>
                    <div id="track-telemetry-speed" class="text-sm font-extrabold text-slate-900 font-mono mt-1">21.4 KTS</div>
                    <span id="track-telemetry-engine" class="text-[11px] text-emerald-600 font-semibold mt-0.5">Cruising Speed Normal</span>
                </div>

                <!-- Metric 3: Cold Chain Reefer / Payload Sensor -->
                <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-4 flex flex-col justify-between">
                    <span class="text-[10px] font-bold uppercase font-mono text-slate-400">Sensor Suhu Reefer</span>
                    <div id="track-telemetry-temp" class="text-sm font-extrabold text-emerald-700 font-mono mt-1">+4.2°C</div>
                    <span id="track-telemetry-hum" class="text-[11px] text-slate-500 mt-0.5">Kelembaban: 62% (Optimal)</span>
                </div>

                <!-- Metric 4: ETA Countdown -->
                <div class="bg-gradient-to-br from-emerald-600 to-emerald-700 text-white rounded-2xl p-4 flex flex-col justify-between shadow-md">
                    <span class="text-[10px] font-bold uppercase font-mono text-emerald-200">Hitung Mundur ETA</span>
                    <div id="track-countdown-timer" class="text-base sm:text-lg font-black font-mono tracking-tight mt-1">15h 42m 00s</div>
                    <span id="track-countdown-date" class="text-[10px] text-emerald-100 mt-0.5 truncate">Tiba: 23 Nov 2026</span>
                </div>

            </div>

            <!-- 4-Stage Voyage Milestones (Horizontal Swipe on Mobile, 4-Cols Grid on Desktop) -->
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-extrabold text-slate-900 uppercase font-mono tracking-wider">Tahapan Koridor Pelayaran</h3>
                    <span class="text-[10px] text-slate-400 font-mono sm:hidden">Swipe tahapan &rarr;</span>
                </div>
                <div id="track-milestones-container" class="flex sm:grid sm:grid-cols-4 gap-3 overflow-x-auto snap-x snap-mandatory scrollbar-none pb-2 sm:pb-0 -mx-2 px-2 sm:mx-0 sm:px-0">
                    <!-- Populated dynamically by JavaScript -->
                </div>
            </div>

            <!-- Cargo Item & Consignee Summary -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <div>
                    <span class="text-[10px] font-bold uppercase font-mono text-slate-400 block">Manifest Kargo &amp; Penerima</span>
                    <span id="track-manifest-text" class="font-bold text-slate-800">Cold-Chain Pharma &amp; Exotic Seafood • 31,900 KG</span>
                    <span id="track-consignee-text" class="text-slate-500 block text-[11px]">Penerima: PT Samudera Logistik Mitra</span>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" onclick="copyTrackingCode()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition flex items-center gap-1.5 cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        <span>Salin Resi</span>
                    </button>
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs rounded-xl shadow-sm transition flex items-center gap-1.5">
                        <span>Buka Control Room</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>

        </section>

        <!-- 2. POPULAR STRATEGIC CORRIDORS -->
        <section id="corridors" class="space-y-6 scroll-mt-24">
            
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 sm:gap-4">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Strategic Global Corridors
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">
                        High-density multimodal lanes connecting Southeast Asia to European &amp; American trade hubs.
                    </p>
                </div>
                <div class="flex items-center gap-2.5">
                    <!-- Mobile Swipe Indicator -->
                    <div class="flex items-center gap-1.5 md:hidden text-[10px] font-mono font-bold text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">
                        <svg class="w-3.5 h-3.5 text-emerald-600 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        <span>Swipe koridor &rarr;</span>
                    </div>
                    <a href="{{ route('locations.index') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1.5 whitespace-nowrap">
                        <span>View all terminal nodes</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

            <!-- Swipeable Corridor Cards Container (Horizontal Swipe on Mobile, 3-Cols Grid on Desktop) -->
            <div class="flex md:grid md:grid-cols-3 gap-5 overflow-x-auto md:overflow-visible pb-4 md:pb-0 snap-x snap-mandatory scrollbar-none -mx-4 px-4 sm:mx-0 sm:px-0">
                
                <!-- Corridor 1: Tanjung Priok -->
                <div class="w-[82vw] sm:w-[320px] md:w-auto shrink-0 snap-center bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col group">
                    <div class="relative h-48 overflow-hidden">
                        <img src="/images/corridor-jakarta.jpg" alt="Port of Tanjung Priok" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-slate-900/80 text-white font-mono text-[10px] font-bold backdrop-blur-sm">
                            IDTPP
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-600 font-mono">Origin Terminal</div>
                            <h3 class="text-base font-extrabold text-slate-900">Port of Tanjung Priok</h3>
                            <p class="text-xs text-slate-500 mt-1">Jakarta Hub • 4,200 TEU automated container handling capacity daily.</p>
                        </div>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs">
                            <span class="text-slate-500 font-mono">Sea Corridor Origin</span>
                            <button type="button" onclick="quickTrack('AT-2026-B8910')" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold rounded-xl transition cursor-pointer">
                                Track Lane &rarr;
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Corridor 2: Singapore Transshipment Hub -->
                <div class="w-[82vw] sm:w-[320px] md:w-auto shrink-0 snap-center bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col group">
                    <div class="relative h-48 overflow-hidden">
                        <img src="/images/corridor-singapore.jpg" alt="Singapore Port & Airport" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-slate-900/80 text-white font-mono text-[10px] font-bold backdrop-blur-sm">
                            SGSIN
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-600 font-mono">Transshipment Node</div>
                            <h3 class="text-base font-extrabold text-slate-900">Port of Singapore (PSA)</h3>
                            <p class="text-xs text-slate-500 mt-1">Changi &amp; Pasir Panjang • Multimodal ocean-to-air cross-docking junction.</p>
                        </div>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs">
                            <span class="text-slate-500 font-mono">Sea + Air Gateway</span>
                            <button type="button" onclick="quickTrack('AT-2026-A1042')" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold rounded-xl transition cursor-pointer">
                                Track Lane &rarr;
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Corridor 3: Port of Rotterdam -->
                <div class="w-[82vw] sm:w-[320px] md:w-auto shrink-0 snap-center bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col group">
                    <div class="relative h-48 overflow-hidden">
                        <img src="/images/corridor-rotterdam.jpg" alt="Port of Rotterdam" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-slate-900/80 text-white font-mono text-[10px] font-bold backdrop-blur-sm">
                            NLRTM
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-600 font-mono">Destination Europort</div>
                            <h3 class="text-base font-extrabold text-slate-900">Port of Rotterdam</h3>
                            <p class="text-xs text-slate-500 mt-1">Europort Terminal 4 • Autonomous berthing &amp; European hinterland rail connectivity.</p>
                        </div>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs">
                            <span class="text-slate-500 font-mono">European Terminal</span>
                            <button type="button" onclick="quickTrack('AT-2026-B8910')" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold rounded-xl transition cursor-pointer">
                                Track Lane &rarr;
                            </button>
                        </div>
                    </div>
                </div>

            </div>

        </section>

        <!-- 4. LOGISTICS PROCESS MADE SIMPLE -->
        <section id="features" class="space-y-8 py-4 scroll-mt-24">
            
            <div class="text-center max-w-2xl mx-auto space-y-2">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Global Cargo Visibility Made Simple!
                </h2>
                <p class="text-xs sm:text-sm text-slate-500">
                    Transparent, milestone-validated consignment tracking from loading dock to final consignee signature.
                </p>
                <div class="flex items-center justify-center gap-1.5 md:hidden text-[10px] font-mono font-bold text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200 w-fit mx-auto mt-2">
                    <svg class="w-3.5 h-3.5 text-emerald-600 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    <span>Swipe tahapan ke samping &rarr;</span>
                </div>
            </div>

            <!-- Swipeable 3 Steps Container (Horizontal Swipe on Mobile, 3-Cols Grid on Desktop) -->
            <div class="flex md:grid md:grid-cols-3 gap-5 items-stretch overflow-x-auto md:overflow-visible pb-4 md:pb-0 snap-x snap-mandatory scrollbar-none -mx-4 px-4 sm:mx-0 sm:px-0">
                
                <!-- Step 1 -->
                <div class="w-[82vw] sm:w-[320px] md:w-auto shrink-0 snap-center bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-md transition">
                    <div class="space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase font-mono text-slate-400">Step 01</span>
                            <h3 class="text-base font-extrabold text-slate-900">Waybill &amp; Manifest Booking</h3>
                            <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                                Automated consignment issuance with standard readable waybills, itemized cargo manifests, and cold chain temperature thresholds.
                            </p>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-slate-100 text-xs font-bold text-emerald-600">
                        Immutable Audit Logging &rarr;
                    </div>
                </div>

                <!-- Step 2 (Highlighted Emerald card) -->
                <div class="w-[82vw] sm:w-[320px] md:w-auto shrink-0 snap-center bg-gradient-to-br from-emerald-600 to-emerald-700 text-white rounded-3xl p-6 shadow-xl flex flex-col justify-between transform md:-translate-y-2">
                    <div class="space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase font-mono text-emerald-200">Step 02 • Core Feature</span>
                            <h3 class="text-base font-extrabold text-white">Live GIS Radar &amp; Telemetry</h3>
                            <p class="text-xs text-emerald-100 mt-2 leading-relaxed">
                                Interactive OpenStreetMap radar tracking with maritime AIS coordinates, air ADS-B altitude &amp; speed, and voyage milestone progress.
                            </p>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-white/20">
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-xs font-bold text-white bg-white/20 hover:bg-white/30 px-4 py-2 rounded-xl transition">
                            <span>Open Radar Control Room</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="w-[82vw] sm:w-[320px] md:w-auto shrink-0 snap-center bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-md transition">
                    <div class="space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase font-mono text-slate-400">Step 03</span>
                            <h3 class="text-base font-extrabold text-slate-900">Incident Desk &amp; Resolution</h3>
                            <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                                Rapid deviation detection, high-severity weather rerouting flags, and structured operational case investigation workflows.
                            </p>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-slate-100 text-xs font-bold text-emerald-600">
                        Operational Transparency &rarr;
                    </div>
                </div>

            </div>

        </section>

        <!-- 5. CALL TO ACTION BANNER -->
        <section class="bg-gradient-to-r from-slate-900 via-slate-800 to-emerald-950 text-white rounded-[2.5rem] p-8 sm:p-12 lg:p-16 shadow-xl relative overflow-hidden">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
                
                <div class="lg:col-span-7 space-y-4">
                    <span class="px-3 py-1 bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 rounded-full font-mono text-[10px] font-bold tracking-widest uppercase">
                        UNIFIED SUPPLY CHAIN VISIBILITY
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight">
                        UNLEASH GLOBAL LOGISTICS PRECISION WITH VECTOR
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-xl">
                        Built for modern supply chain operators, ocean lines, and air cargo forwarders. Experience the live control room with zero configuration.
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-4">
                        <a href="{{ route('dashboard') }}" class="px-6 py-3 bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs rounded-xl shadow transition flex items-center gap-2">
                            <span>Launch Control Room</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <a href="{{ route('register') }}" class="px-6 py-3 bg-white/10 hover:bg-white/20 text-white font-bold text-xs rounded-xl border border-white/20 transition">
                            Create Account
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 flex justify-center">
                    <div class="bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/15 text-xs font-mono space-y-3 w-full max-w-sm shadow-2xl">
                        <div class="flex items-center justify-between border-b border-white/10 pb-2">
                            <span class="text-slate-400">TELEMETRY ENGINE</span>
                            <span class="text-emerald-400 font-bold">ONLINE 100%</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-300">Monitored Vessels</span>
                            <span class="font-bold text-white">9 Maritime Carriers</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-300">Air Express Flights</span>
                            <span class="font-bold text-white">3 Daily Linehauls</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-300">Average ETA Deviation</span>
                            <span class="font-bold text-emerald-300">&lt; 1.2 Hours</span>
                        </div>
                        <div class="pt-2 border-t border-white/10 text-[10px] text-slate-400">
                            Integrated with Leaflet.js &amp; OpenStreetMap tiles
                        </div>
                    </div>
                </div>

            </div>

        </section>

        <!-- 6. PARTNER ALLIANCES RIBBON (Placed at bottom, right above footer) -->
        <section class="py-6 border-t border-slate-200/80">
            @include('partials.carrier-alliances')
        </section>

    </main>

    <!-- Footer with (C) Copyright Circle -->
    <footer class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
        <div class="flex items-center gap-2">
            <img src="/images/vector-logo-icon.png" alt="Vector Logo" class="w-5 h-5 object-contain">
            <span class="font-bold text-slate-700">Vector CargoTrace &copy; 2026.</span>
            <span>Global Shipment Visibility &amp; Radar Tracking.</span>
        </div>
        <div class="flex items-center gap-4 text-xs font-medium text-slate-600">
            <a href="{{ route('dashboard') }}" class="hover:text-emerald-600">Control Room</a>
            <a href="{{ route('shipments.index') }}" class="hover:text-emerald-600">Consignments</a>
            <a href="{{ route('login') }}" class="hover:text-emerald-600">Sign In</a>
        </div>
    </footer>

    <script>
        function openLandingMenu() {
            const drawer = document.getElementById('landing-nav-drawer');
            const backdrop = document.getElementById('landing-nav-backdrop');
            if (drawer && backdrop) {
                backdrop.classList.remove('hidden');
                setTimeout(() => {
                    drawer.classList.remove('-translate-x-full');
                }, 10);
                document.body.classList.add('overflow-hidden');
            }
        }

        function closeLandingMenu() {
            const drawer = document.getElementById('landing-nav-drawer');
            const backdrop = document.getElementById('landing-nav-backdrop');
            if (drawer && backdrop) {
                drawer.classList.add('-translate-x-full');
                setTimeout(() => {
                    backdrop.classList.add('hidden');
                }, 300);
                document.body.classList.remove('overflow-hidden');
            }
        }

        function toggleLandingMenu() {
            const drawer = document.getElementById('landing-nav-drawer');
            if (drawer && drawer.classList.contains('-translate-x-full')) {
                openLandingMenu();
            } else {
                closeLandingMenu();
            }
        }

        // ==========================================
        // INSTANT PUBLIC RADAR TRACKING LOGIC (NO LOGIN NEEDED)
        // ==========================================
        let publicMap = null;
        let publicRouteLayers = [];
        let countdownInterval = null;

        function fitPublicMapRoute() {
            if (publicMap && window.currentRoutePoints && window.currentRoutePoints.length > 0) {
                publicMap.fitBounds(window.currentRoutePoints, { padding: [45, 45] });
            }
        }

        function closeTrackingPanel() {
            const panel = document.getElementById('public-tracking-panel');
            if (panel) panel.classList.add('hidden');
            const errorAlert = document.getElementById('tracking-error-alert');
            if (errorAlert) errorAlert.classList.add('hidden');
            if (countdownInterval) clearInterval(countdownInterval);
        }

        function copyTrackingCode() {
            const el = document.getElementById('track-shipment-number');
            if (!el) return;
            const code = el.innerText.trim();
            if (navigator.clipboard) {
                navigator.clipboard.writeText(code).then(() => {
                    alert(`Nomor resi ${code} berhasil disalin ke clipboard!`);
                });
            } else {
                alert(`Nomor resi: ${code}`);
            }
        }

        function quickTrack(code) {
            const input = document.getElementById('public-tracking-input');
            if (input) input.value = code;
            submitPublicTracking(code);
        }

        function submitPublicTracking(customCode = null) {
            const input = document.getElementById('public-tracking-input');
            const code = (customCode || (input ? input.value : '')).trim();

            if (!code) {
                if (input) input.focus();
                return;
            }

            const btnText = document.getElementById('public-tracking-btn-text');
            const btnIcon = document.getElementById('public-tracking-btn-icon');
            const btnSpinner = document.getElementById('public-tracking-btn-spinner');
            const errorAlert = document.getElementById('tracking-error-alert');
            const errorText = document.getElementById('tracking-error-text');

            // Show loading state
            if (btnText) btnText.innerText = 'Mencari Radar...';
            if (btnIcon) btnIcon.classList.add('hidden');
            if (btnSpinner) btnSpinner.classList.remove('hidden');
            if (errorAlert) errorAlert.classList.add('hidden');

            fetch('/api/public/track/' + encodeURIComponent(code))
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(data => { throw new Error(data.message || 'Resi tidak ditemukan.'); });
                    }
                    return response.json();
                })
                .then(res => {
                    if (!res.success || !res.shipment) {
                        throw new Error(res.message || 'Data resi tidak valid.');
                    }
                    renderTrackingResults(res.shipment);
                })
                .catch(err => {
                    if (errorAlert && errorText) {
                        errorText.innerText = err.message || 'Resi tidak ditemukan dalam radar pelacakan.';
                        errorAlert.classList.remove('hidden');
                        errorAlert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
                    const panel = document.getElementById('public-tracking-panel');
                    if (panel) panel.classList.add('hidden');
                })
                .finally(() => {
                    if (btnText) btnText.innerText = 'Lacak Konsinyasi';
                    if (btnIcon) btnIcon.classList.remove('hidden');
                    if (btnSpinner) btnSpinner.classList.add('hidden');
                });
        }

        function renderTrackingResults(data) {
            const panel = document.getElementById('public-tracking-panel');
            const errorAlert = document.getElementById('tracking-error-alert');
            if (errorAlert) errorAlert.classList.add('hidden');
            if (!panel) return;

            // Header Info
            document.getElementById('track-shipment-number').innerText = data.shipment_number;
            document.getElementById('track-mode-badge').innerText = (data.transport_mode === 'AIR' ? 'ADS-B TELEMETRI UDARA AKTIF' : 'AIS TELEMETRI MARITIM AKTIF');
            document.getElementById('track-carrier-vessel').innerText = `${data.carrier.name} • ${data.vessel_or_flight}`;

            // Status Badge
            const statusPill = document.getElementById('track-status-pill');
            statusPill.innerText = data.status_label;
            if (data.status === 'IN_TRANSIT' || data.status === 'IN_FLIGHT') {
                statusPill.className = 'px-3 py-1.5 rounded-full text-xs font-bold font-mono bg-emerald-100 text-emerald-800 border border-emerald-300';
            } else {
                statusPill.className = 'px-3 py-1.5 rounded-full text-xs font-bold font-mono bg-cyan-100 text-cyan-800 border border-cyan-300';
            }

            // Delay Badge
            const delayPill = document.getElementById('track-delay-pill');
            if (data.delay_hours > 0) {
                delayPill.innerText = `TUNDA: +${data.delay_hours}J`;
                delayPill.className = 'px-3 py-1.5 rounded-full text-xs font-bold font-mono bg-amber-100 text-amber-800 border border-amber-300';
            } else {
                delayPill.innerText = 'TEPAT WAKTU';
                delayPill.className = 'px-3 py-1.5 rounded-full text-xs font-bold font-mono bg-emerald-100 text-emerald-800 border border-emerald-300';
            }

            // Route Strip
            document.getElementById('track-origin-code').innerText = data.origin.code;
            document.getElementById('track-origin-name').innerText = data.origin.name;
            document.getElementById('track-dep-time').innerText = `Berangkat: ${data.actual_departure || data.expected_departure}`;

            document.getElementById('track-dest-code').innerText = data.destination.code;
            document.getElementById('track-dest-name').innerText = data.destination.name;
            document.getElementById('track-arr-time').innerText = `Estimasi: ${data.estimated_arrival}`;

            document.getElementById('track-current-loc-short').innerText = data.current_position.location_name;
            document.getElementById('track-stage-label').innerText = `Tahap ${data.current_stage} dari ${data.total_stages} • ${data.status_label}`;

            // Overlays on map
            document.getElementById('map-radar-active-label').innerText = (data.transport_mode === 'AIR' ? 'RADAR LIVE OPENSTREETMAP • TELEMETRI ADS-B AKTIF' : 'RADAR LIVE OPENSTREETMAP • TELEMETRI AIS AKTIF');
            document.getElementById('map-speed-badge').innerText = (data.transport_mode === 'AIR' ? `UDARA: ${data.air_speed_kts} KTS` : `LAUT: ${data.air_speed_kts} KTS`);
            document.getElementById('map-delay-badge').innerText = (data.delay_hours > 0 ? `TUNDA: +${data.delay_hours}J` : 'TEPAT WAKTU');

            // 4 Metrics
            const lat = Number(data.current_position.latitude).toFixed(2);
            const lng = Number(data.current_position.longitude).toFixed(2);
            document.getElementById('track-gps-coord').innerText = `${Math.abs(lat)}° ${lat >= 0 ? 'U' : 'S'}, ${Math.abs(lng)}° ${lng >= 0 ? 'T' : 'B'}`;
            document.getElementById('track-gps-loc').innerText = data.current_position.location_name;

            document.getElementById('track-telemetry-speed').innerText = `${data.air_speed_kts} KTS`;
            document.getElementById('track-telemetry-engine').innerText = (data.transport_mode === 'AIR' ? `Jelajah ${Number(data.air_altitude_ft).toLocaleString()} FT` : 'Cruising Speed Normal');

            if (data.temperature_celsius !== null && data.temperature_celsius !== undefined) {
                document.getElementById('track-telemetry-temp').innerText = `${data.temperature_celsius > 0 ? '+' : ''}${data.temperature_celsius}°C`;
                document.getElementById('track-telemetry-hum').innerText = `Kelembaban: ${data.humidity_pct || 62}% (Reefer)`;
            } else {
                document.getElementById('track-telemetry-temp').innerText = 'Kargo Standar';
                document.getElementById('track-telemetry-hum').innerText = 'Ambient Dry Cargo';
            }

            document.getElementById('track-countdown-date').innerText = `Tiba: ${data.estimated_arrival}`;

            // Start countdown timer
            startCountdown(data.estimated_arrival_iso);

            // Milestones Render
            const milestonesBox = document.getElementById('track-milestones-container');
            if (milestonesBox && data.milestones) {
                milestonesBox.innerHTML = data.milestones.map(m => {
                    const isCompleted = m.status === 'completed';
                    const isActive = m.status === 'active';
                    const cardBg = isActive 
                        ? 'bg-emerald-50 border-2 border-emerald-500 shadow-sm' 
                        : (isCompleted ? 'bg-slate-50 border border-slate-200/90' : 'bg-slate-50/60 border border-slate-200/60 opacity-60');
                    const badgeColor = isActive 
                        ? 'text-emerald-700 font-bold' 
                        : (isCompleted ? 'text-emerald-600 font-semibold' : 'text-slate-400');
                    return `
                        <div class="w-[72vw] sm:w-auto shrink-0 snap-center ${cardBg} rounded-2xl p-3.5 flex flex-col justify-between">
                            <div>
                                <span class="text-[9px] text-slate-400 uppercase font-mono block">${m.title}</span>
                                <span class="text-xs font-bold text-slate-900 block mt-0.5 truncate">${m.node}</span>
                                <p class="text-[10px] text-slate-500 mt-1 leading-snug line-clamp-2">${m.detail}</p>
                            </div>
                            <span class="text-[10px] font-mono mt-2 ${badgeColor}">${m.badge}</span>
                        </div>
                    `;
                }).join('');
            }

            // Cargo Item & Consignee Summary
            if (data.items && data.items.length > 0) {
                const item = data.items[0];
                document.getElementById('track-manifest-text').innerText = `${item.item_name} • ${item.weight_kg ? Number(item.weight_kg).toLocaleString() + ' KG' : ''}`;
            }
            document.getElementById('track-consignee-text').innerText = `Penerima: ${data.consignee_name} (${data.origin.city} ➔ ${data.destination.city})`;

            // Unhide Panel
            panel.classList.remove('hidden');

            // Initialize or Refresh Leaflet Radar Map
            setTimeout(() => {
                initOrUpdatePublicMap(data);
                panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 60);
        }

        function initOrUpdatePublicMap(data) {
            const mapEl = document.getElementById('public-radar-map');
            if (!mapEl) return;

            if (!publicMap) {
                publicMap = L.map('public-radar-map', {
                    zoomControl: true,
                    attributionControl: true
                }).setView([data.current_position.latitude, data.current_position.longitude], 4);

                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                }).addTo(publicMap);
            }

            // Remove existing route layers
            publicRouteLayers.forEach(l => publicMap.removeLayer(l));
            publicRouteLayers = [];

            const isAir = (data.transport_mode === 'AIR');
            const allPts = (data.route.all_points && data.route.all_points.length > 0)
                ? data.route.all_points
                : [
                    [data.origin.latitude, data.origin.longitude],
                    [data.destination.latitude, data.destination.longitude]
                ];

            const originCoord = allPts[0];
            const destCoord = allPts[allPts.length - 1];
            const liveCoord = [
                data.route.current_lat !== undefined ? data.route.current_lat : data.current_position.latitude,
                data.route.current_lng !== undefined ? data.route.current_lng : data.current_position.longitude
            ];

            // 1. Origin Marker Pin
            const originIcon = L.divIcon({
                className: 'custom-origin-pin',
                html: `<div class="w-8 h-8 rounded-full bg-emerald-700 border-2 border-white shadow-xl flex items-center justify-center text-white font-mono text-[9px] font-bold transform -translate-x-1/2 -translate-y-1/2">
                    ${data.origin.code}
                </div>`,
                iconSize: [0, 0]
            });
            const originMarker = L.marker(originCoord, { icon: originIcon })
                .addTo(publicMap)
                .bindPopup(`<b>Pelabuhan Asal:</b><br>${data.origin.name} (${data.origin.code})<br><small>Berangkat: ${data.actual_departure || data.expected_departure}</small>`);
            publicRouteLayers.push(originMarker);

            // 2. Destination Marker Pin
            const destIcon = L.divIcon({
                className: 'custom-dest-pin',
                html: `<div class="w-8 h-8 rounded-full bg-slate-900 border-2 border-white shadow-xl flex items-center justify-center text-white font-mono text-[9px] font-bold transform -translate-x-1/2 -translate-y-1/2">
                    ${data.destination.code}
                </div>`,
                iconSize: [0, 0]
            });
            const destMarker = L.marker(destCoord, { icon: destIcon })
                .addTo(publicMap)
                .bindPopup(`<b>Pelabuhan Tujuan:</b><br>${data.destination.name} (${data.destination.code})<br><small>Estimasi Tiba: ${data.estimated_arrival}</small>`);
            publicRouteLayers.push(destMarker);

            // 3. Live Vessel or Airplane Marker
            const vesselHtml = isAir
                ? `<div class="radar-pulse-dot w-10 h-10 rounded-full bg-emerald-500 border-2 border-white shadow-2xl flex items-center justify-center text-white transform -translate-x-1/2 -translate-y-1/2">
                     <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                   </div>`
                : `<div class="radar-pulse-dot w-10 h-10 rounded-full bg-emerald-600 border-2 border-white shadow-2xl flex items-center justify-center text-white transform -translate-x-1/2 -translate-y-1/2">
                     <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M1 16l3.5 5h14.5l3-5H1z"/><rect x="4" y="11" width="3" height="4" rx="0.5"/><rect x="8" y="11" width="3" height="4" rx="0.5"/><rect x="12" y="11" width="3" height="4" rx="0.5"/><path d="M16.5 9h3.5v6h-3.5V9zm.5-3h1.5v2H17V6z"/></svg>
                   </div>`;

            const liveIcon = L.divIcon({
                className: 'custom-live-telemetry-pin',
                html: vesselHtml,
                iconSize: [0, 0]
            });
            const liveMarker = L.marker(liveCoord, { icon: liveIcon })
                .addTo(publicMap)
                .bindPopup(`<b>Posisi Real-Time:</b><br>${data.vessel_or_flight}<br><b>${data.current_position.location_name}</b><br><small>Kecepatan: ${data.air_speed_kts} Kts</small>`)
                .openPopup();
            publicRouteLayers.push(liveMarker);

            // 4. Completed Route Polyline (Solid Emerald)
            if (data.route.completed_route && data.route.completed_route.length > 0) {
                const completedLine = L.polyline(data.route.completed_route, {
                    color: '#059669',
                    weight: 4,
                    opacity: 0.95,
                    smoothFactor: 1
                }).addTo(publicMap);
                publicRouteLayers.push(completedLine);
            }

            // 5. Remaining Route Polyline (Dashed Cyan / Amber)
            if (data.route.remaining_route && data.route.remaining_route.length > 0) {
                const remainingLine = L.polyline(data.route.remaining_route, {
                    color: (data.delay_hours > 0 ? '#d97706' : '#0284c7'),
                    weight: 3,
                    dashArray: '6, 8',
                    opacity: 0.85,
                    smoothFactor: 1
                }).addTo(publicMap);
                publicRouteLayers.push(remainingLine);
            }

            // Fit map bounds to whole corridor
            window.currentRoutePoints = allPts;
            publicMap.invalidateSize();
            publicMap.fitBounds(allPts, { padding: [50, 50] });
        }

        function startCountdown(isoString) {
            if (countdownInterval) clearInterval(countdownInterval);
            if (!isoString) return;

            function update() {
                const target = new Date(isoString).getTime();
                const now = new Date().getTime();
                const diff = target - now;

                const el = document.getElementById('track-countdown-timer');
                if (!el) return;

                if (diff <= 0) {
                    el.innerText = 'Tiba di Pelabuhan';
                    return;
                }

                const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((diff % (1000 * 60)) / 1000);

                if (days > 0) {
                    el.innerText = `${days}h ${hours}j ${minutes}m ${seconds}d`;
                } else {
                    el.innerText = `${hours}j ${minutes}m ${seconds}d`;
                }
            }

            update();
            countdownInterval = setInterval(update, 1000);
        }

        // Auto-run if search parameter passed in URL or controller
        document.addEventListener('DOMContentLoaded', () => {
            const urlParams = new URLSearchParams(window.location.search);
            const searchParam = urlParams.get('search') || urlParams.get('code');
            const initialInput = document.getElementById('public-tracking-input');
            const targetCode = searchParam || (initialInput ? initialInput.value : '');
            
            if (targetCode && targetCode.trim()) {
                submitPublicTracking(targetCode.trim());
            }
        });
    </script>

    </body>
</html>
