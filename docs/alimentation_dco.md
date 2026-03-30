# Module Alimentation - DCO (Dossier de Conception Détaillée)

## 1. Introduction

### 1.1 Objet du Document
Ce document présente la conception détaillée du module **Alimentation** du système Farmer Manager. Il décrit l'architecture technique, les modèles de données, les traitements, et les interfaces utilisateur.

### 1.2 Périmètre
Le module Alimentation couvre :
- La gestion des **matières premières** (stocks, approvisionnements)
- La **formulation** d'aliments (recettes nutritionnelles)
- La **production** de lots d'aliment
- La **distribution** aux animaux
- Le **suivi** des consommations et coûts

### 1.3 Références
- [Mapping Complet](alimentation_mapping.md)
- [Schéma de Base de Données](../database_schema.md)

---

## 2. Architecture Générale

### 2.1 Diagramme de Classes

```
┌─────────────────────────────────────────────────────────────────────────┐
│                           MODULE ALIMENTATION                           │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                         │
│  ┌──────────────────┐          ┌──────────────────┐                    │
│  │ MatierePremiere  │◄─────────│ FormuleIngredient│                    │
│  ├──────────────────┤          ├──────────────────┤                    │
│  │ - nom            │          │ - quantite_kg    │                    │
│  │ - categorie      │          │ - pourcentage    │                    │
│  │ - quantite_...   │          │ - ordre          │                    │
│  │ - cout_unitaire  │          └────────┬─────────┘                    │
│  └────────┬─────────┘                   │ 1                            │
│           │ N                          │                               │
│           │                            │ N                             │
│           │                   ┌────────▼─────────┐                    │
│           │                   │     Formule      │                    │
│           │                   ├──────────────────┤                    │
│           │                   │ - nom            │                    │
│           │                   │ - espece_cible   │                    │
│           │                   │ - proteines_pct  │                    │
│           │                   │ - cout_kg_...    │                    │
│           │                   └────────┬─────────┘                    │
│           │                            │ 1                            │
│           │                            │                               │
│           │                            │ N                             │
│           │                   ┌────────▼─────────┐                    │
│           │                   │    LotAliment    │                    │
│           │                   ├──────────────────┤                    │
│           │                   │ - reference      │                    │
│           │                   │ - quantite_...   │                    │
│           │                   │ - date_prepa     │                    │
│           │                   └────────┬─────────┘                    │
│           │                            │ 1                            │
│           │                            │                               │
│           │                            │ N                             │
│           │                   ┌────────▼─────────┐                    │
│           │                   │   Distribution   │                    │
│           │                   ├──────────────────┤                    │
│           │                   │ - quantite_kg    │                    │
│           │                   │ - date_dist      │                    │
│           │                   └────────┬─────────┘                    │
│           │                           │                               │
│  ┌────────▼─────────┐                 │                               │
│  │ MouvementStock   │                 │ N                             │
│  ├──────────────────┤                 │                               │
│  │ - type           │                 │                               │
│  │ - quantite       │                 │                               │
│  │ - date_mouv      │                 │                               │
│  └──────────────────┘                 │                               │
│                                                                         │
│  ┌──────────────────┐          ┌──────────────────┐                    │
│  │     Exploitation │          │       User       │                    │
│  └──────────────────┘          └──────────────────┘                    │
│                                                                         │
└─────────────────────────────────────────────────────────────────────────┘
```

### 2.2 Principes de Conception

#### 2.2.1 Multi-tenancy
Toutes les entités sont rattachées à une **exploitation** via `exploitation_id`. Un scope global filtre automatiquement les données par exploitation active.

#### 2.2.2 Traçabilité
- Chaque mouvement de stock est enregistré avec date, utilisateur et référence
- Les lots d'aliment ont une référence unique générée automatiquement
- Les distributions sont liées aux animaux ou lots destinataires

#### 2.2.3 Immuabilité
- Les formules archivées restent consultables
- Les lots d'aliment consommés restent en historique
- Les mouvements de stock ne sont jamais supprimés (ajustements possibles)

---

## 3. Modèles de Données

### 3.1 MatierePremiere

