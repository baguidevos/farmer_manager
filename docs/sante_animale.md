# Système de Gestion de Santé Animale

## Vue d'ensemble

Le module de santé animale du **Farmer Manager** est conçu autour d'un modèle central : l'**Événement de Santé** (`EvenementSante`). Ce système permet de tracer de manière complète et interconnectée tous les aspects médicaux liés à un animal : événements sanitaires, traitements, suivis et vaccinations.

---

## 1. L'Événement de Santé (`EvenementSante`)

### Définition

L'**Événement de Santé** est l'entité pivot qui représente tout acte médical ou sanitaire concernant un animal. Il s'agit du point d'entrée unique pour documenter un problème de santé, un soin, une vaccination ou un contrôle vétérinaire.

### Structure de la table

```sql
evenements_sante
├── id                      # Identifiant unique
├── exploitation_id         # Lien vers l'exploitation (multi-tenancy)
├── animal_id               # Lien vers l'animal concerné
├── type                    # Type d'événement (maladie, soin, vaccination...)
├── date_evenement          # Date de l'événement
├── statut                  # Statut (ouvert, en_cours, resolu, chronique)
├── symptomes               # JSON : liste des symptômes observés
├── diagnostic              # Diagnostic vétérinaire
├── description             # Description détaillée
├── veterinaire             # Nom du vétérinaire intervenant
├── cout_eur                # Coût de l'intervention
├── document_url            # Documents associés (ordonnance, labo...)
├── date_fin                # Date de guérison/résolution
└── enregistre_par          # Utilisateur ayant créé l'événement
```

### Types d'événements supportés

| Type | Description | Exemple |
|------|-------------|---------|
| `maladie` | Pathologie déclarée | Bronchite, mammite |
| `soin_curatif` | Traitement curatif | Soin d'une blessure |
| `soin_preventif` | Action préventive | Vermifugation systématique |
| `vaccination` | Administration de vaccin | Vaccin contre la rage |
| `vermifuge` | Traitement antiparasitaire | Vermifuge interne |
| `chirurgie` | Intervention chirurgicale | Césarienne, castration |
| `controle` | Visite de contrôle | Bilan de santé |
| `autre` | Autre événement sanitaire | Blessure accidentelle |

### Statuts possibles

| Statut | Signification |
|--------|---------------|
| `ouvert` | L'événement vient d'être créé, en attente de prise en charge |
| `en_cours` | L'animal est en traitement ou en observation |
| `resolu` | L'événement est clôturé, l'animal est guéri |
| `chronique` | Pathologie persistante nécessitant un suivi long terme |

### Relations

```php
// Dans EvenementSante.php

public function animal(): BelongsTo          // → Animal concerné
public function traitements(): HasMany       // → Traitements associés
public function vaccinations(): HasMany      // → Vaccinations associées
public function enregistrePar(): BelongsTo   // → Utilisateur créateur
```

---

## 2. Le Traitement (`Traitement`)

### Définition

Un **Traitement** représente l'administration d'un médicament ou d'une substance active à un animal dans le cadre d'un événement de santé. Chaque traitement est obligatoirement lié à un `EvenementSante`.

### Structure de la table

```sql
traitements
├── id                          # Identifiant unique
├── exploitation_id             # Lien vers l'exploitation
├── evenement_id                # → Lien vers EvenementSante
├── animal_id                   # → Lien vers Animal (dénormalisé)
├── medicament                  # Nom commercial du médicament
├── substance_active            # Principe actif
├── dosage                      # Posologie (ex: "1ml/10kg")
├── voie_administration         # orale, injectable_sc, injectable_im...
├── frequence                   # Fréquence d'administration
├── duree_jours                 # Durée du traitement en jours
├── date_debut                  # Date de début
├── date_fin                    # Date de fin (calculée)
├── delai_attente_viande_jours  # Délai avant consommation viande
├── delai_attente_lait_jours    # Délai avant consommation lait
├── fin_attente_viande          # Date fin attente viande (calculée)
├── fin_attente_lait            # Date fin attente lait (calculée)
├── lot_medicament              # Numéro de lot
├── date_expiration_medicament  # Date d'expiration
├── cout_eur                    # Coût du traitement
└── enregistre_par              # Utilisateur ayant enregistré
```

### Délais d'attente (Traçabilité sanitaire)

Le système calcule automatiquement les **dates de fin d'attente** pour garantir la sécurité alimentaire :

