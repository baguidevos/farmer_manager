# FarmManager - Product Requirements Document

**Version** : 1.0
**Date** : Mars 2026
**Auteur** : MiniMax Agent
**Statut** : Final

---

## 1. Résumé Exécutif

FarmManager est une application web de gestion de ferme d'élevage multi-espèces, conçue pour répondre aux besoins non satisfaits du marché. Le marché des logiciels de gestion d'élevage est en forte croissance, passant de 3,16 milliards USD en 2025 à 8,13 milliards USD projetés en 2032 (CAGR de 14,45%).

**Problème identifié** : Les solutions actuelles présentent des lacunes critiques : gestion alimentaire absente ou rudimentaire, support multi-espèces limité (focalisation bovine), et traçabilité fragmentée.

**Solution** : FarmManager propose une plateforme intégrée couvrant :
- Gestion animale multi-espèces (caprins, volailles, bovins, ovins, porcins)
- Module de formulation et distribution alimentaire (fonctionnalité absente chez tous les concurrents majeurs)
- Traçabilité complète de la naissance à la vente
- Fonctionnement hors-ligne pour les zones rurales

**Différenciateurs clés** :
1. Gestion alimentaire intégrée avec formulation de recettes
2. Support authentique multi-espèces (pas un afterthought)
3. Traçabilité unifiée "ferme à l'assiette"
4. Architecture offline-first

---

## 2. Objectifs du Produit

### 2.1 Objectifs Métiers

| Objectif | Métrique | Cible |
|----------|----------|-------|
| Part de marché | Croissance annuelle utilisateurs | 50% YoY |
| Revenus | ARR (Annual Recurring Revenue) | 500K EUR à 3 ans |
| Rétention | Taux de rétention mensuel | > 90% |
| Conversion | Trial-to-paid | > 25% |

### 2.2 Objectifs Utilisateurs

| Objectif | Description |
|----------|-------------|
| **Réduction du temps administratif** | Diminuer de 40% le temps passé sur la gestion paperwork |
| **Amélioration de la traçabilité** | Accéder à l'historique complet d'un animal en moins de 3 clics |
| **Optimisation des coûts alimentaires** | Réduire de 15% les coûts d'alimentation via formulation optimale |
| **Conformité réglementaire** | Générer rapports de traçabilité en moins de 5 minutes |

### 2.3 Objectifs Techniques

- Disponibilité : 99,5% uptime
- Temps de réponse : < 2 secondes pour les opérations standards
- Support mobile : Interface responsive fonctionnant sur smartphones et tablettes
- Offline capability : Full functionality sans connexion, sync automatique

---

## 3. Personas Utilisateurs

### 3.1 Pierre - Éleveur Caprin Traditionnel

| Attribut | Description |
|----------|-------------|
| **Âge** | 45 ans |
| **Profil** | 200 chèvres, France rurale |
| **Compétences tech** | Modérées - utilise WhatsApp, mais pas à l'aise avec les logiciels complexes |
| **Besoins clés** | Simplicité, fonctionnement hors-ligne, spécifique caprins |
| **Douleurs actuels** | Logiciels trop complexes, ne supportent pas bien les caprins |

*Scénario d'usage* : Pierre enregistre une mise-bas le matin à l'étable avec son smartphone, sans connexion. L'application synchronise quand il rentre chez lui.

### 3.2 Marie - Éleveuse Bovins Laitiers

| Attribut | Description |
|----------|-------------|
| **Âge** | 38 ans |
| **Profil** | 120 têtes, Normandie, conformité欧盟 obligatoire |
| **Compétences tech** | Bonnes - utiliseExcel, outils de gestion de troupeau |
| **Besoins clés** | Traçabilité lait, conformité réglementaire, gestion reproduction |
| **Douleurs actuels** | Trop d'outils séparés, pas d'intégration,registres manuels fastidieux |

*Scénario d'usage* : Marie génère un rapport de traçabilité pour son inspection欧盟 en 3 clics, couvrant vaccinations, alimentation et poids des 30 derniers jours.

### 3.3 Jean-Pierre - Polyéleveur

| Attribut | Description |
|----------|-------------|
| **Âge** | 55 ans |
| **Profil** | Bovins + caprins + volailles, Afrique de l'Ouest |
| **Compétences tech** | Basiques - téléphone mobile principal |
| **Besoins clés** | Multi-espèces, offline critique, langue locale |
| **Douleurs actuels** | Pas de solution adaptée au contexte rural africain |

*Scénario d'usage* : Jean-Pierre utilise FarmManager uniquement via connexion mobile intermittente. Les données se syncronisent automatiquement quand le réseau est disponible.

### 3.4 Sophie - Responsable Qualité

| Attribut | Description |
|----------|-------------|
| **Âge** | 32 ans |
| **Profil** | Coopérative agricole, supervision 5 fermes |
| **Compétences tech** | Excellentes |
| **Besoins clés** | Traçabilité complète, rapports conformité, analyses croisées |
| **Douleurs actuels** | Lacunes de traçabilité entre ateliers, consolidation manuelle des données |

