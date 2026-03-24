# FarmManager — Schéma Complet de Base de Données

**Version :** 1.1  
**Date :** Mars 2026  
**Stack :** PostgreSQL 16 · Multi-tenant SaaS · RBAC · Offline-first (CRDT)

---

## Vue d'ensemble

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                          COUCHE SAAS & IAM                                  │
│  plans · tenants · users · invitations · permission_groups · memberships    │
└──────────────────────────────┬──────────────────────────────────────────────┘
                               │ tenant_id (partout)
┌──────────────────────────────▼──────────────────────────────────────────────┐
│                        COUCHE EXPLOITATION                                  │
│  exploitations · especes_config                                             │
└──────┬──────────────────┬───────────────────┬───────────────────────────────┘
       │                  │                   │
┌──────▼──────┐  ┌────────▼──────┐  ┌─────────▼────────────────────────────┐
│   ANIMAUX   │  │  ALIMENTATION │  │  TRANSVERSE                          │
│  lots       │  │  matieres_    │  │  alertes · rapports · audit_logs     │
│  animaux    │  │    premieres  │  │  notifications · sync_journal        │
│  naissances │  │  formules     │  └──────────────────────────────────────┘
│  deces      │  │  lots_aliment │
│  poids      │  │  distributions│
│  evenements │  │  mouvements_  │
│  _sante     │  │    stock      │
│  traitements│  └───────────────┘
│  vaccinations│
└─────────────┘
```

---

## SECTION 1 — SaaS & Multi-tenancy

### 1.1 `plans`
Plan tarifaire SaaS (Gratuit / Grower / Pro).

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK, default `gen_random_uuid()` | Identifiant plan |
| `code` | `varchar(20)` | UNIQUE, NOT NULL | `free` · `grower` · `pro` |
| `nom` | `varchar(100)` | NOT NULL | Libellé affiché |
| `prix_mensuel_eur` | `numeric(8,2)` | NOT NULL, default 0 | Prix mensuel |
| `prix_annuel_eur` | `numeric(8,2)` | NOT NULL, default 0 | Prix annuel (−20 %) |
| `max_animaux` | `int` | NULL = illimité | Plafond animaux |
| `max_users` | `int` | NULL = illimité | Plafond membres |
| `max_exploitations` | `int` | NOT NULL, default 1 | Multi-site (Pro) |
| `offline_enabled` | `boolean` | NOT NULL, default false | Mode hors-ligne |
| `api_enabled` | `boolean` | NOT NULL, default false | Accès API publique |
| `features` | `jsonb` | NOT NULL, default `{}` | Flags modules activés |
| `actif` | `boolean` | NOT NULL, default true | Plan commercialisé |
| `created_at` | `timestamptz` | NOT NULL, default now() | |

```sql
-- Exemple de 'features'
{
  "gestion_animale": true,
  "sante": true,
  "alimentation": true,
  "tracabilite": true,
  "rapports_excel": true,
  "conformite_reglementaire": false,
  "multi_exploitation": false
}
```

---

### 1.2 `tenants`
Un tenant = une entreprise cliente (exploitation ou coopérative).

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | Identifiant tenant |
| `plan_id` | `uuid` | FK → plans.id, NOT NULL | Plan souscrit |
| `nom` | `varchar(200)` | NOT NULL | Nom commercial |
| `slug` | `varchar(100)` | UNIQUE, NOT NULL | URL-friendly identifier |
| `siret` | `varchar(20)` | UNIQUE | SIRET français |
| `numero_ede` | `varchar(20)` | | N° exploitation agricole |
| `adresse_ligne1` | `varchar(200)` | | |
| `adresse_ligne2` | `varchar(200)` | | |
| `code_postal` | `varchar(10)` | | |
| `ville` | `varchar(100)` | | |
| `pays` | `char(2)` | NOT NULL, default `'FR'` | ISO 3166-1 alpha-2 |
| `telephone` | `varchar(20)` | | |
| `email_contact` | `varchar(255)` | | Email facturation |
| `logo_url` | `text` | | S3 key |
| `certification` | `varchar(50)` | | `bio` · `label_rouge` · `igp` … |
| `devise` | `char(3)` | NOT NULL, default `'EUR'` | ISO 4217 |
| `unite_poids` | `varchar(5)` | NOT NULL, default `'kg'` | `kg` · `lb` |
| `format_date` | `varchar(20)` | NOT NULL, default `'DD/MM/YYYY'` | |
| `timezone` | `varchar(50)` | NOT NULL, default `'Europe/Paris'` | |
| `langue` | `char(5)` | NOT NULL, default `'fr-FR'` | |
| `statut` | `varchar(20)` | NOT NULL, default `'trial'` | `trial` · `active` · `suspended` · `cancelled` |
| `trial_ends_at` | `timestamptz` | | Fin essai 14 jours |
| `stripe_customer_id` | `varchar(50)` | | Réf. paiement |
| `stripe_subscription_id` | `varchar(50)` | | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |
| `updated_at` | `timestamptz` | NOT NULL, default now() | |
| `deleted_at` | `timestamptz` | | Soft delete (RGPD) |

---

### 1.3 `users`
Comptes utilisateurs individuels.

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `email` | `varchar(255)` | UNIQUE, NOT NULL | |
| `email_verified_at` | `timestamptz` | | NULL = non vérifié |
| `password_hash` | `text` | | NULL si OAuth uniquement |
| `prenom` | `varchar(100)` | NOT NULL | |
| `nom` | `varchar(100)` | NOT NULL | |
| `avatar_url` | `text` | | |
| `telephone` | `varchar(20)` | | |
| `provider` | `varchar(20)` | NOT NULL, default `'local'` | `local` · `google` · `apple` |
| `provider_id` | `varchar(200)` | | ID OAuth externe |
| `locale` | `char(5)` | NOT NULL, default `'fr-FR'` | |
| `derniere_connexion_at` | `timestamptz` | | |
| `statut` | `varchar(20)` | NOT NULL, default `'active'` | `active` · `suspended` · `deleted` |
| `mfa_secret` | `text` | | TOTP secret chiffré (AES-256) |
| `mfa_enabled` | `boolean` | NOT NULL, default false | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |
| `updated_at` | `timestamptz` | NOT NULL, default now() | |
| `deleted_at` | `timestamptz` | | RGPD soft delete |

---

### 1.4 `tenant_members`
Table de jonction : quel utilisateur appartient à quel tenant, avec quel rôle global.

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | |
| `user_id` | `uuid` | FK → users.id, NOT NULL | |
| `role` | `varchar(20)` | NOT NULL, default `'member'` | `owner` · `admin` · `member` |
| `permission_group_id` | `uuid` | FK → permission_groups.id | Groupe assigné (nullable) |
| `actif` | `boolean` | NOT NULL, default true | Peut se connecter |
| `invite_par` | `uuid` | FK → users.id | Qui a créé ce membre |
| `joined_at` | `timestamptz` | | Date d'acceptation invitation |
| `created_at` | `timestamptz` | NOT NULL, default now() | |

```sql
-- Contrainte unicité : un user ne peut appartenir qu'une fois à un tenant
UNIQUE (tenant_id, user_id)
```

**Rôles système (non éditables par le tenant) :**
- `owner` — créateur du compte, accès total, gère la facturation
- `admin` — accès total sauf facturation, peut inviter/gérer membres
- `member` — accès selon le `permission_group_id` assigné

---

### 1.5 `invitations`
Invitation d'un employé par email (lien tokenisé).

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | |
| `email` | `varchar(255)` | NOT NULL | Destinataire |
| `token` | `varchar(64)` | UNIQUE, NOT NULL | Token sécurisé (crypto random) |
| `role` | `varchar(20)` | NOT NULL, default `'member'` | Rôle attribué à l'acceptation |
| `permission_group_id` | `uuid` | FK → permission_groups.id | Groupe pré-assigné |
| `invite_par` | `uuid` | FK → users.id, NOT NULL | Admin qui a envoyé |
| `message_perso` | `text` | | Message personnalisé email |
| `statut` | `varchar(20)` | NOT NULL, default `'pending'` | `pending` · `accepted` · `expired` · `revoked` |
| `expires_at` | `timestamptz` | NOT NULL | Token valable 7 jours |
| `accepted_at` | `timestamptz` | | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |

```sql
-- Empêche double invitation active pour le même email + tenant
CREATE UNIQUE INDEX ON invitations (tenant_id, email)
  WHERE statut = 'pending';
