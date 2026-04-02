# Changelog

All notable changes to this project will be documented in this file.

## [Unreleased] - 2026-04-02

### Added
- **Migration Santé Animale** (2026-04-02)
  - Ajout du timestamp `updated_at` à la table `traitements` pour un meilleur suivi temporel.

### Changed
- **Page d'accueil (Rebranding)** (2026-04-02)
  - Remplacement du logo SVG par `logo.png`.
  - Mise à jour des liens "Connexion" et "Essai gratuit" vers les routes Filament (`login` / `register`).
- **Module Santé Animale - UX/UI** (2026-04-02)
  - `ViewAnimalDetail` : Refonte du formulaire "Ajouter un soin" avec une grille à 2 colonnes pour une meilleure ergonomie.
  - `VaccinationsTable` : Changement de l'icône de l'action "rappel" (`heroicon-o-slash`).
  - `SuiviTraitementInfolist` : Personnalisation des labels Animal et Médicament pour inclure directement le nom et le dosage.
- **Scoping Exploitation (Multi-tenancy)** (2026-04-02)
  - `TransfertLot` : Utilisation du trait `BelongsToExploitation` pour assurer le cloisonnement des données par exploitation.

## [Unreleased] - 2026-03-30

### Added
- **Widgets sur les pages de listing - Module Alimentation** (2026-03-30)
  - `ListLotAliments` : LotAlimentStatsWidget (lots produits, quantité préparée/restante, consommation)
  - `ListFormules` : FormuleStatsWidget (total formules, actives, ingrédients, coût moyen)
  - `ListMatierePremieres` : MatierePremiereStatsWidget (stock total, alertes, valeur, nombre matières)
  - `ListDistributions` : DistributionStatsWidget (total distributions, quantité, par animal/lot)
  - `ListMouvementStocks` : MouvementStockStatsWidget (total mouvements, entrées, sorties, balance)
  - Tous les widgets utilisent `InteractsWithPageTable` et réagissent aux filtres du tableau

- **Widgets sur les pages de listing - Module Santé Animale** (2026-03-30)
  - `ListEvenementSantes` : EvenementSanteStatsWidget (événements, en cours, résolus, coût)
  - `ListTraitements` : TraitementsStatsWidget (traitements, en cours, attentes actives, coût)
  - `ListVaccinations` : VaccinationsStatsWidget (vaccinations, rappels effectués/à faire, coût)
  - `ListSuiviTraitements` : SuiviTraitementsStatsWidget (suivis, administrés, en attente, taux)

- **Template exploitation_name.blade.php** (2026-03-30)
  - Affichage du nom de l'exploitation avec logo (si disponible)
  - Informations optionnelles : SIRET, adresse, téléphone, email
  - Styles Tailwind intégrés
  - Gestion du cas "aucune exploitation sélectionnée"
  - Utilisable via `@include('exploitation_name')` ou avec paramètre

- **Module Alimentation - Vues enrichies** (2026-03-30)
  - **Lot Aliment** :
    - Widget `LotAlimentStatsWidget` avec 4 statistiques (quantité préparée, restante, consommation, distributions)
    - Page `ViewLotAliment` avec actions : Distribuer, Dupliquer, Historique
    - Infolist avec 7 sections : Informations, Quantités, Composition, Coûts, Distributions, Mouvements, Gestion
    - Taux de consommation calculé et affiché avec code couleur
    - Liens vers formule, distributions, mouvements de stock
  
  - **Distribution** :
    - Widget `DistributionStatsWidget` avec 4 statistiques (quantité distribuée, par animal, stock restant, type)
    - Page `ViewDistribution` avec actions : Modifier, Voir lot aliment, Voir destinataire
    - Infolist avec 6 sections : Informations, Quantités, Notes, Détails lot, Contexte
    - Calcul automatique du stock après distribution
    - Liens vers animal ou lot destinataire
  
  - **Matière Première** :
    - Widget `MatierePremiereStatsWidget` avec 4 statistiques (stock, seuil, jours, CMP)
    - Page `ViewMatierePremiere` avec actions : Entrée/Sortie stock, Historique
    - Infolist avec 6 sections : Général, Stock, Économique, Fournisseur, Gestion, Mouvements
    - Calcul des jours de stock restants (basé sur moyenne 30 jours)
    - Historique des 10 derniers mouvements avec liens
  
  - **Formule Alimentaire** :
    - Widget `FormuleStatsWidget` avec 4 statistiques (ingrédients, coût/kg, lots produits, statut)
    - Page `ViewFormule` avec actions : Produire un lot, Dupliquer, Historique
    - Infolist avec 10 sections : Général, Espèce, Nutrition, Minéraux, Ingrédients, Coûts, Historique
    - Vérification automatique total = 100 kg
    - Calcul automatique du coût basé sur les ingrédients
  
  - **Mouvement de Stock** :
    - Widget `MouvementStockStatsWidget` avec 4 statistiques (type, quantité, coût, date)
    - Page `ViewMouvementStock` avec actions : Modifier, Voir matière, Voir lot
    - Infolist avec 4 sections : Informations, Contexte, Impact Stock, Audit
    - Calcul automatique stock avant/après mouvement
    - État du stock dynamique (OK/Alerte/Critique)

