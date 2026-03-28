# Database Schema Documentation

This document contains the schema definitions extracted from the migration files.

## Table: `cache`

File: `0001_01_01_000001_create_cache_table.php`

### Columns

```php
$table->string('key')->primary();
            $table->mediumText('value');
            $table->bigInteger('expiration')->index();
```

### Comments

> **Description :** Table de cache par défaut de Laravel (stocke le cache au niveau fichier/base selon le driver).

---

## Table: `jobs`

File: `0001_01_01_000002_create_jobs_table.php`

### Columns

```php
$table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
```

### Comments

> **Description :** Table de gestion des files d'attente, utilisée pour exécuter les tâches asynchrones.

---

## Table: `sessions`

File: `0001_01_01_000003_create_sessions_table.php`

### Columns

```php
$table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
```

### Comments

> **Description :** Table pour stocker les sessions des utilisateurs actifs.

---

## Table: `plans`

File: `2026_01_01_000001_create_plans_table.php`

### Columns

```php
$table->id();
            $table->string('code', 20)->unique();
            $table->string('nom', 100);
            $table->decimal('prix_mensuel_eur', 8, 2)->default(0);
            $table->decimal('prix_annuel_eur', 8, 2)->default(0);
            $table->unsignedInteger('max_animaux')->nullable()->comment('NULL = illimité');
            $table->unsignedInteger('max_users')->nullable()->comment('NULL = illimité');
            $table->unsignedInteger('max_exploitations')->default(1);
            $table->boolean('offline_enabled')->default(false);
            $table->boolean('api_enabled')->default(false);
            $table->json('features')->nullable();
            $table->boolean('actif')->default(true);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useOnUpdate();
```

### Comments

> **Description :** Définit les formules d'abonnement au SaaS (limite le nombre d'animaux, utilisateurs, prix).

---

## Table: `exploitations`

File: `2026_01_01_000002_create_exploitations_table.php`

### Columns

```php
$table->id();
            $table->foreignId('plan_id')->nullable()->constrained('plans')->restrictOnDelete();
            $table->foreignId('created_par')->nullable();
            $table->string('nom', 200);
            $table->string('slug', 100)->unique();
            $table->string('siret', 20)->nullable()->unique();
            $table->string('numero_ede', 20)->nullable();
            $table->string('adresse_ligne1', 200)->nullable();
            $table->string('adresse_ligne2', 200)->nullable();
            $table->string('code_postal', 10)->nullable();
            $table->string('ville', 100)->nullable();
            $table->char('pays', 2)->default('FR'); 
            $table->string('telephone', 20)->nullable();
            $table->string('email_contact', 255)->nullable();

            // Geoloc
            $table->decimal('gps_latitude', 10, 7)->nullable();
            $table->decimal('gps_longitude', 10, 7)->nullable();
            $table->decimal('superficie_ha', 10, 2)->nullable();

            $table->text('logo_url')->nullable();
            $table->string('certification', 50)->nullable();

            // Configs
            $table->char('devise', 3)->default('EUR');
            $table->string('unite_poids', 5)->default('kg');
            $table->string('format_date', 20)->default('DD/MM/YYYY');
            $table->string('timezone', 50)->default('Europe/Paris');
            $table->char('langue', 5)->default('fr-FR');

            // Subscriptions
            $table->string('statut', 20)->default('trial')->comment('trial | active | suspended | cancelled');
            $table->timestamp('trial_ends_at')->nullable();
            $table->string('stripe_customer_id', 50)->nullable();
            $table->string('stripe_subscription_id', 50)->nullable();
            $table->boolean('actif')->default(true);
            $table->timestamps();
            $table->softDeletes('deleted_at');

            $table->index('slug');
            $table->index('statut');
            $table->index('plan_id');
```

### Comments

> **Description :** Représente une ferme pu une entreprise agricole physique (tenant principal du SaaS). Les données y sont rattachées.

---

## Table: `users`

File: `2026_01_01_000003_create_users_table.php`

### Columns