*Scénario d'usage* : Sophie consulte un tableau de bord consolidé de toutes les fermes, identifie les anomalies de poids sur un lot de bovins en возрастade, et déclenche une alerte vers l'éleveur concerné.

---

## 4. Spécifications Fonctionnelles

### 4.1 Module Gestion Animale

#### 4.1.1 Enregistrement et Identification des Animaux

**Fonctionnalités** :

| Fonctionnalité | Description | Priorité |
|----------------|-------------|----------|
| ID unique auto-généré | Système d'identification unique par animal | P0 |
| Numéro de boucle/RFID | Possibilité d'enregistrer et scanner codes RFID | P0 |
| Photo animale | Attribution de photo pour identification visuelle | P1 |
| Informations personnelles | Race, variété, sexe, date naissance, date acquisition | P0 |

**Spécifications détaillées** :
- Le numéro d'identification doit être unique au sein de l'exploitation
- Format recommandé : [ESPECE]-[ANNEE]-[SEQUENCE] (ex: CAP-2026-0042)
- Support du scan RFID via caméra smartphone (lectura кодов 2D)
- Champs optionnels : couleur, marques, observations

**Validation** :
- Numéro d'identification : obligatoire, alphanumérique, max 20 caractères
- Date acquisition : ne peut pas être dans le futur
- Poids initial : numérique positif, unité configurable (kg ou lives)

#### 4.1.2 Gestion Multi-Espèces

**Espèces supportées** :

| Espèce | Statut | Fonctionnalités spécifiques |
|--------|--------|----------------------------|
| Caprins | P0 | Complète |
| Bovins | P0 | Complète |
| Ovins | P0 | Complète |
| Porcins | P1 | Complète |
| Volailles | P0 | Syntaxeponte, race, usage (chair/ponte) |

**Architecture multi-espèces** :
- Une seule base de données avec champ `espece` discriminant
- Formulaires adaptatifs selon l'espèce sélectionnée
- Paramètres et normes physiologiques par espèce (poids mature, croissance, reproduction)
- Tableaux de bord et statistiques filtrables par espèce

#### 4.1.3 Enregistrement de Naissance

**Flux** :

```
1. Sélection de la mère (femelle gestante)
2. Saisie date/heure naissance
3. Saisie poids naissance
4. Détermination sexe
5. Évaluation état santé (score 1-5)
6. Génération automatique ID nouveau-né
7. Association mère-petit
8. Mise à jour statut mère (allaitement, disponible pour reproduction)
```

**Spécifications** :
- Support des mises-bas multiples (portées)
- Pour les volailles : enregistrement groupé (nombre de poussins)
- Calcul automatique de l'intervalle vêlage/agnelage moyen
- Alerte si gestation prolongée au-delà des normes

**Champs enregistrés** :
| Champ | Type | Obligatoire |
|-------|------|-------------|
| Date naissance | DateTime | Oui |
| Poids naissance | Decimal | Oui |
| Sexe | Enum (M/F) | Oui |
| État santé | Enum (1-5) | Oui |
| Observations | Text | Non |
| ID mère | FK Animal | Auto |

#### 4.1.4 Gestion des Maladies

**Fonctionnalités** :

| Fonctionnalité | Description |
|----------------|-------------|
| Symptômes | Liste prédéfinie + personnalisée |
| Diagnostic | Champ texte libre + codes pathologie |
| Traitement | Médicament, dosage, durée, voie administration |
| Suivi | Calendrier de suivi, rappels automatiques |
| Temps d'attente | Gestion withdrawal period avant vente/consommation |

**Spécifications** :
- Notifications automatiques 7 jours avant fin temps d'attente
- Historique complet consultable par autorité compétente
- Coûts associés enregistrement (médicaments, vétérinaires)
- Possibilité d'attacher documents (ordonnances, résultats laboratoire)

**Modélisation événement maladie** :
```
{
  id: UUID,
  animal_id: UUID,
  date_debut: DateTime,
  symptomes: [String],
  diagnostic: String,
  traitement: {
    medicament: String,
    dosage: String,
    duree_jours: Integer,
    frequence: String,
    voie: Enum (orale, injective, locale)
  },
  veterinaire: String,
  temps_attente_jours: Integer,
  date_fin_temps_attente: Date,
  cout: Decimal
}
```

#### 4.1.5 Enregistrement de Décès

**Flux** :

```
1. Confirmation décès (éviter erreur)
2. Saisie date/heure décès
3. Sélection cause décès (prédéfinie + autre)
4. Synopsis médical (lien avec derniers événements santé)
5. Option : demande autopsie/prélèvement
6. Génération rapport décès
7. Archivage automatique du dossier
8. Mise à jour inventaire (animal retiré du troupeau actif)
```

