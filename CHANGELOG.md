# Changelog

All notable changes to this project will be documented in this file.

## [Unreleased]

### Added
- Created `BelongsToExploitation` trait to handle multi-tenancy scoping.
- Added `current_exploitation_id` to `User` model for active farm tracking.
- Created `SyncCurrentExploitation` middleware to synchronize active exploitation with user profile.
- Added `2026_01_01_000032_add_circular_foreign_keys.php` to handle deferred circular constraints.
- Created `ExploitationMember` model and migration for many-to-many relationship between Users and Exploitations.

### Changed
- **Architectural Migration**: Refactored the entire multi-tenancy system from `Tenant` to `Exploitation`.
- Renamed all `tenant_id` columns to `exploitation_id` across 31+ database migrations.
- Updated all domain models (Animal, Lot, Vaccination, etc.) to use `BelongsToExploitation`.
- Refactored Filament Admin Panel to use `Exploitation` as the tenant model.
- Renamed `sessions` table to `jwt_sessions` to avoid conflicts with Laravel defaults.
- Updated `Session` model and `SessionObserver` to support the new `Exploitation` architecture.
- Consolidated `Tenant` attributes into the `Exploitation` model.

### Removed
- Deleted the `Tenant` model and its associated migrations.
- Purged all legacy `tenant_id` and `Tenant` references from the codebase.