```php
$table->id();
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->string('email')->unique();
            $table->text('avatar_url')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->text('password')->nullable()->comment('NULL si OAuth uniquement');
            $table->string('telephone', 20)->nullable();
            $table->string('provider', 20)->default('local')->comment('local | google | apple');
            $table->string('provider_id', 200)->nullable();
            $table->char('locale', 5)->default('fr-FR');
            $table->timestamp('derniere_connexion_at')->nullable();
            $table->string('statut', 20)->default('active')->comment('active | suspended | deleted');
            $table->text('mfa_secret')->nullable()->comment('TOTP secret chiffré AES-256');
            $table->boolean('mfa_enabled')->default(false);
            $table->json('metadata')->nullable()->comment('Champs supplémentaires : must_change_password, notif_prefs…');
            $table->foreignId('current_exploitation_id')->nullable()->index()->comment('L\'exploitation active ou dernièrement consultée par l\'utilisateur');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes('deleted_at');

            $table->index('email');
            $table->index('statut');
```

### Comments

> **Description :** Comptes utilisateurs globaux permettant de s'authentifier au système.

---

## Table: `exploitation_members`

File: `2026_01_01_000005_create_exploitation_members_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('role', 20)->default('member')->comment('owner | admin | member');
            $table->foreignId('permission_group_id')
                ->nullable()
                ->constrained('permission_groups')
                ->nullOnDelete();
            $table->boolean('actif')->default(true);
            $table->foreignId('invite_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('joined_at')->nullable();
            $table->json('metadata')->nullable()->comment('Préférences notifs, etc.');
            $table->timestamp('created_at')->useCurrent();

            // Un utilisateur ne peut appartenir qu'une fois à une exploitation
            $table->unique(['exploitation_id', 'user_id']);
            $table->index(['exploitation_id', 'role']);
            $table->index('user_id');
            $table->index('permission_group_id');
```

### Comments

> **Description :** Table pivot gérant les membres appartenant à une exploitation et leurs rôles (tenancy).

---

## Table: `invitations`

File: `2026_01_01_000006_create_invitations_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->string('email', 255);
            $table->string('token', 64)->unique();
            $table->string('role', 20)->default('member');
            $table->foreignId('permission_group_id')
                ->nullable()
                ->constrained('permission_groups')
                ->nullOnDelete();
            $table->foreignId('invite_par')->constrained('users')->restrictOnDelete();
            $table->text('message_perso')->nullable();
            $table->string('statut', 20)->default('pending')->comment('pending | accepted | expired | revoked');
            $table->timestamp('expires_at');
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('created_at')->useCurrent();

            // Une seule invitation pending par email+exploitation à la fois
            // MySQL ne supporte pas les partial unique indexes nativement,
            // on gère cette contrainte au niveau applicatif (voir InvitationService)
            $table->index(['exploitation_id', 'email', 'statut']);
            $table->index('token');
            $table->index('statut');
```

### Comments

> **Description :** Invitations envoyées aux utilisateurs pour rejoindre une exploitation.

---

## Table: `jwt_sessions`

File: `2026_01_01_000007_create_jwt_sessions_table.php`

### Columns

```php
$table->uuid('id')->primary()->comment('= jti du JWT');
            $table->foreignId('user_id')->index()->constrained('users')->cascadeOnDelete();
            $table->foreignId('exploitation_id')->nullable()->constrained('exploitations')->nullOnDelete();
            $table->string('refresh_token_hash', 255)->nullable()->unique();
            $table->json('device_info')->nullable()->comment('user-agent, type appareil');
            $table->text('user_agent')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
            $table->timestamp('expires_at');
            $table->timestamp('revoked_at')->nullable()->comment('NULL = session active');
            $table->timestamp('created_at')->useCurrent();


            $table->index(['user_id', 'revoked_at']);
            $table->index('expires_at');
```

### Comments

> **Description :** Gestion fine des sessions JWT pour API mobile ou accès déportés, y compris suivi de révocation.

---

## Table: `password_reset_tokens`

File: `2026_01_01_000008_create_password_reset_tokens_table.php`

### Columns

```php
$table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->useCurrent()->nullable();
```

### Comments

> **Description :** Jetons de sécurité pour la réinitialisation des mots de passe.

---

## Table: `especes_config`

File: `2026_01_01_000010_create_especes_config_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->string('code_espece', 20)->comment('bovin | caprin | ovin | volaille | porcin');
            $table->string('libelle', 100);
            $table->char('prefix_id', 3)->comment('BOV | CAP | OVN | VOL | POR');
            $table->decimal('poids_mature_min_kg', 8, 2)->nullable();
            $table->decimal('poids_mature_max_kg', 8, 2)->nullable();
            $table->decimal('gmq_normal_min', 6, 3)->nullable()->comment('kg/jour');
            $table->decimal('gmq_normal_max', 6, 3)->nullable();
            $table->unsignedSmallInteger('age_abattage_mois_min')->nullable();
            $table->unsignedSmallInteger('age_abattage_mois_max')->nullable();
            $table->unsignedSmallInteger('gestation_jours')->nullable();
            $table->boolean('actif')->default(true);

            $table->unique(['exploitation_id', 'code_espece']);
            $table->index('exploitation_id');
```