```

**Deux workflows d'ajout d'employé :**
1. **Invitation par email** → crée une ligne ici, envoie un email, l'employé crée son compte en cliquant le lien, `user_id` créé → `tenant_members` inséré automatiquement.
2. **Création manuelle** → admin crée directement le compte user + tenant_member + envoie les identifiants par email (mot de passe temporaire, `must_change_password = true` sur users).

---

### 1.6 `permission_groups`
Groupes de permissions définis par le tenant (RBAC flexible).

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | Groupe propre au tenant |
| `nom` | `varchar(100)` | NOT NULL | Ex : "Éleveur", "Vétérinaire", "Stagiaire" |
| `description` | `text` | | |
| `couleur` | `char(7)` | | Hex color pour UI (`#2E7D32`) |
| `permissions` | `jsonb` | NOT NULL, default `{}` | Matrice de permissions (voir ci-dessous) |
| `is_default` | `boolean` | NOT NULL, default false | Groupe par défaut pour les nouveaux membres |
| `created_par` | `uuid` | FK → users.id | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |
| `updated_at` | `timestamptz` | NOT NULL, default now() | |

```sql
UNIQUE (tenant_id, nom)
```

**Structure JSONB `permissions` :**
```json
{
  "animaux":       { "view": true,  "create": true,  "edit": true,  "delete": false },
  "sante":         { "view": true,  "create": true,  "edit": true,  "delete": false },
  "alimentation":  { "view": true,  "create": false, "edit": false, "delete": false },
  "tracabilite":   { "view": true,  "create": false, "edit": false, "delete": false },
  "rapports":      { "view": true,  "create": true,  "edit": false, "delete": false },
  "stock":         { "view": true,  "create": true,  "edit": true,  "delete": false },
  "settings":      { "view": false, "create": false, "edit": false, "delete": false },
  "membres":       { "view": false, "create": false, "edit": false, "delete": false }
}
```

**Modules disponibles :**

