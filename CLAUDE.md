# CLAUDE.md

## Mandatory
As an autonomous agent you will:
1. Call vibe_check after planning and before major actions.
2. Provide the full user request and your current plan.
3. Optionally, record resolved issues with vibe_learn.

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Elvarg-New is a Laravel-based web portal for a RuneScape Private Server (RSPS). It provides user authentication, character linking, donation/payment processing, and voting integration for the game server.

## Build System & Development Commands

### Technology Stack
- Framework: Laravel 12.0 (PHP ^8.2)
- Frontend: Vite 7.0.7 + Tailwind CSS 3.1 + Alpine.js 3.4.2
- Database: SQLite (default), MySQL/PostgreSQL supported
- Testing: PHPUnit 11.5.3

### Essential Commands

```bash
# Initial setup
composer install
php artisan key:generate
php artisan migrate --force
npm install && npm run build

# Development workflow
composer run dev          # Concurrent dev server, queue listener, logs, and Vite
npm run dev              # Vite dev server with hot reload
php artisan serve        # Laravel development server (http://localhost:8000)

# Testing
composer run test        # Clear config and run PHPUnit tests
php artisan test         # Direct test execution

# Database
php artisan migrate      # Run migrations
php artisan db:seed      # Run database seeders

# Frontend
npm run build            # Production build (minified assets)

# Utilities
php artisan queue:listen # Process background jobs
php artisan pail        # Monitor logs in real-time
```

## High-Level Architecture

### Layered Architecture
```
Presentation Layer (Blade Views + Alpine.js)
    ↓
Request/Response Layer (Routes → Middleware → Controllers)
    ↓
Business Logic Layer (Models with Eloquent ORM)
    ↓
Database Layer (SQLite/MySQL)
```

### Core Modules

**1. Authentication Module** (`app/Http/Controllers/Auth/` + `routes/auth.php`)
- Email/password registration with validation
- Session-based authentication
- Email verification workflow
- Password reset with token-based links
- All authentication controllers in `Auth/` directory

**2. User Profile Module** (`app/Http/Controllers/ProfileController.php`)
- View/update profile (name, email)
- Password management
- Account deletion

**3. Character Linking Module** (`app/Models/LinkedCharacter.php`)
- Links RSPS game characters to user accounts
- Verification code system for character ownership
- Primary character designation
- Relationships: User hasMany LinkedCharacters

**4. Donation/Payment System** (Database tables: `orders`, `payments`, `donations_log`)
- In-game shop orders (`items_json`, `total_cents`, `status`)
- Payment tracking (`player_name`, `item_number`, `paid`, `claimed`)
- Stripe integration configured in `config/services.php`

**5. Voting System** (Tables: `votes`, `vote_sites`)
- Vote records (`username`, `site_id`, `voted_on`, `claimed`)
- Vote site configuration (`slug`, `cooldown_hours`, `enabled`)

### Key Directory Structure

```
app/
├── Http/
│   ├── Controllers/      # Route handlers
│   │   └── Auth/         # Authentication controllers
│   └── Requests/         # Form request validation classes
├── Models/               # Eloquent ORM models
│   ├── User.php
│   └── LinkedCharacter.php
└── Providers/            # Service providers

routes/
├── web.php              # Main web routes
├── auth.php             # Authentication routes (imported by web.php)
└── console.php          # Artisan console commands

resources/
├── views/               # Blade templates
│   ├── layouts/         # Master layouts (app.blade.php, guest.blade.php)
│   ├── components/      # Reusable Blade components
│   ├── auth/            # Authentication views
│   └── profile/         # Profile management views
├── js/
│   ├── app.js           # Main JavaScript entry point
│   └── bootstrap.js     # Bootstrap utilities (Axios, Alpine)
└── css/
    └── app.css          # Main CSS entry point (Tailwind)

database/
├── migrations/          # Schema definitions (11 migrations)
├── factories/           # Model factories for testing
└── seeders/             # Database seeders

tests/
├── Feature/             # Full request/response tests
│   ├── Auth/            # Authentication flow tests
│   └── ProfileTest.php
└── Unit/                # Isolated component tests
```

## Database Schema

### Key Tables

**users**: Core user accounts
- id, name, email (unique), email_verified_at, password, remember_token

**linked_characters**: RSPS character linking (RSPS-specific)
- user_id (FK), ign (in-game name), game_id, verification_code, verified_at, is_primary
- Unique constraint: (user_id, ign)

**orders**: In-game shop orders
- ign, items_json (JSON field), total_cents, status

