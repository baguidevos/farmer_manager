# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

FarmManager is a multi-tenant SaaS web application for livestock farm management. It supports multiple species (cattle, goats, sheep, poultry, pigs) with features for animal tracking, health management, feed formulation, and regulatory traceability.

**Tech Stack:**
- PHP 8.3+ / Laravel 13
- MySQL (primary), SQLite (testing)
- Livewire v4 for reactive UI components
- Filament v5 for admin panel and resource management
- Vite + TailwindCSS v4 for frontend styling
- Pest PHP for testing
- UUID primary keys throughout

## Common Commands

```bash
# Initial project setup
composer run setup

# Start development server (runs server, queue worker, and Vite concurrently)
composer run dev

# Run tests
composer run test
# Or directly:
php artisan test
php artisan test --filter=TestName

# Code style (Laravel Pint)
./vendor/bin/pint

# Interactive Tinker console
php artisan tinker

# Database migrations
php artisan migrate
php artisan migrate:fresh --seed   # Reset and seed database

# Filament commands
php artisan make:filament-resource Animal --generate
php artisan make:filament-resource Tenant --generate
php artisan make:filament-widget AnimalsChart

# Livewire commands
php artisan make:livewire AnimalSearch
php artisan make:livewire DistributionForm

# Filament clear cache (after config changes)
php artisan filament:clear-cached-components
```

## Architecture

### Multi-tenancy
All business entities are scoped by `tenant_id`. Every model that belongs to a tenant must include `tenant_id` as a foreign key. The tenant hierarchy is:

```
Plans → Tenants → Users (via tenant_members)
                → Exploitations (farm sites) → Animals, Lots, etc.
```

### Key Domain Models

**SaaS Layer:**
- `plans` - Subscription tiers (free/grower/pro)
- `tenants` - Customer organizations
- `tenant_members` - User-tenant relationships
- `permission_groups` - Role-based access control
- `invitations` - User invitation workflow

**Farm Management:**
- `exploitations` - Physical farm locations within a tenant
- `especes_config` - Species-specific configuration (bovin, caprin, ovin, volaille, porcin)
- `lots` - Animal groups/lots
- `animaux` - Individual animals with tracking (identification, health status, weight)
- `naissances` / `deces` - Births and deaths
- `pesees` - Weight recordings

**Health Module:**
- `evenements_sante` - Health events
- `traitements` - Treatment records
- `suivis_traitement` - Treatment follow-ups
- `vaccinations` - Vaccination records

**Feed Management:**
- `matieres_premieres` - Feed ingredients/raw materials
- `formules` - Feed formulas/recipes
- `formules_ingredients` - Formula compositions
- `lots_aliment` - Feed batches
- `distributions` - Feed distribution records
- `mouvements_stock` - Stock movements

**System:**
- `alertes` - System alerts
- `farm_notifications` - User notifications
- `rapports_generes` - Generated reports
- `audit_logs` - Audit trail
- `sync_journal` - Offline sync tracking

### Database Design Patterns

- **UUIDs**: All primary keys are UUIDs (`$table->uuid('id')->primary()`)
- **Tenant Scoping**: Business tables include `tenant_id` foreign key with cascade delete
- **Soft Deletes**: Used on critical entities (tenants use `deleted_at`)
- **Timestamps**: Standard `created_at`/`updated_at`, plus `archived_at` for historical records
- **User Tracking**: `created_par` columns track who created records

## Testing

Tests use Pest PHP framework. The test structure is:

```
tests/
├── Feature/   # Integration/feature tests
├── Unit/      # Unit tests
├── Pest.php   # Pest configuration
└── TestCase.php
```

Tests run against an in-memory SQLite database. The `RefreshDatabase` trait is available but not enabled by default in `Pest.php`.

## Key Directories

```
app/
├── Http/Controllers/   # HTTP controllers
├── Models/             # Eloquent models
├── Providers/          # Service providers
├── Filament/           # Filament resources, widgets, pages
│   ├── Resources/      # CRUD resources for models
│   ├── Widgets/        # Dashboard widgets
│   └── Pages/          # Custom pages
└── Livewire/           # Livewire components

database/
├── migrations/         # Database schema migrations (31 tables)
├── factories/          # Model factories
└── seeders/            # Database seeders

routes/
├── web.php            # Web routes
└── console.php        # Console commands

resources/
├── js/                 # JavaScript (Vite entry)
├── css/                # CSS (TailwindCSS)
└── views/              # Blade templates + Livewire views

.agents/
├── prd/                # Product requirements documents
└── rules/              # Project-specific rules/context
```

## Development Workflow

1. **Migrations First**: Create migrations for schema changes, then run `php artisan migrate`
2. **Models**: Use `php artisan make:model ModelName -m` to create model + migration together
3. **UUID Casting**: Models with UUID primary keys should use `protected $keyType = 'string'`
4. **Tenant Scoping**: Always include `tenant_id` in queries for multi-tenant data isolation

## Environment

Copy `.env.example` to `.env` and configure:
- `DB_CONNECTION=mysql` (or sqlite for testing)
- Database credentials
- `APP_KEY` (generate with `php artisan key:generate`)

## Detailed Documentation

For comprehensive business rules, workflows, and development guidelines, see:
- `.agents/rules/project-contexte.md` - Full development guidelines (in French)
- `.agents/prd/PRD_FarmManager.md` - Product requirements document
- `.agents/prd/database_schema.md` - Complete database schema documentation
- `.agents/prd/workflows.md` - Detailed user workflows by module
- `.agents/prd/Business_Model_FarmManager.md` - SaaS pricing and features by plan

## Business Context

### Supported Species
- Caprin (goats) - Primary focus
- Bovin (cattle)
- Ovin (sheep)
- Porcin (pigs)
- Volaille (poultry)

### Feature Locking by Plan
The SaaS model locks features by subscription tier:
- **Starter (Free)**: 10 animals, 1 species, 1 user, 30-day history
- **Pro (49€/month)**: 50 animals, 3 species, 3 users, feed management, 1-year history
- **Business (149€/month)**: 200 animals, all species, 10 users, 5-year history, Excel export

### Key Business Flows
1. **Animal Registration**: Auto-generated ID format `[SPECIES]-[YEAR]-[SEQ4]` (e.g., `CAP-2026-0042`)
2. **Birth Recording**: Mother selection → date/time → weight → sex → health status → ID generation
3. **Death Recording**: Confirmation → date → cause → medical synopsis → archive
4. **Feed Preparation**: Formula selection → stock check → quantity → deduction → batch creation
5. **Traceability**: Complete history from birth to death/sale, including feed distribution

### Critical Business Rules
- **Tenant Isolation**: ALL business data MUST be filtered by `tenant_id`. Never expose cross-tenant data.
- **Soft Delete**: Animals are archived (via `archived_at`), never hard-deleted to preserve history.
- **Withdrawal Period**: After medical treatment, animals have a waiting period before consumption.
- **Stock Calculation**: Current stock = Σ(entries) - Σ(exits) for each raw material