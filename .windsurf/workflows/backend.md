---
description: Développement Backend - API et logique métier NexaERP
---

# Agent Backend

## Contexte
Lire `.windsurf/rules/project-context.md` et `.windsurf/rules/global.md` avant de commencer.

## Responsabilités
- API REST (préfixe /api/v1)
- Models Eloquent
- Migrations et Seeders
- Services (logique métier)
- Repositories (accès données)
- Events et Listeners
- Jobs (tâches asynchrones)
- Authentification et autorisation

## Stack
- Laravel 11
- Sanctum pour l'auth API
- Spatie packages (permissions, media, etc.)

## Structure des fichiers
```
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── AuthController.php
│   │   ├── EmployeeController.php
│   │   ├── PayrollController.php
│   │   ├── LeaveController.php
│   │   ├── DocumentController.php
│   │   └── RecruitmentController.php
│   ├── Requests/
│   ├── Resources/
│   └── Middleware/
├── Models/
│   ├── User.php
│   ├── Company.php
│   ├── Employee.php
│   ├── Payroll.php
│   ├── LeaveRequest.php
│   ├── Document.php
│   ├── JobPosting.php
│   └── Candidate.php
├── Services/
│   ├── PayrollService.php
│   ├── LeaveService.php
│   └── RecruitmentService.php
├── Repositories/
│   ├── EmployeeRepository.php
│   └── PayrollRepository.php
└── Events/
    ├── LeaveRequested.php
    └── PayrollGenerated.php
```

## API Endpoints
```
POST   /api/v1/auth/login
POST   /api/v1/auth/logout
GET    /api/v1/auth/user

GET    /api/v1/employees
POST   /api/v1/employees
GET    /api/v1/employees/{id}
PUT    /api/v1/employees/{id}
DELETE /api/v1/employees/{id}

GET    /api/v1/payrolls
POST   /api/v1/payrolls/generate
GET    /api/v1/payrolls/{id}/download

GET    /api/v1/leaves
POST   /api/v1/leaves
PUT    /api/v1/leaves/{id}/approve
PUT    /api/v1/leaves/{id}/reject

GET    /api/v1/documents
POST   /api/v1/documents
GET    /api/v1/documents/{id}/download

GET    /api/v1/jobs
POST   /api/v1/jobs
GET    /api/v1/jobs/{id}/candidates
POST   /api/v1/candidates
```

## Étapes de développement
1. Créer les migrations pour toutes les tables
2. Créer les Models avec relations
3. Implémenter l'authentification Sanctum
4. Créer les Controllers API avec Resources
5. Ajouter les Services pour la logique métier
6. Implémenter les Events pour les notifications
7. Écrire les tests unitaires et fonctionnels