**Causes prédéfinies** :
- Maladie infectieuse
- Maladie digestive
- Problème respiratoire
- Prédation
- Accident
- Indéterminée
- Autre (saisie libre)

**Spécifications** :
- Animaux deceased stockés dans table archivée (pas supprimés)
- Taux de mortalité calculé automatiquement (décès/effectif moyen)
- Alertes si taux anormalement élevé

#### 4.1.6 Gestion des Soins et Vaccinations

**Types de soins** :

| Type | Exemples |
|------|----------|
| Vaccination | Clostridioses, pasteurellose, fièvre aphteuse |
| Vermifuge | Traitement antiparasitaire interne |
| Soin préventif | Supplementations, tonte, parage onglons |
| Soin curatif | Traitement blessure, soin oculaire |

**Spécifications** :
- Rappels automatiques configurables (ex: rappel vaccination 6 mois après)
- Programme de vaccination par espèce (template modifiable)
- Enregistrement lot vaccinal (numéro lot, date expiration)
- Coût unitaire et total par soin

#### 4.1.7 Lots et Groupes d'Animaux

**Fonctionnalités** :
- Création/modification de lots (par enclos,zone,lot de réforme, etc.)
- Assignation individuelle ou groupée d'animaux
- Transfert entre lots
- Dissolution de lot
- Statistiques par lot (effectif, poids moyen, GMQ)

**Entité Lot** :
```
{
  id: UUID,
  exploitation_id: UUID,
  nom: String,
  type: Enum (enclos, lots_engraissement, lots_reproduction, lots_transformation),
  date_creation: Date,
  capacite_max: Integer (optionnel)
}
```

### 4.2 Module Gestion de l'Alimentation

#### 4.2.1 Stocks de Matières Premières

**Fonctionnalités** :

| Fonctionnalité | Description |
|----------------|-------------|
| Ajout matière | Nom, catégorie, unité, quantité initiale, fournisseur, coût |
| Catégories | Céréales, tourteaux, minéraux, vitamines, fourrages, autres |
| Mouvements | Entrées (achats) et sorties (consommation, pertes) |
| Alertes | Notification quand stock < seuil configuré |

**Catégories de matières premières** :

| Catégorie | Exemples |
|-----------|----------|
| Céréales | Maïs, orge, blé, avoine, sorgho |
| Tourteaux | Tourteau de soja, tournesol, colza |
| Minéraux | Calcium, phosphore, sel, oligo-éléments |
| Vitamines | Prémix vitaminiques, suppléments |
| Fourrages | Foin, ensilage, pâturage (en quantité) |
| Additifs | Enzymes, probiotiques, acidifiants |

**Spécifications techniques** :
- Quantité actuelle calculée automatiquement : Σ(entrées) - Σ(sorties)
- Coût moyen pondéré automatiquement
- Valorisation totale du stock = Σ(quantité × coût moyen)
- Seuil d'alerte configurable par matière (quantité absolue ou jours de stock)

#### 4.2.2 Formules de Préparation

**Fonctionnalités** :

| Fonctionnalité | Description |
|----------------|-------------|
| Création formule | Nom, description, espèce cible, ingrédients avec proportions |
| Calcul automatique | Quantité ingrédients pour quantité aliment desired |
| Valeurs nutritionnelles | Calcul automatique protéines, énergie, fibres, minéraux |
| Coût au kg | Estimation coût total par kg d'aliment |
| Validation | Alerte si valeurs hors normes physiologiques |

**Modélisation formule** :
```
{
  id: UUID,
  nom: String,
  description: Text,
  espece_cible: Enum (caprin, bovin, ovin, porcin, volaille, mixte),
  ingredients: [
    {
      matiere_premiere_id: UUID,
      quantite_kg: Decimal,
      pourcentage: Decimal
    }
  ],
  valeurs_nutritionnelles: {
    proteines_pct: Decimal,
    energie_MJ: Decimal,
    fibres_pct: Decimal,
    calcium_g: Decimal,
    phosphore_g: Decimal
  },
  cout_kg_calcule: Decimal,
  statut: Enum (active, archivee)
}
```

**Validation nutritionnelle** :
- Plages de normes par espèce et catégorie (croissance, lactation, engraissement)
- Avertissement visuel si valeur hors plage (sans blocage)
- Suggestions d'ajustement

#### 4.2.3 Préparation Automatique

**Flux** :

```
1. Sélection formule
2. Vérification automatique des stocks disponibles
3. Saisie quantité aliment à préparer
4. Calcul automatique : quantité chaque ingrédient requise
5. Vérification stocks suffisant → si non, suggestion réduction quantité
6. Confirmation préparation
7. Génération ordre de préparation (checklist)
8. Déduction automatique des stocks après confirmation
9. Création lot aliment (avec date, quantité, formule utilisée)
```