**payments**: Payment tracking
- player_name, item_number, quantity, paid, status, claimed

**donations_log**: Donation history
- player_name, item_number, quantity, paid, status, claimed_at

**votes**: Voting rewards
- username, site_id, voted_on, ip_address, claimed

**vote_sites**: Vote site configuration
- slug (unique), name, enabled, secret, cooldown_hours, notes

## Design Patterns & Conventions

### Eloquent ORM Patterns
- Models in `app/Models/` with relationships defined
- Use `$fillable` for mass assignment protection
- Relationships: `hasMany()`, `belongsTo()`, `hasOne()`
- Example: `User` has many `LinkedCharacters`, can retrieve `primaryCharacter()`

### Controller Patterns
- Thin controllers - business logic in Models/Services
- RESTful naming: `create/store/edit/update/destroy`
- Dependency injection for Request objects
- Return Views or Redirects, use Facades (Auth, Redirect)

### Request Validation Pattern
- Form Request classes in `app/Http/Requests/` extend `FormRequest`
- `rules()` method defines validation rules
- Example: `ProfileUpdateRequest` validates name/email with unique constraints

### Blade Template Patterns
- Master layouts in `resources/views/layouts/`
- Components use slots for flexible composition
- CSRF protection via `@csrf` directive
- Old form data restoration via `old('fieldname')`
- Alpine.js for lightweight interactivity (no build step for directives)

### Frontend Asset Pipeline
- Entry points: `resources/css/app.css`, `resources/js/app.js`
- Vite processes and bundles for production
- Tailwind utility classes for styling
- Axios for AJAX requests with CSRF token handling

## Configuration Files

Key config files in `config/` directory:
- `app.php`: App name, debug mode, timezone, locale, encryption
- `auth.php`: Authentication guards (session), providers (Eloquent User)
- `database.php`: Database connections (SQLite default, MySQL/PostgreSQL supported)
- `services.php`: Third-party service credentials (Stripe, etc.)
- `cache.php`, `session.php`, `queue.php`: Infrastructure services

Environment variables in `.env`:
- Database: `DB_CONNECTION`, `DB_DATABASE`, etc.
- App: `APP_NAME`, `APP_ENV`, `APP_DEBUG`, `APP_KEY`
- Services: `STRIPE_*` for payment processing
- Mail: `MAIL_MAILER`, `MAIL_HOST`, etc.

## Testing Infrastructure

### Running Tests
```bash
composer run test        # Recommended (clears config first)
php artisan test         # Direct execution
```

### Test Organization
- Feature tests in `tests/Feature/`: Full request/response testing
- Unit tests in `tests/Unit/`: Isolated component testing
- Uses SQLite in-memory database for speed
- Automatic migrations and rollback per test

### Test Coverage
- Authentication flows: registration, login, password reset, email verification
- Profile CRUD operations
- Password confirmation and update workflows

## Security Features

- CSRF protection on all forms (via `@csrf` directive)
- Password hashing (Bcrypt, configurable rounds)
- Email verification for account security
- Signed URL tokens for password reset
- Rate limiting via throttle middleware
- Secure password confirmation workflow

## RSPS-Specific Integration Points

### Character Linking Flow
1. User creates web account (standard registration)
2. Links in-game character via `LinkedCharacter` model
3. Verification code generated and stored
4. Player verifies ownership via in-game command
5. `verified_at` timestamp set when confirmed

### Donation/Payment Flow
1. Order created in `orders` table with `items_json` and `total_cents`
2. Payment processed via Stripe (config in `config/services.php`)
3. Payment record created in `payments` table
4. Donation logged in `donations_log` table
5. In-game items delivered when `claimed` flag set

### Voting Flow
1. User votes on external site
2. Webhook creates record in `votes` table
3. Vote site identified by `site_id` (FK to `vote_sites`)
4. Cooldown enforced via `vote_sites.cooldown_hours`
5. Rewards claimed when `claimed` flag set

## Project Status

This is a recently initialized Laravel 12 project with:
- Laravel Breeze authentication scaffolding installed
- Database schema defined but Models/Controllers for donation/voting not yet implemented
- Ready for extension: Character verification system, donation endpoints, voting webhooks

### Next Development Steps
1. Create Model classes: Order, Payment, DonationsLog, Vote, VoteSite
2. Implement Controllers for donation system and voting
3. Add API routes for game server integration
4. Create webhook handlers for payment/vote processing
5. Build admin dashboard for managing donations/votes/characters
6. Implement in-game verification system for character linking
