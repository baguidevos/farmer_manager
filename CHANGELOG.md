# Changelog

All notable changes to this project will be documented in this file.

## [Unreleased] - 2026-03-30

### Added
- **Page de détail des traitements** (2026-03-30)
  - Vue personnalisée avec 4 tabs : Résumé, Suivis, Délais d'attente, Événement
  - Affichage de la progression du traitement (% et barre de progression)
  - Grille visuelle des administrations (J1, J2, J3...) avec statut
  - Délais d'attente viande/lait avec alertes et compte à rebours
  - Informations sur l'animal traité avec lien vers sa fiche
  - Lien vers l'événement de santé associé
  - Statut dynamique (en cours, terminé, incomplet)
  - Jours restants avant fin de traitement
  - Fichiers : `ViewTraitement.php`, `view-traitement.blade.php`

- **Page de détail des événements de santé** (2026-03-30)
  - Vue personnalisée avec 4 tabs : Résumé, Traitements, Suivis, Vaccinations
  - Affichage des informations cliniques (symptômes, diagnostic, description)
  - Grille visuelle de suivi des administrations (J1, J2, J3...)
  - Tableau des vaccinations avec gestion des rappels
  - Calcul automatique du coût total de l'événement
  - Badges de statut dynamiques (ouvert, en_cours, resolu, chronique)
  - Icônes dynamiques selon le type d'événement
  - Alertes pour les délais d'attente viande/lait actifs
  - Documentation complète dans `docs/sante_animale.md`
  
- **Gestion des naissances multiples** (2026-03-29)
  - Champ `numero_portee` pour regrouper les petits d'une même portée
  - `Repeater` dans le formulaire pour ajouter dynamiquement 1 à 10 petits
  - Création automatique des fiches animaux pour tous les petits de la portée
  - Colonnes "Portée" et "Fratrie" dans le tableau des naissances
  - Filtres "Naissances multiples" et "Numéro de portée"
  - Affichage des informations de la mère (âge, espèce, nombre de mises-bas, dernière naissance)
  - Validation du poids de naissance selon l'espèce (bovin, caprin, ovin, porcin, volaille)
  - Détection de consanguinité (parents communs)
  - Type de mise-bas mis à jour automatiquement selon le nombre de petits

- **Multi-tenancy Exploitation** (2026-03-28)
  - Created `BelongsToExploitation` trait to handle multi-tenancy scoping
  - Added `current_exploitation_id` to `User` model for active farm tracking
  - Created `SyncCurrentExploitation` middleware to synchronize active exploitation with user profile
  - Added `2026_01_01_000032_add_circular_foreign_keys.php` to handle deferred circular constraints
  - Created `ExploitationMember` model and migration for many-to-many relationship between Users and Exploitations

- **UI/UX Improvements** (2026-03-27)
  - Nouvelle page de détail animal avec tabs (Identité, Santé, Poids, Alimentation, Reproduction, Historique)
  - Design amélioré avec en-tête dégradé et cartes avec ombres
  - Timeline horizontale pour l'historique complet
  - Graphique d'évolution du poids avec Chart.js
  - Placeholders dynamiques selon le sexe dans les formulaires

### Changed
- **NaissanceForm** : Formulaire refactorisé avec sections dynamiques pour naissances multiples (2026-03-29)
- **CreateNaissance** : Gestion de création multiple avec transaction et notifications (2026-03-29)
- **NaissancesTable** : Action `creerAnimal` mise à jour pour créer tous les petits d'une portée (2026-03-29)
- **Architectural Migration**: Refactored the entire multi-tenancy system from `Tenant` to `Exploitation` (2026-03-28)
  - Renamed all `tenant_id` columns to `exploitation_id` across 31+ database migrations
  - Updated all domain models (Animal, Lot, Vaccination, etc.) to use `BelongsToExploitation`
  - Refactored Filament Admin Panel to use `Exploitation` as the tenant model
  - Renamed `sessions` table to `jwt_sessions` to avoid conflicts with Laravel defaults
  - Updated `Session` model and `SessionObserver` to support the new `Exploitation` architecture
  - Consolidated `Tenant` attributes into the `Exploitation` model
- Updated TailwindCSS from v4.0.0 to v4.2.2 (2026-03-27)
- Added Vite theme configuration for Filament (`resources/css/filament/app/theme.css`) (2026-03-27)
- Auto-génération du `numero_identification` pour les animaux (BOV-2026-0001, CAP-2026-0001, etc.) (2026-03-27)

### Removed
- Deleted the `Tenant` model and its associated migrations (2026-03-28)
- Purged all legacy `tenant_id` and `Tenant` references from the codebase (2026-03-28)

### Fixed
- **Scope global sur TraitementResource** (2026-03-30)
  - Correction du filtre `exploitation_id` dans `getEloquentQuery()`
  - Les traitements étaient filtrés mais pas visibles dans la table
  - Fichier modifié : `TraitementResource.php`
- **animal_id et dates calculées pour traitements/vaccinations** (2026-03-30)
  - Correction de l'erreur SQL `Field 'animal_id' doesn't have a default value`
  - Ajout de `mutateRelationshipDataBeforeCreateUsing` sur le Repeater des traitements
  - Ajout de `mutateRelationshipDataBeforeSaveUsing` sur le Repeater des traitements
  - Ajout de `mutateRelationshipDataBeforeCreateUsing` sur le Repeater des vaccinations
  - Ajout de `mutateRelationshipDataBeforeSaveUsing` sur le Repeater des vaccinations
  - Calcul automatique de `date_fin` (date_debut + duree_jours)
  - Calcul automatique de `fin_attente_viande` et `fin_attente_lait`
  - Calcul automatique de `fin_attente` pour les vaccinations
  - Propagation automatique de `animal_id` depuis le formulaire parent
  - Fichiers modifiés : `EvenementSanteForm.php`, `CreateEvenementSante.php`, `EditEvenementSante.php`
- Correction de la méthode `getHistoriqueComplet()` (utilisation de `array_merge()` au lieu de `merge()` sur Collection) (2026-03-30)
- Fix `Heroicon` typo in `TraitementsRelationManager` (`HeroIcon::Bold` → `Heroicon::Bold`) (2026-03-27)
