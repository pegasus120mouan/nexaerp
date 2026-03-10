<header class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100 transition-all duration-300" x-data="{ scrolled: false }" @scroll.window="scrolled = window.scrollY > 20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center justify-between h-20">
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <img src="{{ asset('images/logo/logo.png') }}" alt="NexaERP" class="h-[200px] w-auto">
            </a>

            <div class="hidden lg:flex items-center gap-1">
                <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button class="flex items-center gap-1.5 px-4 py-2 text-gray-700 hover:text-[#00a0e3] font-medium transition-colors rounded-lg hover:bg-gray-50">
                        Solutions
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2" class="absolute top-full left-0 mt-2 w-72 bg-white rounded-2xl shadow-xl shadow-gray-200/50 border border-gray-100 p-2 grid gap-1" style="display: none;">
                        <a href="{{ url('/features') }}#facturation" class="flex items-start gap-3 p-3 rounded-xl hover:bg-gradient-to-r hover:from-[#e6f7fc] hover:to-[#f0f9e6] transition-colors group/item">
                            <div class="w-10 h-10 bg-[#e6f7fc] rounded-lg flex items-center justify-center text-[#00a0e3] group-hover/item:bg-[#00a0e3] group-hover/item:text-white transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900">Facturation</div>
                                <div class="text-sm text-gray-500">Devis, factures, paiements</div>
                            </div>
                        </a>
                        <a href="{{ url('/features') }}#inventaire" class="flex items-start gap-3 p-3 rounded-xl hover:bg-gradient-to-r hover:from-[#e6f7fc] hover:to-[#f0f9e6] transition-colors group/item">
                            <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600 group-hover/item:bg-emerald-600 group-hover/item:text-white transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900">Inventaire</div>
                                <div class="text-sm text-gray-500">Stocks, entrepôts, mouvements</div>
                            </div>
                        </a>
                        <a href="{{ url('/features') }}#achats" class="flex items-start gap-3 p-3 rounded-xl hover:bg-gradient-to-r hover:from-[#e6f7fc] hover:to-[#f0f9e6] transition-colors group/item">
                            <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center text-amber-600 group-hover/item:bg-amber-600 group-hover/item:text-white transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900">Achats</div>
                                <div class="text-sm text-gray-500">Fournisseurs, commandes, réceptions</div>
                            </div>
                        </a>
                        <a href="{{ url('/features') }}#crm" class="flex items-start gap-3 p-3 rounded-xl hover:bg-gradient-to-r hover:from-[#e6f7fc] hover:to-[#f0f9e6] transition-colors group/item">
                            <div class="w-10 h-10 bg-rose-100 rounded-lg flex items-center justify-center text-rose-600 group-hover/item:bg-rose-600 group-hover/item:text-white transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900">CRM</div>
                                <div class="text-sm text-gray-500">Clients, prospects, pipeline</div>
                            </div>
                        </a>
                    </div>
                </div>

                <a href="{{ url('/features') }}" class="px-4 py-2 text-gray-700 hover:text-[#00a0e3] font-medium transition-colors rounded-lg hover:bg-gray-50">Fonctionnalités</a>
                <a href="{{ url('/pricing') }}" class="px-4 py-2 text-gray-700 hover:text-[#00a0e3] font-medium transition-colors rounded-lg hover:bg-gray-50">Tarifs</a>
                <a href="{{ url('/contact') }}" class="px-4 py-2 text-gray-700 hover:text-[#00a0e3] font-medium transition-colors rounded-lg hover:bg-gray-50">Contact</a>
            </div>

            <div class="hidden lg:flex items-center gap-3">
                <a href="#" class="px-5 py-2.5 text-gray-700 hover:text-[#00a0e3] font-medium transition-colors">
                    Connexion
                </a>
                <a href="{{ url('/demo') }}" class="px-6 py-2.5 bg-gradient-to-r from-[#1e3a5f] to-[#00a0e3] text-white font-semibold rounded-xl shadow-lg shadow-[#1e3a5f]/30 hover:shadow-[#00a0e3]/50 hover:scale-105 transition-all duration-300">
                    Demander une démo
                </a>
            </div>

            <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden p-2 rounded-lg hover:bg-gray-100 transition-colors">
                <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </nav>
    </div>

    <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4" class="lg:hidden bg-white border-t border-gray-100 shadow-xl" style="display: none;">
        <div class="max-w-7xl mx-auto px-4 py-6 space-y-4">
            <a href="{{ url('/features') }}" class="block px-4 py-3 text-gray-700 hover:text-[#00a0e3] hover:bg-gray-50 rounded-xl font-medium transition-colors">Fonctionnalités</a>
            <a href="{{ url('/pricing') }}" class="block px-4 py-3 text-gray-700 hover:text-[#00a0e3] hover:bg-gray-50 rounded-xl font-medium transition-colors">Tarifs</a>
            <a href="{{ url('/contact') }}" class="block px-4 py-3 text-gray-700 hover:text-[#00a0e3] hover:bg-gray-50 rounded-xl font-medium transition-colors">Contact</a>
            <hr class="border-gray-100">
            <a href="#" class="block px-4 py-3 text-gray-700 hover:text-[#00a0e3] hover:bg-gray-50 rounded-xl font-medium transition-colors">Connexion</a>
            <a href="{{ url('/demo') }}" class="block px-4 py-3 bg-gradient-to-r from-[#1e3a5f] to-[#00a0e3] text-white text-center font-semibold rounded-xl">Demander une démo</a>
        </div>
    </div>
</header>

<div class="h-20"></div>