| Module | Clé | Actions possibles |
|---|---|---|
| Gestion animale | `animaux` | view · create · edit · delete |
| Santé & soins | `sante` | view · create · edit · delete |
| Alimentation | `alimentation` | view · create · edit · delete |
| Stock matières | `stock` | view · create · edit · delete |
| Traçabilité | `tracabilite` | view · create · edit · delete |
| Rapports | `rapports` | view · create · edit · delete |
| Paramètres exploitation | `settings` | view · edit |
| Gestion membres | `membres` | view · create · edit · delete |

---

### 1.7 `sessions`
Sessions JWT actives (pour révocation et audit).

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | = jti du JWT |
| `user_id` | `uuid` | FK → users.id, NOT NULL | |
| `tenant_id` | `uuid` | FK → tenants.id | NULL = session globale pre-tenant |
| `refresh_token_hash` | `text` | UNIQUE, NOT NULL | bcrypt du refresh token |
| `device_info` | `jsonb` | | User-agent, IP, device type |
| `ip_address` | `inet` | | |
| `expires_at` | `timestamptz` | NOT NULL | |
| `revoked_at` | `timestamptz` | | NULL = session active |
| `created_at` | `timestamptz` | NOT NULL, default now() | |

---

### 1.8 `password_reset_tokens`

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `user_id` | `uuid` | FK → users.id, NOT NULL | |
| `token_hash` | `varchar(64)` | UNIQUE, NOT NULL | SHA-256 du token |
| `expires_at` | `timestamptz` | NOT NULL | Valable 1h |
| `used_at` | `timestamptz` | | NULL = pas encore utilisé |
| `created_at` | `timestamptz` | NOT NULL, default now() | |

---

## SECTION 2 — Exploitation & Configuration

### 2.1 `exploitations`
Une exploitation agricole concrète. Un tenant peut en avoir plusieurs (plan Pro).

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | Propriétaire |
| `nom` | `varchar(200)` | NOT NULL | |
| `numero_ede` | `varchar(20)` | | N° officiel exploitation |
| `siret` | `varchar(20)` | | Si différent du tenant |
| `adresse` | `text` | | |
| `code_postal` | `varchar(10)` | | |
| `ville` | `varchar(100)` | | |
| `pays` | `char(2)` | NOT NULL, default `'FR'` | |
| `coordonnees_gps` | `point` | | Lat/Lon (PostGIS optionnel) |
| `superficie_ha` | `numeric(10,2)` | | |
| `certification` | `varchar(50)` | | |
| `logo_url` | `text` | | |
| `actif` | `boolean` | NOT NULL, default true | |
| `created_par` | `uuid` | FK → users.id | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |
| `updated_at` | `timestamptz` | NOT NULL, default now() | |

---

### 2.2 `especes_config`
Configuration des espèces par exploitation (normes physiologiques personnalisables).

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `exploitation_id` | `uuid` | FK → exploitations.id, NOT NULL | |
| `code_espece` | `varchar(20)` | NOT NULL | `bovin` · `caprin` · `ovin` · `volaille` · `porcin` |
| `libelle` | `varchar(100)` | NOT NULL | Affiché dans l'UI |
| `prefix_id` | `char(3)` | NOT NULL | `BOV` · `CAP` · `OVN` · `VOL` · `POR` |
| `poids_mature_min_kg` | `numeric(8,2)` | | |
| `poids_mature_max_kg` | `numeric(8,2)` | | |
| `gmq_normal_min` | `numeric(6,3)` | | kg/jour |
| `gmq_normal_max` | `numeric(6,3)` | | |
| `age_abattage_mois_min` | `int` | | |
| `age_abattage_mois_max` | `int` | | |
| `gestation_jours` | `int` | | Durée gestation standard |
| `actif` | `boolean` | NOT NULL, default true | |

```sql
UNIQUE (exploitation_id, code_espece)
```

---

## SECTION 3 — Gestion Animale

### 3.1 `lots`
Enclos, groupes, lots d'engraissement, lots reproduction…

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | RLS |
| `exploitation_id` | `uuid` | FK → exploitations.id, NOT NULL | |
| `nom` | `varchar(100)` | NOT NULL | |
| `type` | `varchar(30)` | NOT NULL | `enclos` · `engraissement` · `reproduction` · `vente` · `transformation` |
| `description` | `text` | | |
| `capacite_max` | `int` | | Nombre d'animaux max |
| `batiment` | `varchar(100)` | | |
| `actif` | `boolean` | NOT NULL, default true | |
| `created_par` | `uuid` | FK → users.id | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |
| `updated_at` | `timestamptz` | NOT NULL, default now() | |

---

