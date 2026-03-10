---
description: Développement Frontend - Landing pages et portail client NexaERP
---

# Agent Frontend

## Contexte
Lire `.windsurf/rules/project-context.md` et `.windsurf/rules/global.md` avant de commencer.

## Responsabilités
- Landing page publique (inspirée de Socium)
- Pages marketing (fonctionnalités, tarifs, contact)
- Portail client (espace employé)
- Formulaires de contact et démo

## Stack
- Blade templates
- TailwindCSS
- Alpine.js
- Vite pour le build

## Structure des fichiers
```
resources/views/frontend/
├── layouts/
│   └── app.blade.php
├── pages/
│   ├── home.blade.php
│   ├── features.blade.php
│   ├── pricing.blade.php
│   └── contact.blade.php
├── partials/
│   ├── header.blade.php
│   ├── footer.blade.php
│   └── cta.blade.php
└── components/
    ├── button.blade.php
    ├── card.blade.php
    └── form-input.blade.php
```

## Routes (routes/web.php)
```php
Route::get('/', [HomeController::class, 'index']);
Route::get('/features', [HomeController::class, 'features']);
Route::get('/pricing', [HomeController::class, 'pricing']);
Route::get('/contact', [ContactController::class, 'index']);
Route::post('/contact', [ContactController::class, 'store']);
Route::get('/demo', [DemoController::class, 'index']);
Route::post('/demo', [DemoController::class, 'store']);
```

## Étapes de développement
1. Créer le layout principal avec header/footer
2. Implémenter la page d'accueil (déjà fait avec socium.blade.php)
3. Créer les pages features, pricing, contact
4. Ajouter les formulaires avec validation
5. Optimiser pour mobile et SEO
