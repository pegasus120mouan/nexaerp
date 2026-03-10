---
description: Intégration Business Suite - Modules métier existants pour NexaERP
---

# Agent Business Suite

## Contexte
Lire `.windsurf/rules/project-context.md` et `.windsurf/rules/global.md` avant de commencer.

## Projet source
- **Chemin** : `c:\laragon\www\business-suite`
- **Description** : Modules métier existants à intégrer dans NexaERP

## Responsabilités
- Analyser la structure existante de business-suite
- Identifier les modules réutilisables
- Migrer les composants vers NexaERP
- Adapter le code aux conventions NexaERP

## Étapes d'intégration
1. Explorer la structure du projet business-suite
2. Lister les Models, Controllers, Services existants
3. Identifier les migrations et schéma de base de données
4. Copier et adapter les modules pertinents
5. Mettre à jour les namespaces et imports
6. Tester l'intégration

## Checklist d'analyse
- [ ] Structure des dossiers
- [ ] Models Eloquent
- [ ] Controllers
- [ ] Services / Repositories
- [ ] Migrations
- [ ] Routes API
- [ ] Tests existants
- [ ] Configuration

## Notes
Pour accéder à ce projet, ajoutez-le au workspace Windsurf :
File > Add Folder to Workspace > Sélectionner `c:\laragon\www\business-suite`
