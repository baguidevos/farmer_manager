# Changelog

All notable changes to this project will be documented in this file.

## [Unreleased]

### Added
- **Gestion des naissances multiples** : Enregistrement de portées avec plusieurs petits (double, triple, multiple)
  - Champ `numero_portee` pour regrouper les petits d'une même portée
  - `Repeater` dans le formulaire pour ajouter dynamiquement 1 à 10 petits
  - Création automatique des fiches animaux pour tous les petits de la portée
  - Colonnes "Portée" et "Fratrie" dans le tableau des naissances
  - Filtres "Naissances multiples" et "Numéro de portée"
  - Affichage des informations de la mère (âge, espèce, nombre de mises-bas, dernière naissance)
  - Validation du poids de naissance selon l'espèce (bovin, caprin, ovin, porcin, volaille)
  - Détection de consanguinité (parents communs)
  - Type de mise-bas mis à jour automatiquement selon le nombre de petits
- Created `BelongsToExploitation` trait to handle multi-tenancy scoping.
- Added `current_exploitation_id` to `User` model for active farm tracking.
- Created `SyncCurrentExploitation` middleware to synchronize active exploitation with user profile.
- Added `2026_01_01_000032_add_circular_foreign_keys.php` to handle deferred circular constraints.
- Created `ExploitationMember` model and migration for many-to-many relationship between Users and Exploitations.
- **UI/UX Improvements** :
  - Nouvelle page de détail animal avec tabs (Identité, Santé, Poids, Alimentation, Reproduction, Historique)
  - Design amélioré avec en-tête dégradé et cartes avec ombres
  - Timeline horizontale pour l'historique complet
  - Graphique d'évolution du poids avec Chart.js
  - Placeholders dynamiques selon le sexe dans les formulaires

### Changed
- **Architectural Migration**: Refactored the entire multi-tenancy system from `Tenant` to `Exploitation`.
- Renamed all `tenant_id` columns to `exploitation_id` across 31+ database migrations.
- Updated all domain models (Animal, Lot, Vaccination, etc.) to use `BelongsToExploitation`.
- Refactored Filament Admin Panel to use `Exploitation` as the tenant model.
- Renamed `sessions` table to `jwt_sessions` to avoid conflicts with Laravel defaults.
- Updated `Session` model and `SessionObserver` to support the new `Exploitation` architecture.
- Consolidated `Tenant` attributes into the `Exploitation` model.
- **NaissanceForm** : Formulaire refactorisé avec sections dynamiques pour naissances multiples
- **CreateNaissance** : Gestion de création multiple avec transaction et notifications
- **NaissancesTable** : Action `creerAnimal` mise à jour pour créer tous les petits d'une portée
- Updated TailwindCSS from v4.0.0 to v4.2.2
- Added Vite theme configuration for Filament (`resources/css/filament/app/theme.css`)
- Auto-génération du `numero_identification` pour les animaux (BOV-2026-0001, CAP-2026-0001, etc.)

### Removed
- Deleted the `Tenant` model and its associated migrations.
- Purged all legacy `tenant_id` and `Tenant` references from the codebase.

### Fixed
- Correction de la méthode `getHistoriqueComplet()` (utilisation de `array_merge()` au lieu de `merge()` sur Collection)
- Fix `Heroicon` typo in `TraitementsRelationManager` (`HeroIcon::Bold` → `Heroicon::Bold`)
