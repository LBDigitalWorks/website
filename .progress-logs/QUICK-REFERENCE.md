# Quick Reference Guide

**Last Updated**: October 26, 2025

---

## Daily Development Commands

### Start Development Environment
```bash
# Terminal 1 - Laravel development server
php artisan serve

# Terminal 2 - Vite asset compilation (if using Vite for custom assets)
npm run dev
```

### Access Points
- **Homepage**: http://localhost:8000
- **Vote Page**: http://localhost:8000/vote
- **Dashboard**: http://localhost:8000/dashboard (requires login)
- **Login**: http://localhost:8000/login
- **Register**: http://localhost:8000/register

---

## Database Operations

### Run Migrations
```bash
# Run pending migrations
php artisan migrate

# Fresh install (drops all tables)
php artisan migrate:fresh

# Fresh install with seeders
php artisan migrate:fresh --seed

# Rollback last migration
php artisan migrate:rollback
```

### Seeders
```bash
# Run all seeders
php artisan db:seed

# Run specific seeder
php artisan db:seed --class=VoteSiteSeeder

# Create new seeder
php artisan make:seeder ProductSeeder
```

### Database Inspection
```bash
# Open interactive shell
php artisan tinker

# Useful tinker commands:
>>> VoteSite::all()                    # View all vote sites
>>> Vote::count()                      # Count votes
>>> User::first()                      # Get first user
>>> VoteSite::find(1)->votes           # Get votes for site 1
```

---

## Creating New Features

### Make a Model (with migration)
```bash
php artisan make:model Product -m
php artisan make:model News -mcr  # with migration, controller, resource
```

### Make a Controller
```bash
php artisan make:controller StoreController
php artisan make:controller Admin/ProductController --resource
```

### Make a Migration
```bash
php artisan make:migration create_products_table
php artisan make:migration add_featured_to_products_table
```

### Make a Seeder
```bash
php artisan make:seeder ProductSeeder
```

---

## Route Management

### View All Routes
```bash
php artisan route:list

# Filter by name
php artisan route:list --name=vote

# Filter by path
php artisan route:list --path=api
```

### Clear Route Cache
```bash
php artisan route:clear
php artisan route:cache  # Cache for production
```

---

## View/Blade Operations

### Clear View Cache
```bash
php artisan view:clear
php artisan view:cache  # Cache for production
```

### Blade Component Locations
- Layouts: `resources/views/layouts/`
- Components: `resources/views/components/`
- Pages: `resources/views/`

---

## Cache Management

### Clear All Caches
```bash
php artisan optimize:clear
```

### Individual Cache Clear
```bash
php artisan cache:clear        # Application cache
php artisan config:clear       # Config cache
php artisan route:clear        # Route cache
php artisan view:clear         # View cache
```

---

## Vote System Quick Reference

### View Vote Sites
```bash
php artisan tinker
>>> VoteSite::all()
```

### Get Secret Keys for Webhooks
```bash
php artisan tinker
>>> VoteSite::all()->pluck('secret', 'slug')
```

### Add New Vote Site Manually
```bash
php artisan tinker
>>> VoteSite::create([
    'slug' => 'topg',
    'name' => 'TopG',
    'enabled' => true,
    'secret' => bin2hex(random_bytes(16)),
    'cooldown_hours' => 12,
    'notes' => 'TopG voting site'
])
```

### Check Recent Votes
```bash
php artisan tinker
>>> Vote::recent(10)->get()
```

### Webhook URL Format
```
POST https://yourdomain.com/api/vote/callback?src={SLUG}&key={SECRET}
Body/Query: t={TOKEN}
```

Example:
```
POST https://elvarg.com/api/vote/callback?src=runelocus&key=abc123def456
Body: t=XYZ789
```

---

## File Locations Reference

### Controllers
- Vote: `app/Http/Controllers/VoteController.php`
- Profile: `app/Http/Controllers/ProfileController.php`
- Auth: `app/Http/Controllers/Auth/*`

### Models
- Vote: `app/Models/Vote.php`
- VoteSite: `app/Models/VoteSite.php`
- User: `app/Models/User.php`
- LinkedCharacter: `app/Models/LinkedCharacter.php`

### Views
- Homepage: `resources/views/welcome.blade.php`
- Vote Page: `resources/views/vote.blade.php`
- Header: `resources/views/layouts/header.blade.php`
- Footer: `resources/views/layouts/footer.blade.php`
- Main Layout: `resources/views/layouts/app.blade.php`

### Routes
- Web Routes: `routes/web.php`
- Auth Routes: `routes/auth.php`

### Migrations
- Location: `database/migrations/`
- Vote System: `*_create_votes_table.php`, `*_create_vote_sites_table.php`, `*_create_vote_sessions_table.php`

### Assets
- CSS: `public/css/styles.css`, `public/css/highscores.css`
- JS: `public/js/main.js`, `public/js/store.js`, `public/js/highscores.js`
- Images: `public/images/`