### Comments

> **Description :** Configuration personnalisée des espèces animales gérées par une exploitation (bovin, caprin, etc.) affectant les limites de poids.

---

## Table: `lots`

File: `2026_01_01_000011_create_lots_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->uuid('numero_exploitation')->comment('Ex: 550e8400-e29b-41d4-a716-446655440000')->unique();
            $table->string('nom', 100);
            $table->string('type', 30)->comment('enclos | engraissement | reproduction | vente | transformation');
            $table->text('description')->nullable();
            $table->unsignedInteger('capacite_max')->nullable();
            $table->string('batiment', 100)->nullable();
            $table->boolean('actif')->default(true);
            $table->foreignId('created_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('exploitation_id');
            $table->index(['exploitation_id', 'type']);
```

### Comments

> **Description :** Regroupement physique ou logique des animaux pour un suivi collectif (parc, enclos, engraissement).

---

## Table: `animaux`

File: `2026_01_01_000012_create_animaux_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('lot_id')->nullable()->constrained('lots')->nullOnDelete();
            $table->foreignId('created_par')->nullable()->constrained('users')->nullOnDelete();
            $table->string('numero_identification', 30)->comment('Ex: BOV-2025-0142');
            $table->uuid('numero_identification_uuid')->comment('Ex: 550e8400-e29b-41d4-a716-446655440000');
            $table->string('numero_officiel', 30)->nullable()->comment('RFID / boucle officielle');
            $table->string('nom', 100)->nullable();
            $table->string('espece', 20)->comment('bovin | caprin | ovin | volaille | porcin');
            $table->string('race', 100)->nullable();
            $table->char('sexe', 1)->comment('M | F');
            $table->string('robe', 50)->nullable();
            $table->date('date_naissance')->nullable();
            $table->date('date_acquisition')->nullable();
            $table->string('origine', 200)->nullable();
            $table->decimal('prix_acquisition_eur', 10, 2)->nullable();
            $table->decimal('valeur_estimee_eur', 10, 2)->nullable();
            $table->decimal('poids_actuel_kg', 8, 2)->nullable()->comment('Cache mis à jour à chaque pesée');
            $table->string('etat_sante', 20)->default('bon')->comment('bon | correct | malade | critique');
            $table->string('statut', 20)->default('actif')->comment('actif | vendu | abattu | decede | reforme');
            $table->text('photo_url')->nullable();
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable()->comment('Champs custom par espèce');
            $table->timestamps();
            $table->timestamp('archived_at')->nullable()->comment('Soft delete : décès, vente');

            // Unicité numéro d'identification par exploitation (animaux actifs uniquement)
            // MySQL ne supporte pas les partial indexes → on crée un index composite
            // et on gère l'unicité applicativement pour les animaux archivés
            $table->unique(['exploitation_id', 'numero_identification']);

            $table->index('exploitation_id');
            $table->index(['exploitation_id', 'statut']);
            $table->index(['exploitation_id', 'espece']);
            $table->index(['exploitation_id', 'lot_id']);
            $table->index('archived_at');
```

### Comments

> **Description :** Enregistre les détails individuels de chaque animal (numéros officiels, race, état de santé actuel, etc.).

---

## Table: `naissances`

File: `2026_01_01_000013_create_naissances_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('mere_id')->constrained('animaux')->restrictOnDelete();
            $table->foreignId('pere_id')->nullable()->constrained('animaux')->nullOnDelete();
            $table->foreignId('petit_id')->nullable()->constrained('animaux')->nullOnDelete()
                ->comment('NULL = nouveau-né pas encore créé dans la table animaux');
            $table->timestamp('date_naissance');
            $table->decimal('poids_naissance_kg', 6, 2);
            $table->char('sexe', 1)->comment('M | F');
            $table->tinyInteger('etat_sante_naissance')->unsigned()->comment('Score 1 à 5');
            $table->string('type_mise_bas', 20)->default('simple')->comment('simple | double | triple | multiple');
            $table->boolean('assistance_requise')->default(false);
            $table->text('notes')->nullable();
            $table->foreignId('enregistre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index('exploitation_id');
            $table->index('mere_id');
            $table->index('petit_id');
            $table->index('date_naissance');
```

