---
description: Synchronisation entre agents - Coordination du développement NexaERP
---

# Agent de Synchronisation

## Objectif
Coordonner le travail entre les agents Frontend, Backoffice et Backend.

## Fichier de suivi
Maintenir `docs/progress.md` à jour avec l'état de chaque module.

## Vérifications de cohérence
1. Les routes API correspondent aux appels Frontend
2. Les Models Backend correspondent aux Resources Filament
3. Les validations sont cohérentes entre API et Backoffice
4. Les migrations sont synchronisées

## Commandes de vérification
```bash
# Vérifier les routes
php artisan route:list

# Vérifier les migrations
php artisan migrate:status

# Lancer les tests
php artisan test
```

## Points de synchronisation
- Avant de créer une nouvelle entité, vérifier qu'elle n'existe pas
- Après création d'un Model, créer la Resource Filament correspondante
- Après création d'une API, mettre à jour la documentation
- Après modification de migration, notifier les autres agents
