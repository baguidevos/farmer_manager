# FarmManager - Modélisation des Processus Utilisateurs

## 1. Flux Utilisateur Principal (Happy Path)

### 1.1 Diagramme de Flux Principal

```mermaid
flowchart TD
    A[🚀 Écran d'accueil FarmManager] --> B{Choix du module}
    B --> C[📊 Dashboard]
    B --> D[🐄 Gestion Animale]
    B --> E[🌾 Gestion Alimentation]
    B --> F[📋 Traçabilité]
    B --> G[⚙️ Paramètres]

    C --> H[Vue d'ensemble exploitation]
    C --> I[Alertes récentes]
    C --> J[Statistiques rapides]

    D --> K[Liste des animaux]
    D --> L[Ajouter un animal]
    D --> M[Enregistrer naissance]
    D --> N[Suivi santé]

    E --> O[Gestion stocks]
    E --> P[Formules aliment]
    E --> Q[Préparation]
    E --> R[Distribution]

    F --> S[Historique animal]
    F --> T[Traçabilité aliment]
    F --> U[Générer rapport]

    L --> V[Formulaire ajout animal]
    V --> W[✓ Animal ajouté]
    W --> K

    M --> X[Formulaire naissance]
    X --> Y[✓ Naissance enregistrée]
    Y --> K

    N --> Z[Liste soins/événements]
    Z --> AA[Ajouter soin/maladie]
    AA --> AB[✓ Soin enregistré]
    AB --> Z

    O --> AC[Liste matières premières]
    AC --> AD[Ajouter/Modifier stock]
    AD --> AC

    P --> AE[Liste formules]
    AE --> AF[Créer/Modifier formule]
    AF --> AE

    Q --> AG[Sélection formule]
    AG --> AH[Saisir quantité]
    AH --> AI[✓ Aliment préparé]

    R --> AJ[Sélection lot distribution]
    AJ --> AK[Définir quantité par animal]
    AK --> AL[✓ Distribution enregistrée]

    style A fill:#2E7D32,color:#fff
    style C fill:#1565C0,color:#fff
    style D fill:#7B1FA2,color:#fff
    style E fill:#F57C00,color:#fff
    style F fill:#C62828,color:#fff
```

### 1.2 Description du Flux Principal

L'utilisateur démarre sur l'écran d'accueil présentant 5 modules principaux. Le **Dashboard** offre une vue synthétique de l'exploitation avec alertes et statistiques. Les modules **Gestion Animale** et **Gestion Alimentation** représentent les cœurs fonctionnels de l'application. Le module **Traçabilité** permet d'accéder à l'historique et aux rapports. Les **Paramètres** permettent la configuration de l'exploitation.

---

## 2. Flux de Gestion Animale

### 2.1 Flux d'Enregistrement d'un Nouvel Animal

```mermaid
flowchart TD
    A[🐄 Ajouter un animal] --> B{Type d'animal}
    B --> C[Caprin]
    B --> D[Volaille]
    B --> E[Bovin]
    B --> F[Autre]

    C --> G[Formulaire Caprin]
    D --> H[Formulaire Volaille]
    E --> I[Formulaire Bovin]
    F --> J[Formulaire Générique]

    G --> K[ID Animal auto-généré]
    H --> K
    I --> K
    J --> K

    K --> L[Saisir informations]
    L --> M[Numéro identificación]
    L --> N[Date acquisition]
    L --> O[Race/Variété]
    L --> P[Poids initial]
    L --> Q[État santé initial]
    L --> R[Photo optionnelle]
    L --> S[Notes]

    M --> T{Validation}
    N --> T
    O --> T
    P --> T
    Q --> T
    S --> T

    T -->|Données valides| U[✓ Enregistrement réussi]
    T -->|Données incomplètes| V[❌ Erreur: champs obligatoires]
    V --> L

    U --> W[Animal ajouté au troupeau]
    W --> X[Retour liste animaux]

    style A fill:#7B1FA2,color:#fff
    style U fill:#2E7D32,color:#fff
    style V fill:#C62828,color:#fff
```

### 2.2 Flux d'Enregistrement de Naissance