### Comments

> **Description :** Événements de mise bas, reliant potentiellement les mères, pères et nouveaux nés.

---

## Table: `deces`

File: `2026_01_01_000014_create_deces_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('animal_id')->unique()->constrained('animaux')->restrictOnDelete()
                ->comment('UNIQUE : un seul décès par animal');
            $table->timestamp('date_deces');
            $table->string('cause', 50)->comment('maladie_infectieuse | digestif | respiratoire | predation | accident | indeterminee | autre');
            $table->text('cause_detail')->nullable();
            $table->boolean('prelevement_demande')->default(false);
            $table->string('numero_dossier_labo', 50)->nullable();
            $table->decimal('cout_eur', 8, 2)->nullable();
            $table->foreignId('enregistre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index('exploitation_id');
            $table->index('date_deces');
```

### Comments

> **Description :** Registre des décès contenant la cause, de détail et les numéros du labo éventuel. L'animal est retiré des actifs.

---

## Table: `pesees`

File: `2026_01_01_000015_create_pesees_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('animal_id')->constrained('animaux')->cascadeOnDelete();
            $table->decimal('poids_kg', 8, 2);
            $table->timestamp('date_pesee');
            $table->string('methode', 20)->nullable()->comment('balance | ruban | estimation');
            $table->decimal('note_gmq', 6, 3)->nullable()->comment('Gain Moyen Quotidien calculé à l\'insertion');
            $table->foreignId('enregistre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index('exploitation_id');
            $table->index(['animal_id', 'date_pesee']);
```

### Comments

> **Description :** Historique des relevés de poids individuels pour le suivi de la croissance en GMQ.

---

## Table: `transferts_lots`

File: `2026_01_01_000016_create_transferts_lots_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('animal_id')->constrained('animaux')->cascadeOnDelete();
            $table->foreignId('lot_source_id')
                ->nullable()
                ->constrained('lots')
                ->nullOnDelete()
                ->comment('NULL = animal sans lot avant ce transfert');
            $table->foreignId('lot_destination_id')
                ->nullable()
                ->constrained('lots')
                ->nullOnDelete()
                ->comment('NULL = animal sorti de tout lot');
            $table->string('batiment_destination', 100)->nullable();
            $table->timestamp('date_transfert');
            $table->text('motif')->nullable();
            $table->foreignId('enregistre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index('exploitation_id');
            $table->index(['animal_id', 'date_transfert']);
            $table->index('lot_destination_id');
```

### Comments

> **Description :** Mouvements des animaux entre les différents lots, trace l'historique de leur localisation.

---

## Table: `evenements_sante`

File: `2026_01_01_000017_create_evenements_sante_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('animal_id')->constrained('animaux')->cascadeOnDelete();
            $table->string('type', 30)->comment('maladie | soin_curatif | soin_preventif | vaccination | vermifuge | chirurgie | controle | autre');
            $table->timestamp('date_evenement');
            $table->string('statut', 20)->default('ouvert')->comment('ouvert | en_cours | resolu | chronique');
            // MySQL n'a pas de type text[] natif → on stocke les symptômes en JSON
            $table->json('symptomes')->nullable()->comment('Array JSON de symptômes ex: ["fievre","toux"]');
            $table->text('diagnostic')->nullable();
            $table->text('description')->nullable();
            $table->string('veterinaire', 200)->nullable();
            $table->decimal('cout_eur', 8, 2)->nullable();
            $table->text('document_url')->nullable()->comment('S3 key : ordonnance, résultat labo');
            $table->timestamp('date_fin')->nullable()->comment('Date guérison ou résolution');
            $table->foreignId('enregistre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('exploitation_id');
            $table->index(['exploitation_id', 'animal_id']);
            $table->index(['exploitation_id', 'type', 'date_evenement']);
            $table->index(['animal_id', 'statut']);
```

### Comments

> **Description :** Registre général d'événements sanitaires (maladie, contrôle) rattaché à un animal.

---

## Table: `traitements`