### 3.2 `animaux`
Table centrale. Un animal = une ligne. Soft-delete pour traçabilité.

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | RLS |
| `exploitation_id` | `uuid` | FK → exploitations.id, NOT NULL | |
| `lot_id` | `uuid` | FK → lots.id | NULL = sans lot |
| `numero_identification` | `varchar(30)` | UNIQUE per tenant, NOT NULL | Ex: `BOV-2025-0142` |
| `numero_officiel` | `varchar(30)` | | RFID / boucle officielle |
| `nom` | `varchar(100)` | | Nom usuel |
| `espece` | `varchar(20)` | NOT NULL | `bovin` · `caprin` · `ovin` · `volaille` · `porcin` |
| `race` | `varchar(100)` | | Charolais, Alpine… |
| `sexe` | `char(1)` | NOT NULL | `M` · `F` |
| `robe` | `varchar(50)` | | Couleur pelage |
| `date_naissance` | `date` | | |
| `date_acquisition` | `date` | | |
| `origine` | `varchar(200)` | | Élevage source |
| `prix_acquisition_eur` | `numeric(10,2)` | | |
| `valeur_estimee_eur` | `numeric(10,2)` | | |
| `poids_actuel_kg` | `numeric(8,2)` | | Cache mis à jour à chaque pesée |
| `etat_sante` | `varchar(20)` | NOT NULL, default `'bon'` | `bon` · `correct` · `malade` · `critique` |
| `statut` | `varchar(20)` | NOT NULL, default `'actif'` | `actif` · `vendu` · `abattu` · `decede` · `reforme` |
| `photo_url` | `text` | | S3 key |
| `notes` | `text` | | |
| `metadata` | `jsonb` | default `{}` | Champs custom par espèce |
| `created_par` | `uuid` | FK → users.id | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |
| `updated_at` | `timestamptz` | NOT NULL, default now() | |
| `archived_at` | `timestamptz` | | Soft delete (décès / vente) |

```sql
-- Unicité numéro d'identification par tenant
CREATE UNIQUE INDEX ON animaux (tenant_id, numero_identification)
  WHERE archived_at IS NULL;
```

---

### 3.3 `naissances`
Enregistrement d'une mise-bas.

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | |
| `mere_id` | `uuid` | FK → animaux.id, NOT NULL | |
| `pere_id` | `uuid` | FK → animaux.id | Père si connu |
| `petit_id` | `uuid` | FK → animaux.id | NULL = nouveau-né pas encore créé |
| `date_naissance` | `timestamptz` | NOT NULL | |
| `poids_naissance_kg` | `numeric(6,2)` | NOT NULL | |
| `sexe` | `char(1)` | NOT NULL | `M` · `F` |
| `etat_sante_naissance` | `int` | NOT NULL | Score 1–5 |
| `type_mise_bas` | `varchar(20)` | NOT NULL, default `'simple'` | `simple` · `double` · `triple` · `multiple` |
| `assistance_requise` | `boolean` | NOT NULL, default false | |
| `notes` | `text` | | |
| `enregistre_par` | `uuid` | FK → users.id | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |

---

### 3.4 `deces`
Enregistrement d'un décès (archived_at sur animaux est mis à jour en cascade).

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | |
| `animal_id` | `uuid` | FK → animaux.id, NOT NULL | UNIQUE (1 décès / animal) |
| `date_deces` | `timestamptz` | NOT NULL | |
| `cause` | `varchar(50)` | NOT NULL | `maladie_infectieuse` · `digestif` · `respiratoire` · `predation` · `accident` · `indeterminee` · `autre` |
| `cause_detail` | `text` | | |
| `prelevement_demande` | `boolean` | NOT NULL, default false | Autopsie / labo |
| `numero_dossier_labo` | `varchar(50)` | | |
| `cout_eur` | `numeric(8,2)` | | Frais vétérinaires liés |
| `enregistre_par` | `uuid` | FK → users.id | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |

---

### 3.5 `pesees`
Historique des pesées successives.

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | |
| `animal_id` | `uuid` | FK → animaux.id, NOT NULL | |
| `poids_kg` | `numeric(8,2)` | NOT NULL | |
| `date_pesee` | `timestamptz` | NOT NULL | |
| `methode` | `varchar(20)` | | `balance` · `ruban` · `estimation` |
| `note_gmq` | `numeric(6,3)` | | Calculé à l'insertion |
| `enregistre_par` | `uuid` | FK → users.id | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |

---

### 3.6 `transferts_lots`
Historique complet des mouvements d'animaux entre lots.

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | |
| `animal_id` | `uuid` | FK → animaux.id, NOT NULL | |
| `lot_source_id` | `uuid` | FK → lots.id | NULL = pas de lot avant |
| `lot_destination_id` | `uuid` | FK → lots.id | NULL = sorti de tout lot |
| `batiment_destination` | `varchar(100)` | | |
| `date_transfert` | `timestamptz` | NOT NULL | |
| `motif` | `text` | | |
| `enregistre_par` | `uuid` | FK → users.id | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |

---

## SECTION 4 — Santé Animale

### 4.1 `evenements_sante`
Table unifiée de tous les événements : maladie, soin, vaccination, contrôle routine.

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | |
| `animal_id` | `uuid` | FK → animaux.id, NOT NULL | |
| `type` | `varchar(30)` | NOT NULL | `maladie` · `soin_curatif` · `soin_preventif` · `vaccination` · `vermifuge` · `chirurgie` · `controle` · `autre` |
| `date_evenement` | `timestamptz` | NOT NULL | |
| `statut` | `varchar(20)` | NOT NULL, default `'ouvert'` | `ouvert` · `en_cours` · `resolu` · `chronique` |
| `symptomes` | `text[]` | | Array de symptômes |
| `diagnostic` | `text` | | |
| `description` | `text` | | |
| `veterinaire` | `varchar(200)` | | Nom du vétérinaire |
| `cout_eur` | `numeric(8,2)` | | |
| `document_url` | `text` | | S3 key (ordonnance, résultat labo) |
| `date_fin` | `timestamptz` | | Date guérison/résolution |
| `enregistre_par` | `uuid` | FK → users.id | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |
| `updated_at` | `timestamptz` | NOT NULL, default now() | |