```mermaid
flowchart TD
    A[🐑 Enregistrer naissance] --> B[Sélectionner mère]
    B --> C{Liste femelles gravides}
    C -->|Aucune| D[❌ Aucune femelle sélectionnable]
    D --> E[Retour]

    C -->|Sélection| F[Détails mère]

    F --> G[Saisir informations naissance]
    G --> H[Date naissance]
    G --> I[Heure naissance]
    G --> J[Poids naissance]
    G --> K[Sexe petit]
    G --> L[État santé à la naissance]

    H --> M{Validation}
    I --> M
    J --> M
    K --> M
    L --> M

    M -->|Valide| N[Générer ID petit]
    M -->|Invalide| O[❌ Correction requise]
    O --> G

    N --> P[Associer au troupeau]
    P --> Q[✓ Naissance enregistrée]

    Q --> R{Mère a d'autres petits?}
    R -->|Oui| S[Enregistrer下一个]
    S --> A
    R -->|Non| T[Fin]

    Q --> U[Mettre à jour statut mère]
    U --> T

    style A fill:#7B1FA2,color:#fff
    style Q fill:#2E7D32,color:#fff
    style D fill:#C62828,color:#fff
```

### 2.3 Flux de Suivi Maladie/Soins

```mermaid
flowchart TD
    A[🏥 Suivi santé animale] --> B[Sélectionner animal]
    B --> C{Rechercher par}
    C --> D[ID Animal]
    C --> E[Nom/Numéro]
    C --> F[Lot/Groupe]

    D --> G[Résultats recherche]
    E --> G
    F --> G

    G --> H[Sélectionner animal]
    H --> I[Historique santé]

    I --> J[Afficher]
    J --> K[Maladies précédentes]
    J --> L[Soins administered]
    J --> M[Vaccinations]
    J --> N[Poids evolution]

    K --> O{Actions}
    L --> O
    M --> O
    N --> O

    O --> P[📝 Nouveau soin]
    O --> Q[🤒 Signaler maladie]
    O --> Q[💊 Nouvelle vaccination]
    O --> Q[⚰️ Enregistrer décès]

    P --> R[Formulaire soin]
    R --> S[Type soin]
    R --> T[Date/Heure]
    R --> U[Description]
    R --> V[Vétérinaire]
    R --> W[Coût]

    S --> X{Validation}
    T --> X
    U --> X
    V --> X
    W --> X

    X -->|Valide| Y[✓ Soin enregistré]
    X -->|Invalide| Z[❌ Erreur]
    Z --> R

    Y --> AA[Mettre à jour historique]
    AA --> AB[Retour à l'animal]

    Q --> AC[Formulaire maladie]
    AC --> AD[Symptômes]
    AD --> AE[Diagnostic]
    AE --> AF[Traitement prescribed]
    AF --> AG[Prévoir suivi]

    AG --> Y

    style A fill:#7B1FA2,color:#fff
    style Y fill:#2E7D32,color:#fff
```

### 2.4 Flux d'Enregistrement de Décès

```mermaid
flowchart TD
    A[⚰️ Enregistrer décès] --> B[Sélectionner animal]
    B --> C[Recherche animal]
    C --> D[Résultats]
    D --> E[Sélection]

    E --> F[Confirmer le décès]
    F --> G{Confirmation}
    G -->|Annuler| H[Retour]
    G -->|Confirmer| I[Formulaire décès]

    I --> J[Date décès]
    J --> K[Heure décès]
    K --> L[Cause décès]
    L --> M[Synopsis médical]
    M --> N[Animal trouvé mort?]

    N -->|Oui| O[Prélèvement nécessaire?]
    O -->|Oui| P[Envoi laboratoire]
    P --> Q[Numéro dossier]
    Q --> R[Résultats en attente]

    O -->|Non| S[Causes probables]
    S --> R

    N -->|Non| T[Traitement administré]
    T --> U[Dernier soin]
    U --> V[Numéro dossier]

    R --> W[✓ Décès enregistré]
    V --> W

    W --> X[Mettre à jour inventaire]
    X --> Y[Retirer du troupeau actif]
    Y --> Z[Archiver dossier]

    Z --> AA[Générer rapport décès]
    AA --> AB[Fin]

    style A fill:#C62828,color:#fff
    style W fill:#2E7D32,color:#fff
```

