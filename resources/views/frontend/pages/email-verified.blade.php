@extends('frontend.layouts.app')

@section('title', $success ? 'Email vérifié' : 'Erreur de vérification')

@section('content')
<section class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-50 to-blue-50 py-20">
    <div class="max-w-md mx-auto px-4">
        <div class="bg-white rounded-2xl shadow-xl p-8 text-center">
            @if($success)
                <div class="w-20 h-20 mx-auto mb-6 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 mb-4">
                    @if($already_verified ?? false)
                        Email déjà vérifié
                    @else
                        Email vérifié avec succès !
                    @endif
                </h1>
                <p class="text-gray-600 mb-8">{{ $message }}</p>
                <div class="space-y-4">
                    <a href="{{ url('/') }}" class="inline-block w-full px-6 py-3 bg-primary-600 text-white font-semibold rounded-lg hover:bg-primary-700 transition">
                        Retour à l'accueil
                    </a>
                    <a href="{{ url('/features') }}" class="inline-block w-full px-6 py-3 border border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50 transition">
                        Découvrir nos fonctionnalités
                    </a>
                </div>
            @else
                <div class="w-20 h-20 mx-auto mb-6 bg-red-100 rounded-full flex items-center justify-center">
                    <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 mb-4">Erreur de vérification</h1>
                <p class="text-gray-600 mb-8">{{ $message }}</p>
                <div class="space-y-4">
                    <a href="{{ url('/demo') }}" class="inline-block w-full px-6 py-3 bg-primary-600 text-white font-semibold rounded-lg hover:bg-primary-700 transition">
                        Faire une nouvelle demande
                    </a>
                    <a href="{{ url('/') }}" class="inline-block w-full px-6 py-3 border border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50 transition">
                        Retour à l'accueil
                    </a>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
