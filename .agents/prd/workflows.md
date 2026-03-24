# FarmManager — Workflows Détaillés par Module

**Version :** 1.0 · Mars 2026  
**Base de données :** MySQL 8.x  
**Lecture :** Pour chaque action → écran UX · opérations MySQL · erreurs possibles

---

## Sommaire

1. [Module IAM — Authentification & Permissions](#1-module-iam--authentification--permissions)
2. [Module Dashboard](#2-module-dashboard)
3. [Module Gestion Animale](#3-module-gestion-animale)
4. [Module Santé Animale](#4-module-santé-animale)
5. [Module Alimentation](#5-module-alimentation)
6. [Module Traçabilité & Rapports](#6-module-traçabilité--rapports)
7. [Module Paramètres](#7-module-paramètres)

---

## 1. Module IAM — Authentification & Permissions

### 1.1 Inscription d'un nouveau tenant (owner)

**Écran :** `login.html` → panneau Register

```
Utilisateur remplit :
  prénom · nom · email · nom exploitation · type élevage · mot de passe
  ✓ Accepter CGU
  → clic "Créer mon compte gratuit"
```

**Opérations MySQL (dans une transaction) :**

```sql
-- Étape 1 : créer le compte utilisateur
INSERT INTO users (id, email, password_hash, prenom, nom, statut, created_at)
VALUES (UUID(), ?, bcrypt(?), ?, ?, 'active', NOW());

-- Étape 2 : créer le tenant (exploitation)
INSERT INTO tenants (id, plan_id, nom, slug, statut, trial_ends_at, created_at)
VALUES (UUID(), (SELECT id FROM plans WHERE code = 'free'), ?, LOWER(REPLACE(?, ' ','-')), 
        'trial', DATE_ADD(NOW(), INTERVAL 14 DAY), NOW());

-- Étape 3 : relier l'utilisateur au tenant comme owner
INSERT INTO tenant_members (id, tenant_id, user_id, role, joined_at, created_at)
VALUES (UUID(), @tenant_id, @user_id, 'owner', NOW(), NOW());

-- Étape 4 : créer une exploitation par défaut
INSERT INTO exploitations (id, tenant_id, nom, created_par, created_at)
VALUES (UUID(), @tenant_id, ?, @user_id, NOW());

-- Étape 5 : créer la session
INSERT INTO sessions (id, user_id, tenant_id, refresh_token_hash, expires_at, created_at)
VALUES (UUID(), @user_id, @tenant_id, bcrypt(@refresh_token), 
        DATE_ADD(NOW(), INTERVAL 30 DAY), NOW());
```

**Puis :** redirection vers `onboarding.html`

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| Email déjà utilisé | `UNIQUE` violation sur `users.email` | "Cette adresse email est déjà associée à un compte." |
| Slug tenant déjà pris | `UNIQUE` violation sur `tenants.slug` | Auto-résolu : ajouter suffixe numérique (`-2`, `-3`…) |
| Mot de passe trop faible | Validation front (score < 2) | "Mot de passe insuffisant." |
| CGU non acceptées | Champ non coché | "Veuillez accepter les conditions d'utilisation." |
| Transaction échouée | Erreur MySQL | Rollback total + "Erreur lors de la création du compte, veuillez réessayer." |

---

### 1.2 Connexion

**Écran :** `login.html` → panneau Login

```
Utilisateur saisit : email · mot de passe
→ clic "Se connecter"
```

**Opérations MySQL :**

```sql
-- Vérification identifiants
SELECT u.id, u.password_hash, u.statut, u.email_verified_at,
       tm.tenant_id, tm.role, tm.permission_group_id, tm.actif
FROM users u
JOIN tenant_members tm ON tm.user_id = u.id
WHERE u.email = ? AND u.deleted_at IS NULL
LIMIT 1;

-- Si bcrypt.compare(password, hash) = true ET statut = 'active' :

-- Mise à jour dernière connexion
UPDATE users SET derniere_connexion_at = NOW() WHERE id = ?;

-- Création session
INSERT INTO sessions (id, user_id, tenant_id, refresh_token_hash, 
                      ip_address, device_info, expires_at, created_at)
VALUES (UUID(), ?, ?, bcrypt(?), ?, JSON_OBJECT('ua', ?), 
        DATE_ADD(NOW(), INTERVAL 30 DAY), NOW());
```

**Puis :** redirection vers `index.html`

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| Email introuvable | SELECT retourne 0 lignes | "Email ou mot de passe incorrect." *(volontairement vague)* |
| Mauvais mot de passe | `bcrypt.compare` = false | Idem |
| Compte suspendu | `users.statut = 'suspended'` | "Votre compte a été suspendu. Contactez le support." |
| Membre inactif | `tenant_members.actif = 0` | "Votre accès à cette exploitation a été désactivé." |
| Trial expiré sans plan | `tenants.statut = 'trial'` ET `trial_ends_at < NOW()` | Redirection vers `pricing.html` |

---

### 1.3 Invitation d'un employé par email

**Écran :** `settings.html` → onglet Membres → "Inviter un employé"

```
Admin remplit :
  email destinataire · rôle (member/admin) · groupe de permissions
  message personnalisé (optionnel)
→ clic "Envoyer l'invitation"
```

**Opérations MySQL :**

```sql
-- Vérifier qu'il n'y a pas déjà une invitation pending pour cet email + tenant
SELECT id FROM invitations
WHERE tenant_id = ? AND email = ? AND statut = 'pending';
-- Si résultat → bloquer

-- Créer l'invitation
INSERT INTO invitations (id, tenant_id, email, token, role, permission_group_id,
                         invite_par, message_perso, statut, expires_at, created_at)
VALUES (UUID(), ?, ?, SHA2(UUID(), 256), ?, ?, ?, ?, 'pending',
        DATE_ADD(NOW(), INTERVAL 7 DAY), NOW());
```

**Puis :** envoi email asynchrone avec lien `https://app.farmmanager.io/accept-invite?token=<token>`

**Lorsque l'employé clique le lien :**

```sql
-- Valider le token
SELECT i.*, t.nom AS tenant_nom
FROM invitations i
JOIN tenants t ON t.id = i.tenant_id
WHERE i.token = ? AND i.statut = 'pending' AND i.expires_at > NOW();
-- Si 0 résultat → token invalide ou expiré

-- L'employé crée son compte (si nouveau) :
INSERT INTO users (...) VALUES (...);

-- Lier au tenant
INSERT INTO tenant_members (id, tenant_id, user_id, role, permission_group_id,
                             invite_par, joined_at, created_at)
VALUES (UUID(), ?, @user_id, ?, ?, ?, NOW(), NOW());

-- Marquer l'invitation comme acceptée
UPDATE invitations
SET statut = 'accepted', accepted_at = NOW()
WHERE id = ?;
```

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| Invitation déjà envoyée | SELECT trouve un `pending` existant | "Une invitation est déjà en attente pour cet email." |
| Token expiré (> 7 jours) | `expires_at < NOW()` | "Ce lien d'invitation a expiré. Demandez une nouvelle invitation." |
| Email déjà membre | `UNIQUE` sur `tenant_members (tenant_id, user_id)` | "Cet utilisateur est déjà membre de l'exploitation." |
| Plan dépassé (max_users) | COUNT membres ≥ `plans.max_users` | "Vous avez atteint la limite d'utilisateurs de votre plan." |
| Service email down | Timeout SMTP | Invitation créée en base, retry asynchrone. Afficher : "Invitation créée. L'email sera envoyé sous peu." |

---

### 1.4 Création manuelle d'un compte employé

**Écran :** `settings.html` → onglet Membres → "Créer un compte"

```
Admin remplit :
  prénom · nom · email · rôle · groupe de permissions
  mot de passe temporaire (auto-généré ou saisi)
→ clic "Créer et envoyer les identifiants"
```

**Opérations MySQL (transaction) :**

```sql
-- Créer le user avec flag must_change_password
INSERT INTO users (id, email, password_hash, prenom, nom, statut, created_at)
VALUES (UUID(), ?, bcrypt(@temp_password), ?, ?, 'active', NOW());

-- Lier au tenant
INSERT INTO tenant_members (id, tenant_id, user_id, role, permission_group_id,
                             invite_par, joined_at, created_at)
VALUES (UUID(), ?, @user_id, ?, ?, @admin_id, NOW(), NOW());
```

> **Note MySQL :** le champ `must_change_password` peut être stocké dans `users.metadata` (JSON) pour éviter une colonne dédiée : `JSON_SET(metadata, '$.must_change_password', true)`.

**Puis :** email avec identifiants envoyé à l'employé.

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| Email déjà existant (autre tenant) | Email dans `users` mais pas dans ce `tenant_members` | Proposer d'envoyer une invitation à la place |
| Email déjà membre de ce tenant | `UNIQUE (tenant_id, user_id)` | "Un compte existe déjà pour cet email dans cette exploitation." |

---

### 1.5 Gestion des groupes de permissions

**Écran :** `settings.html` → onglet Membres → sous-onglet "Groupes"

#### Créer un groupe

```
Admin remplit :
  nom · description · couleur · cocher/décocher chaque permission
  (view / create / edit / delete) par module
→ clic "Créer le groupe"
```

**Opérations MySQL :**

```sql
INSERT INTO permission_groups 
  (id, tenant_id, nom, description, couleur, permissions, is_default, created_par, created_at)
VALUES (
  UUID(), ?,  ?, ?, ?,
  -- permissions = JSON buildé côté serveur depuis les cases cochées
  JSON_OBJECT(
    'animaux',      JSON_OBJECT('view',1,'create',1,'edit',1,'delete',0),
    'sante',        JSON_OBJECT('view',1,'create',1,'edit',0,'delete',0),
    'alimentation', JSON_OBJECT('view',1,'create',0,'edit',0,'delete',0),
    'stock',        JSON_OBJECT('view',1,'create',0,'edit',0,'delete',0),
    'tracabilite',  JSON_OBJECT('view',1,'create',0,'edit',0,'delete',0),
    'rapports',     JSON_OBJECT('view',1,'create',1,'edit',0,'delete',0),
    'settings',     JSON_OBJECT('view',0,'edit',0),
    'membres',      JSON_OBJECT('view',0,'create',0,'edit',0,'delete',0)
  ),
  0, ?, NOW()
);
```

#### Modifier un groupe

```sql
UPDATE permission_groups
SET nom = ?, description = ?, couleur = ?, permissions = ?, updated_at = NOW()
WHERE id = ? AND tenant_id = ?;  -- tenant_id obligatoire : isolation
```

> Les membres déjà assignés à ce groupe voient leurs permissions mises à jour **en temps réel** : l'application relit `permission_groups.permissions` à chaque requête (pas de cache long).

#### Assigner un groupe à un membre

```sql
UPDATE tenant_members
SET permission_group_id = ?
WHERE tenant_id = ? AND user_id = ?;
```

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| Nom de groupe déjà pris | `UNIQUE (tenant_id, nom)` | "Un groupe avec ce nom existe déjà." |
| Supprimer un groupe encore assigné | Membres actifs avec ce `permission_group_id` | "Ce groupe est assigné à X membres. Réassignez-les avant de supprimer." |
| Modifier group sans permission `membres.edit` | Check applicatif sur JWT | 403 — "Vous n'avez pas l'autorisation de modifier les groupes." |

---

## 2. Module Dashboard

### 2.1 Chargement initial

**Écran :** `index.html`

```
L'utilisateur arrive sur le dashboard.
Chargement parallèle de 4 blocs : KPIs · Graphiques · Alertes · Actions rapides
```

**Opérations MySQL (requêtes parallèles) :**

```sql
-- KPI 1 : Effectif total actif
SELECT COUNT(*) AS total,
       espece,
       sexe
FROM animaux
WHERE tenant_id = ? AND statut = 'actif' AND archived_at IS NULL
GROUP BY espece, sexe;

-- KPI 2 : Naissances du mois
SELECT COUNT(*) AS naissances_mois
FROM naissances
WHERE tenant_id = ? 
  AND date_naissance >= DATE_FORMAT(NOW(), '%Y-%m-01')
  AND date_naissance < DATE_ADD(DATE_FORMAT(NOW(),'%Y-%m-01'), INTERVAL 1 MONTH);

-- KPI 3 : Décès du mois
SELECT COUNT(*) AS deces_mois
FROM deces
WHERE tenant_id = ?
  AND date_deces >= DATE_FORMAT(NOW(), '%Y-%m-01');

-- KPI 4 : Taux de morbidité
SELECT 
  ROUND(COUNT(CASE WHEN etat_sante IN ('malade','critique') THEN 1 END) * 100.0 
        / NULLIF(COUNT(*), 0), 1) AS taux_morbidite
FROM animaux
WHERE tenant_id = ? AND statut = 'actif' AND archived_at IS NULL;

-- Graphique : évolution effectif sur 12 mois
SELECT 
  DATE_FORMAT(mois, '%Y-%m') AS mois,
  COUNT(*) AS effectif
FROM (
  SELECT DATE_FORMAT(created_at, '%Y-%m-01') AS mois
  FROM animaux
  WHERE tenant_id = ? AND created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
) sub
GROUP BY mois ORDER BY mois ASC;

-- Alertes actives (max 10, triées par priorité)
SELECT id, type, priorite, titre, message, entite_type, entite_id, created_at
FROM alertes
WHERE tenant_id = ? AND statut = 'active'
ORDER BY FIELD(priorite,'critical','high','medium','low'), created_at DESC
LIMIT 10;
```

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| Timeout requête lente | Pas d'index sur `tenant_id` | Afficher skeleton loader + retry silencieux |
| Aucune donnée (nouveau compte) | Toutes les queries retournent 0 | Afficher état vide avec CTA "Ajouter votre premier animal" |
| Session expirée | JWT invalide | Redirection vers `login.html` |

---

### 2.2 Acquitter une alerte

```
Utilisateur clique "Acquitter" sur une alerte
```

```sql
UPDATE alertes
SET statut = 'acknowledged',
    acknowledged_par = ?,
    acknowledged_at = NOW()
WHERE id = ? AND tenant_id = ?;

-- Log audit
INSERT INTO audit_logs (id, tenant_id, user_id, action, table_name, record_id, 
                         valeurs_avant, valeurs_apres, created_at)
VALUES (UUID(), ?, ?, 'UPDATE', 'alertes', ?,
        JSON_OBJECT('statut','active'),
        JSON_OBJECT('statut','acknowledged'),
        NOW());
```

---

## 3. Module Gestion Animale

### 3.1 Ajouter un animal

**Écran :** `animals.html` → modal "Nouvel Animal"

```
Utilisateur remplit :
  espèce* · sexe* · race* · nom · date naissance · date acquisition
  poids initial · lot · état de santé · observations
→ clic "Ajouter l'Animal"
```

**Opérations MySQL (transaction) :**

```sql
-- Étape 1 : générer l'ID lisible (BOV-2026-0143)
SELECT COUNT(*) + 1 AS seq
FROM animaux
WHERE tenant_id = ? 
  AND espece = ?
  AND YEAR(created_at) = YEAR(NOW());
-- → construit : UPPER(SUBSTR(espece,1,3)) + '-' + YEAR(NOW()) + '-' + LPAD(seq, 4, '0')

-- Étape 2 : insérer l'animal
INSERT INTO animaux (id, tenant_id, exploitation_id, lot_id, 
                     numero_identification, nom, espece, race, sexe, robe,
                     date_naissance, date_acquisition, origine,
                     prix_acquisition_eur, poids_actuel_kg, etat_sante, 
                     statut, notes, created_par, created_at)
VALUES (UUID(), ?, ?, ?, @numero_id, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 
        'actif', ?, ?, NOW());

-- Étape 3 : enregistrer le poids initial (si saisi)
INSERT INTO pesees (id, tenant_id, animal_id, poids_kg, date_pesee, 
                    methode, enregistre_par, created_at)
VALUES (UUID(), ?, @animal_id, ?, NOW(), 'estimation', ?, NOW());

-- Étape 4 : si un lot est sélectionné, enregistrer le transfert initial
INSERT INTO transferts_lots (id, tenant_id, animal_id, lot_source_id, 
                              lot_destination_id, date_transfert, motif, 
                              enregistre_par, created_at)
VALUES (UUID(), ?, @animal_id, NULL, ?, NOW(), 'Entrée initiale', ?, NOW());

-- Étape 5 : audit log
INSERT INTO audit_logs (id, tenant_id, user_id, action, table_name, 
                         record_id, valeurs_apres, created_at)
VALUES (UUID(), ?, ?, 'CREATE', 'animaux', @animal_id, 
        JSON_OBJECT('espece',?,'numero_identification',@numero_id), NOW());
```

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| Numéro d'ID en doublon | `UNIQUE (tenant_id, numero_identification)` + race condition | Retry automatique avec seq+1 |
| Lot inexistant | FK violation sur `lot_id` | "Le lot sélectionné n'existe plus." |
| Poids négatif ou = 0 | Validation serveur | "Le poids doit être supérieur à 0." |
| Plan gratuit dépassé (25 animaux) | COUNT actifs ≥ `plans.max_animaux` | Modale "Passez au plan Grower pour ajouter plus d'animaux." |
| Espèce non configurée | `especes_config` vide pour cette espèce | "Configurez d'abord cette espèce dans les Paramètres." |

---

### 3.2 Enregistrer une naissance

**Écran :** `animals.html` → modal "Naissance" *(ou bouton rapide du dashboard)*

```
Utilisateur sélectionne :
  mère (parmi femelles actives)* · date/heure* · poids naissance* · sexe*
  état de santé (1–5) · type mise-bas · assistance requise · nom (optionnel)
→ clic "Enregistrer"
```

**Opérations MySQL (transaction) :**

```sql
-- Étape 1 : vérifier que la mère est bien une femelle active
SELECT id, espece FROM animaux
WHERE id = ? AND tenant_id = ? AND sexe = 'F' 
  AND statut = 'actif' AND archived_at IS NULL;
-- Si 0 résultat → erreur

-- Étape 2 : créer l'animal nouveau-né (hérite espèce + race de la mère)
INSERT INTO animaux (id, tenant_id, exploitation_id, lot_id,
                     numero_identification, nom, espece, race, sexe,
                     date_naissance, poids_actuel_kg, etat_sante,
                     statut, created_par, created_at)
SELECT UUID(), a.tenant_id, a.exploitation_id, a.lot_id,
       @numero_id_genere, ?, a.espece, a.race, ?,
       ?, ?, ?, 'actif', ?, NOW()
FROM animaux a WHERE a.id = ?;  -- mère

-- Étape 3 : enregistrer la naissance
INSERT INTO naissances (id, tenant_id, mere_id, pere_id, petit_id,
                         date_naissance, poids_naissance_kg, sexe,
                         etat_sante_naissance, type_mise_bas, 
                         assistance_requise, notes, enregistre_par, created_at)
VALUES (UUID(), ?, ?, ?, @petit_id, ?, ?, ?, ?, ?, ?, ?, ?, NOW());

-- Étape 4 : enregistrer pesée initiale
INSERT INTO pesees (id, tenant_id, animal_id, poids_kg, date_pesee,
                    methode, enregistre_par, created_at)
VALUES (UUID(), ?, @petit_id, ?, ?, 'balance', ?, NOW());

-- Étape 5 : mettre à jour metadata de la mère (nb gestations)
UPDATE animaux
SET metadata = JSON_SET(COALESCE(metadata, '{}'), 
                        '$.nb_mises_bas', 
                        COALESCE(JSON_VALUE(metadata,'$.nb_mises_bas'), 0) + 1),
    updated_at = NOW()
WHERE id = ?;
```

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| Mère non trouvée / mâle sélectionné | SELECT retourne 0 | "L'animal sélectionné n'est pas une femelle active." |
| Date de naissance dans le futur | Validation serveur | "La date de naissance ne peut pas être dans le futur." |
| Poids naissance incohérent (ex: 500kg pour un cabri) | Validation vs `especes_config.poids_mature_max_kg` | Warning *(non bloquant)* : "Poids inhabituel pour cette espèce. Confirmer ?" |
| Portée multiple : le même formulaire est soumis N fois | Logique front (bouton "Ajouter un autre petit") | Chaque soumission = transaction indépendante |

---

### 3.3 Transférer un animal entre lots

**Écran :** `animal-detail.html` → bouton "Transférer" → modal

```
Utilisateur sélectionne :
  lot de destination* · enclos · bâtiment · date transfert · notes
→ clic "Transférer"
```

**Opérations MySQL (transaction) :**

```sql
-- Récupérer le lot source actuel
SELECT lot_id FROM animaux WHERE id = ? AND tenant_id = ?;

-- Enregistrer le mouvement
INSERT INTO transferts_lots (id, tenant_id, animal_id, lot_source_id, 
                              lot_destination_id, batiment_destination,
                              date_transfert, motif, enregistre_par, created_at)
VALUES (UUID(), ?, ?, @lot_source, ?, ?, ?, ?, ?, NOW());

-- Mettre à jour le lot actuel de l'animal
UPDATE animaux 
SET lot_id = ?, updated_at = NOW()
WHERE id = ? AND tenant_id = ?;
```

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| Lot de destination plein | COUNT animaux dans lot ≥ `lots.capacite_max` | "Ce lot a atteint sa capacité maximale (X animaux)." |
| Lot inexistant | FK violation | "Le lot sélectionné n'existe plus." |
| Transférer vers le même lot | `lot_source = lot_destination` | "L'animal est déjà dans ce lot." |

---

### 3.4 Enregistrer un décès

**Écran :** `animal-detail.html` → bouton "Décès" → modal (avec confirmation)

```
Utilisateur remplit :
  date/heure décès* · cause* · synopsis médical
  prélèvement demandé ? · N° dossier labo
→ clic "Confirmer le Décès" (bouton rouge)
```

**Opérations MySQL (transaction) :**

```sql
-- Enregistrer le décès
INSERT INTO deces (id, tenant_id, animal_id, date_deces, cause, cause_detail,
                   prelevement_demande, numero_dossier_labo, 
                   enregistre_par, created_at)
VALUES (UUID(), ?, ?, ?, ?, ?, ?, ?, ?, NOW());

-- Archiver l'animal (soft delete)
UPDATE animaux
SET statut = 'decede', archived_at = NOW(), updated_at = NOW()
WHERE id = ? AND tenant_id = ?;

-- Retirer du lot
UPDATE animaux SET lot_id = NULL WHERE id = ?;

-- Enregistrer le mouvement de sortie de lot
INSERT INTO transferts_lots (id, tenant_id, animal_id, lot_source_id,
                              lot_destination_id, date_transfert, motif, 
                              enregistre_par, created_at)
VALUES (UUID(), ?, ?, @lot_id_precedent, NULL, NOW(), 'Décès', ?, NOW());

-- Créer alerte si taux mortalité dépasse 5%
-- (calculé par trigger ou job asynchrone)

-- Audit log
INSERT INTO audit_logs (id, tenant_id, user_id, action, table_name, 
                         record_id, valeurs_avant, valeurs_apres, created_at)
VALUES (UUID(), ?, ?, 'ARCHIVE', 'animaux', ?,
        JSON_OBJECT('statut','actif'),
        JSON_OBJECT('statut','decede','archived_at', NOW()),
        NOW());
```

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| Animal déjà décédé | `archived_at IS NOT NULL` ou `statut = 'decede'` | "Cet animal est déjà archivé." |
| Décès antérieur à la date d'acquisition | Validation serveur | "La date de décès ne peut pas être antérieure à l'acquisition." |
| Traitement en cours avec délai d'attente actif | Traitements avec `fin_attente_viande > NOW()` | Warning *(non bloquant)* : "Attention : un délai d'attente médicamenteux est en cours." |

---

### 3.5 Modifier un animal

**Écran :** `animal-detail.html` → bouton "Modifier" → modal

```
Utilisateur modifie : nom · race · lot · état de santé · observations
→ clic "Enregistrer"
```

```sql
-- Snapshot avant pour audit
SELECT nom, race, lot_id, etat_sante, notes FROM animaux WHERE id = ? AND tenant_id = ?;

UPDATE animaux
SET nom = ?, race = ?, etat_sante = ?, notes = ?, updated_at = NOW()
WHERE id = ? AND tenant_id = ?;

INSERT INTO audit_logs (id, tenant_id, user_id, action, table_name, record_id,
                         valeurs_avant, valeurs_apres, created_at)
VALUES (UUID(), ?, ?, 'UPDATE', 'animaux', ?,
        JSON_OBJECT('nom', @ancien_nom, 'etat_sante', @ancien_etat),
        JSON_OBJECT('nom', ?, 'etat_sante', ?),
        NOW());
```

---

## 4. Module Santé Animale

### 4.1 Créer un événement de santé (maladie / soin / vaccination)

**Écran :** `health.html` → modal "Nouvel Événement de Santé"  
*(ou `animal-detail.html` → onglet Santé → bouton "Nouveau Soin")*

```
Utilisateur remplit :
  type événement* · animal* · date/heure* · statut
  symptômes (checkboxes) · diagnostic · description
  vétérinaire · coût · document joint (optionnel)
  [Si maladie/soin curatif] : médicament · dosage · voie · durée
                               délai attente viande · délai attente lait
→ clic "Enregistrer"
```

**Opérations MySQL (transaction) :**

```sql
-- Étape 1 : créer l'événement de santé
INSERT INTO evenements_sante (id, tenant_id, animal_id, type, date_evenement,
                               statut, symptomes, diagnostic, description,
                               veterinaire, cout_eur, document_url,
                               enregistre_par, created_at)
VALUES (UUID(), ?, ?, ?, ?, 
        COALESCE(?, 'ouvert'),
        -- symptomes : JSON_ARRAY en MySQL
        JSON_ARRAY(/* symptômes cochés */),
        ?, ?, ?, ?, ?, ?, NOW());

-- Étape 2 : si médicament renseigné → créer le traitement
INSERT INTO traitements (id, tenant_id, evenement_id, animal_id,
                          medicament, substance_active, dosage, voie_administration,
                          frequence, duree_jours, date_debut, date_fin,
                          delai_attente_viande_jours, delai_attente_lait_jours,
                          cout_eur, enregistre_par, created_at)
VALUES (UUID(), ?, @evenement_id, ?,
        ?, ?, ?, ?, ?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL ? DAY),
        ?, ?, ?, ?, NOW());

-- Note MySQL : les colonnes fin_attente_viande et fin_attente_lait
-- ne sont pas GENERATED en MySQL 8 de la même façon qu'en PostgreSQL.
-- On les calcule à l'INSERT :
-- fin_attente_viande = DATE_ADD(date_fin, INTERVAL delai_attente_viande_jours DAY)
-- fin_attente_lait   = DATE_ADD(date_fin, INTERVAL delai_attente_lait_jours DAY)

-- Étape 3 : créer les lignes de suivi quotidien du traitement
-- (une ligne par jour de traitement)
INSERT INTO suivis_traitement (id, traitement_id, date_suivi, administre, created_at)
SELECT UUID(), @traitement_id, 
       DATE_ADD(CURDATE(), INTERVAL n DAY),
       0, NOW()
FROM (
  -- Génération des N jours via table de nombres
  SELECT a.n FROM (
    SELECT 0 n UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4
    UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9
    -- étendre selon duree_jours max
  ) a WHERE a.n < ?  -- duree_jours
) days;

-- Étape 4 : mettre à jour état santé de l'animal si maladie
UPDATE animaux
SET etat_sante = CASE 
                   WHEN ? = 'maladie' THEN 'malade'
                   ELSE etat_sante
                 END,
    updated_at = NOW()
WHERE id = ?;

-- Étape 5 : créer alerte si délai d'attente > 0
INSERT INTO alertes (id, tenant_id, exploitation_id, type, priorite, titre, message,
                     entite_type, entite_id, statut, created_at)
SELECT UUID(), ?, ?, 'fin_attente_medicament', 'high',
       CONCAT('Délai attente : ', a.nom, ' (', a.numero_identification, ')'),
       CONCAT('Fin délai viande : ', @fin_attente_viande),
       'animal', ?, 'active', NOW()
FROM animaux a WHERE a.id = ?
-- Seulement si delai_attente_viande_jours > 0
;
```

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| Animal archivé (décédé/vendu) | `archived_at IS NOT NULL` | "Impossible d'ajouter un soin à un animal archivé." |
| Délai d'attente incohérent | `delai_attente > 999 jours` | "Délai d'attente anormalement long. Vérifiez la valeur." |
| Document trop lourd | > 10 Mo | "Le fichier ne doit pas dépasser 10 Mo." |
| Doublon même jour / même type | Requête de vérification préalable | Warning *(non bloquant)* : "Un événement similaire existe pour cet animal aujourd'hui." |

---

### 4.2 Marquer un traitement quotidien comme administré

**Écran :** `health.html` → onglet Traitements → colonne checklist

```
Soignant coche la case du jour pour un traitement
```

```sql
UPDATE suivis_traitement
SET administre = 1, 
    administre_par = ?, 
    created_at = NOW()  -- updated_at serait mieux : ajouter la colonne
WHERE traitement_id = ? 
  AND date_suivi = CURDATE();
```

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| Jour non trouvé | `suivis_traitement` manquant | Créer la ligne à la volée |
| Traitement terminé | `date_fin < CURDATE()` | "Ce traitement est terminé." |

---

### 4.3 Résoudre un événement de santé

**Écran :** `health.html` → card maladie → bouton "Marquer guéri"

```sql
UPDATE evenements_sante
SET statut = 'resolu', date_fin = NOW(), updated_at = NOW()
WHERE id = ? AND tenant_id = ?;

-- Réévaluer l'état de santé de l'animal
-- (si plus aucun événement 'ouvert' ou 'en_cours')
UPDATE animaux
SET etat_sante = CASE 
  WHEN (SELECT COUNT(*) FROM evenements_sante 
        WHERE animal_id = ? AND statut IN ('ouvert','en_cours')) = 0
  THEN 'bon'
  ELSE etat_sante
END,
updated_at = NOW()
WHERE id = ?;
```

---

### 4.4 Programmer et enregistrer une vaccination

**Écran :** `health.html` → onglet Vaccinations → modal "Programmer Vaccination"

```
Utilisateur remplit :
  animal(s) ou lot* · maladie ciblée* · vaccin* · lot vaccin
  date vaccination* · dose (ml) · voie · délai attente
  date rappel prévu
→ clic "Enregistrer"
```

**Opérations MySQL :**

```sql
-- Pour chaque animal ciblé (itération si lot sélectionné)
INSERT INTO vaccinations (id, tenant_id, animal_id, evenement_id,
                           maladie_ciblee, vaccin, lot_vaccin,
                           date_expiration_vaccin, date_vaccination,
                           dose_ml, voie, date_rappel_prevu,
                           rappel_effectue, cout_eur, delai_attente_jours,
                           fin_attente, administre_par, created_at)
VALUES (UUID(), ?, ?, NULL, ?, ?, ?, ?, ?, ?, ?, ?,
        0, ?, ?,
        DATE_ADD(?, INTERVAL ? DAY),  -- fin_attente calculée
        ?, NOW());

-- Créer l'alerte de rappel
INSERT INTO alertes (id, tenant_id, type, priorite, titre, message,
                     entite_type, entite_id, statut, created_at)
VALUES (UUID(), ?, 'rappel_vaccination', 'medium',
        CONCAT('Rappel vaccin : ', ?),
        CONCAT('Rappel prévu le ', ?),
        'animal', ?, 'active', NOW());
```

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| Vaccin expiré | `date_expiration_vaccin < date_vaccination` | "Attention : ce lot de vaccin est expiré." *(bloquant)* |
| Lot vide (aucun animal) | COUNT animaux dans lot = 0 | "Ce lot ne contient aucun animal actif." |
| Date rappel antérieure à vaccination | Validation serveur | "La date de rappel doit être postérieure à la vaccination." |

---

## 5. Module Alimentation

### 5.1 Ajouter / réapprovisionner une matière première

**Écran :** `food.html` → onglet Stocks → bouton "Ajouter" ou "Entrée stock"

```
Utilisateur remplit :
  nom* · catégorie* · unité* · quantité* · coût unitaire
  fournisseur · N° bon livraison · seuil alerte
→ clic "Ajouter"
```

**Opérations MySQL (transaction) :**

```sql
-- Si nouvelle matière première :
INSERT INTO matieres_premieres (id, tenant_id, exploitation_id, nom, categorie,
                                  unite_mesure, quantite_actuelle,
                                  seuil_alerte_quantite, cout_unitaire_eur,
                                  cout_moyen_pondere, fournisseur, 
                                  created_par, created_at)
VALUES (UUID(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW());

-- Enregistrer le mouvement d'entrée
INSERT INTO mouvements_stock (id, tenant_id, matiere_id, type, quantite,
                               cout_unitaire_eur, date_mouvement, motif,
                               reference_externe, enregistre_par, created_at)
VALUES (UUID(), ?, @matiere_id, 'entree', ?, ?, NOW(), 'Achat', ?, ?, NOW());

-- Si matière existante : mise à jour coût moyen pondéré
UPDATE matieres_premieres
SET quantite_actuelle = quantite_actuelle + ?,
    cout_moyen_pondere = (
      (quantite_actuelle * cout_moyen_pondere) + (? * ?)
    ) / (quantite_actuelle + ?),
    updated_at = NOW()
WHERE id = ? AND tenant_id = ?;

-- Résoudre une alerte stock_bas si elle existait
UPDATE alertes
SET statut = 'resolved', resolved_at = NOW()
WHERE tenant_id = ? AND type = 'stock_bas' 
  AND entite_id = ? AND statut = 'active';
```

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| Quantité négative ou nulle | Validation serveur | "La quantité doit être supérieure à 0." |
| Coût unitaire négatif | Validation serveur | "Le coût unitaire ne peut pas être négatif." |

---

### 5.2 Créer une formule alimentaire

**Écran :** `food.html` → onglet Formules → modal "Nouvelle Formule"

```
Utilisateur remplit :
  nom* · espèce cible* · catégorie animaux · description
  [liste ingrédients] : matière première + quantité (kg pour 100kg de formule)
→ clic "Créer la Formule"
```

**Opérations MySQL (transaction) :**

```sql
-- Créer la formule
INSERT INTO formules (id, tenant_id, exploitation_id, nom, description,
                       espece_cible, categorie_animaux, statut, version,
                       created_par, created_at)
VALUES (UUID(), ?, ?, ?, ?, ?, ?, 'active', 1, ?, NOW());

-- Insérer les ingrédients
INSERT INTO formules_ingredients (id, formule_id, matiere_id, 
                                    quantite_kg, pourcentage, ordre)
SELECT UUID(), @formule_id, ?, ?,
       ROUND(? * 100 / @total_kg, 2),  -- pourcentage calculé
       ?
FROM (SELECT ? AS matiere_id, ? AS quantite_kg, ? AS ordre) ing;
-- répété pour chaque ingrédient

-- Calculer et mettre à jour le coût/kg de la formule
UPDATE formules f
SET cout_kg_calcule = (
  SELECT SUM(fi.quantite_kg * mp.cout_moyen_pondere) / 100
  FROM formules_ingredients fi
  JOIN matieres_premieres mp ON mp.id = fi.matiere_id
  WHERE fi.formule_id = f.id
),
-- Calculer les valeurs nutritionnelles (si enregistrées par matière)
updated_at = NOW()
WHERE f.id = @formule_id;
```

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| Total ingrédients ≠ 100% | SUM(pourcentage) ≠ 100 | "La somme des proportions doit être égale à 100%." |
| Ingrédient en doublon | `UNIQUE (formule_id, matiere_id)` | "Cette matière première est déjà dans la formule." |
| Nom de formule déjà existant | Vérification applicative | "Une formule avec ce nom existe déjà. Choisissez un autre nom." |
| Matière première inactive | `matieres_premieres.actif = 0` | "Cette matière première n'est plus disponible." |

---

### 5.3 Préparer un lot d'aliment

**Écran :** `food.html` → bouton "Préparer Aliment" → modal

```
Utilisateur sélectionne :
  formule* · quantité à préparer (kg)* · emplacement
→ clic "Préparer"
```

**Opérations MySQL (transaction) :**

```sql
-- Étape 1 : vérifier les stocks suffisants pour chaque ingrédient
SELECT fi.matiere_id, mp.nom,
       fi.quantite_kg * ? / 100 AS quantite_requise,  -- ? = kg à préparer
       mp.quantite_actuelle,
       (mp.quantite_actuelle >= fi.quantite_kg * ? / 100) AS suffisant
FROM formules_ingredients fi
JOIN matieres_premieres mp ON mp.id = fi.matiere_id
WHERE fi.formule_id = ?;
-- Si un seul "suffisant = 0" → alerter l'utilisateur

-- Étape 2 : générer la référence du lot
SELECT CONCAT('LA-', DATE_FORMAT(NOW(),'%Y%m%d'), '-',
              LPAD(COUNT(*) + 1, 3, '0')) AS ref
FROM lots_aliment
WHERE tenant_id = ? AND DATE(date_preparation) = CURDATE();

-- Étape 3 : créer le lot d'aliment
INSERT INTO lots_aliment (id, tenant_id, exploitation_id, formule_id, reference,
                           quantite_preparee_kg, quantite_restante_kg,
                           date_preparation, emplacement, cout_total_eur,
                           prepare_par, created_at)
VALUES (UUID(), ?, ?, ?, @ref, ?, ?,  -- quantite_restante = quantite_preparee
        NOW(), ?, 
        ? * (SELECT cout_kg_calcule FROM formules WHERE id = ?),
        ?, NOW());

-- Étape 4 : déduire les stocks de chaque ingrédient
UPDATE matieres_premieres mp
JOIN formules_ingredients fi ON fi.matiere_id = mp.id
SET mp.quantite_actuelle = mp.quantite_actuelle - (fi.quantite_kg * ? / 100),
    mp.updated_at = NOW()
WHERE fi.formule_id = ? AND mp.tenant_id = ?;

-- Étape 5 : enregistrer les mouvements de sortie
INSERT INTO mouvements_stock (id, tenant_id, matiere_id, type, quantite,
                               date_mouvement, motif, lot_aliment_id,
                               enregistre_par, created_at)
SELECT UUID(), ?, fi.matiere_id, 'sortie', 
       fi.quantite_kg * ? / 100,
       NOW(), 'Préparation aliment', @lot_id, ?, NOW()
FROM formules_ingredients fi
WHERE fi.formule_id = ?;

-- Étape 6 : vérifier et créer les alertes stock bas
INSERT INTO alertes (id, tenant_id, type, priorite, titre, message,
                     entite_type, entite_id, statut, created_at)
SELECT UUID(), ?, 'stock_bas',
       IF(mp.quantite_actuelle <= mp.seuil_alerte_quantite * 0.5, 'critical', 'high'),
       CONCAT('Stock bas : ', mp.nom),
       CONCAT(mp.quantite_actuelle, ' kg restants (seuil : ', mp.seuil_alerte_quantite, ' kg)'),
       'matiere_premiere', mp.id, 'active', NOW()
FROM matieres_premieres mp
JOIN formules_ingredients fi ON fi.matiere_id = mp.id
WHERE fi.formule_id = ?
  AND mp.quantite_actuelle <= mp.seuil_alerte_quantite
  AND mp.tenant_id = ?
  -- Ne pas créer si alerte déjà active
  AND NOT EXISTS (
    SELECT 1 FROM alertes al 
    WHERE al.entite_id = mp.id AND al.type = 'stock_bas' AND al.statut = 'active'
  );
```

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| Stock insuffisant | `quantite_actuelle < quantite_requise` | Modale avec liste des matières manquantes + quantités. Option : "Préparer une quantité réduite de X kg" |
| Formule archivée | `formules.statut = 'archivee'` | "Cette formule est archivée. Dupliquez-la pour l'utiliser." |
| Quantité = 0 | Validation serveur | "La quantité à préparer doit être supérieure à 0." |
| Référence en doublon (race condition) | `UNIQUE` sur référence | Retry avec séquence+1 |

---

### 5.4 Distribuer de l'aliment

**Écran :** `food.html` → onglet Distribution → modal "Nouvelle Distribution"

```
Utilisateur sélectionne :
  lot d'aliment disponible* · destination (animal individuel OU lot)* 
  quantité totale* · observateur · notes
→ clic "Enregistrer"
```

**Opérations MySQL (transaction) :**

```sql
-- Étape 1 : vérifier le stock du lot d'aliment
SELECT quantite_restante_kg FROM lots_aliment
WHERE id = ? AND tenant_id = ?;
-- Si quantite_restante < quantite_distribuee → erreur

-- Étape 2 : enregistrer la distribution
INSERT INTO distributions (id, tenant_id, lot_aliment_id, destinataire_type,
                            animal_id, lot_id, quantite_kg, 
                            quantite_par_animal_kg, nombre_animaux,
                            date_distribution, observateur, notes,
                            enregistre_par, created_at)
VALUES (UUID(), ?, ?, ?,
        IF(? = 'animal', ?, NULL),  -- animal_id
        IF(? = 'lot', ?, NULL),      -- lot_id
        ?, 
        IF(? = 'lot', ? / @nb_animaux_lot, NULL),
        IF(? = 'lot', @nb_animaux_lot, NULL),
        NOW(), ?, ?, ?, NOW());

-- Étape 3 : déduire du stock du lot d'aliment
UPDATE lots_aliment
SET quantite_restante_kg = quantite_restante_kg - ?,
    updated_at = NOW()  -- MySQL n'a pas updated_at auto : trigger ou appli
WHERE id = ? AND tenant_id = ?;
```

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| Stock lot insuffisant | `quantite_restante < quantite` | "Stock insuffisant. Il reste X kg dans ce lot." |
| Lot d'animaux vide | COUNT = 0 | "Ce lot ne contient aucun animal actif." |
| Distribuer à un animal archivé | `animaux.archived_at IS NOT NULL` | "Cet animal n'est plus actif." |
| Quantité par animal incohérente (> 50kg pour une poule) | Warning configuré par espèce | Warning *(non bloquant)* : "Quantité inhabituelle pour cette espèce." |

---

## 6. Module Traçabilité & Rapports

### 6.1 Consulter l'historique complet d'un animal

**Écran :** `traceability.html` → onglet "Historique Animal" → saisir ID

```
Utilisateur saisit l'ID ou le nom de l'animal · sélectionne une période
→ clic "Rechercher"
```

**Opérations MySQL :**

```sql
-- Données de base animal
SELECT a.*, l.nom AS lot_nom,
       e.code_espece, e.prefix_id
FROM animaux a
LEFT JOIN lots l ON l.id = a.lot_id
LEFT JOIN especes_config e ON e.code_espece = a.espece 
  AND e.exploitation_id = a.exploitation_id
WHERE (a.numero_identification = ? OR a.nom LIKE CONCAT('%',?,'%'))
  AND a.tenant_id = ?
LIMIT 1;

-- Timeline unifiée (UNION de toutes les tables d'événements)
SELECT 'naissance' AS type_event, n.date_naissance AS date_event,
       CONCAT('Naissance · ', n.poids_naissance_kg, ' kg') AS libelle,
       NULL AS cout
FROM naissances n WHERE n.petit_id = ? AND n.date_naissance BETWEEN ? AND ?

UNION ALL

SELECT 'pesee', p.date_pesee,
       CONCAT('Pesée · ', p.poids_kg, ' kg (GMQ: ', p.note_gmq, ' kg/j)'),
       NULL
FROM pesees p WHERE p.animal_id = ? AND p.date_pesee BETWEEN ? AND ?

UNION ALL

SELECT 'sante', es.date_evenement,
       CONCAT(es.type, ' · ', COALESCE(es.diagnostic, es.description)),
       es.cout_eur
FROM evenements_sante es WHERE es.animal_id = ? AND es.date_evenement BETWEEN ? AND ?

UNION ALL

SELECT 'vaccination', v.date_vaccination,
       CONCAT('Vaccination · ', v.maladie_ciblee, ' (', v.vaccin, ')'),
       v.cout_eur
FROM vaccinations v WHERE v.animal_id = ? AND v.date_vaccination BETWEEN ? AND ?

UNION ALL

SELECT 'distribution', d.date_distribution,
       CONCAT('Alimentation · ', d.quantite_kg, ' kg · ', f.nom),
       NULL
FROM distributions d
JOIN lots_aliment la ON la.id = d.lot_aliment_id
JOIN formules f ON f.id = la.formule_id
WHERE d.animal_id = ? AND d.date_distribution BETWEEN ? AND ?

UNION ALL

SELECT 'deces', dc.date_deces,
       CONCAT('Décès · ', dc.cause),
       dc.cout_eur
FROM deces dc WHERE dc.animal_id = ? AND dc.date_deces BETWEEN ? AND ?

UNION ALL

SELECT 'transfert', tl.date_transfert,
       CONCAT('Transfert vers ', COALESCE(l.nom, 'hors lot')),
       NULL
FROM transferts_lots tl
LEFT JOIN lots l ON l.id = tl.lot_destination_id
WHERE tl.animal_id = ? AND tl.date_transfert BETWEEN ? AND ?

ORDER BY date_event DESC;
```

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| Animal non trouvé | SELECT retourne 0 lignes | "Aucun animal trouvé avec cet identifiant." |
| Période trop large (> 5 ans) | Validation serveur | "La période maximale de consultation est de 5 ans." |
| Timeout (animal avec historique très dense) | > 2s | Afficher résultats partiels + "Réduire la période pour des résultats plus rapides." |

---

### 6.2 Traçabilité alimentaire — Qui a mangé ce lot ?

**Écran :** `traceability.html` → onglet "Traçabilité Alimentaire" → filtrer par lot

```sql
-- Toutes les distributions d'un lot d'aliment
SELECT d.date_distribution, d.quantite_kg, d.observateur,
       a.nom AS animal_nom, a.numero_identification, a.espece,
       l.nom AS lot_nom,
       -- composition de ce lot au moment de la distribution
       la.reference, f.nom AS formule_nom
FROM distributions d
LEFT JOIN animaux a ON a.id = d.animal_id
LEFT JOIN lots l ON l.id = d.lot_id
JOIN lots_aliment la ON la.id = d.lot_aliment_id
JOIN formules f ON f.id = la.formule_id
WHERE d.lot_aliment_id = ? AND d.tenant_id = ?
ORDER BY d.date_distribution ASC;

-- Composition du lot (ingrédients utilisés)
SELECT mp.nom, fi.quantite_kg / 100 * la.quantite_preparee_kg AS kg_utilises,
       fi.pourcentage, mp.fournisseur
FROM lots_aliment la
JOIN formules_ingredients fi ON fi.formule_id = la.formule_id
JOIN matieres_premieres mp ON mp.id = fi.matiere_id
WHERE la.id = ?;
```

---

### 6.3 Générer un rapport

**Écran :** `traceability.html` → onglet Rapports → modal "Générer un Rapport"

```
Utilisateur choisit :
  type* · période (début/fin)* · espèce (optionnel) · lot (optionnel)
  format* (PDF / Excel) · niveau de détail
→ clic "Générer"
```

**Opérations MySQL + backend :**

```sql
-- Requête de collecte (exemple : rapport synthèse)
SELECT 
  -- Effectifs
  COUNT(CASE WHEN statut = 'actif' THEN 1 END) AS effectif_actif,
  COUNT(CASE WHEN statut = 'decede' 
             AND archived_at BETWEEN ? AND ? THEN 1 END) AS deces_periode,
  -- Naissances
  (SELECT COUNT(*) FROM naissances 
   WHERE tenant_id = ? AND date_naissance BETWEEN ? AND ?) AS naissances,
  -- Coûts santé
  (SELECT SUM(cout_eur) FROM evenements_sante 
   WHERE tenant_id = ? AND date_evenement BETWEEN ? AND ?) AS cout_sante,
  -- Consommation aliment
  (SELECT SUM(quantite_kg) FROM distributions 
   WHERE tenant_id = ? AND date_distribution BETWEEN ? AND ?) AS kg_aliment_distribue
FROM animaux
WHERE tenant_id = ?
  AND (? IS NULL OR espece = ?)      -- filtre espèce optionnel
  AND (? IS NULL OR lot_id = ?);     -- filtre lot optionnel

-- Enregistrer le rapport généré
INSERT INTO rapports_generes (id, tenant_id, exploitation_id, type, format,
                               nom_fichier, s3_key, parametres,
                               date_debut_periode, date_fin_periode,
                               genere_par, created_at)
VALUES (UUID(), ?, ?, ?, ?, ?, ?, 
        JSON_OBJECT('espece',?,'lot_id',?,'detail',?),
        ?, ?, ?, NOW());
```

**Puis :** génération du fichier PDF/Excel côté serveur (ex: Puppeteer / ExcelJS), upload S3, retour URL signée.

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| Aucune donnée sur la période | Queries retournent 0 | "Aucune donnée pour la période sélectionnée." |
| Génération timeout | > 30s (trop de données) | "Le rapport est généré en arrière-plan. Vous recevrez une notification." → job async |
| S3 indisponible | Erreur upload | "Erreur de stockage. Le rapport sera relancé automatiquement." |

---

## 7. Module Paramètres

### 7.1 Modifier les informations de l'exploitation

**Écran :** `settings.html` → onglet "Exploitation"

```
Owner/Admin modifie :
  nom · SIRET · numéro EDE · adresse · certification · devise · unité poids
→ clic "Enregistrer"
```

```sql
UPDATE exploitations
SET nom = ?, siret = ?, numero_ede = ?,
    adresse = ?, code_postal = ?, ville = ?,
    certification = ?, updated_at = NOW()
WHERE id = ? AND tenant_id = ?;

UPDATE tenants
SET devise = ?, unite_poids = ?, format_date = ?, updated_at = NOW()
WHERE id = ?;

INSERT INTO audit_logs (id, tenant_id, user_id, action, table_name,
                         record_id, valeurs_avant, valeurs_apres, created_at)
VALUES (UUID(), ?, ?, 'UPDATE', 'exploitations', ?, ?, ?, NOW());
```

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| SIRET invalide | Format non respecté (14 chiffres) | "Le numéro SIRET doit contenir 14 chiffres." |
| Modification sans permission `settings.edit` | Check applicatif | 403 — "Vous n'avez pas l'autorisation de modifier les paramètres." |

---

### 7.2 Configurer les espèces

**Écran :** `settings.html` → onglet "Espèces"

```
Admin active/désactive une espèce, modifie les normes physiologiques
(poids mature, GMQ, durée gestation…)
```

```sql
-- Activer une espèce
INSERT INTO especes_config (id, exploitation_id, code_espece, libelle, prefix_id,
                             poids_mature_min_kg, poids_mature_max_kg,
                             gmq_normal_min, gmq_normal_max,
                             age_abattage_mois_min, age_abattage_mois_max,
                             gestation_jours, actif)
VALUES (UUID(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
ON DUPLICATE KEY UPDATE actif = 1, updated_at = NOW();

-- Modifier les normes
UPDATE especes_config
SET poids_mature_min_kg = ?, poids_mature_max_kg = ?,
    gmq_normal_min = ?, gmq_normal_max = ?,
    gestation_jours = ?
WHERE exploitation_id = ? AND code_espece = ?;

-- Désactiver (seulement si 0 animaux actifs de cette espèce)
SELECT COUNT(*) FROM animaux
WHERE exploitation_id = ? AND espece = ? 
  AND statut = 'actif' AND archived_at IS NULL;
-- Si > 0 → bloquer

UPDATE especes_config SET actif = 0 WHERE exploitation_id = ? AND code_espece = ?;
```

**Erreurs possibles :**

| Cas | Déclencheur | Message UX |
|---|---|---|
| Désactiver espèce avec animaux actifs | COUNT > 0 | "Vous avez X animaux actifs de cette espèce. Archivez-les d'abord." |
| GMQ max < GMQ min | Validation serveur | "Le GMQ maximum doit être supérieur au minimum." |

---

### 7.3 Configurer les notifications

**Écran :** `settings.html` → onglet "Notifications"

```
Utilisateur active/désactive chaque type de notification
et choisit les canaux (in-app / email / SMS)
```

```sql
-- Préférences stockées dans tenants.metadata ou table dédiée
-- Solution simple : colonne JSON dans tenant_members
UPDATE tenant_members
SET metadata = JSON_SET(COALESCE(metadata, '{}'),
  '$.notif_stock_bas', ?,
  '$.notif_vaccinations', ?,
  '$.notif_traitements', ?,
  '$.notif_canal_email', ?,
  '$.notif_canal_sms', ?
)
WHERE tenant_id = ? AND user_id = ?;
```

---

## Récapitulatif des points critiques MySQL

| Sujet | Comportement spécifique MySQL |
|---|---|
| **UUID en PK** | Utiliser `CHAR(36)` ou `BINARY(16)` + `UUID()`. Pour les perfs, préférer `BINARY(16)` avec `UUID_TO_BIN(UUID(), 1)` |
| **Colonnes générées** | MySQL 8 supporte `GENERATED ALWAYS AS (...) STORED` mais pas les FK vers elles. Calculer `fin_attente_viande` à l'INSERT applicativement |
| **JSON** | `JSON_OBJECT()`, `JSON_ARRAY()`, `JSON_SET()`, `JSON_VALUE()` disponibles depuis MySQL 5.7. Indexer avec colonnes générées virtuelles si recherche fréquente |
| **Transactions** | `START TRANSACTION` / `COMMIT` / `ROLLBACK` — toujours utiliser pour les opérations multi-tables |
| **Soft delete** | Filtrer systématiquement `WHERE archived_at IS NULL` ou `WHERE statut != 'decede'` |
| **RLS** | MySQL n'a pas de RLS natif — l'isolation tenant se fait au niveau applicatif : chaque requête doit inclure `AND tenant_id = ?` injecté depuis le JWT |
| **updated_at** | Créer un TRIGGER `BEFORE UPDATE` pour chaque table critique, ou gérer applicativement |
| **Audit log** | INSERT uniquement — ne jamais UPDATE ni DELETE cette table. Droits DB restreints en conséquence |

---

*FarmManager Workflows v1.0 — Mars 2026*