---

## 3. Flux de Gestion Alimentaire

### 3.1 Flux de Gestion des Stocks

```mermaid
flowchart TD
    A[🌾 Gestion stocks] --> B{Choix action}
    B --> C[📦 Voir stocks]
    B --> D[➕ Ajouter matière]
    B --> E[✏️ Modifier stock]
    B --> F[📉 Déclarer sortie]

    C --> G[Liste matières premières]
    G --> H[Filtres]
    H --> I[Par catégorie]
    H --> J[Par statut]
    H --> K[Recherche]

    I --> L[Affichage filtré]
    J --> L
    K --> L

    L --> M[Détails stock]
    M --> N[Quantité actuelle]
    M --> O[Seuil alerte]
    M --> P[Historique mouvements]

    D --> Q[Formulaire ajout]
    Q --> R[Nom matière]
    R --> S[Catégorie]
    S --> T[Unité mesure]
    T --> U[Quantité initiale]
    U --> V[Fournisseur]
    V --> W[Date achat]
    W --> X[Coût unitaire]

    X --> Y{Validation}
    Y -->|Valide| Z[✓ Stock ajouté]
    Y -->|Invalide| AA[❌ Erreur]
    AA --> Q

    Z --> G

    E --> AB[Sélectionner matière]
    AB --> AC[Modifier quantité]
    AC --> AD[Nouvelle quantité]
    AD --> AE[Reason modification]
    AE --> Z

    F --> AF[Sélectionner matière]
    AF --> AG[Quantité sortie]
    AG --> AH[Motif sortie]
    AH --> AI[Consommation interne]
    AI -->|Oui| AJ[Destination lot]
    AJ --> AK[✓ Sortie enregistrée]
    AI -->|Non| AL[Autre motif]
    AL --> AK

    AK --> AM[Mettre à jour stock]
    AM --> G

    style A fill:#F57C00,color:#fff
    style Z fill:#2E7D32,color:#fff
```

### 3.2 Flux de Création de Formule Alimentaire

```mermaid
flowchart TD
    A[📝 Créer formule aliment] --> B[Nom formule]
    B --> C[Description]
    C --> D[Catégorie aliment]
    D --> E[Pour quelle espèce?]

    E --> F[Caprins]
    E --> G[Volailles]
    E --> H[Bovins]
    E --> I[Mixte]

    F --> J[Ajout ingrédients]
    G --> J
    H --> J
    I --> J

    J --> K{Sélection ingrédient}
    K --> L[Recherche/MP existante]
    L --> M[Ajouter]

    M --> N[Quantité (kg)]
    N --> O[% dans formule]

    O --> P{Autre ingrédient?}
    P -->|Oui| K
    P -->|Non| Q[Calcul nutritional]

    Q --> R[Valeurs nutritionnelles]
    R --> S[Protéines]
    R --> T[Énergie]
    R --> U[Fibres]
    R --> V[Minerais]

    S --> W{Dans normes?}
    T --> W
    U --> W
    V --> W

    W -->|Non| X[⚠️ Avertissement]
    X --> Y[Ajuster proportions?]
    Y -->|Oui| Z[Modifier quantités]
    Z --> N
    Y -->|Non| AA[Continuer quand même]

    W -->|Oui| AB[✓ Formule valide]

    AA --> AB
    AB --> AC[Coût estimatif]
    AC --> AD[Par kg]

    AD --> AE{Sauvegarder?}
    AE -->|Oui| AF[✓ Formule enregistrée]
    AE -->|Non| AG[Annuler]
    AG --> AH[Retour]

    AF --> AI[Utiliser pour préparation]
    AI --> AJ[Procéder préparation]
    AJ --> AK[Fin]

    style A fill:#F57C00,color:#fff
    style AF fill:#2E7D32,color:#fff
    style X fill:#F9A825,color:#000
```

### 3.3 Flux de Préparation des Aliments