**Spécifications** :
- Quantité minimale préparable : 1 kg
- Précision calcul : 2 décimales
- Lot aliment généré = lien entre formule + quantité préparée + date + emplacement

#### 4.2.4 Distribution

**Modes de distribution** :

| Mode | Description |
|------|-------------|
| Par animal | Attribution individuelle de quantité |
| Par lot | Distribution égalitaire à tous les animaux du lot |
| Mixte | Quantité variable par sous-groupe dans lot |

**Enregistrement distribution** :
```
{
  id: UUID,
  lot_aliment_id: UUID,
  destination: {
    type: Enum (animal, lot),
    ids: [UUID]
  },
  quantites: {
    animal_id: Decimal,  // ou lots : quantite_par_animal
  },
  date_distribution: DateTime,
  observeateur: String,
  notes: Text
}
```

**Spécifications** :
- Vérification stock lot aliment disponible avant distribution
- Alerte si quantité à distribuer > stock disponible
- Mise à jour automatique stock lot aliment après distribution
- Historique complet traçabilité (qui a mangé quoi, quand)

#### 4.2.5 Alertes Stocks Bas

**Configuration** :
- Seuil personnalisé par matière première
- Unité : quantité absolue OU jours de consommation estimée
- Destinataires : email, SMS, notification in-app

**Types d'alertes** :
| Niveau | Déclencheur | Action |
|--------|-------------|--------|
| Info | Stock < 150% seuil | Avertissement doux |
| Warning | Stock < seuil | Notification standard |
| Critical | Stock < 50% seuil | Alerte prioritaire + suggestion commande |

---

### 4.3 Module Traçabilité

#### 4.3.1 Historique Complet par Animal

**Contenu de l'historique** :

| Catégorie | Données |
|-----------|---------|
| Identification | ID, numéro officiel, race, sexe, origine |
| Naissance | Date, lieu, mère, père (si connu), poids naissance |
| Reprodction | IA, gestations, mises-bas, intervalle vêlage |
| Santé | Maladies, soins, vaccinations, poids successifs |
| Alimentation | Distributions reçues, formules consommées |
| Mort/Sortie | Date sortie, cause, destination (vente, abattage, décès) |

**Affichage** :
- Timeline chronologique avec icônes par type d'événement
- Filtrable par période et type d'événement
- Exportable en PDF

#### 4.3.2 Traçabilité Alimentaire

**Question réponduue** : "Qui a mangé quoi, quand, combien ?"

**Fonctionnalités** :
- Recherche par animal : toutes les distributions reçues
- Recherche par lot aliment : tous les animaux ayant consommé ce lot
- Recherche par formule : historique d'utilisation d'une formule
- Recherche par période : consommations sur période donnée

**Rapports traçabilité alimentaire** :
- Lot de fabrication → distributions → animaux
- Animal → historique alimentaire complet
- Conformité avec temps d'attente médicamenteux

#### 4.3.3 Génération de Rapports

**Types de rapports** :

| Type | Contenu | Format |
|------|---------|--------|
| Synthèse exploitation | Effectifs, naissances, décès, KPIs période | PDF, Excel |
| Performance alimentation | Consommations, coûts, GMQ | PDF, Excel, Graphiques |
| Santé troupeau | Maladies, soins, vaccinations, coûts | PDF, Excel |
| Traçabilité lot | Historique complet d'un lot de fabrication | PDF |
| Conformité | Rapport orienté inspection/réglementation | PDF |

**Options de personnalisation** :
- Période sélectionnable (date début/fin)
- Filtres par espèce, lot, catégorie
- Niveau de détail (synthétique/détaillé)
- Logo exploitation sur rapports (optionnel)

**Spécifications export** :
- PDF : mise en page professionnelle, paginé, avec en-tête/pied de page
- Excel : données tabulaires brutes, graphique intégré si pertinent
- Graphiques : PNG exportable, responsive

#### 4.3.4 Conformité Réglementaire

**Exigences supportées** :
- Identification bovine (ODE/Déclaration PAC)
- Registre d'élevage (arrêté ministériel français)
- Certification bio (BCP, CAB)
- Normes européennes de traçabilité (CE 1760/2000)
- Export pays tiers (certificats sanitaires)

**Fonctionnalités** :
- Templates de rapports préformatés selon réglementation
- Archivage légal : conservation données 5 ans minimum
- Horodatage certifié de toutes les modifications
- Génération IDossier électronique (format interopérable)

### 4.4 Module Dashboard

#### 4.4.1 KPIs et Indicateurs Clés

**Effectif** :

| KPI | Calcul | Fréquence mise à jour |
|-----|--------|----------------------|
| Effectif total | COUNT(animals WHERE statut = 'actif') | Temps réel |
| Effectif par espèce | COUNT par espece | Temps réel |
| Répartition M/F | COUNT par sexe | Temps réel |
| Animaux en lots | COUNT(animals WHERE lot_id IS NOT NULL) | Temps réel |

**Reproduction** :