---

### 4.2 `traitements`
Médicaments prescrits dans le cadre d'un événement de santé.

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | |
| `evenement_id` | `uuid` | FK → evenements_sante.id, NOT NULL | |
| `animal_id` | `uuid` | FK → animaux.id, NOT NULL | Dénormalisé pour requêtes directes |
| `medicament` | `varchar(200)` | NOT NULL | |
| `substance_active` | `varchar(200)` | | |
| `dosage` | `varchar(100)` | NOT NULL | Ex: "1ml/10kg" |
| `voie_administration` | `varchar(30)` | NOT NULL | `orale` · `injectable_sc` · `injectable_im` · `injectable_iv` · `locale` · `auriculaire` |
| `frequence` | `varchar(100)` | | Ex: "1 fois/jour pendant 5 jours" |
| `duree_jours` | `int` | NOT NULL | |
| `date_debut` | `date` | NOT NULL | |
| `date_fin` | `date` | NOT NULL | Calculé: date_debut + duree_jours |
| `delai_attente_viande_jours` | `int` | NOT NULL, default 0 | |
| `delai_attente_lait_jours` | `int` | NOT NULL, default 0 | |
| `fin_attente_viande` | `date` | GENERATED ALWAYS AS (date_fin + delai_attente_viande_jours) STORED | |
| `fin_attente_lait` | `date` | GENERATED ALWAYS AS (date_fin + delai_attente_lait_jours) STORED | |
| `lot_medicament` | `varchar(50)` | | N° lot médicament |
| `date_expiration_medicament` | `date` | | |
| `cout_eur` | `numeric(8,2)` | | |
| `enregistre_par` | `uuid` | FK → users.id | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |

---

### 4.3 `suivis_traitement`
Checklist quotidienne : l'animal a-t-il reçu son traitement ?

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `traitement_id` | `uuid` | FK → traitements.id, NOT NULL | |
| `date_suivi` | `date` | NOT NULL | |
| `administre` | `boolean` | NOT NULL, default false | |
| `note` | `text` | | |
| `administre_par` | `uuid` | FK → users.id | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |

```sql
UNIQUE (traitement_id, date_suivi)
```

---

### 4.4 `vaccinations`
Vaccinations planifiées et administrées.

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | |
| `animal_id` | `uuid` | FK → animaux.id, NOT NULL | |
| `evenement_id` | `uuid` | FK → evenements_sante.id | Lié à l'événement si curatif |
| `maladie_ciblee` | `varchar(100)` | NOT NULL | Clostridioses, Pasteurellose… |
| `vaccin` | `varchar(200)` | NOT NULL | Nom commercial |
| `lot_vaccin` | `varchar(50)` | | N° lot |
| `date_expiration_vaccin` | `date` | | |
| `date_vaccination` | `date` | NOT NULL | |
| `dose_ml` | `numeric(6,2)` | | |
| `voie` | `varchar(30)` | | |
| `date_rappel_prevu` | `date` | | Prochaine injection |
| `rappel_effectue` | `boolean` | NOT NULL, default false | |
| `cout_eur` | `numeric(8,2)` | | |
| `delai_attente_jours` | `int` | NOT NULL, default 0 | |
| `fin_attente` | `date` | GENERATED | date_vaccination + delai_attente_jours |
| `administre_par` | `uuid` | FK → users.id | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |

---

## SECTION 5 — Alimentation

### 5.1 `matieres_premieres`
Ingrédients disponibles pour la formulation.

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | |
| `exploitation_id` | `uuid` | FK → exploitations.id, NOT NULL | |
| `nom` | `varchar(200)` | NOT NULL | |
| `categorie` | `varchar(30)` | NOT NULL | `cereale` · `tourteau` · `mineral` · `vitamine` · `fourrage` · `additif` · `autre` |
| `unite_mesure` | `varchar(10)` | NOT NULL, default `'kg'` | |
| `quantite_actuelle` | `numeric(12,3)` | NOT NULL, default 0 | Calculé par trigger |
| `seuil_alerte_quantite` | `numeric(10,3)` | | |
| `seuil_alerte_jours` | `int` | | Jours de stock restants |
| `cout_unitaire_eur` | `numeric(10,4)` | | |
| `cout_moyen_pondere` | `numeric(10,4)` | | Mis à jour à chaque entrée |
| `fournisseur` | `varchar(200)` | | |
| `code_fournisseur` | `varchar(50)` | | |
| `emplacement` | `varchar(100)` | | Silo, entrepôt |
| `actif` | `boolean` | NOT NULL, default true | |
| `created_par` | `uuid` | FK → users.id | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |
| `updated_at` | `timestamptz` | NOT NULL, default now() | |

---

### 5.2 `mouvements_stock`
Toutes les entrées et sorties de matières premières.

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | |
| `matiere_id` | `uuid` | FK → matieres_premieres.id, NOT NULL | |
| `type` | `varchar(10)` | NOT NULL | `entree` · `sortie` · `ajustement` · `perte` |
| `quantite` | `numeric(12,3)` | NOT NULL | Positif, signe selon type |
| `cout_unitaire_eur` | `numeric(10,4)` | | Prix d'achat pour ce lot |
| `date_mouvement` | `timestamptz` | NOT NULL | |
| `motif` | `text` | | |
| `reference_externe` | `varchar(100)` | | N° bon de livraison |
| `lot_aliment_id` | `uuid` | FK → lots_aliment.id | Si sortie pour préparation |
| `enregistre_par` | `uuid` | FK → users.id | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |

