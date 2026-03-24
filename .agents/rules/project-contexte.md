# FarmManager — Règles de Développement

## Vue d'ensemble du Projet

FarmManager est une application SaaS de gestion de ferme d'élevage multi-espèces (caprins, bovins, ovins, porcins, volailles). Le projet cible les éleveurs avec une architecture multi-tenant et une fonctionnalité offline-first.

### Stack Technique
- **Backend**: Laravel 13 (PHP 8.3+)
- **Frontend UI**: Livewire v4 + Filament v5
- **Styles**: Vite + TailwindCSS v4
- **Base de données**: MySQL 8.x (production) / SQLite (tests)
- **Clés primaires**: UUID partout
- **Tests**: Pest PHP

---

## Structure des Migrations (31 tables)

```
000001  plans                    ← Plans SaaS (free/grower/pro)
000002  users                    ← Utilisateurs (authentification)
000003  tenants                  ← Organisations clientes
000004  permission_groups        ← Groupes de permissions (RBAC)
000005  tenant_members           ← Relation users ↔ tenants
000006  invitations              ← Invitations utilisateur
000007  jwt_sessions             ← Sessions JWT (pas 'sessions')
000008  password_reset_tokens    ← Reset mot de passe
000009  exploitations            ← Sites/fermes physiques
000010  especes_config           ← Configuration par espèce
000011  lots                     ← Groupes d'animaux
000012  animaux                  ← Table centrale (animaux)
000013  naissances               ← Enregistrement naissances
000014  deces                    ← Enregistrement décès
000015  pesees                    ← Pesées
000016  transferts_lots          ← Transferts entre lots
000017  evenements_sante         ← Événements santé
000018  traitements              ← Traitements médicaux
000019  suivis_traitement        ← Suivi des traitements
000020  vaccinations             ← Vaccinations
000021  matieres_premieres       ← Ingrédients alimentaires
000022  formules                 ← Formules alimentaires
000023  formules_ingredients     ← Composition formules
000024  lots_aliment             ← Lots d'aliment préparés
000025  mouvements_stock         ← Mouvements de stock
000026  distributions            ← Distributions aliment
000027  alertes                  ← Alertes système
000028  farm_notifications       ← Notifications (pas 'notifications')
000029  rapports_generes         ← Rapports générés
000030  audit_logs               ← Journal d'audit (APPEND ONLY)
000031  sync_journal             ← Sync offline
```

---

## Points d'Attention MySQL/Laravel

### UUIDs comme Clés Primaires
- MySQL stocke les UUIDs en `CHAR(36)`
- Pour très gros volumes (>10M lignes), envisager `BINARY(16)` avec `UUID_TO_BIN()`
- Utiliser le trait `HasUuid` pour auto-génération

```php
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

### Partial Unique Indexes (MySQL 8)
MySQL ne supporte pas les partial indexes comme PostgreSQL. La contrainte "une seule invitation active par email+tenant" est gérée applicativement:

```php
// Dans InvitationService::create()
Invitation::where('tenant_id', $tenantId)
    ->where('email', $email)
    ->where('statut', 'pending')
    ->exists() && throw new DuplicateInvitationException();