| KPI | Calcul |
|-----|--------|
| Taux de natalité | (naissances période / femelles reproductrices) × 100 |
| Intervalle moyen vêlage | Moyenne(date vêlage[n] - date vêlage[n-1]) |
| Taux de prolificité | (petits nés / femelles ayant mis-bas) × 100 |

**Santé** :

| KPI | Calcul | Seuil alerte |
|-----|--------|--------------|
| Taux de morbidité | (malades / effectif moyen) × 100 | > 10% |
| Taux de mortalité | (décès / effectif moyen) × 100 | > 5% |
| Taux de réforme | (réformés / effectif moyen) × 100 | contextuel |

**Performance** :

| KPI | Description |
|-----|-------------|
| GMQ (Gain Moyen Quotidien) | (poids final - poids initial) / jours |
| IC (Indice de Consommation) | aliment consommé (kg) / gain poids (kg) |
| Coût aliment/animal | coût total alimentation / effectif |
| Valeur économique troupeau | Σ(valeur unitaire × quantité) par catégorie |

#### 4.4.2 Alertes et Notifications

**Types d'alertes** :

| Catégorie | Déclencheur | Priorité |
|-----------|-------------|----------|
| Stock | Seuil bas atteint | Medium |
| Santé | Animal malade > X jours sans suivi | High |
| Reproduction | Femelle gestation prolongée | Medium |
| Traitement | Fin temps d'attente proche | High |
| Maintenance | Données à archiver | Low |

**Canaux de notification** :
- In-app : centre de notifications
- Email : digest quotidien/semaine
- SMS : alerts critiques uniquement

#### 4.4.3 Graphiques et Visualisations

**Types de graphiques** :

| Type | Usage |
|------|-------|
| Courbe effectif | Évolution troupeau dans le temps |
| Camembert | Répartition par espèce/sexe/lot |
| Histogramme | Distributions de poids |
| Courbe | Évolution GMQ par lot |
| Heatmap | Calendrier des événements (naissances, vaccinations) |

**Interactivité** :
- Hover : affichage détails
- Click : drill-down vers données détaillées
- Filtres : période, espèce, lot
- Export : PNG, SVG

#### 4.4.4 Accès Rapides

**Actions disponibles depuis Dashboard** :

| Action | Cible |
|--------|-------|
| Ajouter animal | Formulaire nouvel animal |
| Enregistrer naissance | Formulaire naissance |
| Nouveau soin | Formulaire soin |
| Préparer aliment | Module préparation |
| Voir alertes | Liste alertes |
| Rapport rapide | Génération rapport |

---

## 5. Spécifications Techniques

### 5.1 Architecture

**Stack technique recommandé** :

| Couche | Technologie | Justification |
|--------|-------------|---------------|
| Frontend | React / Next.js | Composants réutilisables, SSR, SEO |
| Mobile | PWA (Progressive Web App) | Cross-platform, offline-first |
| Backend | Node.js / NestJS | TypeScript, modularité |
| Base de données | PostgreSQL | Robustesse, JSON support, geo |
| Cache | Redis | Sessions, cache requêtes |
| Stockage fichiers | S3-compatible | Photos, documents, rapports |
| Auth | JWT + Refresh tokens | Stateless, secure |
| Sync | Conflict-free replicated data types (CRDT) | Offline sync |

### 5.2 Modèle de Données

**Schéma conceptuel** (14 entités principales) :

```
EXPLOITATION (1) ──────< (N) LOT
                              │
                              │ (1,N)
                              ▼
                            ANIMAL
                              │
            ┌─────────────────┼─────────────────┐
            │                 │                 │
            ▼                 ▼                 ▼
     EVENEMENT_SANTE     POIDS           NAISSANCE
                              │
                              ▼
                       FEMELLE/MERE
                              │
                              ▼
                         DECES/ARCHIVE

MATIERE_PREMIERE ──────< FORMULE ──────> FORMULE_INGREDIENT
                              │
                              ▼
                         LOT_ALIMENT
                              │
                              ▼
                        DISTRIBUTION ──────> ANIMAL/LOT
```

**Entités détaillées** :

| Entité | Attributs clés | Relations |
|--------|----------------|-----------|
| EXPLOITATION | id, nom, adresse, telephone | 1:N vers LOT |
| LOT | id, nom, type, capacite | 1:N vers ANIMAL |
| ANIMAL | id, numero_id, nom, espece, race, sexe, etat_sante | N:1 LOT, 1:N EVENEMENT_SANTE |
| FEMELLE | animal_id, gestaciones | Héritage ANIMAL |
| NAISSANCE | id, mere_id, petit_id, date, poids | 2× N:1 ANIMAL |
| EVENEMENT_SANTE | id, animal_id, type, date, description, cout | N:1 ANIMAL |
| DECES | id, animal_id, date, cause | N:1 ANIMAL |
| POIDS | id, animal_id, poids, date | N:1 ANIMAL |
| MATIERE_PREMIERE | id, nom, categorie, quantite, seuil | 1:N MOUVEMENT_STOCK |
| FORMULE | id, nom, espece_cible, valeurs_nut | 1:N FORMULE_INGREDIENT |
| FORMULE_INGREDIENT | formule_id, matiere_id, quantite, pct | N:1 FORMULE, N:1 MATIERE |
| LOT_ALIMENT | id, formule_id, quantite, date_prep | 1:N DISTRIBUTION |
| DISTRIBUTION | id, lot_aliment_id, animal_id/lot_id, qte | N:1 LOT_ALIMENT |
| MOUVEMENT_STOCK | id, matiere_id, type, quantite, date | N:1 MATIERE_PREMIERE |