```mermaid
flowchart TD
    A[🥣 Préparer aliment] --> B[Sélectionner formule]
    B --> C{Choisir formule}
    C --> D[Liste formules disponibles]
    D --> E[Filtrer par espèce]

    E --> F[Sélection formule]
    F --> G[Détails formule]
    G --> H[Ingrédients requis]
    H --> I[Quantités par ingrédient]

    I --> J[Vérifier stocks]
    J --> K{Stock suffisant?}

    K -->|Oui| L[Quantité à préparer]
    K -->|Non| M[⚠️ Stock insuffisant]
    M --> N[Options]
    N --> O[Réduire quantité]
    O --> L
    N --> P[Commander matière]
    P --> Q[Alerte fournisseur]

    L --> R[Saisir kg à préparer]
    R --> S[Calcul automatique]
    S --> T[Quantité chaque ingrédient]

    T --> U[Confirmer préparation]
    U --> V{Confirmer?}

    V -->|Oui| W[📋 Ordre de préparation]
    V -->|Modifier| X[Retour quantité]
    X --> R

    W --> Y[Préparer mélange]
    Y --> Z[Suivi étapes]
    Z --> AA[Ingrédient 1]
    AA --> AB[Ingrédient 2]
    AB --> AC[Ingrédient 3]
    AC --> AD[...]

    AD --> AE[ Mélange terminé]
    AE --> AF[Contrôle qualité]
    AF --> AG[✓ Aliment prêt]

    AG --> AH[Stocker dans]
    AH --> AI[Définir emplacement]
    AI --> AJ[Enregistrer lot]

    AJ --> AK[✓ Préparation terminée]
    AK --> AL[Lot ajouté au stock aliment]

    style A fill:#F57C00,color:#fff
    style AK fill:#2E7D32,color:#fff
    style M fill:#F9A825,color:#000
```

### 3.4 Flux de Distribution

```mermaid
flowchart TD
    A[📤 Distribuer aliment] --> B[Sélectionner lot aliment]
    B --> C{Choisir lot}
    C --> D[Liste lots disponibles]
    D --> E[Filtrer par formule]

    E --> F[Sélection]
    F --> G[Quantité disponible]

    G --> H[Choix distribution]
    H --> I[Par animal individuel]
    H --> J[Par lot/groupe]

    I --> K[Sélectionner animal]
    K --> L[Animal 1]
    L --> M[Quantité kg]
    M --> N{Ajouter autre?}

    N -->|Oui| O[Animal suivant]
    O --> K
    N -->|Non| P[Résumé distribution]

    J --> Q[Sélectionner lot]
    Q --> R[Sélectionner groupe]
    R --> S[Animaux dans groupe]
    S --> T[Quantité par animal]
    T --> U[Même quantité tous?]

    U -->|Oui| V[Quantité unique]
    V --> P
    U -->|Non| W[Quantités individuelles]
    W --> P

    P --> X[Récapitulatif]
    X --> Y[Animal]
    Y --> Z[Quantité]
    Y --> AA[Total distribué]

    AA --> AB{Soumettre?}
    AB -->|Oui| AC[✓ Distribution enregistrée]
    AB -->|Modifier| AD[Retour modification]

    AC --> AE[Mettre à jour stocks]
    AE --> AF[Stock aliment réduit]
    AF --> AG[Historique mis à jour]

    AG --> AH[Notifier fin distribution]
    AH --> AI[Retour]

    style A fill:#F57C00,color:#fff
    style AC fill:#2E7D32,color:#fff
```

---

## 4. Flux de Traçabilité

### 4.1 Flux de Consultation de l'Historique

```mermaid
flowchart TD
    A[📋 Consultation historique] --> B{Type recherche}
    B --> C[Par animal]
    B --> D[Par période]
    B --> E[Par type événement]

    C --> F[Saisir ID/Nom animal]
    F --> G[Résultats]
    G --> H[Sélectionner animal]

    D --> I[Sélectionner dates]
    I --> J[Du]
    J --> K[Au]
    K --> L[Filtrer]

    E --> M[Type événement]
    M --> N[Naissance]
    M --> O[Maladie]
    M --> P[Soin]
    M --> Q[Décès]
    M --> R[Vaccination]

    N --> S[Événements filtrés]
    O --> S
    P --> S
    Q --> S
    R --> S

    S --> T[Résultats]
    H --> T
    L --> T

    T --> U[Afficher timeline]
    U --> V[Chronologie événements]
    V --> W[Date]
    V --> X[Événement]
    V --> Y[Détails]

    Y --> Z[Télécharger?]
    Z -->|Oui| AA[Exporter PDF]
    Z -->|Non| AB[Fin]

    AA --> AC[Fichier généré]
    AC --> AB

    style A fill:#C62828,color:#fff
    style AA fill:#2E7D32,color:#fff
```