#### 3.1.1 Structure
```php
class MatierePremiere extends Model
{
    protected $table = 'matieres_premieres';
    
    protected $fillable = [
        'exploitation_id',
        'nom',
        'categorie',
        'unite_mesure',
        'quantite_actuelle',
        'seuil_alerte_quantite',
        'seuil_alerte_jours',
        'cout_unitaire_eur',
        'cout_moyen_pondere',
        'fournisseur',
        'code_fournisseur',
        'emplacement',
        'actif',
        'created_par',
    ];
}
```

#### 3.1.2 Règles de Gestion
| Règle | Description |
|-------|-------------|
| RG-MP-01 | `quantite_actuelle` = Σ(entrées) - Σ(sorties) |
| RG-MP-02 | CMP recalculé à chaque entrée : `(ancien_stock × ancien_CMP + nouvelle_quantité × nouveau_prix) / nouveau_stock` |
| RG-MP-03 | Alerte si `quantite_actuelle` ≤ `seuil_alerte_quantite` |
| RG-MP-04 | Critique si `quantite_actuelle` ≤ 50% du seuil |

#### 3.1.3 Invariants
- `quantite_actuelle` ≥ 0
- `categorie` ∈ {cereale, tourteau, mineral, vitamine, fourrage, additif, autre}
- `unite_mesure` ≠ NULL

---

### 3.2 Formule

#### 3.2.1 Structure
```php
class Formule extends Model
{
    protected $table = 'formules';
    
    protected $fillable = [
        'exploitation_id',
        'nom',
        'description',
        'espece_cible',
        'categorie_animaux',
        'proteines_pct',
        'energie_mj',
        'fibres_pct',
        'calcium_g',
        'phosphore_g',
        'cout_kg_calcule',
        'statut',
        'version',
        'formule_parent_id',
        'created_par',
    ];
}
```

#### 3.2.2 Règles de Gestion
| Règle | Description |
|-------|-------------|
| RG-F-01 | Σ(pourcentages ingrédients) = 100% |
| RG-F-02 | `cout_kg_calcule` = Σ(quantité_i × coût_i) / 100 |
| RG-F-03 | Version incrémentée à chaque modification majeure |
| RG-F-04 | Une formule archivee ne peut être utilisée pour nouveau lot |

#### 3.2.3 Valeurs Nutritionnelles Cibles (par espèce)

| Espèce | Protéines | Énergie (MJ) | Fibres | Calcium | Phosphore |
|--------|-----------|--------------|--------|---------|-----------|
| Bovin (croissance) | 14-16% | 10-12 | 8-12% | 6-8g | 4-6g |
| Bovin (lactation) | 16-18% | 12-14 | 6-10% | 8-10g | 5-7g |
| Caprin (entretien) | 10-12% | 9-11 | 12-18% | 5-7g | 3-5g |
| Volaille (ponte) | 16-18% | 11-13 | 4-6% | 35-40g | 6-8g |
| Porcin (engraiss.) | 14-16% | 13-15 | 3-5% | 7-9g | 6-8g |

---

### 3.3 LotAliment

#### 3.3.1 Structure
```php
class LotAliment extends Model
{
    protected $table = 'lots_aliment';
    
    protected $fillable = [
        'exploitation_id',
        'formule_id',
        'reference',
        'quantite_preparee_kg',
        'quantite_restante_kg',
        'date_preparation',
        'emplacement',
        'cout_total_eur',
        'prepare_par',
    ];
}
```

#### 3.3.2 Règles de Gestion
| Règle | Description |
|-------|-------------|
| RG-LA-01 | Référence = `LA-YYYYMMDD-NNN` (NNN =序号 journalier) |
| RG-LA-02 | `quantite_restante_kg` = `quantite_preparee_kg` - Σ(distributions) |
| RG-LA-03 | Un lot est disponible si `quantite_restante_kg` > 0 |
| RG-LA-04 | `cout_total_eur` = `quantite_preparee_kg` × `cout_kg_calcule` formule |

#### 3.3.3 Algorithme de Génération de Référence
```
Fonction generateReference(exploitation_id):
    date = now().format('Ymd')
    seq = COUNT(lots WHERE exploitation_id AND date_preparation = today) + 1
    reference = "LA-" + date + "-" + PAD(seq, 3, '0')
    Retourner reference
```

---

### 3.4 Distribution