---

### 5.3 `formules`
Recettes d'aliment définies par l'exploitation.

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | |
| `exploitation_id` | `uuid` | FK → exploitations.id, NOT NULL | |
| `nom` | `varchar(200)` | NOT NULL | |
| `description` | `text` | | |
| `espece_cible` | `varchar(20)` | NOT NULL | `bovin` · `caprin` · `ovin` · `volaille` · `porcin` · `mixte` |
| `categorie_animaux` | `varchar(50)` | | `croissance` · `engraissement` · `lactation` · `reproduction` |
| `proteines_pct` | `numeric(5,2)` | | |
| `energie_mj` | `numeric(6,2)` | | Méga-joules/kg |
| `fibres_pct` | `numeric(5,2)` | | |
| `calcium_g` | `numeric(6,2)` | | g/kg |
| `phosphore_g` | `numeric(6,2)` | | g/kg |
| `cout_kg_calcule` | `numeric(8,4)` | | Mis à jour par trigger |
| `statut` | `varchar(20)` | NOT NULL, default `'active'` | `active` · `archivee` |
| `version` | `int` | NOT NULL, default 1 | Versionnage formule |
| `formule_parent_id` | `uuid` | FK → formules.id | Si issue d'une duplication |
| `created_par` | `uuid` | FK → users.id | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |
| `updated_at` | `timestamptz` | NOT NULL, default now() | |

---

### 5.4 `formules_ingredients`
Composition détaillée de chaque formule.

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `formule_id` | `uuid` | FK → formules.id, NOT NULL | |
| `matiere_id` | `uuid` | FK → matieres_premieres.id, NOT NULL | |
| `quantite_kg` | `numeric(10,3)` | NOT NULL | Pour 100 kg de formule |
| `pourcentage` | `numeric(5,2)` | NOT NULL | Calculé auto |
| `ordre` | `int` | NOT NULL, default 1 | Ordre de mélange |

```sql
UNIQUE (formule_id, matiere_id)
-- Contrainte : SUM(pourcentage) GROUP BY formule_id = 100 (vérifiée applicativement)
```

---

### 5.5 `lots_aliment`
Aliment effectivement préparé, prêt à distribuer.

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | |
| `exploitation_id` | `uuid` | FK → exploitations.id, NOT NULL | |
| `formule_id` | `uuid` | FK → formules.id, NOT NULL | |
| `reference` | `varchar(30)` | UNIQUE per tenant | `LA-20260320-001` |
| `quantite_preparee_kg` | `numeric(10,3)` | NOT NULL | |
| `quantite_restante_kg` | `numeric(10,3)` | NOT NULL | Mis à jour à chaque distribution |
| `date_preparation` | `timestamptz` | NOT NULL | |
| `emplacement` | `varchar(100)` | | Silo A, B… |
| `cout_total_eur` | `numeric(10,2)` | | |
| `prepare_par` | `uuid` | FK → users.id | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |

---

### 5.6 `distributions`
Enregistrement de chaque distribution d'aliment à un animal ou lot.

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | |
| `lot_aliment_id` | `uuid` | FK → lots_aliment.id, NOT NULL | |
| `destinataire_type` | `varchar(10)` | NOT NULL | `animal` · `lot` |
| `animal_id` | `uuid` | FK → animaux.id | NULL si lot |
| `lot_id` | `uuid` | FK → lots.id | NULL si animal |
| `quantite_kg` | `numeric(10,3)` | NOT NULL | |
| `quantite_par_animal_kg` | `numeric(8,3)` | | Si distribution par lot |
| `nombre_animaux` | `int` | | Effectif du lot au moment de la distribution |
| `date_distribution` | `timestamptz` | NOT NULL | |
| `observateur` | `varchar(200)` | | |
| `notes` | `text` | | |
| `enregistre_par` | `uuid` | FK → users.id | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |

```sql
-- Contrainte : animal_id OR lot_id (pas les deux)
CHECK ((destinataire_type = 'animal' AND animal_id IS NOT NULL AND lot_id IS NULL)
    OR (destinataire_type = 'lot' AND lot_id IS NOT NULL AND animal_id IS NULL))
```

---

## SECTION 6 — Rapports & Notifications

### 6.1 `rapports_generes`
Fichiers générés (PDF/Excel) stockés sur S3.

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | |
| `exploitation_id` | `uuid` | FK → exploitations.id | |
| `type` | `varchar(50)` | NOT NULL | `synthese` · `alimentation` · `sante` · `tracabilite_lot` · `conformite` |
| `format` | `varchar(10)` | NOT NULL | `pdf` · `excel` · `png` |
| `nom_fichier` | `varchar(200)` | NOT NULL | |
| `s3_key` | `text` | NOT NULL | |
| `taille_octets` | `bigint` | | |
| `parametres` | `jsonb` | | Filtres utilisés (dates, espèces…) |
| `date_debut_periode` | `date` | | |
| `date_fin_periode` | `date` | | |
| `genere_par` | `uuid` | FK → users.id, NOT NULL | |
| `expires_at` | `timestamptz` | | URL signée expire |
| `created_at` | `timestamptz` | NOT NULL, default now() | |