### 4.2 Flux de Génération de Rapports

```mermaid
flowchart TD
    A[📊 Générer rapport] --> B{Type rapport}
    B --> C[Résumé exploitation]
    B --> D[Performance alimentation]
    B --> E[Santé troupeau]
    B --> F[Traçabilité lot]

    C --> G[Options résumé]
    D --> H[Options alimentation]
    E --> I[Options santé]
    F --> J[Options traçabilité]

    G --> K[Période]
    H --> K
    I --> K
    J --> K

    K --> L[Date début]
    L --> M[Date fin]
    M --> N[Format rapport]

    N --> O[PDF]
    N --> P[Excel]
    N --> Q[Graphiques]

    O --> R[Générer rapport]
    P --> R
    Q --> R

    R --> S[Traitement données]
    S --> T[Compilation]
    T --> U[Génération fichier]

    U --> V[✓ Rapport prêt]
    V --> W[Aperçu]
    W --> X{Télécharger?}
    X -->|Oui| Y[Download fichier]
    X -->|Non| Z[Fermer]

    Y --> AA[Partager?]
    AA -->|Oui| AB[Email]
    AA -->|Non| AC[Fin]
    AB --> AC

    Z --> AC

    style A fill:#C62828,color:#fff
    style V fill:#2E7D32,color:#fff
```

---

## 5. Schéma de Base de Données Conceptuelle

### 5.1 Diagramme Entité-Relation

```mermaid
erDiagram
    EXPLOITATION ||--o{ LOT : contient
    EXPLOITATION {
        int id PK
        string nom
        string adresse
        string telephone
        date date_creation
    }

    LOT ||--o{ ANIMAL : contient
    LOT {
        int id PK
        int exploitation_id FK
        string nom
        string type
        date date_creation
    }

    ANIMAL ||--o{ EVENEMENT_SANTE : a
    ANIMAL ||--o{ NAISSANCE : issu_de
    ANIMAL ||--o{ POIDS : enregistre
    ANIMAL {
        int id PK
        int lot_id FK
        string numero_identification
        string nom
        string espece
        string race
        date date_naissance
        date date_acquisition
        string sexe
        string etat_sante
        string photo_url
    }

    FEMELLE ||--o{ NAISSANCE : donne_naissance
    FEMELLE {
        int animal_id PK
        int nombre_gestations
        date derniere_gestation
    }

    ANIMAL ||--o{ DECES : decede
    ANIMAL ||--o{ ANIMAL_DECES : decede
    ANIMAL_DECES {
        int id PK
        int animal_id FK
        date date_deces
        string cause
        string circonstances
    }

    EVENEMENT_SANTE {
        int id PK
        int animal_id FK
        string type_evenement
        date date_evenement
        string description
        string veterinaire
        decimal cout
    }

    NAISSANCE {
        int id PK
        int mere_id FK
        int petit_id FK
        date date_naissance
        string sexe
        decimal poids_naissance
        string etat_sante
    }

    POIDS {
        int id PK
        int animal_id FK
        decimal poids
        date date_poids
    }

    MATIERE_PREMIERE ||--o{ FORMULE_INGREDIENT : compose
    MATIERE_PREMIERE ||--o{ MOUVEMENT_STOCK : mouvement
    MATIERE_PREMIERE {
        int id PK
        string nom
        string categorie
        string unite_mesure
        decimal quantite_actuelle
        decimal seuil_alerte
        decimal cout_unitaire
    }

    FORMULE ||--o{ FORMULE_INGREDIENT : a
    FORMULE ||--o{ LOT_ALIMENT : produit
    FORMULE {
        int id PK
        string nom
        string description
        string espece_cible
        decimal proteines
        decimal energie
        decimal fibres
        decimal cout_kg
    }

    FORMULE_INGREDIENT {
        int id PK
        int formule_id FK
        int matiere_id FK
        decimal quantite_kg
        decimal pourcentage
    }

    LOT_ALIMENT ||--o{ DISTRIBUTION : distribue
    LOT_ALIMENT {
        int id PK
        int formule_id FK
        decimal quantite_kg
        date date_preparation
        string emplacement
    }

    DISTRIBUTION {
        int id PK
        int lot_aliment_id FK
        int animal_id FK
        int lot_destination_id FK
        decimal quantite_kg
        date date_distribution
    }

    MOUVEMENT_STOCK {
        int id PK
        int matiere_id FK
        string type_mouvement
        decimal quantite
        date date_mouvement
        string motif
    }

    RAPPORT ||--o{ RAPPORT_EXPORT : exporte
    RAPPORT {
        int id PK
        string type_rapport
        date date_generation
        string format
        string chemin_fichier
    }
```