#### 3.4.1 Structure
```php
class Distribution extends Model
{
    protected $table = 'distributions';
    
    protected $fillable = [
        'exploitation_id',
        'lot_aliment_id',
        'destinataire_type',
        'animal_id',
        'lot_id',
        'quantite_kg',
        'quantite_par_animal_kg',
        'nombre_animaux',
        'date_distribution',
        'observateur',
        'notes',
        'enregistre_par',
    ];
}
```

#### 3.4.2 Règles de Gestion
| Règle | Description |
|-------|-------------|
| RG-D-01 | Si `destinataire_type` = 'animal' alors `animal_id` requis |
| RG-D-02 | Si `destinataire_type` = 'lot' alors `lot_id` requis |
| RG-D-03 | `quantite_kg` ≤ `quantite_restante_kg` du lot aliment |
| RG-D-04 | `quantite_par_animal_kg` = `quantite_kg` / `nombre_animaux` |
| RG-D-05 | Décrémentation automatique du stock lot aliment |

---

### 3.5 MouvementStock

#### 3.5.1 Structure
```php
class MouvementStock extends Model
{
    protected $table = 'mouvements_stock';
    
    protected $fillable = [
        'exploitation_id',
        'matiere_id',
        'type',
        'quantite',
        'cout_unitaire_eur',
        'date_mouvement',
        'motif',
        'reference_externe',
        'lot_aliment_id',
        'enregistre_par',
    ];
}
```

#### 3.5.2 Règles de Gestion
| Règle | Description |
|-------|-------------|
| RG-MS-01 | `type` ∈ {entree, sortie, ajustement, perte} |
| RG-MS-02 | `quantite` toujours positive (le signe est dans `type`) |
| RG-MS-03 | Si `type` = 'sortie' et `lot_aliment_id` → production aliment |
| RG-MS-04 | Mise à jour `quantite_actuelle` MP après INSERT mouvement |

#### 3.5.3 Types de Mouvements

| Type | Impact Stock | Impact CMP | Cas d'usage |
|------|--------------|------------|-------------|
| entree | + | Recalculé | Achat fournisseur, production interne |
| sortie | - | Inchangé | Utilisation production, distribution directe |
| ajustement | + ou - | Inchangé | Inventaire, correction erreur |
| perte | - | Inchangé | Péremption, avarie, vol |

---

## 4. Traitements

### 4.1 Créer une Formule

#### 4.1.1 Préconditions
- L'exploitation existe
- Au moins une matière première est disponible

#### 4.1.2 Postconditions
- La formule est créée avec statut 'active'
- Les ingrédients sont associés avec pourcentages
- Le coût calculé est initialisé

#### 4.1.3 Algorithme
```
Fonction creerFormule(données):
    Transaction DB BEGIN
    
    // 1. Validation
    Si données.ingredients est vide:
        Lever exception "Au moins un ingrédient requis"
    
    total_quantite = Σ(ingredient.quantite_kg)
    Si total_quantite ≠ 100:
        Lever exception "Le total des ingrédients doit être 100 kg"
    
    // 2. Création formule
    formule = new Formule()
    formule.remplir(données)
    formule.cout_kg_calcule = calculerCoutMoyen(données.ingredients)
    formule.save()
    
    // 3. Création ingrédients
    Pour chaque ingredient_data dans données.ingredients:
        ingredient = new FormuleIngredient()
        ingredient.formule_id = formule.id
        ingredient.matiere_id = ingredient_data.matiere_id
        ingredient.quantite_kg = ingredient_data.quantite_kg
        ingredient.pourcentage = (ingredient_data.quantite_kg / 100) * 100
        ingredient.ordre = ingredient_data.ordre
        ingredient.save()
    
    Transaction DB COMMIT
    Retourner formule
```

#### 4.1.4 Calcul du Coût Moyen
```
Fonction calculerCoutMoyen(ingredients):
    cout_total = 0
    Pour chaque ingredient dans ingredients:
        matiere = MatierePremiere.find(ingredient.matiere_id)
        cout_ingredient = ingredient.quantite_kg × matiere.cout_unitaire_eur
        cout_total = cout_total + cout_ingredient
    
    // Pour 100 kg de formule
    Retourner cout_total / 100
```

---

### 4.2 Produire un Lot d'Aliment

#### 4.2.1 Préconditions
- Formule existe et est active
- Stocks matières premières suffisants

#### 4.2.2 Postconditions
- Lot d'aliment créé avec référence unique
- Mouvements de sortie créés pour chaque ingrédient
- Stock matières premières décrémenté

