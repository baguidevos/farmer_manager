# Module Alimentation - Mapping Complet

## Vue d'ensemble

Le module **Alimentation** permet la gestion complète de l'alimentation du cheptel : des matières premières aux distributions, en passant par la formulation et la préparation des lots d'aliment.

---

## Architecture Technique

### Stack Technologique
- **Framework** : Laravel 11+
- **Admin Panel** : Filament v3+
- **Base de données** : MySQL 8+
- **Frontend** : Vite + TailwindCSS v4

---

## Mapping des Entités

### 1. Matières Premières

#### Modèle
| Élément | Valeur |
|---------|--------|
| **Classe** | `App\Models\MatierePremiere` |
| **Table** | `matieres_premieres` |
| **Clé primaire** | `id` (bigint) |
| **Clé étrangère** | `exploitation_id` → `exploitations.id` |

#### Attributs Principaux
| Champ | Type | Description |
|-------|------|-------------|
| `nom` | string(200) | Nom de la matière |
| `categorie` | string(30) | céréale, tourteau, mineral, vitamine, fourrage, additif, autre |
| `unite_mesure` | string(10) | Unité (kg, L, etc.) |
| `quantite_actuelle` | decimal(12,3) | Stock actuel |
| `seuil_alerte_quantite` | decimal(10,3) | Seuil d'alerte stock |
| `cout_unitaire_eur` | decimal(10,4) | Prix d'achat unitaire |
| `cout_moyen_pondere` | decimal(10,4) | CMP calculé |
| `fournisseur` | string(200) | Nom fournisseur |
| `emplacement` | string(100) | Localisation stockage |

#### Relations
| Relation | Type | Modèle lié |
|----------|------|------------|
| `exploitation` | BelongsTo | `Exploitation` |
| `createur` | BelongsTo | `User` |
| `mouvements` | HasMany | `MouvementStock` |
| `formulesIngredients` | HasMany | `FormuleIngredient` |

#### Scopes
- `actif()` : Filtre les matières actives
- `enAlerte()` : Filtre les matières sous le seuil d'alerte

#### Helpers
- `isEnAlerte()` : Vérifie si stock ≤ seuil
- `isCritique()` : Vérifie si stock ≤ 50% du seuil

---

### 2. Formules Alimentaires

#### Modèle
| Élément | Valeur |
|---------|--------|
| **Classe** | `App\Models\Formule` |
| **Table** | `formules` |
| **Clé primaire** | `id` (bigint) |
| **Clé étrangère** | `exploitation_id` → `exploitations.id` |

#### Attributs Principaux
| Champ | Type | Description |
|-------|------|-------------|
| `nom` | string(200) | Nom de la formule |
| `description` | text | Description détaillée |
| `espece_cible` | string(20) | bovin, caprin, ovin, volaille, porcin, mixte |
| `categorie_animaux` | string(50) | croissance, engraissement, lactation, reproduction |
| `proteines_pct` | decimal(5,2) | Taux de protéines |
| `energie_mj` | decimal(6,2) | Énergie métabolisable (MJ/kg) |
| `fibres_pct` | decimal(5,2) | Taux de fibres |
| `calcium_g` | decimal(6,2) | Calcium (g/kg) |
| `phosphore_g` | decimal(6,2) | Phosphore (g/kg) |
| `cout_kg_calcule` | decimal(8,4) | Coût calculé au kg |
| `statut` | string(20) | active, archivee |
| `version` | smallint | Version de la formule |
| `formule_parent_id` | bigint | Formule source si duplication |

#### Relations
| Relation | Type | Modèle lié |
|----------|------|------------|
| `exploitation` | BelongsTo | `Exploitation` |
| `createdBy` | BelongsTo | `User` |
| `formuleParent` | BelongsTo | `Formule` |
| `ingredients` | HasMany | `FormuleIngredient` (ordonné) |
| `lotsAliment` | HasMany | `LotAliment` |

#### Scopes
- `active()` : Filtre les formules actives
- `espece($espece)` : Filtre par espèce cible

#### Helpers
- `isActive()` : Vérifie statut actif
- `verifierStocks($quantiteKg)` : Vérifie disponibilité ingrédients

---

### 3. Ingrédients de Formule (Table Pivot)

#### Modèle
| Élément | Valeur |
|---------|--------|
| **Classe** | `App\Models\FormuleIngredient` |
| **Table** | `formules_ingredients` |
| **Clé primaire** | `id` (bigint) |