```

### Contrainte CHECK sur `distributions`
La contrainte XOR (`animal_id` OU `lot_id`, jamais les deux) est ajoutée via `DB::statement()`:
- MySQL 8+ supporte les CHECK constraints nativement
- MySQL 5.7 les accepte en syntaxe mais ne les applique pas
- Ajouter une validation dans le Model `Distribution` en complément

### Table `audit_logs` (APPEND ONLY)
**JAMAIS** de `UPDATE` ou `DELETE` sur cette table. Protection MySQL recommandée:
```sql
GRANT SELECT, INSERT ON farmmanager.audit_logs TO 'app_user'@'%';
```

### Isolation Tenant (GlobalScope)
MySQL n'a pas de Row Level Security. Chaque Model métier doit inclure:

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

---

## Architecture Multi-Tenant

### Hiérarchie des Données

```
Plans (tarifs SaaS)
  └── Tenants (organisations clientes)
        ├── Users (via tenant_members)
        ├── Exploitations (sites/fermes)
        │     ├── Lots (groupes d'animaux)
        │     │     └── Animaux
        │     ├── Espèces Config
        │     └── Matières Premières
        ├── Formules Alimentaires
        ├── Alertes
        └── Rapports
```

### Règle d'Isolation
**TOUS** les modèles métier doivent contenir `tenant_id`. Aucune requête sur les données métier ne doit être effectuée sans filtrage par tenant.

```php
// ✅ CORRECT
Animal::where('tenant_id', $tenantId)->get();

// ❌ INCORRECT - données d'autres tenants visibles
Animal::all();
```

---

## Conventions de Nommage

### Identifiants Métier

| Entité | Format | Exemple |
|--------|--------|---------|
| Animal | `[ESPECE]-[ANNEE]-[SEQ4]` | `CAP-2026-0042` |
| Lot | `LOT-[EXPLOIT]-[SEQ3]` | `LOT-FERM-001` |
| Formule | `F-[ESPECE2]-[SEQ3]` | `F-CA-001` |
| Lot Aliment | `LA-[YYYYMMDD]-[SEQ3]` | `LA-20260324-001` |

### Codes Espèces

| Espèce | Code | Code 2 lettres |
|--------|------|----------------|
| Caprin | `caprin` | `CA` |
| Bovin | `bovin` | `BO` |
| Ovin | `ovin` | `OV` |
| Porcin | `porcin` | `PO` |
| Volaille | `volaille` | `VO` |

### Statuts Animal

| Statut | Description |
|--------|-------------|
| `actif` | Dans le troupeau, vivant |
| `vendu` | Sortie vers autre exploitation |
| `abattu` | Sortie pour consommation |
| `decede` | Mort (archivé) |
| `reforme` | Sortie pour raison économique |

---

## Conventions de Base de Données

### Types de Données Obligatoires

```php
// Clés primaires
$table->uuid('id')->primary();

// Foreign keys vers tenant
$table->foreignUuid('tenant_id')->constrained('tenants')->cascadeOnDelete();

// Foreign keys vers users
$table->foreignUuid('created_par')->nullable()->constrained('users')->nullOnDelete();

// Timestamps standards
$table->timestamps();
$table->softDeletes('deleted_at'); // Pour tenants uniquement
$table->timestamp('archived_at')->nullable(); // Pour animaux décédés

// Index obligatoires
$table->index('tenant_id');
$table->index(['tenant_id', 'statut']); // Pour filtres fréquents
```

### Champs JSON pour Flexibilité

Utiliser `metadata` (JSON) pour les champs spécifiques par espèce:
- Données de ponte (volailles)
- Données de lactation (bovins/caprins)
- Champs personnalisés par tenant

---

## Modules Fonctionnels

### 1. Module IAM (Authentification)

**Tables**: `users`, `tenants`, `tenant_members`, `plans`, `invitations`, `permission_groups`, `jwt_sessions`

**Workflows**:
- Inscription → création tenant + owner
- Invitation → email + token → acceptation
- Rôles: `owner`, `admin`, `manager`, `employee`, `viewer`

**Règles**:
- Un tenant = une organisation (peut avoir plusieurs exploitations)
- Plan gratuit: max 10 animaux, 1 espèce, 1 utilisateur
- Plan Pro: max 50 animaux, 3 espèces, 3 utilisateurs

### 2. Module Gestion Animale

**Tables**: `animaux`, `lots`, `naissances`, `deces`, `pesees`, `especes_config`

**Règles métier**:
- Numéro d'identification unique par tenant
- Animal archivé (soft delete via `archived_at`) à la mort/vente
- Historique complet préservé même après archivage

**Workflow Naissance**:
```
1. Sélection mère (femelle gestante)
2. Date/heure naissance
3. Poids naissance
4. Sexe (M/F)
5. État santé (1-5)
6. Génération ID automatique
7. Association mère-petit
```

**Workflow Décès**:
```
1. Confirmation décès (éviter erreur)
2. Date/heure décès
3. Cause (liste prédéfinie + autre)
4. Synopsis médical (lien événements santé)
5. Option autopsie/prélèvement
6. Archivage automatique
```

### 3. Module Santé Animale

**Tables**: `evenements_sante`, `traitements`, `suivis_traitement`, `vaccinations`

**Types d'événements santé**:
- `maladie` - Déclaration de maladie
- `blessure` - Traumatisme
- `vermifuge` - Traitement antiparasitaire
- `vaccination` - Préventif
- `soin_preventif` - Suppléments, parage, tonte
- `soin_curatif` - Traitement blessure

**Règles métier**:
- Enregistrement du temps d'attente (withdrawal period)
- Alerte automatique avant fin temps d'attente (7 jours)
- Historique complet consultable

### 4. Module Alimentation

**Tables**: `matieres_premieres`, `formules`, `formules_ingredients`, `lots_aliment`, `distributions`, `mouvements_stock`

**Workflow Préparation**:
```
1. Sélection formule
2. Vérification stocks disponibles
3. Quantité à préparer (kg)
4. Calcul automatique ingrédients
5. Si stock insuffisant → suggestion réduction
6. Confirmation → déduction stocks
7. Création lot aliment
```

**Règles métier**:
- Stock actuel = Σ(entrées) - Σ(sorties)
- Seuil d'alerte configurable par matière
- Traçabilité complète "qui a mangé quoi, quand"

### 5. Module Traçabilité & Rapports

**Tables**: `rapports_generes`, `farm_notifications`, `audit_logs`, `sync_journal`

**Types de rapports**:
- Synthèse exploitation (effectifs, naissances, décès)
- Performance alimentation (consommations, GMQ)
- Santé troupeau (maladies, soins, vaccinations)
- Traçabilité lot (historique complet)
- Conformité réglementaire

---

## Fonctionnalités Verrouillées par Plan

| Fonctionnalité | Starter (Gratuit) | Pro (49€) | Business (149€) |
|----------------|-------------------|-----------|-----------------|
| Animaux | 10 | 50 | 200 |
| Espèces | 1 | 3 | Toutes |
| Utilisateurs | 1 | 3 | 10 |
| Gestion alimentation | ❌ | ✅ | ✅ |
| Historique | 30 jours | 1 an | 5 ans |
| Export PDF | ❌ | ✅ | ✅ |
| Export Excel | ❌ | ❌ | ✅ |

---

## Indicateurs Clé de Performance (KPIs)

### Effectif
- Effectif total par espèce et sexe
- Animaux en lots vs isolés
- Taux de natalité, mortalité, réforme

### Santé
- Taux de morbidité (alerte si > 10%)
- Taux de mortalité (alerte si > 5%)
- Traitements en cours

### Performance
- GMQ (Gain Moyen Quotidien)
- IC (Indice de Consommation)
- Coût aliment/animal

---

## Conventions de Développement Filament v5 / Livewire v4

### Filament Resources

Chaque modèle métier principal doit avoir un Resource Filament:

```bash
php artisan make:filament-resource Animal --generate
php artisan make:filament-resource Tenant --generate
```

### Configuration des Resources

```php
// App\Filament\Resources\AnimalResource.php
class AnimalResource extends Resource
{
    protected static ?string $model = Animal::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'Gestion Animale';

    // Filtrage par tenant automatique
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('tenant_id', filament()->getTenant()->id);
    }
}
```

### Filament Tenancy

Configuration du multi-tenant dans `PanelProvider`:

```php
->tenant(Tenant::class, slugAttribute: 'slug')
->tenantMenu(true)
->tenantRegistration(TenantRegistration::class)
```

### Livewire Components

Pour les interactions dynamiques hors admin Filament:

```bash
php artisan make:livewire AnimalSearch
php artisan make:livewire DistributionForm
```

### Widgets Dashboard

```php
// App\Filament\Widgets\AnimalsBySpeciesWidget.php
class AnimalsBySpeciesWidget extends ChartWidget
{
    protected static ?string $heading = 'Animaux par espèce';

