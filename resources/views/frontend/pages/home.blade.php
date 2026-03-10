@extends('frontend.layouts.app')

@section('title', 'NexaERP - ERP Cloud Complet pour PME Africaines')
@section('description', 'NexaERP est un ERP cloud tout-en-un : Ventes, Achats, Inventaire, Comptabilité, CRM, Facturation. La solution de gestion complète pour les entreprises africaines.')

@section('content')
    <section class="relative min-h-[90vh] flex items-center overflow-hidden bg-gradient-to-br from-slate-50 via-white to-[#e6f7fc]">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-20 right-20 w-72 h-72 bg-[#80d9f2] rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
            <div class="absolute top-40 left-20 w-72 h-72 bg-[#7ab929]/30 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
            <div class="absolute bottom-20 right-40 w-72 h-72 bg-[#f7941d]/30 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-[#e6f7fc] text-[#1e3a5f] rounded-full text-sm font-medium">
                        <span class="w-2 h-2 bg-[#00a0e3] rounded-full animate-pulse"></span>
                        ERP Cloud tout-en-un
                    </div>
                    
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight">
                        Gérez toute votre
                        <span class="bg-gradient-to-r from-[#1e3a5f] to-[#00a0e3] bg-clip-text text-transparent">entreprise</span>
                        en un seul endroit
                    </h1>
                    
                    <p class="text-xl text-gray-600 leading-relaxed max-w-xl">
                        NexaERP est un ERP cloud complet et modulaire : Ventes, Achats, Inventaire, Comptabilité, CRM, Facturation. Tout ce dont votre entreprise a besoin pour croître.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ url('/demo') }}" class="px-8 py-4 bg-gradient-to-r from-[#1e3a5f] to-[#00a0e3] text-white font-semibold rounded-xl shadow-lg shadow-[#1e3a5f]/30 hover:shadow-[#00a0e3]/50 hover:scale-105 transition-all duration-300 text-center">
                            Demander une démo
                        </a>
                        <a href="{{ url('/features') }}" class="px-8 py-4 bg-white border-2 border-gray-200 text-gray-700 font-semibold rounded-xl hover:border-[#00a0e3] hover:text-[#00a0e3] transition-all duration-300 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Voir les fonctionnalités
                        </a>
                    </div>
                    
                    <div class="flex items-center gap-8 pt-4">
                        <div class="flex -space-x-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#1e3a5f] to-[#00a0e3] border-2 border-white flex items-center justify-center text-white text-xs font-bold">JD</div>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-emerald-400 to-teal-400 border-2 border-white flex items-center justify-center text-white text-xs font-bold">AM</div>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-400 to-orange-400 border-2 border-white flex items-center justify-center text-white text-xs font-bold">SK</div>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-rose-400 to-pink-400 border-2 border-white flex items-center justify-center text-white text-xs font-bold">+99</div>
                        </div>
                        <div class="text-sm text-gray-600">
                            <span class="font-semibold text-gray-900">+100 entreprises</span> nous font confiance
                        </div>
                    </div>
                </div>

                <div class="relative hidden lg:block">
                    <div class="relative">
                        <div class="absolute inset-0 bg-gradient-to-r from-[#1e3a5f] to-[#00a0e3] rounded-3xl transform rotate-3 scale-105 opacity-10"></div>
                        <div class="relative bg-white rounded-3xl shadow-2xl shadow-gray-200/50 p-6 border border-gray-100">
                            <div class="flex items-center gap-2 mb-4">
                                <div class="w-3 h-3 rounded-full bg-red-400"></div>
                                <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                                <div class="w-3 h-3 rounded-full bg-emerald-400"></div>
                            </div>
                            <div class="space-y-4">
                                <div class="h-8 bg-gradient-to-r from-[#e6f7fc] to-[#f0f9e6] rounded-lg w-3/4"></div>
                                <div class="grid grid-cols-3 gap-4">
                                    <div class="h-24 bg-[#e6f7fc] rounded-xl p-4">
                                        <div class="w-8 h-8 bg-[#00a0e3] rounded-lg mb-2"></div>
                                        <div class="h-2 bg-[#80d9f2] rounded w-full"></div>
                                    </div>
                                    <div class="h-24 bg-emerald-50 rounded-xl p-4">
                                        <div class="w-8 h-8 bg-emerald-500 rounded-lg mb-2"></div>
                                        <div class="h-2 bg-emerald-200 rounded w-full"></div>
                                    </div>
                                    <div class="h-24 bg-amber-50 rounded-xl p-4">
                                        <div class="w-8 h-8 bg-amber-500 rounded-lg mb-2"></div>
                                        <div class="h-2 bg-amber-200 rounded w-full"></div>
                                    </div>
                                </div>
                                <div class="h-32 bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white border-y border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-12">
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-[#1e3a5f] to-[#00a0e3] bg-clip-text text-transparent">500K+</div>
                    <div class="text-gray-600 mt-2">Factures générées</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-[#1e3a5f] to-[#00a0e3] bg-clip-text text-transparent">200+</div>
                    <div class="text-gray-600 mt-2">Entreprises clientes</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-[#1e3a5f] to-[#00a0e3] bg-clip-text text-transparent">8</div>
                    <div class="text-gray-600 mt-2">Modules intégrés</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-[#1e3a5f] to-[#00a0e3] bg-clip-text text-transparent">99.9%</div>
                    <div class="text-gray-600 mt-2">Disponibilité</div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Votre gestion d'entreprise est-elle fragmentée ?
                </h2>
                <p class="text-xl text-gray-600">
                    Découvrez comment NexaERP unifie tous vos processus métier
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-lg shadow-gray-100/50">
                    <div class="w-14 h-14 bg-red-100 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Outils dispersés et données non synchronisées</h3>
                    <ul class="space-y-3 text-gray-600">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            <span><strong>Facturation manuelle</strong> avec Excel et risques d'erreurs</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            <span><strong>Stock non suivi</strong> en temps réel, ruptures fréquentes</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            <span><strong>Comptabilité déconnectée</strong> des ventes et achats</span>
                        </li>
                    </ul>
                </div>

                <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-lg shadow-gray-100/50">
                    <div class="w-14 h-14 bg-amber-100 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Manque de visibilité sur votre activité</h3>
                    <ul class="space-y-3 text-gray-600">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-amber-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            <span><strong>Pas de tableau de bord</strong> pour piloter votre entreprise</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-amber-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            <span><strong>Suivi clients</strong> difficile, opportunités perdues</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-amber-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            <span><strong>Rapports manuels</strong> longs à produire</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Un ERP modulaire et complet
                </h2>
                <p class="text-xl text-gray-600">
                    Tous les modules dont votre entreprise a besoin
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="group bg-white rounded-2xl p-6 border border-gray-100 hover:border-[#00a0e3]/50 hover:shadow-xl hover:shadow-[#00a0e3]/20 transition-all duration-300">
                    <div class="w-14 h-14 bg-[#e6f7fc] group-hover:bg-[#00a0e3] rounded-2xl flex items-center justify-center mb-6 transition-colors">
                        <svg class="w-7 h-7 text-[#00a0e3] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Facturation</h3>
                    <p class="text-gray-600 mb-4">Créez devis et factures professionnels en quelques clics. Suivi des paiements automatisé.</p>
                    <a href="{{ url('/features') }}#facturation" class="inline-flex items-center gap-2 text-[#00a0e3] font-medium group-hover:gap-3 transition-all">
                        En savoir plus
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>

                <div class="group bg-white rounded-2xl p-6 border border-gray-100 hover:border-emerald-200 hover:shadow-xl hover:shadow-emerald-100/50 transition-all duration-300">
                    <div class="w-14 h-14 bg-emerald-100 group-hover:bg-emerald-600 rounded-2xl flex items-center justify-center mb-6 transition-colors">
                        <svg class="w-7 h-7 text-emerald-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Inventaire</h3>
                    <p class="text-gray-600 mb-4">Gérez vos stocks en temps réel. Multi-entrepôts, alertes de rupture, mouvements.</p>
                    <a href="{{ url('/features') }}#inventaire" class="inline-flex items-center gap-2 text-emerald-600 font-medium group-hover:gap-3 transition-all">
                        En savoir plus
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>

                <div class="group bg-white rounded-2xl p-6 border border-gray-100 hover:border-amber-200 hover:shadow-xl hover:shadow-amber-100/50 transition-all duration-300">
                    <div class="w-14 h-14 bg-amber-100 group-hover:bg-amber-600 rounded-2xl flex items-center justify-center mb-6 transition-colors">
                        <svg class="w-7 h-7 text-amber-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Achats</h3>
                    <p class="text-gray-600 mb-4">Gérez vos fournisseurs, bons de commande et réceptions. Optimisez vos coûts.</p>
                    <a href="{{ url('/features') }}#achats" class="inline-flex items-center gap-2 text-amber-600 font-medium group-hover:gap-3 transition-all">
                        En savoir plus
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>

                <div class="group bg-white rounded-2xl p-6 border border-gray-100 hover:border-rose-200 hover:shadow-xl hover:shadow-rose-100/50 transition-all duration-300">
                    <div class="w-14 h-14 bg-rose-100 group-hover:bg-rose-600 rounded-2xl flex items-center justify-center mb-6 transition-colors">
                        <svg class="w-7 h-7 text-rose-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">CRM</h3>
                    <p class="text-gray-600 mb-4">Suivez vos prospects et clients. Pipeline de vente, historique, relances automatiques.</p>
                    <a href="{{ url('/features') }}#crm" class="inline-flex items-center gap-2 text-rose-600 font-medium group-hover:gap-3 transition-all">
                        En savoir plus
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
                <div class="group bg-white rounded-2xl p-6 border border-gray-100 hover:border-purple-200 hover:shadow-xl hover:shadow-purple-100/50 transition-all duration-300">
                    <div class="w-14 h-14 bg-purple-100 group-hover:bg-purple-600 rounded-2xl flex items-center justify-center mb-6 transition-colors">
                        <svg class="w-7 h-7 text-purple-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Comptabilité</h3>
                    <p class="text-gray-600 mb-4">Comptabilité automatisée, rapprochement bancaire, états financiers conformes.</p>
                    <a href="{{ url('/features') }}#comptabilite" class="inline-flex items-center gap-2 text-purple-600 font-medium group-hover:gap-3 transition-all">
                        En savoir plus
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>

                <div class="group bg-white rounded-2xl p-6 border border-gray-100 hover:border-indigo-200 hover:shadow-xl hover:shadow-indigo-100/50 transition-all duration-300">
                    <div class="w-14 h-14 bg-indigo-100 group-hover:bg-indigo-600 rounded-2xl flex items-center justify-center mb-6 transition-colors">
                        <svg class="w-7 h-7 text-indigo-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Point de Vente</h3>
                    <p class="text-gray-600 mb-4">Caisse enregistreuse moderne, gestion des tickets, synchronisation stocks.</p>
                    <a href="{{ url('/features') }}#pos" class="inline-flex items-center gap-2 text-indigo-600 font-medium group-hover:gap-3 transition-all">
                        En savoir plus
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>

                <div class="group bg-white rounded-2xl p-6 border border-gray-100 hover:border-teal-200 hover:shadow-xl hover:shadow-teal-100/50 transition-all duration-300">
                    <div class="w-14 h-14 bg-teal-100 group-hover:bg-teal-600 rounded-2xl flex items-center justify-center mb-6 transition-colors">
                        <svg class="w-7 h-7 text-teal-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Rapports</h3>
                    <p class="text-gray-600 mb-4">Tableaux de bord en temps réel, rapports personnalisés, export Excel/PDF.</p>
                    <a href="{{ url('/features') }}#rapports" class="inline-flex items-center gap-2 text-teal-600 font-medium group-hover:gap-3 transition-all">
                        En savoir plus
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>

                <div class="group bg-white rounded-2xl p-6 border border-gray-100 hover:border-orange-200 hover:shadow-xl hover:shadow-orange-100/50 transition-all duration-300">
                    <div class="w-14 h-14 bg-orange-100 group-hover:bg-orange-600 rounded-2xl flex items-center justify-center mb-6 transition-colors">
                        <svg class="w-7 h-7 text-orange-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Dépenses</h3>
                    <p class="text-gray-600 mb-4">Suivez toutes vos dépenses, catégorisez, analysez et optimisez vos coûts.</p>
                    <a href="{{ url('/features') }}#depenses" class="inline-flex items-center gap-2 text-orange-600 font-medium group-hover:gap-3 transition-all">
                        En savoir plus
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-gradient-to-br from-[#1e3a5f] via-[#00a0e3] to-[#1e3a5f] relative overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-[#00a0e3]/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-[#7ab929]/20 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-6">
                    <h2 class="text-3xl md:text-4xl font-bold text-white">
                        Accessible partout, tout le temps
                    </h2>
                    <p class="text-xl text-blue-200">
                        Gérez votre entreprise depuis n'importe quel appareil. Web, tablette ou mobile.
                    </p>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-white">100% Cloud</h4>
                                <p class="text-blue-200">Aucune installation, accédez depuis votre navigateur</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-white">Données sécurisées</h4>
                                <p class="text-blue-200">Chiffrement SSL, sauvegardes automatiques quotidiennes</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-white">Multi-utilisateurs</h4>
                                <p class="text-blue-200">Travaillez en équipe avec des rôles et permissions</p>
                            </div>
                        </li>
                    </ul>
                    <a href="{{ url('/demo') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-white text-[#1e3a5f] font-semibold rounded-xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300">
                        Demander une démo
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>

                <div class="relative flex justify-center">
                    <div class="relative">
                        <div class="w-64 h-[500px] bg-gray-900 rounded-[3rem] p-3 shadow-2xl">
                            <div class="w-full h-full bg-gradient-to-br from-[#1e3a5f] to-[#00a0e3] rounded-[2.5rem] overflow-hidden relative">
                                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-32 h-6 bg-gray-900 rounded-b-2xl"></div>
                                <div class="p-6 pt-10 space-y-4">
                                    <div class="text-white text-center">
                                        <div class="text-sm opacity-80">Bienvenue</div>
                                        <div class="text-xl font-bold">NexaERP Mobile</div>
                                    </div>
                                    <div class="space-y-3">
                                        <div class="bg-white/20 backdrop-blur rounded-xl p-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 bg-white/30 rounded-lg"></div>
                                                <div class="flex-1">
                                                    <div class="h-3 bg-white/40 rounded w-3/4 mb-2"></div>
                                                    <div class="h-2 bg-white/30 rounded w-1/2"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="bg-white/20 backdrop-blur rounded-xl p-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 bg-white/30 rounded-lg"></div>
                                                <div class="flex-1">
                                                    <div class="h-3 bg-white/40 rounded w-2/3 mb-2"></div>
                                                    <div class="h-2 bg-white/30 rounded w-1/3"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="bg-white/20 backdrop-blur rounded-xl p-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 bg-white/30 rounded-lg"></div>
                                                <div class="flex-1">
                                                    <div class="h-3 bg-white/40 rounded w-4/5 mb-2"></div>
                                                    <div class="h-2 bg-white/30 rounded w-2/5"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Ce que disent nos clients
                </h2>
                <p class="text-xl text-gray-600">
                    Des leaders qui nous font confiance
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-lg shadow-gray-100/50">
                    <div class="flex gap-1 mb-6">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        "Nous sommes ravis d'avoir intégré la solution NexaERP. Elle a radicalement amélioré nos processus RH en accélérant notre processus de recrutement. Avant son intégration, l'analyse de 1200 candidatures nous prenait 2 mois. Grâce à cette solution, nous avons accompli la même tâche en seulement 2 jours."
                    </p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-[#1e3a5f] to-[#00a0e3] rounded-full flex items-center justify-center text-white font-bold">
                            ID
                        </div>
                        <div>
                            <div class="font-semibold text-gray-900">Idrissa M. Diabira</div>
                            <div class="text-sm text-gray-500">Directeur Général, ADPME</div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-lg shadow-gray-100/50">
                    <div class="flex gap-1 mb-6">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        "Le gros plus avec NexaERP, c'est le gain en temps. Trouver une candidature qui correspond vraiment au profil devient très facile, l'interface est intuitive et le tri est vraiment simple avec l'algorithme de scoring. Nous sommes satisfaits de la plateforme."
                    </p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-teal-500 rounded-full flex items-center justify-center text-white font-bold">
                            MA
                        </div>
                        <div>
                            <div class="font-semibold text-gray-900">Marina Agnimel</div>
                            <div class="text-sm text-gray-500">Gestionnaire de carrière, BNI</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('frontend.partials.cta')
@endsection