#### 4.2.3 Algorithme
```
Fonction produireLotAliment(formule_id, quantite_kg, emplacement, utilisateur):
    Transaction DB BEGIN
    
    // 1. Chargement formule et ingrédients
    formule = Formule.with('ingredients.matiere').find(formule_id)
    
    Si formule.statut ≠ 'active':
        Lever exception "Formule inactive"
    
    // 2. Vérification stocks
    Pour chaque ingredient dans formule.ingredients:
        quantite_requise = (ingredient.quantite_kg × quantite_kg) / 100
        Si ingredient.matiere.quantite_actuelle < quantite_requise:
            Lever exception "Stock insuffisant pour " + ingredient.matiere.nom
    
    // 3. Génération référence
    reference = LotAliment.generateReference(formule.exploitation_id)
    
    // 4. Création lot
    lot = new LotAliment()
    lot.exploitation_id = formule.exploitation_id
    lot.formule_id = formule.id
    lot.reference = reference
    lot.quantite_preparee_kg = quantite_kg
    lot.quantite_restante_kg = quantite_kg
    lot.date_preparation = now()
    lot.emplacement = emplacement
    lot.cout_total_eur = quantite_kg × formule.cout_kg_calcule
    lot.prepare_par = utilisateur.id
    lot.save()
    
    // 5. Création mouvements de sortie
    Pour chaque ingredient dans formule.ingredients:
        quantite_requise = (ingredient.quantite_kg × quantite_kg) / 100
        
        mouvement = new MouvementStock()
        mouvement.exploitation_id = formule.exploitation_id
        mouvement.matiere_id = ingredient.matiere_id
        mouvement.type = 'sortie'
        mouvement.quantite = quantite_requise
        mouvement.cout_unitaire_eur = ingredient.matiere.cout_moyen_pondere
        mouvement.date_mouvement = now()
        mouvement.motif = 'Production lot aliment: ' + reference
        mouvement.lot_aliment_id = lot.id
        mouvement.enregistre_par = utilisateur.id
        mouvement.save()
        
        // 6. Mise à jour stock matière
        ingredient.matiere.quantite_actuelle -= quantite_requise
        ingredient.matiere.save()
    
    Transaction DB COMMIT
    Retourner lot
```

---

### 4.3 Distribuer de l'Aliment

#### 4.3.1 Préconditions
- Lot d'aliment existe avec stock > 0
- Animal ou lot destinataire existe

#### 4.3.2 Postconditions
- Distribution enregistrée
- Stock lot aliment décrémenté
- Quantité par animal calculée (si distribution par lot)

#### 4.3.3 Algorithme
```
Fonction distribuerAliment(lot_aliment_id, destinataire_type, destinataire_id, quantite_kg, utilisateur):
    Transaction DB BEGIN
    
    // 1. Chargement lot
    lot = LotAliment.find(lot_aliment_id)
    
    Si lot.quantite_restante_kg < quantite_kg:
        Lever exception "Stock insuffisant. Reste: " + lot.quantite_restante_kg + " kg"
    
    // 2. Validation destinataire
    Si destinataire_type = 'animal':
        animal = Animal.find(destinataire_id)
        Si animal est NULL ou animal.archived_at ≠ NULL:
            Lever exception "Animal invalide"
        lot_id = NULL
        nombre_animaux = 1
        quantite_par_animal = quantite_kg
        
    Sinon Si destinataire_type = 'lot':
        lot_animaux = Lot.find(destinataire_id)
        Si lot_animaux est NULL ou !lot_animaux.actif:
            Lever exception "Lot d'animaux invalide"
        animal_id = NULL
        nombre_animaux = lot_animaux.animaux.count()
        quantite_par_animal = quantite_kg / nombre_animaux
    
    // 3. Création distribution
    distribution = new Distribution()
    distribution.exploitation_id = lot.exploitation_id
    distribution.lot_aliment_id = lot.id
    distribution.destinataire_type = destinataire_type
    distribution.animal_id = animal_id
    distribution.lot_id = lot_id
    distribution.quantite_kg = quantite_kg
    distribution.quantite_par_animal_kg = quantite_par_animal
    distribution.nombre_animaux = nombre_animaux
    distribution.date_distribution = now()
    distribution.enregistre_par = utilisateur.id
    distribution.save()
    
    // 4. Décrémentation stock lot
    lot.quantite_restante_kg -= quantite_kg
    lot.save()
    
    // 5. Optionnel: Création mouvement stock
    // (si on veut tracer la distribution comme mouvement)
    
    Transaction DB COMMIT
    Retourner distribution
```