File: `2026_01_01_000018_create_traitements_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('evenement_id')->constrained('evenements_sante')->cascadeOnDelete();
            $table->foreignId('animal_id')->constrained('animaux')->cascadeOnDelete()
                ->comment('Dénormalisé pour éviter les jointures sur evenements_sante');
            $table->string('medicament', 200);
            $table->string('substance_active', 200)->nullable();
            $table->string('dosage', 100)->comment('Ex: "1ml/10kg"');
            $table->string('voie_administration', 30)->comment('orale | injectable_sc | injectable_im | injectable_iv | locale | auriculaire');
            $table->string('frequence', 100)->nullable()->comment('Ex: "1 fois/jour pendant 5 jours"');
            $table->unsignedSmallInteger('duree_jours');
            $table->date('date_debut');
            $table->date('date_fin')->comment('Calculé applicativement : date_debut + duree_jours');
            $table->unsignedSmallInteger('delai_attente_viande_jours')->default(0);
            $table->unsignedSmallInteger('delai_attente_lait_jours')->default(0);
            // MySQL 8 supporte GENERATED COLUMNS mais Laravel Schema Builder ne les expose pas.
            // On les calcule à l'INSERT/UPDATE dans le service applicatif (TraitementService).
            $table->date('fin_attente_viande')->nullable()->comment('Calculé : date_fin + delai_attente_viande_jours');
            $table->date('fin_attente_lait')->nullable()->comment('Calculé : date_fin + delai_attente_lait_jours');
            $table->string('lot_medicament', 50)->nullable();
            $table->date('date_expiration_medicament')->nullable();
            $table->decimal('cout_eur', 8, 2)->nullable();
            $table->foreignId('enregistre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index('exploitation_id');
            $table->index(['animal_id', 'date_debut']);
            $table->index('fin_attente_viande');
            $table->index('fin_attente_lait');
            $table->index('evenement_id');
```

### Comments

> **Description :** Ordonnances et actions médicales (médicaments) appliquées suite à un événement de santé.

---

## Table: `suivis_traitement`

File: `2026_01_01_000019_create_suivis_traitement_table.php`

### Columns

```php
$table->id();

            $table->foreignId('traitement_id')->constrained('traitements')->cascadeOnDelete();
            $table->foreignId('administre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->date('date_suivi');
            $table->boolean('administre')->default(false);
            $table->text('note')->nullable();
            $table->timestamp('created_at')->useCurrent();

            // Une seule ligne de suivi par traitement par jour
            $table->unique(['traitement_id', 'date_suivi']);
            $table->index('date_suivi');
```

### Comments

> **Description :** Suivi journalier de l'administration des traitements médicaux (cases à cocher de suivi).

---

## Table: `vaccinations`

File: `2026_01_01_000020_create_vaccinations_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('animal_id')->constrained('animaux')->cascadeOnDelete();
            $table->foreignId('evenement_id')
                ->nullable()
                ->constrained('evenements_sante')
                ->nullOnDelete()
                ->comment('Lié à un événement de santé si vaccination curative');
            $table->string('maladie_ciblee', 100)->comment('Ex: Clostridioses, Pasteurellose');
            $table->string('vaccin', 200)->comment('Nom commercial du vaccin');
            $table->string('lot_vaccin', 50)->nullable();
            $table->date('date_expiration_vaccin')->nullable();
            $table->date('date_vaccination');
            $table->decimal('dose_ml', 6, 2)->nullable();
            $table->string('voie', 30)->nullable();
            $table->date('date_rappel_prevu')->nullable();
            $table->boolean('rappel_effectue')->default(false);
            $table->decimal('cout_eur', 8, 2)->nullable();
            $table->unsignedSmallInteger('delai_attente_jours')->default(0);
            // Calculé applicativement : date_vaccination + delai_attente_jours
            $table->date('fin_attente')->nullable();
            $table->foreignId('administre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index('exploitation_id');
            $table->index(['animal_id', 'date_vaccination']);
            $table->index(['date_rappel_prevu', 'rappel_effectue']);
            $table->index('fin_attente');
```

### Comments

> **Description :** Registres spécifiques des campagnes et actes de vaccination ainsi que des dates de rappel.

---

## Table: `matieres_premieres`

