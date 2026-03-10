@extends('frontend.layouts.app')

@section('title', 'Tarifs - NexaERP ERP Cloud')
@section('description', 'Découvrez nos offres tarifaires ERP flexibles : Facturation, Inventaire, CRM, Achats, Comptabilité. Plans adaptés aux PME africaines.')

@section('content')
    <section class="py-24 bg-gradient-to-br from-slate-50 via-white to-[#e6f7fc] relative overflow-hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-20 right-20 w-72 h-72 bg-[#80d9f2] rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
            <div class="absolute bottom-20 left-20 w-72 h-72 bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-[#e6f7fc] text-[#1e3a5f] rounded-full text-sm font-medium mb-6">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Tarification transparente
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-6">
                    Des tarifs adaptés à
                    <span class="bg-gradient-to-r from-[#1e3a5f] to-[#00a0e3] bg-clip-text text-transparent">votre entreprise</span>
                </h1>
                <p class="text-xl text-gray-600">
                    Choisissez le plan qui correspond à vos besoins. Tous les plans incluent un essai gratuit de 14 jours.
                </p>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white -mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-center mb-12">
                <div class="inline-flex items-center p-1 bg-gray-100 rounded-xl" x-data="{ billing: 'monthly' }">
                    <button @click="billing = 'monthly'" :class="billing === 'monthly' ? 'bg-white shadow-md text-gray-900' : 'text-gray-600'" class="px-6 py-2.5 rounded-lg font-medium transition-all duration-200">
                        Mensuel
                    </button>
                    <button @click="billing = 'yearly'" :class="billing === 'yearly' ? 'bg-white shadow-md text-gray-900' : 'text-gray-600'" class="px-6 py-2.5 rounded-lg font-medium transition-all duration-200 flex items-center gap-2">
                        Annuel
                        <span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-full">-20%</span>
                    </button>
                </div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6" x-data="{ billing: 'monthly' }">
                <div class="bg-white rounded-2xl p-8 border border-gray-200 hover:border-gray-300 hover:shadow-xl transition-all duration-300">
                    <div class="mb-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Starter</h3>
                        <p class="text-gray-600 text-sm">Pour les PME et freelances qui démarrent</p>
                    </div>
                    <div class="mb-6">
                        <div class="flex items-baseline gap-1">
                            <span class="text-4xl font-bold text-gray-900">Gratuit</span>
                        </div>
                        <p class="text-gray-500 text-sm mt-1">1 utilisateur · 50 clients max</p>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center gap-3 text-gray-600">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Gestion clients
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Gestion produits
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Devis & Factures (20/mois)
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Tableau de bord basique
                        </li>
                        <li class="flex items-center gap-3 text-gray-400">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Inventaire avancé
                        </li>
                    </ul>
                    <a href="{{ url('/demo') }}" class="block w-full py-3 px-6 text-center font-semibold rounded-xl border-2 border-gray-200 text-gray-700 hover:border-[#00a0e3] hover:text-[#1e3a5f] transition-all duration-300">
                        Commencer gratuitement
                    </a>
                </div>

                <div class="bg-white rounded-2xl p-8 border border-gray-200 hover:border-gray-300 hover:shadow-xl transition-all duration-300">
                    <div class="mb-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Professional</h3>
                        <p class="text-gray-600 text-sm">Pour les petites PME en croissance</p>
                    </div>
                    <div class="mb-6">
                        <div class="flex items-baseline gap-1">
                            <span class="text-4xl font-bold text-gray-900">15 000</span>
                            <span class="text-gray-500">FCFA/mois</span>
                        </div>
                        <p class="text-gray-500 text-sm mt-1">3 utilisateurs · Clients illimités</p>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center gap-3 text-gray-600">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Tout de Starter
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Factures illimitées
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Gestion fournisseurs & dépenses
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Inventaire & Bons de commande
                        </li>
                        <li class="flex items-center gap-3 text-gray-400">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Multi-entrepôts & API
                        </li>
                    </ul>
                    <a href="{{ url('/demo') }}" class="block w-full py-3 px-6 text-center font-semibold rounded-xl border-2 border-gray-200 text-gray-700 hover:border-[#00a0e3] hover:text-[#1e3a5f] transition-all duration-300">
                        Essai gratuit 14 jours
                    </a>
                </div>

                <div class="bg-gradient-to-br from-[#1e3a5f] to-[#00a0e3] rounded-2xl p-8 text-white relative overflow-hidden shadow-xl shadow-[#00a0e3]/30 transform scale-105 z-10">
                    <div class="absolute top-0 right-0 px-4 py-1 bg-white/20 rounded-bl-xl text-sm font-medium">
                        Populaire
                    </div>
                    <div class="mb-6">
                        <h3 class="text-xl font-bold mb-2">Business</h3>
                        <p class="text-[#e6f7fc] text-sm">Pour les PME structurées</p>
                    </div>
                    <div class="mb-6">
                        <div class="flex items-baseline gap-1">
                            <span class="text-4xl font-bold">35 000</span>
                            <span class="text-blue-200">FCFA/mois</span>
                        </div>
                        <p class="text-blue-200 text-sm mt-1">10 utilisateurs · Multi-entrepôts</p>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-emerald-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Tout de Professional
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-emerald-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Gestion stocks avancée
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-emerald-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            API & Intégrations (WhatsApp, paiement)
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-emerald-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Facturation automatique
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-emerald-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Rapports avancés & Dashboard
                        </li>
                    </ul>
                    <a href="{{ url('/demo') }}" class="block w-full py-3 px-6 text-center font-semibold rounded-xl bg-white text-[#1e3a5f] hover:bg-[#e6f7fc] transition-all duration-300">
                        Essai gratuit 14 jours
                    </a>
                </div>

                <div class="bg-white rounded-2xl p-8 border border-gray-200 hover:border-gray-300 hover:shadow-xl transition-all duration-300">
                    <div class="mb-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Enterprise</h3>
                        <p class="text-gray-600 text-sm">Pour les grandes entreprises</p>
                    </div>
                    <div class="mb-6">
                        <div class="flex items-baseline gap-1">
                            <span class="text-4xl font-bold text-gray-900">Sur mesure</span>
                        </div>
                        <p class="text-gray-500 text-sm mt-1">Utilisateurs illimités · Multi-entreprises</p>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center gap-3 text-gray-600">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Tout de Business
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Modules personnalisés & ERP
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Support prioritaire & Formation
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Hébergement dédié
                        </li>
                        <li class="flex items-center gap-3 text-gray-600">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Sécurité & Sauvegardes avancées
                        </li>
                    </ul>
                    <a href="{{ url('/contact') }}" class="block w-full py-3 px-6 text-center font-semibold rounded-xl border-2 border-gray-200 text-gray-700 hover:border-[#00a0e3] hover:text-[#1e3a5f] transition-all duration-300">
                        Nous contacter
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Comparez les fonctionnalités
                </h2>
                <p class="text-xl text-gray-600">
                    Trouvez le plan parfait pour votre entreprise
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full bg-white rounded-2xl shadow-lg shadow-gray-100/50 overflow-hidden">
                    <thead>
                        <tr class="border-b border-gray-100">
                            <th class="text-left p-6 font-semibold text-gray-900">Fonctionnalités</th>
                            <th class="p-6 font-semibold text-gray-900 text-center">Starter</th>
                            <th class="p-6 font-semibold text-gray-900 text-center">Professional</th>
                            <th class="p-6 font-semibold text-[#1e3a5f] text-center bg-[#e6f7fc]">Business</th>
                            <th class="p-6 font-semibold text-gray-900 text-center">Enterprise</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-gray-50">
                            <td class="p-6 text-gray-600">Nombre d'employés</td>
                            <td class="p-6 text-center">10</td>
                            <td class="p-6 text-center">50</td>
                            <td class="p-6 text-center bg-[#e6f7fc]/50">200</td>
                            <td class="p-6 text-center">Illimité</td>
                        </tr>
                        <tr class="border-b border-gray-50">
                            <td class="p-6 text-gray-600">Gestion des employés</td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></td>
                            <td class="p-6 text-center bg-[#e6f7fc]/50"><svg class="w-5 h-5 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></td>
                        </tr>
                        <tr class="border-b border-gray-50">
                            <td class="p-6 text-gray-600">Gestion des congés</td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></td>
                            <td class="p-6 text-center bg-[#e6f7fc]/50"><svg class="w-5 h-5 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></td>
                        </tr>
                        <tr class="border-b border-gray-50">
                            <td class="p-6 text-gray-600">Module Paie</td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></td>
                            <td class="p-6 text-center bg-[#e6f7fc]/50"><svg class="w-5 h-5 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></td>
                        </tr>
                        <tr class="border-b border-gray-50">
                            <td class="p-6 text-gray-600">Notes de frais</td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></td>
                            <td class="p-6 text-center bg-[#e6f7fc]/50"><svg class="w-5 h-5 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></td>
                        </tr>
                        <tr class="border-b border-gray-50">
                            <td class="p-6 text-gray-600">Recrutement IA</td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></td>
                            <td class="p-6 text-center bg-[#e6f7fc]/50"><svg class="w-5 h-5 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></td>
                        </tr>
                        <tr class="border-b border-gray-50">
                            <td class="p-6 text-gray-600">Performance & Objectifs</td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></td>
                            <td class="p-6 text-center bg-[#e6f7fc]/50"><svg class="w-5 h-5 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></td>
                        </tr>
                        <tr class="border-b border-gray-50">
                            <td class="p-6 text-gray-600">API & Intégrations</td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></td>
                            <td class="p-6 text-center bg-[#e6f7fc]/50"><svg class="w-5 h-5 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></td>
                            <td class="p-6 text-center"><svg class="w-5 h-5 text-emerald-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></td>
                        </tr>
                        <tr>
                            <td class="p-6 text-gray-600">Support</td>
                            <td class="p-6 text-center text-sm">Email</td>
                            <td class="p-6 text-center text-sm">Email + Chat</td>
                            <td class="p-6 text-center text-sm bg-[#e6f7fc]/50">Prioritaire</td>
                            <td class="p-6 text-center text-sm">Dédié 24/7</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Questions fréquentes
                </h2>
                <p class="text-xl text-gray-600">
                    Tout ce que vous devez savoir sur nos tarifs
                </p>
            </div>

            <div class="space-y-4" x-data="{ open: null }">
                <div class="bg-gray-50 rounded-2xl overflow-hidden">
                    <button @click="open = open === 1 ? null : 1" class="w-full flex items-center justify-between p-6 text-left">
                        <span class="font-semibold text-gray-900">Puis-je changer de plan à tout moment ?</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform" :class="{ 'rotate-180': open === 1 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open === 1" x-collapse class="px-6 pb-6">
                        <p class="text-gray-600">Oui, vous pouvez upgrader ou downgrader votre plan à tout moment. Les changements prennent effet immédiatement et la facturation est ajustée au prorata.</p>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-2xl overflow-hidden">
                    <button @click="open = open === 2 ? null : 2" class="w-full flex items-center justify-between p-6 text-left">
                        <span class="font-semibold text-gray-900">Y a-t-il des frais de mise en place ?</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform" :class="{ 'rotate-180': open === 2 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open === 2" x-collapse class="px-6 pb-6">
                        <p class="text-gray-600">Non, il n'y a aucun frais de mise en place pour les plans Starter, Professional et Business. Pour le plan Enterprise, des frais de configuration peuvent s'appliquer selon vos besoins spécifiques.</p>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-2xl overflow-hidden">
                    <button @click="open = open === 3 ? null : 3" class="w-full flex items-center justify-between p-6 text-left">
                        <span class="font-semibold text-gray-900">Comment fonctionne l'essai gratuit ?</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform" :class="{ 'rotate-180': open === 3 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open === 3" x-collapse class="px-6 pb-6">
                        <p class="text-gray-600">L'essai gratuit de 14 jours vous donne accès à toutes les fonctionnalités du plan choisi. Aucune carte bancaire n'est requise. À la fin de l'essai, vous pouvez choisir de continuer ou de passer au plan gratuit.</p>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-2xl overflow-hidden">
                    <button @click="open = open === 4 ? null : 4" class="w-full flex items-center justify-between p-6 text-left">
                        <span class="font-semibold text-gray-900">Quels moyens de paiement acceptez-vous ?</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform" :class="{ 'rotate-180': open === 4 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open === 4" x-collapse class="px-6 pb-6">
                        <p class="text-gray-600">Nous acceptons les cartes bancaires (Visa, Mastercard, American Express), les virements bancaires et les paiements mobile money pour l'Afrique de l'Ouest.</p>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-2xl overflow-hidden">
                    <button @click="open = open === 5 ? null : 5" class="w-full flex items-center justify-between p-6 text-left">
                        <span class="font-semibold text-gray-900">Mes données sont-elles sécurisées ?</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform" :class="{ 'rotate-180': open === 5 }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open === 5" x-collapse class="px-6 pb-6">
                        <p class="text-gray-600">Absolument. Nous utilisons un chiffrement de bout en bout, des sauvegardes quotidiennes et nous sommes conformes au RGPD. Vos données sont hébergées dans des datacenters certifiés ISO 27001.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('frontend.partials.cta')
@endsection