---

### 4.4 Gérer les Entrées de Stock

#### 4.4.1 Préconditions
- Matière première existe
- Bon de livraison ou facture disponible

#### 4.4.2 Postconditions
- Mouvement d'entrée créé
- Stock matière première incrémenté
- CMP recalculé

#### 4.4.3 Algorithme
```
Fonction entrerStock(matiere_id, quantite, prix_unitaire, reference_fournisseur, utilisateur):
    Transaction DB BEGIN
    
    // 1. Chargement matière
    matiere = MatierePremiere.find(matiere_id)
    
    // 2. Calcul nouveau CMP
    ancien_stock = matiere.quantite_actuelle
    ancien_cmp = matiere.cout_moyen_pondere ?? 0
    
    nouvelle_valeur_stock = (ancien_stock × ancien_cmp) + (quantite × prix_unitaire)
    nouveau_stock = ancien_stock + quantite
    
    Si nouveau_stock > 0:
        nouveau_cmp = nouvelle_valeur_stock / nouveau_stock
    Sinon:
        nouveau_cmp = prix_unitaire
    
    // 3. Création mouvement
    mouvement = new MouvementStock()
    mouvement.exploitation_id = matiere.exploitation_id
    mouvement.matiere_id = matiere.id
    mouvement.type = 'entree'
    mouvement.quantite = quantite
    mouvement.cout_unitaire_eur = prix_unitaire
    mouvement.date_mouvement = now()
    mouvement.reference_externe = reference_fournisseur
    mouvement.enregistre_par = utilisateur.id
    mouvement.save()
    
    // 4. Mise à jour matière
    matiere.quantite_actuelle = nouveau_stock
    matiere.cout_moyen_pondere = nouveau_cmp
    matiere.save()
    
    Transaction DB COMMIT
    Retourner mouvement
```

---

## 5. Interfaces Utilisateur

### 5.1 Liste des Matières Premières

#### 5.1.1 Tableau de Données
| Colonne | Type | Tri | Filtre |
|---------|------|-----|--------|
| Nom | Texte | Oui | Recherche texte |
| Catégorie | Badge | Oui | Select multiple |
| Stock actuel | Nombre | Oui | Range |
| Seuil alerte | Nombre | Non | - |
| Statut | Badge | Oui | Select |
| Actions | Boutons | - | - |

#### 5.1.2 Actions Disponibles
- **Voir** : Navigation vers détail
- **Modifier** : Édition matière
- **Entrée stock** : Modal d'entrée
- **Sortie stock** : Modal de sortie
- **Archiver** : Désactivation (si pas utilisée)

#### 5.1.3 Indicateurs Visuels
- 🟢 Stock > seuil : Badge vert
- 🟡 Stock ≤ seuil : Badge orange "Stock bas"
- 🔴 Stock ≤ 50% seuil : Badge rouge "Critique"

---

### 5.2 Détail d'une Formule

#### 5.2.1 Sections
1. **Informations Générales**
   - Nom, espèce cible, catégorie
   - Statut, version
   - Description

2. **Valeurs Nutritionnelles**
   - Protéines, énergie, fibres
   - Calcium, phosphore
   - Affichage en grille 4 colonnes

3. **Ingrédients**
   - Tableau avec : Matière, Quantité (kg), Pourcentage (%), Ordre
   - Total pourcentage affiché en footer
   - Code couleur : ✅ = 100%, ⚠️ ≠ 100%

4. **Coûts**
   - Coût calculé au kg
   - Historique des versions (futur)

#### 5.2.2 Actions
- **Dupliquer** : Crée copie avec statut 'brouillon'
- **Modifier** : Édition formule
- **Archiver** : Bascule statut à 'archivee'
- **Exporter** : PDF/Excel de la fiche

---

### 5.3 Création de Lot d'Aliment

#### 5.3.1 Champs de Saisie
| Champ | Type | Obligatoire | Défaut |
|-------|------|-------------|--------|
| Formule | Select | Oui | - |
| Quantité à préparer | Number | Oui | - |
| Emplacement | Select | Oui | Silo A |
| Notes | Textarea | Non | - |