```php
// Dans Traitement.php
public function calculerFinAttente(): void
{
    $this->date_fin = $this->date_debut->addDays($this->duree_jours);
    $this->fin_attente_viande = $this->date_fin->addDays($this->delai_attente_viande_jours);
    $this->fin_attente_lait = $this->date_fin->addDays($this->delai_attente_lait_jours);
}
```

### Relations

```php
// Dans Traitement.php

public function evenement(): BelongsTo      // → EvenementSante parent
public function animal(): BelongsTo         // → Animal traité
public function suivis(): HasMany           // → SuivisTraitement associés
public function enregistrePar(): BelongsTo  // → Utilisateur créateur
```

---

## 3. Le Suivi de Traitement (`SuiviTraitement`)

### Définition

Le **Suivi de Traitement** permet de tracer l'administration effective de chaque dose d'un traitement. Pour un traitement de 5 jours, on aura jusqu'à 5 enregistrements de suivi (un par jour).

### Structure de la table

```sql
suivis_traitement
├── id              # Identifiant unique
├── traitement_id   # → Lien vers Traitement
├── administre_par  # → Utilisateur ayant administré
├── date_suivi      # Date du suivi
├── administre      # Boolean : le traitement a-t-il été donné ?
├── note            # Observation (effet secondaire, refus...)
└── created_at      # Date de création
```

### Contrainte d'unicité

```sql
-- Une seule ligne de suivi par traitement par jour
UNIQUE KEY (traitement_id, date_suivi)
```

### Relations

```php
// Dans SuiviTraitement.php

public function traitement(): BelongsTo      // → Traitement suivi
public function administrePar(): BelongsTo   // → Utilisateur ayant administré
```

### Scopes utiles

```php
// Traitements à administrer aujourd'hui
SuiviTraitement::aujourdhui()->nonAdministre()->get();

// Traitements en retard
SuiviTraitement::where('date_suivi', '<', now())
    ->where('administre', false)->get();
```

---

## 4. La Vaccination (`Vaccination`)

### Définition

La **Vaccination** représente l'administration d'un vaccin à un animal. Elle peut être :
- **Curative** : liée à un `EvenementSante` (ex: vaccination post-exposition)
- **Préventive** : autonome, sans événement associé (ex: vaccin annuel)

### Structure de la table

```sql
vaccinations
├── id                    # Identifiant unique
├── exploitation_id       # Lien vers l'exploitation
├── animal_id             # → Lien vers Animal
├── evenement_id          # → Lien vers EvenementSante (nullable)
├── maladie_ciblee        # Maladie visée (ex: "Clostridioses")
├── vaccin                # Nom commercial du vaccin
├── lot_vaccin            # Numéro de lot
├── date_expiration_vaccin # Date d'expiration
├── date_vaccination      # Date d'administration
├── dose_ml               # Dose administrée
├── voie                  # Voie d'administration
├── date_rappel_prevu     # Date du prochain rappel
├── rappel_effectue       # Boolean : rappel fait ?
├── delai_attente_jours   # Délai d'attente (viande/lait)
├── fin_attente           # Date fin d'attente (calculée)
├── cout_eur              # Coût du vaccin
└── administre_par        # Utilisateur ayant vacciné
```

### Gestion des rappels

Le système permet de planifier et suivre les **rappels de vaccination** :

```php
// Dans Vaccination.php

// Vaccinations dont le rappel est à faire dans les 30 jours
Vaccination::rappelAVenir(30)->get();

// Calcul de la fin d'attente
public function calculerFinAttente(): void
{
    $this->fin_attente = $this->date_vaccination->addDays($this->delai_attente_jours);
}
```

### Relations

```php
// Dans Vaccination.php

public function animal(): BelongsTo         // → Animal vacciné
public function evenement(): BelongsTo      // → EvenementSante (si curatif)
public function administrePar(): BelongsTo  // → Utilisateur ayant vacciné
```

---

## 5. Interconnexion des Entités

### Diagramme de relations