- **Documentation Alimentation** (2026-03-30)
  - `docs/alimentation_mapping.md` : Mapping technique complet du module
  - `docs/alimentation_dco.md` : Dossier de Conception Détaillée
  - 6 entités documentées avec attributs, relations, règles métier
  - 5 algorithmes de traitements détaillés
  - Workflows métier : création formule, production lot, distribution, gestion stock

- **Gestion automatique des références** (2026-03-30)
  - Génération auto des références Lot Aliment (LA-YYYYMMDD-NNN)
  - Incrémentation automatique du numéro séquentiel
  - Référence unique par exploitation et par jour

- **Gestion automatique des stocks** (2026-03-30)
  - Décrémentation automatique des matières premières lors de la production
  - Création des mouvements de stock associés
  - Transactions DB pour garantir l'intégrité des données
  - Calcul du CMP (Coût Moyen Pondéré) à chaque entrée

- **Champs calculés automatiquement** (2026-03-30)
  - `pourcentage` dans formules_ingredients (basé sur quantite_kg)
  - `cout_kg_calcule` dans formules (basé sur ingrédients × CMP)
  - `cout_total_eur` dans lots_aliment (quantité × coût/kg)
  - `quantite_restante_kg` initialisé à `quantite_preparee_kg`

### Changed
- **FormuleForm** : Calcul automatique du pourcentage et du coût (2026-03-30)
  - `mutateRelationshipDataBeforeCreateUsing` pour calculer pourcentage
  - `mutateRelationshipDataBeforeSaveUsing` pour mise à jour
  - Validation visuelle : total doit égaler 100 kg
  - Placeholder avec code couleur (✅/⚠️)

- **CreateFormule & EditFormule** : Calcul du coût automatique (2026-03-30)
  - `mutateFormDataBeforeCreate/Save` pour calculer `cout_kg_calcule`
  - Formule : Σ(quantité × CMP matière) / 100

- **CreateLotAliment** : Production avec gestion de stock (2026-03-30)
  - `handleRecordCreation` avec transaction DB
  - Création des mouvements de sortie pour chaque ingrédient
  - Décrémentation du stock des matières premières
  - Calcul automatique du coût total

- **MatierePremiereInfolist** : Refonte complète (2026-03-30)
  - Remplacement des Stat par TextEntry formatés
  - Utilisation de `lastMouvements` accessor
  - Sections organisées avec icônes et couleurs

- **LotAlimentInfolist** : Refonte complète (2026-03-30)
  - 7 sections thématiques avec icônes
  - RepeatableEntry pour ingrédients et distributions
  - Calcul du taux de consommation
  - Liens vers toutes les ressources liées

- **DistributionInfolist** : Refonte complète (2026-03-30)
  - 6 sections avec informations contextuelles
  - Calcul du stock après distribution
  - Formatage personnalisé des quantités

- **FormuleInfolist** : Refonte complète (2026-03-30)
  - 10 sections détaillées
  - Composition complète avec totaux
  - Historique des lots produits
  - Coût pour 100 kg calculé

### Fixed
- **Field 'pourcentage' doesn't have a default value** (2026-03-30)
  - Migration modifiée : ajout de `->default(0)` sur `pourcentage`
  - Formulaire : `dehydrated(true)` au lieu de `false`
  - Calcul automatique avant sauvegarde

- **Field 'quantite_restante_kg' doesn't have a default value** (2026-03-30)
  - Migration créée : valeur par défaut à 0
  - `CreateLotAliment` : initialisation à `quantite_preparee_kg`

- **Référence Lot Aliment non générée** (2026-03-30)
  - `mutateFormDataBeforeCreate` : appel de `LotAliment::generateReference()`
  - Méthode corrigée pour utiliser `created_at` au lieu de `date_preparation`

### Removed
- Champs `dehydrated(false)` inutiles dans les formulaires (2026-03-30)
- Calculs côté client remplacés par des calculs serveur

---

## [3.2.0] - 2026-03-29