#### Attributs
| Champ | Type | Description |
|-------|------|-------------|
| `formule_id` | bigint | FK vers formules |
| `matiere_id` | bigint | FK vers matieres_premieres |
| `quantite_kg` | decimal(10,3) | Quantité pour 100kg de formule |
| `pourcentage` | decimal(5,2) | Pourcentage calculé |
| `ordre` | smallint | Ordre d'incorporation |

#### Relations
| Relation | Type | Modèle lié |
|----------|------|------------|
| `formule` | BelongsTo | `Formule` |
| `matiere` | BelongsTo | `MatierePremiere` |

---

### 4. Lots d'Aliment

#### Modèle
| Élément | Valeur |
|---------|--------|
| **Classe** | `App\Models\LotAliment` |
| **Table** | `lots_aliment` |
| **Clé primaire** | `id` (bigint) |

#### Attributs Principaux
| Champ | Type | Description |
|-------|------|-------------|
| `exploitation_id` | bigint | FK vers exploitations |
| `formule_id` | bigint | FK vers formules |
| `reference` | string(30) | Réf unique (LA-YYYYMMDD-NNN) |
| `quantite_preparee_kg` | decimal(10,3) | Quantité produite |
| `quantite_restante_kg` | decimal(10,3) | Stock restant |
| `date_preparation` | timestamp | Date fabrication |
| `emplacement` | string(100) | Silo A, Silo B, etc. |
| `cout_total_eur` | decimal(10,2) | Coût total |
| `prepare_par` | bigint | Utilisateur ayant préparé |

#### Relations
| Relation | Type | Modèle lié |
|----------|------|------------|
| `formule` | BelongsTo | `Formule` |
| `exploitation` | BelongsTo | `Exploitation` |
| `preparePar` | BelongsTo | `User` |
| `distributions` | HasMany | `Distribution` |
| `mouvementsStock` | HasMany | `MouvementStock` |

#### Scopes
- `disponible()` : Lots avec stock > 0

#### Helpers
- `hasStock()` : Vérifie stock restant
- `tauxConsommation()` : Calcule % consommé
- `generateReference($exploitationId)` : Génère réf unique

---

### 5. Distributions

#### Modèle
| Élément | Valeur |
|---------|--------|
| **Classe** | `App\Models\Distribution` |
| **Table** | `distributions` |
| **Clé primaire** | `id` (bigint) |

#### Attributs Principaux
| Champ | Type | Description |
|-------|------|-------------|
| `exploitation_id` | bigint | FK vers exploitations |
| `lot_aliment_id` | bigint | FK vers lots_aliment |
| `destinataire_type` | string(10) | animal ou lot |
| `animal_id` | bigint | FK nullable vers animaux |
| `lot_id` | bigint | FK nullable vers lots |
| `quantite_kg` | decimal(10,3) | Quantité distribuée |
| `quantite_par_animal_kg` | decimal(8,3) | Quantité/animal (si lot) |
| `nombre_animaux` | int | Effectif du lot |
| `date_distribution` | timestamp | Date distribution |
| `observateur` | string(200) | Nom observateur |
| `notes` | text | Observations |

#### Relations
| Relation | Type | Modèle lié |
|----------|------|------------|
| `lotAliment` | BelongsTo | `LotAliment` |
| `animal` | BelongsTo | `Animal` |
| `lot` | BelongsTo | `Lot` |
| `enregistrePar` | BelongsTo | `User` |

#### Scopes
- `parAnimal()` : Filtre distributions individuelles
- `parLot()` : Filtre distributions par lot

#### Validation
- Contrainte CHECK : `animal_id` XOR `lot_id` selon `destinataire_type`

---

### 6. Mouvements de Stock

#### Modèle
| Élément | Valeur |
|---------|--------|
| **Classe** | `App\Models\MouvementStock` |
| **Table** | `mouvements_stock` |
| **Clé primaire** | `id` (bigint) |

#### Attributs Principaux
| Champ | Type | Description |
|-------|------|-------------|
| `exploitation_id` | bigint | FK vers exploitations |
| `matiere_id` | bigint | FK vers matieres_premieres |
| `type` | string(10) | entree, sortie, ajustement, perte |
| `quantite` | decimal(12,3) | Quantité (toujours positive) |
| `cout_unitaire_eur` | decimal(10,4) | Coût unitaire |
| `date_mouvement` | timestamp | Date mouvement |
| `motif` | text | Motif du mouvement |
| `reference_externe` | string(100) | Réf fournisseur/bon |
| `lot_aliment_id` | bigint | FK nullable si production |