#### 5.3.2 Affichages Dynamiques
- **Référence** : Auto-générée, affichée en disabled
- **Ingrédients requis** : Placeholder avec quantités calculées
- **Coût total estimé** : Calculé en temps réel
- **Vérification stocks** : Badge ✅/⚠️ par ingrédient

#### 5.3.3 Validation
```javascript
Règles:
- formule_id: required|exists:formules
- quantite_preparee_kg: required|numeric|min:1|max:10000
- emplacement: required|string|max:100

Validation stock:
Pour chaque ingrédient:
    requis = (quantite_kg / 100) × quantite_preparee_kg
    Si requis > stock_actuel:
        Erreur: "Stock insuffisant pour {matiere}"
```

---

### 5.4 Distribution d'Aliment

#### 5.4.1 Champs de Saisie
| Champ | Type | Obligatoire | Dynamique |
|-------|------|-------------|-----------|
| Lot d'aliment | Select | Oui | Filtre: stock > 0 |
| Type destinataire | Radio | Oui | - |
| Lot d'animaux | Select | Conditionnel | Si type = lot |
| Animal | Select | Conditionnel | Si type = animal |
| Quantité (kg) | Number | Oui | Max: stock restant |
| Nombre d'animaux | Number | Conditionnel | Si type = lot |
| Date | DateTime | Oui | now() |
| Observateur | Text | Non | User connecté |
| Notes | Textarea | Non | - |

#### 5.4.2 Calculs Automatiques
```
quantite_par_animal_kg = quantite_kg / nombre_animaux
stock_apres_distribution = lot.quantite_restante_kg - quantite_kg
```

#### 5.4.3 Alertes
- ⚠️ Si quantité > 10% du stock restant
- ⚠️ Si lot aliment bientôt épuisé (< 5 kg)

---

## 6. Widget Dashboard

### 6.1 StatsAlimentationWidget

#### 6.1.1 Positionnement
- **Emplacement** : Dashboard principal
- **Tri** : 7
- **Colonnes** : 4 (responsive)

#### 6.1.2 Métriques Affichées

| Stat | Calcul | Description | Icône |
|------|--------|-------------|-------|
| Stock Total | Σ(MP.quantite_actuelle) | Toutes matières | 📦 CircleStack |
| Stock Bas | COUNT(MP WHERE stock < 10) | Alertes | ⚠️ Exclamation |
| Distributions mois | COUNT(Dist WHERE month = now) | Activité | 📊 ArrowRightCircle |
| Entrées stock | Σ(Mouv.entree WHERE month = now) | Appro. | 📥 ArrowDownTray |

#### 6.1.3 Codes Couleur
- **Succès** (vert) : Stock suffisant, entrées ≥ sorties
- **Attention** (orange) : Stock bas, entrées < sorties
- **Info** (bleu) : Informations normales

---

## 7. Sécurité et Permissions

### 7.1 Rôles Utilisateurs

| Rôle | Lecture | Création | Modification | Suppression |
|------|---------|----------|--------------|-------------|
| Owner | ✅ | ✅ | ✅ | ✅ |
| Admin | ✅ | ✅ | ✅ | ❌ |
| Member | ✅ | ✅ | Limité | ❌ |

### 7.2 Permissions par Entité

#### Matières Premières
- **Voir** : Tous membres exploitation
- **Créer** : Admin, Owner
- **Modifier** : Admin, Owner (sauf stock)
- **Entrée/Sortie stock** : Admin, Owner, Member (avec permission)

#### Formules
- **Voir** : Tous membres
- **Créer** : Admin, Owner
- **Modifier** : Créateur, Admin, Owner
- **Archiver** : Admin, Owner

#### Lots d'Aliment
- **Voir** : Tous membres
- **Créer** : Admin, Owner
- **Modifier** : Créateur, Admin, Owner

#### Distributions
- **Voir** : Tous membres
- **Créer** : Tous membres
- **Modifier** : Créateur, Admin, Owner

---

## 8. Audit et Traçabilité

### 8.1 Informations de Traçabilité

Chaque entité conserve :
- `created_at` : Date création
- `updated_at` : Date modification
- `created_par` / `enregistre_par` : Utilisateur créateur

### 8.2 Historisation

