# FarmManager — Migrations Laravel

## Structure

```
31 migrations + 1 seeder
│
├── 000001  plans
├── 000002  users
├── 000003  tenants
├── 000004  permission_groups
├── 000005  tenant_members
├── 000006  invitations
├── 000007  jwt_sessions
├── 000008  password_reset_tokens
├── 000009  exploitations
├── 000010  especes_config
├── 000011  lots
├── 000012  animaux                   ← table centrale
├── 000013  naissances
├── 000014  deces
├── 000015  pesees
├── 000016  transferts_lots
├── 000017  evenements_sante
├── 000018  traitements
├── 000019  suivis_traitement
├── 000020  vaccinations
├── 000021  matieres_premieres
├── 000022  formules
├── 000023  formules_ingredients
├── 000024  lots_aliment
├── 000025  mouvements_stock
├── 000026  distributions
├── 000027  alertes
├── 000028  farm_notifications
├── 000029  rapports_generes
├── 000030  audit_logs
└── 000031  sync_journal
```

## Installation

### 1. Prérequis

```bash
# config/database.php → driver mysql
# .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=farmmanager
DB_USERNAME=your_user
DB_PASSWORD=your_password
```

### 2. Configurer les UUIDs comme clés primaires par défaut

Dans `app/Models/Model.php` (ou chaque Model) :

```php
use Illuminate\Support\Str;

trait HasUuid
{
    protected static function bootHasUuid(): void
    {
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function getIncrementing(): bool  { return false; }
    public function getKeyType(): string     { return 'string'; }
}
```

### 3. Supprimer les migrations Laravel par défaut qui entrent en conflit

```bash
# Ces fichiers Laravel par défaut sont remplacés par nos migrations :
rm database/migrations/0001_01_01_000000_create_users_table.php
rm database/migrations/0001_01_01_000001_create_cache_table.php
rm database/migrations/0001_01_01_000002_create_jobs_table.php
```

### 4. Copier les migrations

```bash
cp 2026_01_01_*.php database/migrations/
cp PlansSeeder.php database/seeders/
```

### 5. Lancer les migrations

```bash
php artisan migrate

# Puis seeder les plans SaaS de base
php artisan db:seed --class=PlansSeeder
```

---

## Points d'attention spécifiques MySQL/Laravel

### UUIDs
MySQL stocke les UUIDs en `CHAR(36)`. Pour les performances sur de très gros volumes,
envisagez `BINARY(16)` avec `UUID_TO_BIN()` — nécessite un cast dans les Models.
Pour commencer, `CHAR(36)` est suffisant jusqu'à ~10M de lignes par table.

### Colonnes calculées (`fin_attente_viande`, `fin_attente_lait`)
Ces colonnes sont maintenues **applicativement** dans `TraitementService` et `VaccinationService`.
Laravel Schema Builder ne supporte pas les colonnes `GENERATED` MySQL de façon native.
Si vous souhaitez les ajouter en SQL brut :
```sql
-- À exécuter manuellement ou via DB::statement() dans la migration
ALTER TABLE traitements
  MODIFY fin_attente_viande DATE
    GENERATED ALWAYS AS (DATE_ADD(date_fin, INTERVAL delai_attente_viande_jours DAY)) STORED,
  MODIFY fin_attente_lait DATE
    GENERATED ALWAYS AS (DATE_ADD(date_fin, INTERVAL delai_attente_lait_jours DAY)) STORED;
```

### Partial unique indexes (invitations)
MySQL 8 ne supporte pas les partial indexes (`WHERE statut = 'pending'`).
La contrainte "une seule invitation active par email+tenant" est donc gérée dans
`InvitationService::create()` avant l'INSERT :
```php
Invitation::where('tenant_id', $tenantId)
    ->where('email', $email)
    ->where('statut', 'pending')
    ->exists() && throw new DuplicateInvitationException();
```

### Table `jwt_sessions`
Renommée pour ne pas entrer en conflit avec la table `sessions` de Laravel
(utilisée par le driver `database` des sessions HTTP).

### Table `farm_notifications`
Renommée pour ne pas entrer en conflit avec la table `notifications` de Laravel
(utilisée par le système de notifications Eloquent natif).
Si vous n'utilisez pas les notifications Eloquent Laravel, vous pouvez renommer en `notifications`.

### Table `password_reset_tokens`
Remplace la migration Laravel par défaut. Assurez-vous d'avoir supprimé
`0001_01_01_000000_create_users_table.php` qui crée aussi `password_reset_tokens`.

### Contrainte CHECK sur `distributions`
La contrainte XOR (`animal_id` OU `lot_id`, jamais les deux) est ajoutée via
`DB::statement()` en fin de migration. MySQL 8+ supporte les CHECK constraints nativement.
MySQL 5.7 les accepte en syntaxe mais ne les applique pas — mettez une validation
dans le Model `Distribution` en complément.

### `audit_logs` : table APPEND ONLY
Ne jamais écrire de `UPDATE` ou `DELETE` sur cette table.
Protégez-la au niveau MySQL avec un utilisateur dédié en lecture/écriture INSERT uniquement :
```sql
GRANT SELECT, INSERT ON farmmanager.audit_logs TO 'app_user'@'%';
```

### Isolation tenant (pas de RLS MySQL)
MySQL n'a pas de Row Level Security natif.
Chaque requête Eloquent **doit** inclure un scope `tenant_id`.
Ajoutez un `GlobalScope` dans chaque Model concerné :
```php
protected static function booted(): void
{
    static::addGlobalScope('tenant', function (Builder $builder) {
        if ($tenantId = app('current_tenant_id')) {
            $builder->where('tenant_id', $tenantId);
        }
    });
}
```
