@extends('frontend.layouts.app')

@section('title', 'Fonctionnalités - NexaERP')
@section('description', 'Découvrez toutes les fonctionnalités de NexaERP : Facturation, Inventaire, Achats, CRM, Comptabilité, Point de Vente et plus.')

@section('content')
    <section class="py-24 bg-gradient-to-br from-slate-50 via-white to-[#e6f7fc] relative overflow-hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-20 right-20 w-72 h-72 bg-[#80d9f2] rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
            <div class="absolute bottom-20 left-20 w-72 h-72 bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-[#e6f7fc] text-[#1e3a5f] rounded-full text-sm font-medium mb-6">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    ERP Cloud complet
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-6">
                    Toutes les fonctionnalités pour
                    <span class="bg-gradient-to-r from-[#1e3a5f] to-[#00a0e3] bg-clip-text text-transparent">gérer votre entreprise</span>
                </h1>
                <p class="text-xl text-gray-600">
                    Un ERP modulaire qui s'adapte à vos besoins. Activez les modules dont vous avez besoin.
                </p>
            </div>
        </div>
    </section>

    <section id="facturation" class="py-24 bg-white scroll-mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="space-y-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-[#e6f7fc] text-[#1e3a5f] rounded-full text-sm font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Module Facturation
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900">
                        Créez des factures professionnelles en quelques clics
                    </h2>
                    <p class="text-xl text-gray-600">
                        Générez devis et factures conformes, suivez les paiements et relancez automatiquement vos clients.
                    </p>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-[#e6f7fc] rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-[#1e3a5f]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Devis & Factures personnalisés</h4>
                                <p class="text-gray-600">Templates professionnels avec votre logo et couleurs</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-[#e6f7fc] rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-[#1e3a5f]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Suivi des paiements</h4>
                                <p class="text-gray-600">Statuts en temps réel, relances automatiques</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-[#e6f7fc] rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-[#1e3a5f]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Conversion devis → facture</h4>
                                <p class="text-gray-600">Transformez un devis accepté en facture en 1 clic</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-[#e6f7fc] rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-[#1e3a5f]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Export PDF & envoi par email</h4>
                                <p class="text-gray-600">Envoyez directement à vos clients depuis l'application</p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-[#00a0e3] to-[#7ab929] rounded-3xl transform rotate-3 scale-105 opacity-10"></div>
                    <div class="relative bg-white rounded-3xl shadow-2xl shadow-[#80d9f2]/50 p-8 border border-gray-100">
                        <div class="space-y-6">
                            <div class="flex items-center justify-between">
                                <h3 class="font-semibold text-gray-900">Facture #FAC-2026-0042</h3>
                                <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-sm font-medium">Payée</span>
                            </div>
                            <div class="space-y-4">
                                <div class="flex justify-between py-3 border-b border-gray-100">
                                    <span class="text-gray-600">Produit A x 10</span>
                                    <span class="font-semibold">150 000 FCFA</span>
                                </div>
                                <div class="flex justify-between py-3 border-b border-gray-100">
                                    <span class="text-gray-600">Service B</span>
                                    <span class="font-semibold">75 000 FCFA</span>
                                </div>
                                <div class="flex justify-between py-3 border-b border-gray-100">
                                    <span class="text-gray-600">TVA (18%)</span>
                                    <span class="font-semibold">40 500 FCFA</span>
                                </div>
                                <div class="flex justify-between py-3 bg-[#e6f7fc] rounded-xl px-4 -mx-4">
                                    <span class="font-semibold text-gray-900">Total TTC</span>
                                    <span class="font-bold text-[#1e3a5f] text-xl">265 500 FCFA</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="inventaire" class="py-24 bg-gray-50 scroll-mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="order-2 lg:order-1 relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-3xl transform -rotate-3 scale-105 opacity-10"></div>
                    <div class="relative bg-white rounded-3xl shadow-2xl shadow-emerald-200/50 p-8 border border-gray-100">
                        <div class="space-y-6">
                            <h3 class="font-semibold text-gray-900">État des stocks</h3>
                            <div class="space-y-4">
                                <div class="flex items-center gap-4 p-4 bg-emerald-50 rounded-xl border border-emerald-100">
                                    <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-medium text-gray-900">Produit A - SKU001</div>
                                        <div class="text-sm text-gray-500">Entrepôt Dakar</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-bold text-emerald-600">245 unités</div>
                                        <div class="text-xs text-gray-500">Stock OK</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4 p-4 bg-amber-50 rounded-xl border border-amber-100">
                                    <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-medium text-gray-900">Produit B - SKU002</div>
                                        <div class="text-sm text-gray-500">Entrepôt Abidjan</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-bold text-amber-600">12 unités</div>
                                        <div class="text-xs text-amber-600">Stock bas</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4 p-4 bg-red-50 rounded-xl border border-red-100">
                                    <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-medium text-gray-900">Produit C - SKU003</div>
                                        <div class="text-sm text-gray-500">Entrepôt Dakar</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-bold text-red-600">0 unités</div>
                                        <div class="text-xs text-red-600">Rupture</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="order-1 lg:order-2 space-y-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-100 text-emerald-700 rounded-full text-sm font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        Module Inventaire
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900">
                        Gérez vos stocks en temps réel
                    </h2>
                    <p class="text-xl text-gray-600">
                        Suivez vos produits, gérez plusieurs entrepôts et recevez des alertes automatiques en cas de rupture de stock.
                    </p>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Multi-entrepôts</h4>
                                <p class="text-gray-600">Gérez plusieurs emplacements de stockage</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Alertes de stock</h4>
                                <p class="text-gray-600">Notifications automatiques en cas de seuil bas</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Mouvements de stock</h4>
                                <p class="text-gray-600">Entrées, sorties, transferts entre entrepôts</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Inventaires & ajustements</h4>
                                <p class="text-gray-600">Comptages physiques et corrections de stock</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="achats" class="py-24 bg-white scroll-mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="space-y-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-amber-100 text-amber-700 rounded-full text-sm font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Module Achats
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900">
                        Optimisez vos achats et gérez vos fournisseurs
                    </h2>
                    <p class="text-xl text-gray-600">
                        Centralisez vos commandes fournisseurs, suivez les réceptions et maîtrisez vos coûts d'approvisionnement.
                    </p>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Gestion des fournisseurs</h4>
                                <p class="text-gray-600">Fiches fournisseurs, historique, conditions</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Bons de commande</h4>
                                <p class="text-gray-600">Création, validation, envoi automatique</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Réceptions & contrôle</h4>
                                <p class="text-gray-600">Vérification des livraisons, écarts</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Analyse des coûts</h4>
                                <p class="text-gray-600">Rapports d'achats, comparaison fournisseurs</p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-amber-500 to-orange-500 rounded-3xl transform rotate-3 scale-105 opacity-10"></div>
                    <div class="relative bg-white rounded-3xl shadow-2xl shadow-amber-200/50 p-8 border border-gray-100">
                        <div class="space-y-6">
                            <div class="flex items-center justify-between">
                                <h3 class="font-semibold text-gray-900">Bon de commande #BC-2026-0018</h3>
                                <span class="px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-sm font-medium">En cours</span>
                            </div>
                            <div class="space-y-4">
                                <div class="flex justify-between py-3 border-b border-gray-100">
                                    <span class="text-gray-600">Fournisseur</span>
                                    <span class="font-semibold">Tech Supply SARL</span>
                                </div>
                                <div class="flex justify-between py-3 border-b border-gray-100">
                                    <span class="text-gray-600">Matières premières x 100</span>
                                    <span class="font-semibold">500 000 FCFA</span>
                                </div>
                                <div class="flex justify-between py-3 border-b border-gray-100">
                                    <span class="text-gray-600">Équipements x 5</span>
                                    <span class="font-semibold">250 000 FCFA</span>
                                </div>
                                <div class="flex justify-between py-3 bg-amber-50 rounded-xl px-4 -mx-4">
                                    <span class="font-semibold text-gray-900">Total commande</span>
                                    <span class="font-bold text-amber-600 text-xl">750 000 FCFA</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="crm" class="py-24 bg-gray-50 scroll-mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="order-2 lg:order-1 relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-rose-500 to-pink-500 rounded-3xl transform -rotate-3 scale-105 opacity-10"></div>
                    <div class="relative bg-white rounded-3xl shadow-2xl shadow-rose-200/50 p-8 border border-gray-100">
                        <div class="space-y-6">
                            <div class="flex items-center justify-between">
                                <h3 class="font-semibold text-gray-900">Pipeline de vente</h3>
                                <span class="px-3 py-1 bg-rose-100 text-rose-700 rounded-full text-sm font-medium">12 opportunités</span>
                            </div>
                            <div class="space-y-4">
                                <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-rose-50 to-pink-50 rounded-xl border border-rose-100">
                                    <div class="w-12 h-12 bg-gradient-to-br from-rose-400 to-pink-400 rounded-full flex items-center justify-center text-white font-bold">
                                        TS
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-medium text-gray-900">Tech Solutions SA</div>
                                        <div class="text-sm text-gray-500">Négociation</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-lg font-bold text-rose-600">2.5M FCFA</div>
                                        <div class="text-xs text-emerald-600">80% de chance</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl">
                                    <div class="w-12 h-12 bg-gradient-to-br from-[#1e3a5f] to-[#00a0e3] rounded-full flex items-center justify-center text-white font-bold">
                                        AC
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-medium text-gray-900">Afrique Commerce</div>
                                        <div class="text-sm text-gray-500">Proposition</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-lg font-bold text-gray-600">1.8M FCFA</div>
                                        <div class="text-xs text-amber-600">60% de chance</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl">
                                    <div class="w-12 h-12 bg-gradient-to-br from-emerald-400 to-teal-400 rounded-full flex items-center justify-center text-white font-bold">
                                        GI
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-medium text-gray-900">Global Industries</div>
                                        <div class="text-sm text-gray-500">Qualification</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-lg font-bold text-gray-600">3.2M FCFA</div>
                                        <div class="text-xs text-gray-500">40% de chance</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="order-1 lg:order-2 space-y-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-rose-100 text-rose-700 rounded-full text-sm font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Module CRM
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900">
                        Gérez vos clients et boostez vos ventes
                    </h2>
                    <p class="text-xl text-gray-600">
                        Suivez vos prospects, gérez votre pipeline de vente et ne perdez plus aucune opportunité commerciale.
                    </p>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-rose-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Gestion des contacts</h4>
                                <p class="text-gray-600">Fiches clients complètes, historique des interactions</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-rose-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Pipeline de vente</h4>
                                <p class="text-gray-600">Suivi visuel des opportunités par étape</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-rose-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Relances automatiques</h4>
                                <p class="text-gray-600">Rappels, emails automatisés, tâches planifiées</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-8 h-8 bg-rose-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Rapports commerciaux</h4>
                                <p class="text-gray-600">Prévisions de vente, performance équipe</p>
                            </div>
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
                    Et bien plus encore...
                </h2>
                <p class="text-xl text-gray-600">
                    Des fonctionnalités transversales pour une expérience complète
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="p-6 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl hover:shadow-gray-100/50 transition-all duration-300 border border-transparent hover:border-gray-100">
                    <div class="w-12 h-12 bg-[#e6f7fc] rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-[#1e3a5f]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Tableaux de bord</h3>
                    <p class="text-gray-600">KPIs en temps réel, rapports personnalisables, exports</p>
                </div>

                <div class="p-6 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl hover:shadow-gray-100/50 transition-all duration-300 border border-transparent hover:border-gray-100">
                    <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Sécurité avancée</h3>
                    <p class="text-gray-600">RGPD, chiffrement, authentification 2FA, audit logs</p>
                </div>

                <div class="p-6 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl hover:shadow-gray-100/50 transition-all duration-300 border border-transparent hover:border-gray-100">
                    <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Intégrations</h3>
                    <p class="text-gray-600">API REST, webhooks, connecteurs comptables</p>
                </div>

                <div class="p-6 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl hover:shadow-gray-100/50 transition-all duration-300 border border-transparent hover:border-gray-100">
                    <div class="w-12 h-12 bg-rose-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Application mobile</h3>
                    <p class="text-gray-600">iOS et Android, notifications push, mode hors-ligne</p>
                </div>

                <div class="p-6 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl hover:shadow-gray-100/50 transition-all duration-300 border border-transparent hover:border-gray-100">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-[#00a0e3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Multi-tenant</h3>
                    <p class="text-gray-600">Isolation des données, personnalisation par entreprise</p>
                </div>

                <div class="p-6 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl hover:shadow-gray-100/50 transition-all duration-300 border border-transparent hover:border-gray-100">
                    <div class="w-12 h-12 bg-cyan-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Support 24/7</h3>
                    <p class="text-gray-600">Chat en direct, base de connaissances, formations</p>
                </div>
            </div>
        </div>
    </section>

    @include('frontend.partials.cta')
@endsection