```
┌─────────────────────────────────────────────────────────────────┐
│                         ANIMAL                                  │
│  (id, nom, numero_identification, espece, sexe...)              │
└─────────────────────────────────────────────────────────────────┘
                              │
                              │ 1:N
                              ▼
┌─────────────────────────────────────────────────────────────────┐
│                    EVENEMENT_SANTE                              │
│  (id, animal_id, type, statut, symptomes, diagnostic...)        │
│                                                                 │
│  • Point d'entrée unique pour tout acte sanitaire               │
│  • Centralise les informations cliniques                        │
│  • Peut avoir plusieurs traitements et vaccinations             │
└─────────────────────────────────────────────────────────────────┘
         │                                    │
         │ 1:N                                │ 1:N
         ▼                                    ▼
┌──────────────────────┐          ┌──────────────────────────────┐
│     TRAITEMENT       │          │        VACCINATION           │
│  (id, evenement_id,  │          │  (id, evenement_id,          │
│   medicament,        │          │   vaccin, maladie_ciblee,    │
│   dosage, duree...)  │          │   date_rappel_prevu...)      │
└──────────────────────┘          └──────────────────────────────┘
         │
         │ 1:N
         ▼
┌──────────────────────┐
│   SUIVI_TRAITEMENT   │
│  (id, traitement_id, │
│   date_suivi,        │
│   administre, note)  │
└──────────────────────┘
```

### Flux typique d'un cas sanitaire

```
1. DÉTECTION
   └─→ Création d'un EvenementSante
       - Type: "maladie"
       - Statut: "ouvert"
       - Symptômes: ["fièvre", "toux", "abattement"]

2. DIAGNOSTIC
   └─→ Mise à jour de l'EvenementSante
       - Diagnostic: "Bronchite infectieuse"
       - Statut: "en_cours"
       - Vétérinaire: "Dr. Martin"

3. PRESCRIPTION
   └─→ Création d'un Traitement lié à l'EvenementSante
       - Médicament: "Respirax 500"
       - Durée: 5 jours
       - Voie: "injectable_im"
       - Délai attente viande: 7 jours

4. ADMINISTRATION (quotidien)
   └─→ Création de 5 SuiviTraitement (1 par jour)
       - Jour 1: administre = true, note = "RAS"
       - Jour 2: administre = true, note = "Légère baisse fièvre"
       - Jour 3: administre = false, note = "Animal difficile à attraper"
       - Jour 4: ...
       - Jour 5: ...

5. CLÔTURE
   └─→ Mise à jour de l'EvenementSante
       - Statut: "resolu"
       - Date fin: [date de guérison]
```

---

## 6. Cas d'Usage

### Cas 1 : Maladie avec traitement long

```php
// 1. Création de l'événement
$evenement = EvenementSante::create([
    'animal_id' => $animal->id,
    'type' => 'maladie',
    'date_evenement' => now(),
    'statut' => 'ouvert',
    'symptomes' => ['fievre', 'toux'],
    'diagnostic' => 'Bronchite infectieuse',
    'veterinaire' => 'Dr. Martin',
]);

// 2. Création du traitement
$traitement = Traitement::create([
    'evenement_id' => $evenement->id,
    'animal_id' => $animal->id,
    'medicament' => 'Respirax 500',
    'substance_active' => 'Tylvalosine',
    'dosage' => '1ml/10kg',
    'voie_administration' => 'injectable_im',
    'frequence' => '1 fois/jour',
    'duree_jours' => 5,
    'date_debut' => now(),
    'delai_attente_viande_jours' => 7,
]);

// Calcul automatique des dates
$traitement->calculerFinAttente();
$traitement->save();

// 3. Création des suivis quotidiens
for ($i = 0; $i < $traitement->duree_jours; $i++) {
    SuiviTraitement::create([
        'traitement_id' => $traitement->id,
        'date_suivi' => now()->addDays($i),
        'administre' => false, // Sera mis à jour lors de l'administration
    ]);
}

// 4. Clôture après guérison
$evenement->update([
    'statut' => 'resolu',
    'date_fin' => now(),
]);
```

### Cas 2 : Vaccination préventive avec rappel

```php
// Vaccination sans événement associé (préventif)
$vaccination = Vaccination::create([
    'animal_id' => $animal->id,
    'evenement_id' => null, // Pas d'événement lié
    'maladie_ciblee' => 'Clostridioses',
    'vaccin' => 'Heptavac-P',
    'date_vaccination' => now(),
    'dose_ml' => 2,
    'voie' => 'injectable_sc',
    'date_rappel_prevu' => now()->addYear(), // Rappel dans 1 an
    'delai_attente_jours' => 0,
]);

$vaccination->calculerFinAttente();
$vaccination->save();

// Notification pour rappel (dans un Job planifié)
if ($vaccination->date_rappel_prevu->diffInDays(now()) <= 30 
    && !$vaccination->rappel_effectue) {
    Notification::make()
        ->title('Rappel vaccin à prévoir')
        ->body("{$animal->nom} : {$vaccination->maladie_ciblee}")
        ->warning()
        ->send();
}
```

