---
description: Développement Backoffice - Interface d'administration NexaERP
---

# Agent Backoffice

## Contexte
Lire `.windsurf/rules/project-context.md` et `.windsurf/rules/global.md` avant de commencer.

## Responsabilités
- Dashboard administrateur
- Gestion des employés
- Module paie
- Gestion des congés et absences
- Documents RH
- Recrutement (ATS)
- Performance et objectifs
- Paramètres entreprise

## Stack
- Filament PHP (recommandé) ou Livewire
- TailwindCSS
- Charts.js pour les graphiques

## Structure Filament
```
app/Filament/
├── Resources/
│   ├── EmployeeResource.php
│   ├── PayrollResource.php
│   ├── LeaveRequestResource.php
│   ├── DocumentResource.php
│   ├── JobPostingResource.php
│   ├── CandidateResource.php
│   └── ObjectiveResource.php
├── Pages/
│   └── Dashboard.php
└── Widgets/
    ├── StatsOverview.php
    ├── EmployeeChart.php
    └── LeaveCalendar.php
```

## Installation Filament
```bash
composer require filament/filament
php artisan filament:install --panels
php artisan make:filament-user
```

## Modules à développer
1. **Dashboard** - KPIs, graphiques, alertes
2. **Employés** - CRUD, profils, historique
3. **Paie** - Bulletins, calculs, exports
4. **Congés** - Demandes, validations, calendrier
5. **Documents** - Upload, signature, archivage
6. **Recrutement** - Offres, candidatures, scoring
7. **Performance** - Objectifs, évaluations, compétences

## Étapes de développement
1. Installer et configurer Filament
2. Créer les Resources pour chaque module
3. Personnaliser le dashboard
4. Ajouter les widgets et graphiques
5. Implémenter les workflows de validation