### 5.3 API Endpoints Principaux

**Authentification** :
```
POST   /api/auth/register
POST   /api/auth/login
POST   /api/auth/refresh
POST   /api/auth/logout
```

**Animaux** :
```
GET    /api/animals                 # Liste avec filtres
GET    /api/animals/:id             # Détail animal
POST   /api/animals                 # Créer animal
PATCH  /api/animals/:id             # Modifier animal
DELETE /api/animals/:id             # Archiver (soft delete)
GET    /api/animals/:id/history     # Historique complet
```

**Lots** :
```
GET    /api/lots
POST   /api/lots
PATCH  /api/lots/:id
DELETE /api/lots/:id
POST   /api/lots/:id/animals        # Ajouter animaux au lot
```

**Santé** :
```
GET    /api/animals/:id/health-events
POST   /api/health-events
PATCH  /api/health-events/:id
GET    /api/health-events/:id/withdrawal  # Calcul temps d'attente restant
```

**Alimentation** :
```
GET    /api/matteres-premieres
POST   /api/matteres-premieres
PATCH  /api/matteres-premieres/:id
GET    /api/stock-mouvements/:matiere_id
POST   /api/stock-mouvements
GET    /api/formulas
POST   /api/formulas
PATCH  /api/formulas/:id
POST   /api/formulas/:id/calculate  # Calcul nutritionnel
POST   /api/preparations            # Créer lot aliment
GET    /api/distributions
POST   /api/distributions
```

**Traçabilité et Rapports** :
```
GET    /api/trace/animal/:id        # Historique traçabilité animal
GET    /api/trace/lot-aliment/:id   # Distributions d'un lot
GET    /api/reports/:type           # Générer rapport
GET    /api/reports/:id/download     # Télécharger rapport
```

**Dashboard** :
```
GET    /api/dashboard/kpis           # Tous les KPIs
GET    /api/dashboard/alerts        # Alertes actives
GET    /api/dashboard/charts/:type  # Données graphique
```

### 5.4 Exigences Non-Fonctionnelles

| Exigence | Valeur |
|----------|--------|
| Disponibilité | 99,5% (planifiée maintenance 0,5%) |
| Temps de réponse P50 | < 500ms |
| Temps de réponse P95 | < 2s |
| Capacité | 10 000 animaux par exploitation |
| Offline | Full CRUD operations |
| Sync delay | < 30s quand connexion disponible |
| Sécurité | Chiffrement AES-256, TLS 1.3 |
| RGPD | Consentement, droit effacement, portabilité |

---

## 6. Contraintes et Dépendances

### 6.1 Contraintes Techniques

| Contrainte | Description | Impact |
|------------|-------------|--------|
| Navigateurs supportés | Chrome 90+, Firefox 88+, Safari 14+, Edge 90+ | UI compatible |
| Connectivité | Mode offline requis mais sync需要一个 connexion périodique | Architecture |
| Appareils cibles | Desktop (1920×1080 min), tablette (iPad, Android), mobile (360×640 min) | Responsive design |
| Localisation | Français (FR) comme langue par défaut, structure pour i18n | Texte externalisé |

### 6.2 Contraintes Réglementaires

| Réglementation | Exigence | Implication |
|----------------|----------|------------|
| RGPD | Protection données personnelles | Consentement, cryptage, droit effacement |
| Identificiation bovine | ENICAR, boucle RFID | Numérotation conforme |
| Registre d'élevage | Tenue à jour, archivage 5 ans | Modèle de données adapté |
| Certification bio | Cahier des charges CAB/BCP | Traçabilité renforcée |

### 6.3 Dépendances Externes

| Dépendance | Description | Fallback |
|------------|-------------|----------|
| API气候 | Données météo pour estimations | Manual entry |
| Service email | Notifications | Notification in-app uniquement |
| Service SMS | Alertes critiques | Option email only |
| S3 storage | Photos, documents, rapports | Stockage local (offline) |

### 6.4 Hypothèses

1. Les utilisateurs disposent d'un smartphone ou ordinateur avec navigateur moderne
2. Une connexion internet est disponible au moins hebdomadairement pour synchronisation
3. Les utilisateurs ont une formation de base à l'outil informatique
4. L'exploitation dispose d'une connexion électrique pour équipements (non couvert par cette spécification)

