# NexaERP - Contexte Projet

## Vue d'ensemble
NexaERP est une suite ERP/SIRH modulaire inspirée de Socium, développée en Laravel.

## Projets Existants (à intégrer)
- **business-suite** : `c:\laragon\www\business-suite` - Modules métier existants
- **sass-admin** : `c:\laragon\www\sass-admin` - Panel d'administration SaaS

## Architecture
- **Frontend** : Landing page publique, portail client
- **Backoffice** : Interface d'administration pour les gestionnaires RH (basé sur sass-admin)
- **Backend** : API REST Laravel, logique métier, base de données (basé sur business-suite)

## Stack Technique
- **Backend** : Laravel 11, PHP 8.2+, MySQL/PostgreSQL
- **Frontend** : Blade + Vite, TailwindCSS, Alpine.js
- **Backoffice** : Filament ou Livewire (à définir)

## Modules ERP Prévus
1. **Paie** - Gestion des salaires, bulletins de paie, conformité
2. **Processus & Documents** - Congés, notes de frais, workflows
3. **Performance & Talents** - Objectifs, compétences, formations
4. **Recrutement** - ATS, CVthèque, scoring IA

## Conventions de Code
- PSR-12 pour PHP
- Nommage en anglais pour le code, français pour l'UI
- Tests unitaires obligatoires pour la logique métier
- Migrations versionées avec seeders

## Structure des Dossiers
```
app/
├── Http/Controllers/
│   ├── Api/           # Controllers API
│   ├── Admin/         # Controllers Backoffice
│   └── Web/           # Controllers Frontend
├── Models/            # Eloquent Models
├── Services/          # Business Logic
├── Repositories/      # Data Access Layer
└── Events/            # Event-driven architecture

resources/views/
├── frontend/          # Pages publiques
├── admin/             # Backoffice
└── components/        # Composants réutilisables
```

## Base de Données - Entités Principales
- `users` - Utilisateurs (employés, managers, admins)
- `companies` - Entreprises clientes (multi-tenant)
- `employees` - Profils employés
- `payrolls` - Bulletins de paie
- `leave_requests` - Demandes de congés
- `documents` - Documents RH
- `objectives` - Objectifs de performance
- `job_postings` - Offres d'emploi
- `candidates` - Candidatures

## API Endpoints (préfixe /api/v1)
- `/auth/*` - Authentification
- `/employees/*` - Gestion employés
- `/payroll/*` - Module paie
- `/leaves/*` - Congés et absences
- `/documents/*` - Documents RH
- `/recruitment/*` - Recrutement
- `/performance/*` - Performance et objectifs