File: `2026_01_01_000021_create_matieres_premieres_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('created_par')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nom', 200);
            $table->string('categorie', 30)->comment('cereale | tourteau | mineral | vitamine | fourrage | additif | autre');
            $table->string('unite_mesure', 10)->default('kg');
            // quantite_actuelle est maintenu applicativement à partir des mouvements_stock
            $table->decimal('quantite_actuelle', 12, 3)->default(0);
            $table->decimal('seuil_alerte_quantite', 10, 3)->nullable();
            $table->unsignedSmallInteger('seuil_alerte_jours')->nullable()->comment('Jours de stock estimés avant rupture');
            $table->decimal('cout_unitaire_eur', 10, 4)->nullable();
            $table->decimal('cout_moyen_pondere', 10, 4)->nullable()->comment('Mis à jour à chaque entrée stock');
            $table->string('fournisseur', 200)->nullable();
            $table->string('code_fournisseur', 50)->nullable();
            $table->string('emplacement', 100)->nullable()->comment('Ex: Silo A, Entrepôt Nord');
            $table->boolean('actif')->default(true);
            $table->timestamps();

            $table->index('exploitation_id');
            $table->index(['exploitation_id', 'categorie']);
            $table->index(['exploitation_id', 'actif']);
```

### Comments

> **Description :** Inventaire des ingrédients de base (céréales, minéraux) servant à l'alimentation du cheptel.

---

## Table: `formules`

File: `2026_01_01_000022_create_formules_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->string('nom', 200);
            $table->text('description')->nullable();
            $table->string('espece_cible', 20)->comment('bovin | caprin | ovin | volaille | porcin | mixte');
            $table->string('categorie_animaux', 50)->nullable()->comment('croissance | engraissement | lactation | reproduction');
            $table->decimal('proteines_pct', 5, 2)->nullable();
            $table->decimal('energie_mj', 6, 2)->nullable()->comment('Méga-joules par kg');
            $table->decimal('fibres_pct', 5, 2)->nullable();
            $table->decimal('calcium_g', 6, 2)->nullable()->comment('g par kg de formule');
            $table->decimal('phosphore_g', 6, 2)->nullable()->comment('g par kg de formule');
            $table->decimal('cout_kg_calcule', 8, 4)->nullable()->comment('Recalculé à chaque modification des ingrédients');
            $table->string('statut', 20)->default('active')->comment('active | archivee');
            $table->unsignedSmallInteger('version')->default(1);
            $table->foreignId('formule_parent_id')
                ->nullable()
                ->constrained('formules')
                ->nullOnDelete()
                ->comment('Référence vers la formule source si duplication');
            $table->foreignId('created_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('exploitation_id');
            $table->index(['exploitation_id', 'espece_cible', 'statut']);
```

### Comments

> **Description :** Recettes alimentaires élaborées à partir de matières premières avec leurs valeurs nutritionnelles.

---

## Table: `formules_ingredients`

File: `2026_01_01_000023_create_formules_ingredients_table.php`

### Columns

```php
$table->id();
            $table->foreignId('formule_id')->constrained('formules')->cascadeOnDelete();
            $table->foreignId('matiere_id')->constrained('matieres_premieres')->restrictOnDelete();
            $table->decimal('quantite_kg', 10, 3)->comment('Quantité pour 100 kg de formule produite');
            $table->decimal('pourcentage', 5, 2)->comment('Calculé automatiquement : quantite_kg / somme_totale * 100');
            $table->unsignedSmallInteger('ordre')->default(1)->comment('Ordre d\'ajout lors de la préparation');

            // Une matière première ne peut apparaître qu'une fois par formule
            $table->unique(['formule_id', 'matiere_id']);
            $table->index('formule_id');
            $table->index('matiere_id');
```

### Comments