---

## 7. Indicateurs de Succès (KPIs)

### 7.1 KPIs Produit

| KPI | Définition | Cible S1 | Cible S2 | Cible S3 |
|-----|------------|----------|----------|----------|
| DAU/MAU | Ratio utilisateurs actifs quotidiens/mensuels | > 30% | > 40% | > 50% |
| Temps до première action | Delai entre inscription et première action réussie | < 10 min | < 5 min | < 3 min |
| Tâches complétées | % utilisateurs complétant le onboarding | > 60% | > 75% | > 85% |
| Net Promoter Score | Recommandation utilisateur | > 30 | > 45 | > 60 |
| Support tickets | Tickets / utilisateur actif / mois | < 0,5 | < 0,3 | < 0,1 |

### 7.2 KPIs Utilisateurs

| KPI | Définition | Cible |
|-----|------------|-------|
| Temps gestion quotidienne | Minutes/jour passées dans l'app | < 30 min |
| Taux adoption alimentation | % utilisateurs utilisant module alimentation | > 40% |
| Rapports générés | Rapports/mois/utilisateur actif | > 2 |
| Alertes traitées | % alertes acknowledgment < 24h | > 80% |

### 7.3 KPIs Techniques

| KPI | Définition | Cible |
|-----|------------|-------|
| Uptime | Disponibilité service | > 99,5% |
| Error rate | % requêtes en erreur (5xx) | < 0,1% |
| Sync success | % sync complet sans conflit | > 99% |
| Page load | Temps chargement page principale | < 3s |

### 7.4 KPIs Métiers

| KPI | Définition | Cible |
|-----|------------|-------|
| MRR | Monthly Recurring Revenue | Selon pricing |
| CAC | Customer Acquisition Cost | < 200 EUR |
| LTV | Lifetime Value | > 1500 EUR |
| LTV/CAC | Ratio viabilité | > 3 |
| Churn | Taux résiliation mensuel | < 3% |

---

## 8. Risques et Mitigation

### 8.1 Risques Techniques

| Risque | Probabilité | Impact | Mitigation |
|--------|-------------|--------|------------|
| Complexité offline sync | Haute | Élevé | Architecture CRDT dès le début, tests exhaustifs |
| Performance à l'échelle | Moyenne | Élevé | Load testing dès S2, optimisation requêtes BDD |
| Sécurité données | Haute | Critique | Audit sécurité tiers, bug bounty program |
| Perte données offline | Basse | Critique | Sync incrémental, backup cloud automatique |

### 8.2 Risques Marché

| Risque | Probabilité | Impact | Mitigation |
|--------|-------------|--------|------------|
| Concurrents intègrent gestion alimentaire | Moyenne | Élevé | Speed to market, focus specialized |
| Adoption lente marché traditionnel | Haute | Moyen | Onboarding personnalisé, ambassador program |
| Prix perçu trop élevé | Moyenne | Moyen | Tiers gratuit pour petit effectif (< 25) |
| Marché réglementaire change | Moyenne | Moyen | Architecture modulable, veille réglementaire |

### 8.3 Risques Opérationnels

| Risque | Probabilité | Impact | Mitigation |
|--------|-------------|--------|------------|
| Capacité support insuffisante | Moyenne | Moyen | Documentation self-service, FAQ, chatbot |
| Mauvaise estimation charge dev | Haute | Élevé | Agile sprints courts, MVP scope discipline |
| Turnover équipe technique | Moyenne | Moyen | Documentation code exhaustive, pair programming |

### 8.4 Plan de Mitigation Priorisé

| # | Action | Responsable | Délai |
|---|--------|-------------|-------|
| 1 | Architecture offline-first validée par prototype | CTO | S0 |
| 2 | Security audit avant beta | Security Lead | S1 |
| 3 | User interviews validación personas | Product Manager | S0 |
| 4 | MVP scope congelé après validation | Product Owner | S0 |
| 5 | Programma ambassador EARLY adopters | Marketing | S1 |

---

## 9. Timeline Suggérée

### 9.1 Phases de Développement

```
[Phase 0 : Setup] ── [Phase 1 : MVP] ── [Phase 2 : V1] ── [Phase 3 : V2]
   4 semaines        12 semaines       16 semaines      16 semaines
```

### 9.2 Phase 0 : Setup (Semaines 1-4)

| Livrable | Description |
|----------|-------------|
| Repository code | Structure projet, CI/CD pipeline |
| Environnement dev | Docker, base de données locale |
| Design system | Composants UI de base, tokens |
| Prototype offline | Démonstrateur sync conflict resolution |

**Critère de passage** : Prototype offline fonctionnel avec sync

### 9.3 Phase 1 : MVP (Semaines 5-16)