### 5.2 Description des Entités Principales

| Entité | Description | Attributs Clés |
|--------|-------------|-----------------|
| **Exploitation** | Structure de base représentant la ferme | id, nom, adresse |
| **Lot** | Groupe d'animaux dans un enclos/zone | id, nom, type, exploitation_id |
| **Animal** | Individu animal avec identification unique | id, numero_identification, espece, race, sexe |
| **Événement Santé** | Tout événement médical (maladie, soin, vaccination) | id, type_evenement, date, description, coût |
| **Matière Première** | Ingrédient pour formulation d'aliments | id, nom, catégorie, quantité, seuil_alerte |
| **Formule** | Recette d'aliment avec proportions | id, nom, espece_cible, valeurs_nutritionnelles |
| **Lot Aliment** | Aliment préparé prêt à distribuer | id, formule_id, quantité, date_preparation |
| **Distribution** | Enregistrement de distribution à animal/lot | id, lot_aliment_id, animal_id, quantité, date |

### 5.3 Relations Principales

- **Exploitation → Lot** : Une exploitation contient plusieurs lots (1:N)
- **Lot → Animal** : Un lot contient plusieurs animaux (1:N)
- **Animal → Événement Santé** : Un animal peut avoir plusieurs événements santé (1:N)
- **Femelle → Naissance** : Une femelle peut donner naissance à plusieurs petits (1:N)
- **Formule → Ingrédient** : Une formule est composée de plusieurs matières premières (1:N)
- **Formule → Lot Aliment** : Une formule produit plusieurs lots d'aliment (1:N)
- **Lot Aliment → Distribution** : Un lot aliment peut être distribué à plusieurs animaux (1:N)

---

## 6. Points d'Expérience Clés

### 6.1 Onboarding (Première Utilisation)

```
mermaid
journey
    title Première utilisation FarmManager
    section Connexion
      Création compte: 5: Utilisateur
      Configuration exploitation: 4: Utilisateur
    section Découverte
      Vue dashboard: 3: Utilisateur
      Exploration modules: 3: Utilisateur
    section Premiers pas
      Ajout premier lot: 4: Utilisateur
      Enregistrement premier animal: 4: Utilisateur
```

**Points clés** :
- Guide de première configuration clair
- Import de données existantes si disponible
- Tutoriel contextuel pour les actions principales

### 6.2 Aha Moment

L'utilisateur découvre la valeur de l'application lorsque :
1. Il visualise l'historique complet d'un animal en un clic
2. Il reçoit une alerte de stock bas avant la rupture
3. Il génère un rapport de traçabilité en quelques secondes

### 6.3 Points de Rétention

- **Alertes intelligentes** : Notifications proactives pour les soins à venir
- **Statistiques visuelles** : Graphiques de performance d'élevage
- **Rapidité d'exécution** : Ajout d'animal en moins de 30 secondes

---

## 7. Matrice des Actions par Module

| Module | Actions Principales | Fréquence |
|--------|---------------------|-----------|
| **Dashboard** | Consultation alertes, vue d'ensemble | Quotidienne |
| **Gestion Animale** | Ajout animal, soins, consultations | Quotidienne |
| **Gestion Alimentation** | Préparation, distribution, stocks | 2-3x par semaine |
| **Traçabilité** | Génération rapports, recherches | Hebdomadaire |

---

*Document généré dans le cadre du projet FarmManager - Phase 2 : Modélisation des Processus*
*Version 1.0 - Mars 2026*