---

### 6.2 `alertes`
Alertes déclenchées par les règles métier.

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | |
| `exploitation_id` | `uuid` | FK → exploitations.id | |
| `type` | `varchar(30)` | NOT NULL | `stock_bas` · `animal_malade` · `fin_attente_medicament` · `rappel_vaccination` · `gestation_prolongee` · `maintenance` |
| `priorite` | `varchar(10)` | NOT NULL | `low` · `medium` · `high` · `critical` |
| `titre` | `varchar(200)` | NOT NULL | |
| `message` | `text` | NOT NULL | |
| `entite_type` | `varchar(30)` | | `animal` · `matiere_premiere` · `traitement` |
| `entite_id` | `uuid` | | ID de l'entité concernée |
| `statut` | `varchar(20)` | NOT NULL, default `'active'` | `active` · `acknowledged` · `resolved` |
| `acknowledged_par` | `uuid` | FK → users.id | |
| `acknowledged_at` | `timestamptz` | | |
| `resolved_at` | `timestamptz` | | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |

---

### 6.3 `notifications`
Notifications envoyées à des utilisateurs spécifiques.

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `user_id` | `uuid` | FK → users.id, NOT NULL | Destinataire |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | |
| `alerte_id` | `uuid` | FK → alertes.id | Si issue d'une alerte |
| `canal` | `varchar(10)` | NOT NULL | `inapp` · `email` · `sms` |
| `titre` | `varchar(200)` | NOT NULL | |
| `corps` | `text` | NOT NULL | |
| `lue` | `boolean` | NOT NULL, default false | |
| `lue_at` | `timestamptz` | | |
| `envoyee_at` | `timestamptz` | | |
| `statut_envoi` | `varchar(20)` | NOT NULL, default `'pending'` | `pending` · `sent` · `failed` |
| `created_at` | `timestamptz` | NOT NULL, default now() | |

---

## SECTION 7 — Audit & Sync Offline

### 7.1 `audit_logs`
Journal immuable de toutes les modifications (conformité réglementaire, 5 ans).

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | |
| `user_id` | `uuid` | FK → users.id | NULL si action système |
| `action` | `varchar(20)` | NOT NULL | `CREATE` · `UPDATE` · `DELETE` · `ARCHIVE` · `LOGIN` · `EXPORT` |
| `table_name` | `varchar(60)` | NOT NULL | Nom de la table modifiée |
| `record_id` | `uuid` | | ID de l'enregistrement |
| `valeurs_avant` | `jsonb` | | Snapshot avant |
| `valeurs_apres` | `jsonb` | | Snapshot après |
| `ip_address` | `inet` | | |
| `user_agent` | `text` | | |
| `created_at` | `timestamptz` | NOT NULL, default now() | |

> **APPEND ONLY** — pas de UPDATE ni DELETE sur cette table. Politique RLS : SELECT uniquement.

---

### 7.2 `sync_journal`
Journal de synchronisation offline (architecture CRDT).

| Colonne | Type | Contraintes | Description |
|---|---|---|---|
| `id` | `uuid` | PK | |
| `tenant_id` | `uuid` | FK → tenants.id, NOT NULL | |
| `client_id` | `varchar(64)` | NOT NULL | ID de l'appareil client |
| `operation_id` | `uuid` | NOT NULL | ID local de l'opération |
| `table_name` | `varchar(60)` | NOT NULL | |
| `record_id` | `uuid` | NOT NULL | |
| `operation` | `varchar(10)` | NOT NULL | `INSERT` · `UPDATE` · `DELETE` |
| `payload` | `jsonb` | NOT NULL | Données de l'opération |
| `vector_clock` | `jsonb` | NOT NULL | Lamport timestamp par client |
| `synced_at` | `timestamptz` | | NULL = pas encore appliqué serveur |
| `conflit` | `boolean` | NOT NULL, default false | Conflit détecté |
| `resolution` | `varchar(20)` | | `last_write_wins` · `manual` |
| `created_at` | `timestamptz` | NOT NULL, default now() | |

```sql
UNIQUE (tenant_id, client_id, operation_id)
```

---

## SECTION 8 — Index & Performance

```sql
-- ===== MULTI-TENANCY (RLS prerequisite) =====
CREATE INDEX ON animaux (tenant_id);
CREATE INDEX ON animaux (tenant_id, exploitation_id);
CREATE INDEX ON animaux (tenant_id, statut) WHERE archived_at IS NULL;
CREATE INDEX ON animaux (tenant_id, espece);
CREATE INDEX ON animaux (tenant_id, lot_id) WHERE lot_id IS NOT NULL;

-- ===== SANTÉ =====
CREATE INDEX ON evenements_sante (tenant_id, animal_id);
CREATE INDEX ON evenements_sante (tenant_id, type, date_evenement DESC);
CREATE INDEX ON traitements (fin_attente_viande) WHERE fin_attente_viande >= CURRENT_DATE;
CREATE INDEX ON traitements (fin_attente_lait)   WHERE fin_attente_lait >= CURRENT_DATE;
CREATE INDEX ON vaccinations (date_rappel_prevu) WHERE rappel_effectue = false;

-- ===== ALIMENTATION =====
CREATE INDEX ON distributions (tenant_id, animal_id);
CREATE INDEX ON distributions (tenant_id, lot_aliment_id);
CREATE INDEX ON distributions (tenant_id, date_distribution DESC);
CREATE INDEX ON mouvements_stock (tenant_id, matiere_id, date_mouvement DESC);

-- ===== RBAC =====
CREATE INDEX ON tenant_members (tenant_id, user_id);
CREATE INDEX ON tenant_members (user_id);
CREATE INDEX ON invitations (token) WHERE statut = 'pending';
CREATE INDEX ON permission_groups (tenant_id);

-- ===== AUDIT & SYNC =====
CREATE INDEX ON audit_logs (tenant_id, table_name, record_id);
CREATE INDEX ON audit_logs (tenant_id, created_at DESC);
CREATE INDEX ON sync_journal (tenant_id, client_id, synced_at) WHERE synced_at IS NULL;

-- ===== ALERTES =====
CREATE INDEX ON alertes (tenant_id, statut) WHERE statut = 'active';
CREATE INDEX ON notifications (user_id, lue) WHERE lue = false;
```