**Scope** :
- Gestion animale : CRUD animaux, lots, Naissance, Décès (sans maladie)
- Dashboard : KPIs basiques, alertes simples
- Traçabilité : Historique animal, export PDF basique

**Livrables** :
| Semaine | Livrable |
|---------|----------|
| 8 | Auth + Gestion animaux (CRUD) + Lots |
| 12 | Birth/Death + Dashboard KPIs |
| 16 | Historique + Export + Beta launch |

**Critère de passage** : 5 beta testers actifs utilisant l'app 3+ semaines

### 9.4 Phase 2 : V1 (Semaines 17-32)

**Scope** :
- Gestion maladie/soins/vaccinations
- Module alimentation complet (stocks, formules, préparation, distribution)
- Rapports avance (PDF, Excel)
- Notifications email/SMS

**Livrables** :
| Semaine | Livrable |
|---------|----------|
| 22 | Gestion santé + rappels |
| 26 | Module alimentation (stocks + formules) |
| 30 | Distribution + Alerts |
| 32 | Rapports avance + V1 release |

**Critère de passage** : 25% utilisateurs trial-to-paid

### 9.5 Phase 3 : V2 (Semaines 33-48)

**Scope** :
- Multi-exploitation (pour coopératives)
- Intégrations IoT (balance, capteurs température)
- Application native iOS/Android (en plus de PWA)
- API publique

**Livrables** :
| Semaine | Livrable |
|---------|----------|
| 38 | Multi-exploitation dashboard |
| 42 | Connecteurs IoT (API ouverte) |
| 46 | Mobile apps soumission store |
| 48 | V2 release + API documentation |

**Critère de passage** : 3 intégrations tierces actives

---

## 10. Annexes

### A. Glossaire

| Terme | Définition |
|-------|------------|
| **CRDT** | Conflict-free Replicated Data Type -数据结构 permettant sync sans conflit |
| **GMQ** | Gain Moyen Quotidien - indicateur de croissance (kg/jour) |
| **IC** | Indice de Consommation - ratio aliment/poids gained |
| **PWA** | Progressive Web App - application web avec fonctionnalités natives |
| **ODE** | Organisme Départemental de l'Élevage |
| **PAC** | Politique Agricole Commune |
| **PLF** | Precision Livestock Farming - technologies de monitoring en temps réel |
| **Withdrawal period** | Temps d'attente après traitement avant consommation |
| **N+1 query** | Anti-pattern BDD où une requête par item au lieu d'une batchée |
| **Soft delete** | Marquage comme supprimé sans suppression physique |

### B. Références

| Source | Citation | Usage |
|--------|----------|-------|
| Market Research Future | Livestock Farm Management Software Market Report 2025 | Analyse marché |
| Farmbrite | farmbrite.com/features | Competitive analysis |
| AgriWebb | agriwebb.com | Competitive analysis |
| Herdwatch | herdwatch.ie | Competitive analysis |
| IoT in Agriculture | Studies on IoT adoption rates | Tendances |
| EU Regulation 1760/2000 | Animal identification and registration | Conformité |

### C. Versions du Document

| Version | Date | Auteur | Changements |
|---------|------|--------|-------------|
| 0.1 | Mars 2026 | MiniMax Agent | Draft initial |

### D. Règles de Nommage

**Convention IDs** :
- Animal : `[ESP-][ANNEE-][SEQ4]` (ex: CAP-2026-0042)
- Lot : `LOT-[EXPL]-[SEQ3]` (ex: LOT-FERM-001)
- Formule : `F-[ESP2-][SEQ3]` (ex: F-CAP-001)
- Lot aliment : `LA-[DATE-YYYYMMDD]-[SEQ3]` (ex: LA-20260322-001)

**États animaux** :
- Actif : Dans le troupeau, vivant
- Vendu : Sortie vers autre exploitation
- Abattu : Sortie pour consommation
- Décédé : Mort (archivé)
- Réformé : Sortie pour raison économique

### E. Checklist Fonctionnalités par Priorité

**P0 - MVP** :
- [ ] Authentification
- [ ] CRUD Animaux (toutes espèces)
- [ ] CRUD Lots
- [ ] Enregistrement naissance
- [ ] Enregistrement décès
- [ ] Dashboard basique
- [ ] Historique animal basique

**P1 - V1** :
- [ ] Gestion santé (maladie, soins, vaccinations)
- [ ] Gestion stocks matières premières
- [ ] CRUD Formules alimentaires
- [ ] Préparation aliment
- [ ] Distribution
- [ ] Alertes stocks
- [ ] Rapports PDF/Excel

**P2 - V2** :
- [ ] Multi-exploitation
- [ ] Intégrations IoT
- [ ] Mobile apps natives
- [ ] API publique
- [ ] Blockchain traceability (optionnel)

---

*Document généré dans le cadre du projet FarmManager*
*Version 1.0 - Mars 2026*
*Auteur : MiniMax Agent*
