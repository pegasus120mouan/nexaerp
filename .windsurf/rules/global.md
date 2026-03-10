# NexaERP - Règles Globales

## Règles de Développement

### PHP / Laravel
- Utiliser PHP 8.2+ avec typage strict
- Suivre PSR-12 pour le style de code
- Utiliser les Form Requests pour la validation
- Utiliser les Resources pour les réponses API
- Implémenter le Repository Pattern pour l'accès aux données
- Utiliser les Services pour la logique métier complexe

### Base de Données
- Toujours créer des migrations pour les changements de schéma
- Utiliser les foreign keys et les index appropriés
- Soft deletes pour les entités importantes
- UUIDs pour les identifiants exposés publiquement

### Sécurité
- Sanctum pour l'authentification API
- Policies pour l'autorisation
- Validation côté serveur obligatoire
- Échapper toutes les sorties dans les vues

### Tests
- Tests unitaires pour les Services
- Tests de fonctionnalités pour les Controllers
- Factories et Seeders pour les données de test

### Frontend
- TailwindCSS pour le styling
- Alpine.js pour l'interactivité légère
- Composants Blade réutilisables
- Responsive design obligatoire

### Git
- Branches: main, develop, feature/*, bugfix/*
- Commits conventionnels (feat:, fix:, docs:, etc.)
- Pull requests obligatoires pour main

## Multi-tenant
- Chaque entreprise (company) est un tenant
- Isolation des données par company_id
- Middleware pour filtrer automatiquement les requêtes
