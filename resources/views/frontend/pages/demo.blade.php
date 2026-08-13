@extends('frontend.layouts.app')

@section('title', 'Demander une démo - NexaERP')
@section('description', 'Demandez une démonstration personnalisée de NexaERP et découvrez comment transformer votre gestion RH.')

@section('content')
    <!-- Modal de confirmation -->
    @if(session('success'))
    <div x-data="{ open: true }" x-show="open" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="open = false"></div>
        <div class="relative bg-white rounded-3xl shadow-2xl p-8 md:p-12 max-w-md mx-4 text-center transform" x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">
            <div class="w-20 h-20 bg-gradient-to-br from-[#7ab929] to-[#5a9a1a] rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-3">Demande envoyée !</h3>
            <p class="text-gray-600 mb-6">
                Votre demande de démonstration a bien été enregistrée. Un commercial vous contactera dans les plus brefs délais.
            </p>
            <button @click="open = false" class="w-full py-3 bg-gradient-to-r from-[#1e3a5f] to-[#00a0e3] text-white font-semibold rounded-xl hover:shadow-lg transition-all duration-300">
                Fermer
            </button>
        </div>
    </div>
    @endif
    <section class="min-h-screen py-24 bg-gradient-to-br from-[#1e3a5f] via-[#1e3a5f] to-[#1e3a5f] relative overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-[#00a0e3]/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-[#7ab929]/20 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="text-white space-y-8">
                    <h1 class="text-4xl md:text-5xl font-bold leading-tight">
                        Prêt à transformer votre
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-300 to-purple-300">Capital Humain</span> ?
                    </h1>
                    <p class="text-xl text-[#80d9f2]">
                        Remplissez le formulaire et découvrez comment NexaERP peut accompagner votre entreprise vers l'efficacité et la croissance.
                    </p>

                    <div class="space-y-6 pt-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h3 class="font-semibold">Démonstration personnalisée</h3>
                                <p class="text-[#80d9f2] text-sm">Adaptée à vos besoins spécifiques</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h3 class="font-semibold">Sans engagement</h3>
                                <p class="text-[#80d9f2] text-sm">Essai gratuit de 14 jours inclus</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h3 class="font-semibold">Accompagnement expert</h3>
                                <p class="text-[#80d9f2] text-sm">Notre équipe vous guide à chaque étape</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-8 border-t border-white/10">
                        <p class="text-[#80d9f2] mb-4">Ils nous font confiance</p>
                        <div class="flex items-center gap-8">
                            <div class="text-2xl font-bold">ADPME</div>
                            <div class="text-2xl font-bold">BNI</div>
                            <div class="text-2xl font-bold">SONATEL</div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-10 relative">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Demander une démo</h2>
                    <p class="text-gray-600 mb-8">Remplissez ce formulaire et nous vous contacterons sous 24h.</p>

                    <form action="{{ url('/demo') }}" method="POST" class="space-y-5">
                        @csrf
                        {{-- Honeypot anti-bot (ne pas remplir) --}}
                        <div class="absolute left-[-9999px] opacity-0 h-0 overflow-hidden" aria-hidden="true">
                            <label for="website">Site web</label>
                            <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                        </div>
                        <input type="hidden" name="_form_started_at" value="{{ time() }}">

                        <div class="space-y-2">
                            <label for="name" class="block text-sm font-medium text-gray-700">Nom complet <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" required placeholder="Jean Dupont" value="{{ old('name') }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00a0e3] focus:border-transparent transition-all">
                            @error('name')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="email" class="block text-sm font-medium text-gray-700">Email professionnel <span class="text-red-500">*</span></label>
                            <input type="email" name="email" id="email" required placeholder="jean@entreprise.com" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00a0e3] focus:border-transparent transition-all">
                        </div>

                        <div class="space-y-2">
                            <label for="company" class="block text-sm font-medium text-gray-700">Entreprise <span class="text-red-500">*</span></label>
                            <input type="text" name="company" id="company" required placeholder="Nom de votre entreprise" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00a0e3] focus:border-transparent transition-all">
                        </div>

                        <div class="space-y-2">
                            <label for="phone" class="block text-sm font-medium text-gray-700">Téléphone <span class="text-red-500">*</span></label>
                            <input type="tel" name="phone" id="phone" required placeholder="+221 77 123 45 67" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00a0e3] focus:border-transparent transition-all">
                        </div>

                        <div class="space-y-2">
                            <label for="employees" class="block text-sm font-medium text-gray-700">Nombre de collaborateurs <span class="text-red-500">*</span></label>
                            <select name="employees" id="employees" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00a0e3] focus:border-transparent transition-all">
                                <option value="">Sélectionnez</option>
                                <option value="1-10">1-10</option>
                                <option value="11-50">11-50</option>
                                <option value="51-200">51-200</option>
                                <option value="201-500">201-500</option>
                                <option value="500+">500+</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label for="modules" class="block text-sm font-medium text-gray-700">Modules qui vous intéressent</label>
                            <div class="grid grid-cols-2 gap-3">
                                <label class="flex items-center gap-2 p-3 bg-gray-50 rounded-xl cursor-pointer hover:bg-[#e6f7fc] transition-colors">
                                    <input type="checkbox" name="modules[]" value="paie" class="w-4 h-4 text-[#1e3a5f] rounded">
                                    <span class="text-sm text-gray-700">Paie</span>
                                </label>
                                <label class="flex items-center gap-2 p-3 bg-gray-50 rounded-xl cursor-pointer hover:bg-[#e6f7fc] transition-colors">
                                    <input type="checkbox" name="modules[]" value="processus" class="w-4 h-4 text-[#1e3a5f] rounded">
                                    <span class="text-sm text-gray-700">Processus</span>
                                </label>
                                <label class="flex items-center gap-2 p-3 bg-gray-50 rounded-xl cursor-pointer hover:bg-[#e6f7fc] transition-colors">
                                    <input type="checkbox" name="modules[]" value="performance" class="w-4 h-4 text-[#1e3a5f] rounded">
                                    <span class="text-sm text-gray-700">Performance</span>
                                </label>
                                <label class="flex items-center gap-2 p-3 bg-gray-50 rounded-xl cursor-pointer hover:bg-[#e6f7fc] transition-colors">
                                    <input type="checkbox" name="modules[]" value="recrutement" class="w-4 h-4 text-[#1e3a5f] rounded">
                                    <span class="text-sm text-gray-700">Recrutement</span>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-4 bg-gradient-to-r from-[#1e3a5f] to-[#00a0e3] text-white font-semibold rounded-xl shadow-lg shadow-[#00a0e3]/30 hover:shadow-[#00a0e3]/50 hover:scale-[1.02] transition-all duration-300">
                            Demander ma démo gratuite
                        </button>

                        <p class="text-xs text-gray-500 text-center">
                            En soumettant ce formulaire, vous acceptez notre <a href="#" class="text-[#1e3a5f] hover:underline">politique de confidentialité</a>.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