#### Relations
| Relation | Type | Modèle lié |
|----------|------|------------|
| `matiere` | BelongsTo | `MatierePremiere` |
| `lotAliment` | BelongsTo | `LotAliment` |
| `enregistrePar` | BelongsTo | `User` |

#### Scopes
- `entrees()` : Filtre les entrées
- `sorties()` : Filtre les sorties

---

## Ressources Filament

### 1. MatierePremiereResource
| Élément | Configuration |
|---------|--------------|
| **Slug** | `matieres-premieres` |
| **Navigation** | Alimentation (sort: 1) |
| **Badge** | Nombre de matières en alerte stock |
| **Pages** | List, Create, View, Edit |

### 2. FormuleResource
| Élément | Configuration |
|---------|--------------|
| **Slug** | `formules-alimentaires` |
| **Navigation** | Alimentation (sort: 2) |
| **Badge** | Nombre de formules actives |
| **Pages** | List, Create, View, Edit |

### 3. LotAlimentResource
| Élément | Configuration |
|---------|--------------|
| **Slug** | `lots-aliment` |
| **Navigation** | Alimentation (sort: 3) |
| **Badge** | Nombre de lots disponibles |
| **Pages** | List, Create, View, Edit |

### 4. DistributionResource
| Élément | Configuration |
|---------|--------------|
| **Slug** | `distributions` |
| **Navigation** | Alimentation (sort: 4) |
| **Badge** | Distributions du jour |
| **Pages** | List, Create, View, Edit |

---

## Widget Dashboard

### StatsAlimentationWidget
| Métrique | Description |
|----------|-------------|
| **Stock Total** | Somme des stocks MP + évolution |
| **Stock Bas** | Alertes stock < 10kg |
| **Distributions ce mois** | Nombre + kg distribués |
| **Entrées stock** | Total entrées du mois |
| **Sorties stock** | Total sorties du mois |

---

## Workflows Métier

### 1. Création d'une Formule
```
1. Saisir infos générales (nom, espèce, catégorie)
2. Définir valeurs nutritionnelles
3. Ajouter ingrédients via Repeater
   - Sélection matière première
   - Saisir quantité (kg/100kg)
   - Pourcentage calculé auto
4. Validation : total = 100%
5. Calcul auto du coût/kg
```

### 2. Production d'un Lot d'Aliment
```
1. Sélectionner formule active
2. Saisir quantité à produire
3. Vérification stocks ingrédients
4. Génération référence auto (LA-YYYYMMDD-NNN)
5. Création mouvement de sortie pour chaque ingrédient
6. Calcul coût total
```

### 3. Distribution d'Aliment
```
1. Sélectionner lot d'aliment disponible
2. Choisir destinataire (animal ou lot)
3. Saisir quantité distribuée
4. Calcul quantité par animal (si lot)
5. Décrémentation stock lot aliment
6. Enregistrement distribution
```

### 4. Gestion Stock Matières Premières
```
Entrée :
1. Création mouvement type "entree"
2. Mise à jour quantite_actuelle (+)
3. Recalcul CMP

Sortie :
1. Création mouvement type "sortie"
2. Mise à jour quantite_actuelle (-)
3. Lien vers lot_aliment si production
```

---

## Contraintes et Règles Métier

### Intégrité des Données
- **Formule** : Total ingrédients = 100%
- **Distribution** : animal_id XOR lot_id (CHECK constraint)
- **LotAliment** : Référence unique par exploitation
- **MouvementStock** : Quantité toujours positive (type porte le signe)

### Alertes
- Stock MP ≤ seuil_alerte_quantite → Alerte
- Stock MP ≤ 50% seuil → Critique
- Lot aliment : quantite_restante = 0 → Épuisé

### Calculs Automatiques
- `quantite_actuelle` MP : Somme mouvements (entrées - sorties)
- `pourcentage` ingrédient : (quantite_kg / total) × 100
- `cout_kg_calcule` : Somme (quantité × coût_unitaire) / 100
- `tauxConsommation` : ((préparée - restante) / préparée) × 100