---

## SECTION 9 — Row Level Security (RLS)

Chaque table portant un `tenant_id` est protégée par une politique RLS PostgreSQL. Le `tenant_id` courant est passé via `SET app.current_tenant_id = '<uuid>'` dans la session.

```sql
-- Pattern type appliqué à toutes les tables métier
ALTER TABLE animaux ENABLE ROW LEVEL SECURITY;

CREATE POLICY tenant_isolation ON animaux
  USING (tenant_id = current_setting('app.current_tenant_id')::uuid);

-- Pour audit_logs : lecture seule
CREATE POLICY audit_read_only ON audit_logs
  FOR SELECT USING (tenant_id = current_setting('app.current_tenant_id')::uuid);
```

---

## SECTION 10 — Diagramme des Relations Clés

```
plans (1)
  └─< tenants (N)
        ├─< exploitations (N)
        │     ├─< lots (N)
        │     │     └─< animaux (N) [lot_id]
        │     ├─< especes_config (N)
        │     ├─< matieres_premieres (N)
        │     │     └─< mouvements_stock (N)
        │     ├─< formules (N)
        │     │     ├─< formules_ingredients (N)
        │     │     └─< lots_aliment (N)
        │     │           └─< distributions (N) ──> animaux / lots
        │     └─< rapports_generes (N)
        │
        ├─< tenant_members (N) ──> users (N)
        │     └── permission_group_id ──> permission_groups
        │
        ├─< permission_groups (N)
        │
        ├─< invitations (N)
        │
        ├─< alertes (N)
        │     └─< notifications (N) ──> users
        │
        └─< audit_logs (N)

animaux (1)
  ├─< naissances (N) [mere_id / petit_id]
  ├─< deces (1)
  ├─< pesees (N)
  ├─< transferts_lots (N)
  ├─< evenements_sante (N)
  │     ├─< traitements (N)
  │     │     └─< suivis_traitement (N)
  │     └─< vaccinations (N)
  └─< distributions (N) [animal_id]
```

---

## SECTION 11 — Résumé des Tables

| # | Table | Lignes clés | Appartient à |
|---|---|---|---|
| 1 | `plans` | Tiers SaaS | Système |
| 2 | `tenants` | Clients SaaS | Système |
| 3 | `users` | Comptes | Global |
| 4 | `tenant_members` | Appartenance tenant+user | IAM |
| 5 | `invitations` | Invitations email | IAM |
| 6 | `permission_groups` | Groupes RBAC | IAM |
| 7 | `sessions` | JWT sessions | IAM |
| 8 | `password_reset_tokens` | Reset MDP | IAM |
| 9 | `exploitations` | Fermes physiques | Tenant |
| 10 | `especes_config` | Normes par espèce | Tenant |
| 11 | `lots` | Enclos/groupes | Exploitation |
| 12 | `animaux` | 🐄 Table centrale | Exploitation |
| 13 | `naissances` | Mises-bas | Animal |
| 14 | `deces` | Décès | Animal |
| 15 | `pesees` | Historique poids | Animal |
| 16 | `transferts_lots` | Mouvements inter-lots | Animal |
| 17 | `evenements_sante` | Maladies/soins/contrôles | Animal |
| 18 | `traitements` | Prescriptions médicaments | Événement santé |
| 19 | `suivis_traitement` | Checklist quotidienne | Traitement |
| 20 | `vaccinations` | Vaccins administrés | Animal |
| 21 | `matieres_premieres` | Stocks ingrédients | Exploitation |
| 22 | `mouvements_stock` | Entrées/sorties stock | Matière première |
| 23 | `formules` | Recettes aliment | Exploitation |
| 24 | `formules_ingredients` | Composition formule | Formule |
| 25 | `lots_aliment` | Aliment préparé | Formule |
| 26 | `distributions` | 🌾 Qui mange quoi | Lot aliment |
| 27 | `rapports_generes` | Fichiers PDF/Excel | Tenant |
| 28 | `alertes` | Alertes métier | Tenant |
| 29 | `notifications` | Notifications utilisateurs | Alerte/User |
| 30 | `audit_logs` | Journal immuable | Tenant |
| 31 | `sync_journal` | Sync offline CRDT | Tenant |

**Total : 31 tables**

---

*FarmManager Database Schema v1.1 — Mars 2026*