    protected function getData(): array
    {
        $tenantId = filament()->getTenant()->id;

        return [
            'datasets' => [
                [
                    'data' => Animal::where('tenant_id', $tenantId)
                        ->selectRaw('espece, COUNT(*) as count')
                        ->groupBy('espece')
                        ->pluck('count'),
                ],
            ],
            'labels' => ['Caprins', 'Bovins', 'Ovins', 'Porcins', 'Volailles'],
        ];
    }
}
```

### Actions Filament pour Workflows

```php
// Action pour enregistrer un décès
Action::make('deces')
    ->label('Enregistrer décès')
    ->icon('heroicon-o-document-minus')
    ->requiresConfirmation()
    ->form([
        DatePicker::make('date_deces')->required(),
        Select::make('cause')->options([
            'maladie_infectieuse' => 'Maladie infectieuse',
            'maladie_digestive' => 'Maladie digestive',
            'predation' => 'Prédation',
            'accident' => 'Accident',
            'indeterminee' => 'Indéterminée',
        ]),
        Textarea::make('observations'),
    ])
    ->action(function (array $data, Animal $record) {
        // Logique décès
    }),
```

---

## Bonnes Pratiques de Développement

### Modèles Eloquent

```php
// Toujours définir le casting UUID
protected $keyType = 'string';
public $incrementing = false;