---

## Index de Performance

### matieres_premieres
- `(exploitation_id)`
- `(exploitation_id, categorie)`
- `(exploitation_id, actif)`

### formules
- `(exploitation_id)`
- `(exploitation_id, espece_cible, statut)`

### formules_ingredients
- `(formule_id, matiere_id)` UNIQUE
- `(formule_id)`
- `(matiere_id)`

### lots_aliment
- `(exploitation_id, reference)` UNIQUE
- `(exploitation_id)`
- `(date_preparation)`
- `(formule_id)`

### distributions
- `(exploitation_id)`
- `(exploitation_id, animal_id)`
- `(exploitation_id, lot_aliment_id)`
- `(exploitation_id, date_distribution)`

### mouvements_stock
- `(exploitation_id)`
- `(exploitation_id, matiere_id, date_mouvement)`
- `(lot_aliment_id)`

---

## Fichiers du Module

### Models (app/Models/)
```
├── MatierePremiere.php
├── Formule.php
├── FormuleIngredient.php
├── LotAliment.php
├── Distribution.php
└── MouvementStock.php
```

### Resources (app/Filament/Resources/)
```
├── MatierePremieres/
│   ├── MatierePremiereResource.php
│   ├── Pages/
│   │   ├── ListMatierePremieres.php
│   │   ├── CreateMatierePremiere.php
│   │   ├── ViewMatierePremiere.php
│   │   └── EditMatierePremiere.php
│   ├── Schemas/
│   │   ├── MatierePremiereForm.php
│   │   └── MatierePremiereInfolist.php
│   └── Tables/
│       └── MatierePremieresTable.php
│
├── Formules/
│   ├── FormuleResource.php
│   ├── Pages/
│   │   ├── ListFormules.php
│   │   ├── CreateFormule.php
│   │   ├── ViewFormule.php
│   │   └── EditFormule.php
│   ├── Schemas/
│   │   ├── FormuleForm.php
│   │   └── FormuleInfolist.php
│   └── Tables/
│       └── FormulesTable.php
│
├── LotAliments/
│   ├── LotAlimentResource.php
│   ├── Pages/
│   │   ├── ListLotAliments.php
│   │   ├── CreateLotAliment.php
│   │   ├── ViewLotAliment.php
│   │   └── EditLotAliment.php
│   ├── Schemas/
│   │   ├── LotAlimentForm.php
│   │   └── LotAlimentInfolist.php
│   └── Tables/
│       └── LotAlimentsTable.php
│
└── Distributions/
    ├── DistributionResource.php
    ├── Pages/
    │   ├── ListDistributions.php
    │   ├── CreateDistribution.php
    │   ├── ViewDistribution.php
    │   └── EditDistribution.php
    ├── Schemas/
    │   ├── DistributionForm.php
    │   └── DistributionInfolist.php
    └── Tables/
        └── DistributionsTable.php
```

### Migrations (database/migrations/)
```
├── 2026_01_01_000021_create_matieres_premieres_table.php
├── 2026_01_01_000022_create_formules_table.php
├── 2026_01_01_000023_create_formules_ingredients_table.php
├── 2026_01_01_000024_create_lots_aliment_table.php
├── 2026_01_01_000025_create_mouvements_stock_table.php
└── 2026_01_01_000026_create_distributions_table.php
```

### Widgets (app/Filament/Widgets/)
```
└── StatsAlimentationWidget.php
```

---

## Points d'Extension

### Services (à créer)
- `AlimentationService` : Logique métier transversale
- `FormuleService` : Validation et calcul formules
- `LotAlimentService` : Production et références
- `DistributionService` : Distribution et décrémentation
- `StockService` : Gestion mouvements et CMP

### Observers (à créer)
- `MatierePremiereObserver` : Màj stock depuis mouvements
- `LotAlimentObserver` : Màj stock depuis distributions
- `FormuleObserver` : Recalcul coût à modification

### Rules (à créer)
- `FormuleCompleteRule` : Total = 100%
- `StockSufficientRule` : Stock disponible suffisant
- `DistributionQuantiteRule` : Quantité ≤ stock restant

### Notifications (à créer)
- `StockBasNotification` : Alerte seuil atteint
- `LotEpuiseNotification` : Lot aliment épuisé
- `FormuleInactiveNotification` : Formule archivée utilisée