---

## Common Tasks

### Adding a New Page

1. **Create the view**:
```bash
# Create: resources/views/store.blade.php
```

2. **Add route**:
```php
// In routes/web.php
Route::get('/store', [StoreController::class, 'index'])->name('store');
```

3. **Create controller** (if needed):
```bash
php artisan make:controller StoreController
```

4. **Update navigation**:
```php
// In resources/views/layouts/header.blade.php
<a class="nav__link {{ request()->is('store') ? 'is-active' : '' }}"
   href="{{ url('/store') }}">Store</a>
```

### Adding a New Model with CRUD

1. **Create model, migration, controller**:
```bash
php artisan make:model Product -mcr
```

2. **Define migration schema**:
```php
// database/migrations/*_create_products_table.php
Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->text('description');
    $table->integer('price_cents');
    // ... more fields
    $table->timestamps();
});
```

3. **Run migration**:
```bash
php artisan migrate
```

4. **Define model**:
```php
// app/Models/Product.php
protected $fillable = ['name', 'description', 'price_cents'];
```

5. **Add routes**:
```php
// routes/web.php
Route::resource('products', ProductController::class);
```

---

## Debugging Tips

### Enable Debug Mode
```env
# In .env
APP_DEBUG=true
APP_ENV=local
```

### View Laravel Logs
```bash
# Real-time log monitoring
php artisan pail

# Or view log file directly
tail -f storage/logs/laravel.log
```

### Database Query Logging
```php
// In tinker or controller
DB::enableQueryLog();
// ... run queries
dd(DB::getQueryLog());
```

### Dump and Die
```php
dd($variable);              // Dump and die
dump($variable);            // Dump and continue
```

---

## Testing

### Run Tests
```bash
php artisan test

# Run specific test
php artisan test --filter=VoteTest

# With coverage
php artisan test --coverage
```

### Create Tests
```bash
php artisan make:test VoteTest          # Feature test
php artisan make:test VoteTest --unit   # Unit test
```

---

## Git Operations (Recommended)

### Initialize Git (if not done)
```bash
git init
git add .
git commit -m "Initial commit - Laravel setup with vote system"
```

### Commit Progress
```bash
git add .
git commit -m "Add vote system implementation"
git push origin main
```

### Create Branch for New Feature
```bash
git checkout -b feature/store-system
# ... work on feature
git add .
git commit -m "Implement store system"
git checkout main
git merge feature/store-system
```

---

## Production Deployment Checklist

### Before Deploy
- [ ] Set `APP_ENV=production` in .env
- [ ] Set `APP_DEBUG=false` in .env
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Run `php artisan view:cache`
- [ ] Run `npm run build`
- [ ] Update database credentials in .env
- [ ] Configure vote site callback URLs
- [ ] Set up SSL certificate
- [ ] Configure CORS if needed

### Deploy Commands
```bash
composer install --optimize-autoloader --no-dev
php artisan migrate --force
php artisan db:seed --class=VoteSiteSeeder --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

---

## Troubleshooting

### "Class not found" Error
```bash
composer dump-autoload
```

### Migration Issues
```bash
php artisan migrate:fresh  # WARNING: Drops all tables
```

### Permission Issues (Linux/Mac)
```bash
chmod -R 775 storage bootstrap/cache
```

### Clear Everything
```bash
php artisan optimize:clear
composer dump-autoload
```

---

## Useful Laravel Artisan Commands

```bash
# List all commands
php artisan list

# Get help on a command
php artisan help migrate

# Create symbolic link for storage
php artisan storage:link

# Generate app key
php artisan key:generate

# Run queue worker
php artisan queue:work

# Schedule runner (for cron jobs)
php artisan schedule:run
```

---

## Environment Variables Reference

### Required .env Variables
```env
APP_NAME=Elvarg
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database.sqlite

# For MySQL instead:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=elvarg
# DB_USERNAME=root
# DB_PASSWORD=
```

### Future Required Variables
```env
# Stripe (for payments)
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...

# Game Server API
GAME_SERVER_API_URL=http://localhost:8080
GAME_SERVER_API_KEY=your-secret-key

# Mail (for notifications)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
```

---

## File Permission Reference (Linux/Mac)

```bash
# Set proper permissions
sudo chown -R www-data:www-data /path/to/project
sudo chmod -R 775 storage bootstrap/cache

# If using your user
sudo chown -R $USER:www-data /path/to/project
sudo chmod -R 775 storage bootstrap/cache
```

---

## Progress Logs Location

All progress logs are stored in `.progress-logs/`

- **SESSION-*.md**: Detailed session logs
- **PROGRESS-TRACKER.md**: Overall project progress
- **QUICK-REFERENCE.md**: This file

---

**Maintained by**: Development Team
**Last Updated**: October 26, 2025