#### Mouvements de Stock
Tous les mouvements sont conservés indéfiniment. Permet de :
- Retracer l'historique complet d'une matière
- Calculer les consommations par période
- Identifier les écarts d'inventaire

#### Distributions
Historique conservé 5 ans (obligation réglementaire).

#### Formules
- Versions successives conservées
- `formule_parent_id` trace la filiation

---

## 9. Performances

### 9.1 Indexation

#### Index Simples
```sql
-- Matières premières
INDEX idx_mp_exploitation (exploitation_id)
INDEX idx_mp_categorie (exploitation_id, categorie)
INDEX idx_mp_actif (exploitation_id, actif)

-- Formules
INDEX idx_f_exploitation (exploitation_id)
INDEX idx_f_espece_statut (exploitation_id, espece_cible, statut)

-- Lots aliment
INDEX idx_la_exploitation (exploitation_id)
INDEX idx_la_date (date_preparation)
INDEX idx_la_formule (formule_id)

-- Distributions
INDEX idx_d_exploitation (exploitation_id)
INDEX idx_d_animal (exploitation_id, animal_id)
INDEX idx_d_date (exploitation_id, date_distribution)

-- Mouvements stock
INDEX idx_ms_exploitation (exploitation_id)
INDEX idx_ms_matiere_date (exploitation_id, matiere_id, date_mouvement)
```

#### Index Uniques
```sql
-- Formules ingrédients
UNIQUE INDEX uq_fi_formule_matiere (formule_id, matiere_id)

-- Lots aliment référence
UNIQUE INDEX uq_la_exploitation_ref (exploitation_id, reference)
```

### 9.2 Optimisations Requêtes

#### Eager Loading
Toujours charger les relations :
```php
// Formules
Formule::with('ingredients.matiere')->get();

// Lots aliment
LotAliment::with('formule', 'preparePar')->get();

// Distributions
Distribution::with('lotAliment.formule', 'animal', 'lot')->get();
```

#### Caching
- **Stock MP** : Cache 5 min, invalidé à chaque mouvement
- **Coût formules** : Recalculé à la modification, stocké en DB
- **Stats widget** : Cache 1 heure

---

## 10. Évolutions Futures

### 10.1 Court Terme (v1.1)

| Fonctionnalité | Description | Priorité |
|----------------|-------------|----------|
| Alertes auto | Notifications stock bas par email | Haute |
| Inventaire | Interface de comptage physique | Haute |
| Export PDF | Fiches formules, lots | Moyenne |
| Historique CMP | Graphique évolution coûts | Moyenne |

### 10.2 Moyen Terme (v1.2)

| Fonctionnalité | Description | Priorité |
|----------------|-------------|----------|
| Rations journalières | Planification des distributions | Haute |
| Besoins nutritionnels | Calcul selon poids, âge, production | Haute |
| Optimisation formules | Suggestions automatiques | Moyenne |
| Intégration balance | Import pesées automatiques | Basse |

### 10.3 Long Terme (v2.0)

| Fonctionnalité | Description |
|----------------|-------------|
| Module achats | Commandes fournisseurs, réceptions |
| Gestion multi-dépôts | Stocks par emplacement |
| Analyse prédictive | ML pour optimisation rations |
| API mobile | Saisie distributions sur tablette |

---

## 11. Annexes

### 11.1 Glossaire

| Terme | Définition |
|-------|------------|
| **Matière Première (MP)** | Ingrédient de base (céréale, tourteau, minéral) |
| **Formule** | Recette d'aliment composée de plusieurs MP |
| **Lot d'aliment** | Batch de production basé sur une formule |
| **Distribution** | Don d'aliment à un animal ou lot |
| **CMP** | Coût Moyen Pondéré, méthode de valorisation de stock |
| **GMQ** | Gain Moyen Quotidien (lié à la performance alimentaire) |

### 11.2 Références Réglementaires

- **Traçabilité** : Règlement UE 178/2002
- **Hygiène** : Règlement UE 852/2004
- **Alimentation animale** : Règlement UE 767/2009

### 11.3 Contacts

| Rôle | Nom | Email |
|------|-----|-------|
| Product Owner | À définir | - |
| Lead Dev | À définir | - |
| Expert Métier | À définir | - |

---

**Document créé le** : 30/03/2026  
**Version** : 1.0  
**Statut** : Brouillon