> **Description :** Composition détaillée des formules (ratio de pourcentage par ingrédient et ordre d'incorporation).

---

## Table: `lots_aliment`

File: `2026_01_01_000024_create_lots_aliment_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('formule_id')->constrained('formules')->restrictOnDelete();
            $table->string('reference', 30)->comment('Ex: LA-20260320-001');
            $table->decimal('quantite_preparee_kg', 10, 3);
            $table->decimal('quantite_restante_kg', 10, 3)->comment('Décrémenté à chaque distribution');
            $table->timestamp('date_preparation');
            $table->string('emplacement', 100)->nullable()->comment('Ex: Silo A, Silo B');
            $table->decimal('cout_total_eur', 10, 2)->nullable();
            $table->foreignId('prepare_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            // Référence unique par exploitation (race condition gérée applicativement)
            $table->unique(['exploitation_id', 'reference']);
            $table->index('exploitation_id');
            $table->index('date_preparation');
            $table->index('formule_id');
```

### Comments

> **Description :** Fabrication par lot de l'aliment basé sur une formule. Gère la traçabilité des lots et la quantité produite.

---

## Table: `mouvements_stock`

File: `2026_01_01_000025_create_mouvements_stock_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('matiere_id')->constrained('matieres_premieres')->cascadeOnDelete();
            $table->string('type', 10)->comment('entree | sortie | ajustement | perte');
            $table->decimal('quantite', 12, 3)->comment('Toujours positif — le signe est porté par le type');
            $table->decimal('cout_unitaire_eur', 10, 4)->nullable()->comment('Prix d\'achat pour ce lot d\'entrée');
            $table->timestamp('date_mouvement');
            $table->text('motif')->nullable();
            $table->string('reference_externe', 100)->nullable()->comment('N° bon de livraison fournisseur');
            $table->foreignId('lot_aliment_id')
                ->nullable()
                ->constrained('lots_aliment')
                ->nullOnDelete()
                ->comment('Renseigné si la sortie concerne une préparation d\'aliment');
            $table->foreignId('enregistre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index('exploitation_id');
            $table->index(['exploitation_id', 'matiere_id', 'date_mouvement']);
            $table->index('lot_aliment_id');
```

### Comments

> **Description :** Traçabilité des entrées/sorties (livraisons, ajustements, utilisation externe) de matières ou aliments.

---

## Table: `distributions`

File: `2026_01_01_000026_create_distributions_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('lot_aliment_id')->constrained('lots_aliment')->restrictOnDelete();
            $table->string('destinataire_type', 10)->comment('animal | lot');
            $table->foreignId('animal_id')
                ->nullable()
                ->constrained('animaux')
                ->cascadeOnDelete()
                ->comment('NULL si destinataire_type = lot');
            $table->foreignId('lot_id')
                ->nullable()
                ->constrained('lots')
                ->cascadeOnDelete()
                ->comment('NULL si destinataire_type = animal');
            $table->decimal('quantite_kg', 10, 3);
            $table->decimal('quantite_par_animal_kg', 8, 3)->nullable()->comment('Renseigné si distribution par lot');
            $table->unsignedInteger('nombre_animaux')->nullable()->comment('Effectif du lot au moment de la distribution');
            $table->timestamp('date_distribution');
            $table->string('observateur', 200)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('enregistre_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            // La contrainte CHECK (animal_id XOR lot_id) est gérée dans le Model via une validation
            // ou un observer, MySQL 8 supporte CHECK mais Laravel Schema Builder ne l'expose pas
            // proprement pour cette logique conditionnelle — on l'ajoute en raw SQL ci-dessous.

            $table->index('exploitation_id');
            $table->index(['exploitation_id', 'animal_id']);
            $table->index(['exploitation_id', 'lot_aliment_id']);
            $table->index(['exploitation_id', 'date_distribution']);
```

### Comments

> **Description :** Distribution d'aliment physique aux lots d'animaux (consomme du stock et nourrit l'animal).

---

## Table: `alertes`

File: `2026_01_01_000027_create_alertes_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->string('type', 30)->comment('stock_bas | animal_malade | fin_attente_medicament | rappel_vaccination | gestation_prolongee | maintenance');
            $table->string('priorite', 10)->comment('low | medium | high | critical');
            $table->string('titre', 200);
            $table->text('message');
            $table->string('entite_type', 30)->nullable()->comment('animal | matiere_premiere | traitement');
            // entite_id est un UUID polymorphique, pas de FK car pointe vers plusieurs tables
            $table->uuid('entite_id')->nullable();
            $table->string('statut', 20)->default('active')->comment('active | acknowledged | resolved');
            $table->foreignId('acknowledged_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('acknowledged_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['exploitation_id', 'statut']);
            $table->index(['exploitation_id', 'type']);
            $table->index(['exploitation_id', 'priorite', 'statut']);
            $table->index(['entite_type', 'entite_id']);
```

### Comments

> **Description :** Alertes paramétrées ou automatiques du système (sanitaire, seuil alerte stock, etc.) par exploitation.

---

## Table: `farm_notifications`

File: `2026_01_01_000028_create_farm_notifications_table.php`

### Columns

```php
$table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('alerte_id')
                ->nullable()
                ->constrained('alertes')
                ->nullOnDelete()
                ->comment('Alerte source si la notification est déclenchée par une alerte métier');
            $table->string('canal', 10)->comment('inapp | email | sms');
            $table->string('titre', 200);
            $table->text('corps');
            $table->boolean('lue')->default(false);
            $table->timestamp('lue_at')->nullable();
            $table->timestamp('envoyee_at')->nullable();
            $table->string('statut_envoi', 20)->default('pending')->comment('pending | sent | failed');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['user_id', 'lue']);
            $table->index(['user_id', 'exploitation_id', 'created_at']);
            $table->index('statut_envoi');
```

### Comments

> **Description :** Notifications internes routées vers les utilisateurs de l'exploitation (via email ou système).

---

## Table: `rapports_generes`

File: `2026_01_01_000029_create_rapports_generes_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->string('type', 50)->comment('synthese | alimentation | sante | tracabilite_lot | conformite');
            $table->string('format', 10)->comment('pdf | excel | png');
            $table->string('nom_fichier', 200);
            $table->text('s3_key');
            $table->unsignedBigInteger('taille_octets')->nullable();
            $table->json('parametres')->nullable()->comment('Filtres utilisés : dates, espèces, lots, niveau de détail');
            $table->date('date_debut_periode')->nullable();
            $table->date('date_fin_periode')->nullable();
            $table->foreignId('genere_par')->constrained('users')->restrictOnDelete();
            $table->timestamp('expires_at')->nullable()->comment('Expiration de l\'URL signée S3');
            $table->timestamp('created_at')->useCurrent();

            $table->index('exploitation_id');
            $table->index(['exploitation_id', 'type']);
            $table->index(['exploitation_id', 'created_at']);
```

### Comments

> **Description :** Rapports PDF ou Excel générés à la demande (export tracabilité, registres, bilans santé).

---

## Table: `audit_logs`

File: `2026_01_01_000030_create_audit_logs_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->comment('NULL si action déclenchée par le système (cron, job)');
            $table->string('action', 20)->comment('CREATE | UPDATE | DELETE | ARCHIVE | LOGIN | EXPORT');
            $table->string('table_name', 60)->comment('Nom de la table modifiée');
            $table->uuid('record_id')->nullable()->comment('UUID de l\'enregistrement affecté');
            $table->json('valeurs_avant')->nullable()->comment('Snapshot JSON avant modification');
            $table->json('valeurs_apres')->nullable()->comment('Snapshot JSON après modification');
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            // Pas d'updated_at : cette table est APPEND ONLY.
            // Aucun UPDATE ni DELETE ne doit jamais être exécuté dessus.
            $table->timestamp('created_at')->useCurrent();

            $table->index(['exploitation_id', 'table_name', 'record_id']);
            $table->index(['exploitation_id', 'created_at']);
            $table->index(['exploitation_id', 'user_id']);
            $table->index('action');
```

### Comments

> **Description :** Piste d'audit documentant qui a modifié quoi (tracking d'actions critiques, RGPD/Responsabilité).

---

## Table: `sync_journal`

File: `2026_01_01_000031_create_sync_journal_table.php`

### Columns

```php
$table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->string('client_id', 64)->comment('Identifiant unique de l\'appareil (fingerprint)');
            $table->uuid('operation_id')->comment('UUID généré côté client pour dédupliquer');
            $table->string('table_name', 60)->comment('Table concernée par l\'opération');
            $table->uuid('record_id')->comment('UUID de l\'enregistrement créé/modifié/supprimé');
            $table->string('operation', 10)->comment('INSERT | UPDATE | DELETE');
            $table->json('payload')->comment('Données complètes de l\'opération à appliquer');
            $table->json('vector_clock')->comment('Lamport timestamp par client pour résoudre les conflits');
            $table->timestamp('synced_at')->nullable()->comment('NULL = opération en attente d\'application côté serveur');
            $table->boolean('conflit')->default(false)->comment('Conflit détecté lors de la synchronisation');
            $table->string('resolution', 20)->nullable()->comment('last_write_wins | manual');
            $table->timestamp('created_at')->useCurrent();

            // Déduplique les opérations : un client ne peut pas soumettre deux fois la même opération
            $table->unique(['exploitation_id', 'client_id', 'operation_id']);

            $table->index(['exploitation_id', 'client_id']);
            $table->index(['exploitation_id', 'synced_at']);
            $table->index(['exploitation_id', 'table_name', 'record_id']);
```

### Comments

> **Description :** Gestion de la synchronisation offline/online (utile pour application mobile en mode hors-ligne).

---