### Cas 3 : Consultation de l'historique santé

```php
// Tous les événements de santé d'un animal
$animal->evenementsSante()
    ->with(['traitements.suivis', 'vaccinations'])
    ->orderByDesc('date_evenement')
    ->get();

// Traitements en cours
Traitement::enCours()
    ->where('animal_id', $animal->id)
    ->with('evenement')
    ->get();

// Vaccinations avec rappel à faire
Vaccination::rappelAVenir(30)
    ->where('animal_id', $animal->id)
    ->where('rappel_effectue', false)
    ->get();

// Délais d'attente actifs (animal non consommable)
Traitement::avecAttenteActive()
    ->where('animal_id', $animal->id)
    ->get();
```

---

## 7. Règles Métier Importantes

### 7.1 Intégrité des données

| Règle | Description |
|-------|-------------|
| **Foreign Key** | Tout traitement/vaccination doit avoir un `animal_id` valide |
| **Cascade Delete** | Supprimer un animal supprime ses événements, traitements et vaccinations |
| **Null On Delete** | Supprimer un événement supprime ses traitements/vaccinations liés |

### 7.2 Traçabilité sanitaire

| Exigence | Implémentation |
|----------|----------------|
| **Lot médicament** | Champ `lot_medicament` obligatoire pour les traitements |
| **Date expiration** | Alertes si médicament/vaccin périmé |
| **Délais d'attente** | Calcul automatique et affichage des dates limites |
| **Qui a administré** | Champs `enregistre_par`, `administre_par` systématiques |

### 7.3 Sécurité alimentaire

```php
// Vérifier si un animal est consommable
$animalConsommable = !Traitement::avecAttenteActive()
    ->where('animal_id', $animal->id)
    ->exists();

// Liste des animaux non consommables
$animauxNonConsommables = Animal::whereHas('traitements', function($q) {
    $q->where('fin_attente_viande', '>=', now());
})->get();
```

---

## 8. Bonnes Pratiques

### ✅ À faire

1. **Toujours créer un EvenementSante** avant un traitement ou une vaccination
2. **Remplir les symptômes** de manière structurée (JSON array)
3. **Définir un statut clair** et le mettre à jour régulièrement
4. **Créer les suivis de traitement** pour chaque jour d'administration
5. **Planifier les rappels de vaccination** dès l'administration
6. **Documenter les effets secondaires** dans les notes de suivi

### ❌ À éviter

1. **Créer un traitement sans événement** (perte de contexte clinique)
2. **Oublier les délais d'attente** (risque sanitaire)
3. **Négliger le suivi quotidien** (traçabilité incomplète)
4. **Laisser des événements ouverts** indéfiniment
5. **Oublier de clôturer** les événements résolus

---

## 9. Fichiers Clés du Projet

| Fichier | Rôle |
|---------|------|
| `app/Models/EvenementSante.php` | Modèle central des événements de santé |
| `app/Models/Traitement.php` | Modèle des traitements médicaux |
| `app/Models/SuiviTraitement.php` | Modèle des suivis d'administration |
| `app/Models/Vaccination.php` | Modèle des vaccinations |
| `app/Filament/Resources/EvenementSanteResource/` | Interface Filament de gestion |
| `database/migrations/*_evenements_sante_table.php` | Migration de la table |
| `database/migrations/*_traitements_table.php` | Migration de la table |
| `database/migrations/*_vaccinations_table.php` | Migration de la table |
| `database/migrations/*_suivis_traitement_table.php` | Migration de la table |

---

## 10. Conclusion

Le système de santé animale du **Farmer Manager** repose sur une architecture **centrée sur l'Événement de Santé**, garantissant :

- ✅ **Une traçabilité complète** : de la détection à la guérison
- ✅ **Une interconnexion forte** : événements ↔ traitements ↔ suivis ↔ vaccinations
- ✅ **Une conformité sanitaire** : délais d'attente, lots, dates d'expiration
- ✅ **Un suivi au quotidien** : administration effective des traitements
- ✅ **Une prévention active** : rappels de vaccinations planifiés

Cette conception permet aux éleveurs et vétérinaires de disposer d'un **outil professionnel de suivi sanitaire**, conforme aux exigences réglementaires et adapté à la gestion moderne d'exploitations agricoles.