// Scope pour tenant
public function scopeForTenant(Builder $query, string $tenantId): Builder
{
    return $query->where('tenant_id', $tenantId);
}

// Relations typiques
public function tenant(): BelongsTo
{
    return $this->belongsTo(Tenant::class);
}

public function exploitation(): BelongsTo
{
    return $this->belongsTo(Exploitation::class);
}
```

### Contrôleurs

```php
// Toujours récupérer le tenant de l'utilisateur authentifié
$tenantId = auth()->user()->tenant_id;

// Utiliser les scopes
$animaux = Animal::forTenant($tenantId)
    ->with(['lot', 'exploitation'])
    ->where('espece', 'caprin')
    ->get();
```

### Tests

```php
// Utiliser Pest PHP
test('un animal appartient à un tenant', function () {
    $animal = Animal::factory()->create();

    expect($animal->tenant_id)->not->toBeNull();
});

// Tests avec tenant
beforeEach(function () {
    $this->tenant = Tenant::factory()->create();
    $this->user = User::factory()->create(['tenant_id' => $this->tenant->id]);
});
```

---

## Workflows Utilisateur Prioritaires

### Priorité P0 - MVP
1. Authentification complète
2. CRUD Animaux (toutes espèces)
3. CRUD Lots
4. Enregistrement naissance
5. Enregistrement décès
6. Dashboard basique avec KPIs
7. Historique animal basique

### Priorité P1 - V1
1. Gestion santé (maladies, soins, vaccinations)
2. Gestion stocks matières premières
3. CRUD Formules alimentaires
4. Préparation aliment
5. Distribution
6. Alertes stocks
7. Rapports PDF/Excel

### Priorité P2 - V2
1. Multi-exploitation
2. Intégrations IoT
3. Applications mobiles natives
4. API publique

---

## Points d'Attention

### Sécurité
- Isolation stricte des données par tenant
- Pas de requête sans filtrage tenant_id
- Validation côté serveur pour toutes les entrées
- Soft delete pour les données critiques (jamais de suppression physique)

### Performance
- Index sur `tenant_id` et colonnes de filtrage fréquentes
- Eager loading des relations pour éviter N+1
- Cache pour les données de configuration (plans, especes_config)

### Offline-First (Architecture Future)
- Prévoir les champs de synchronisation
- `sync_journal` pour tracker les modifications
- Résolution de conflits côté serveur

---

## Glossaire Métier

| Terme | Définition |
|------|------------|
| **GMQ** | Gain Moyen Quotidien (kg/jour) |
| **IC** | Indice de Consommation (kg aliment / kg gain) |
| **Withdrawal period** | Temps d'attente avant consommation après traitement |
| **ODE** | Organisme Départemental de l'Élevage |
| **EDE** | Numéro d'exploitation agricole (France) |
| **Lot** | Groupe d'animaux dans un enclos/zone |
| **Exploitation** | Site/ferme au sein d'une organisation |

---

*Document mis à jour le 24 mars 2026*