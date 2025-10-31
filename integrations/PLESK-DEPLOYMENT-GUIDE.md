# Plesk Deployment Guide for Elvarg Laravel Application

**Last Updated**: October 26, 2025
**Laravel Version**: 12
**PHP Version Required**: 8.2 or higher

---

## Prerequisites

Before deploying to Plesk, ensure your server has:

- ✅ PHP 8.2 or higher
- ✅ Composer installed
- ✅ MySQL/MariaDB database
- ✅ SSL certificate (required for Stripe)
- ✅ Git (for deployment)
- ✅ Node.js & NPM (for building assets)

---

## Part 1: Preparing Your Application for Production

### Step 1: Optimize Your Application Locally

Before uploading, run these commands locally:

```bash
# Install dependencies
composer install --optimize-autoloader --no-dev

# Build production assets
npm install
npm run build

# Clear and cache config
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Step 2: Create .gitignore (if not exists)

Ensure your `.gitignore` includes:

```gitignore
/node_modules
/public/hot
/public/storage
/storage/*.key
/vendor
../.env
.env.backup
.phpunit.result.cache
Homestead.json
Homestead.yaml
npm-debug.log
yarn-error.log
```

### Step 3: Prepare Production .env Template

Create a `.env.example` with production settings (without sensitive data):

```env
APP_NAME="Elvarg Reborn"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://yourdomain.com

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database

CACHE_STORE=database

MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"

STRIPE_KEY=pk_live_your_key
STRIPE_SECRET=sk_live_your_secret
STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret
```

---

## Part 2: Plesk Server Configuration

### Step 1: Create Domain/Subdomain in Plesk

1. Log in to Plesk control panel
2. Click **Websites & Domains**
3. Click **Add Domain** or **Add Subdomain**
4. Enter your domain name (e.g., `elvarg.yourdomain.com`)
5. Set document root to: `/httpdocs` (we'll change this later)

### Step 2: Configure PHP Settings

1. Go to **Websites & Domains** → Click on your domain
2. Click **PHP Settings**
3. Set PHP version to **8.2** or higher
4. Enable the following PHP extensions:
   - ✅ `mbstring`
   - ✅ `xml`
   - ✅ `openssl`
   - ✅ `pdo`
   - ✅ `pdo_mysql`
   - ✅ `tokenizer`
   - ✅ `json`
   - ✅ `curl`
   - ✅ `zip`
   - ✅ `gd` or `imagick`
   - ✅ `fileinfo`
   - ✅ `bcmath`

5. Increase PHP limits (important for Laravel):
   - `memory_limit`: 256M or higher
   - `max_execution_time`: 300
   - `upload_max_filesize`: 20M
   - `post_max_size`: 20M

6. Click **OK** to save

### Step 3: Create MySQL Database

1. Go to **Websites & Domains** → **Databases**
2. Click **Add Database**
3. Enter database name (e.g., `elvarg_db`)
4. Create database user:
   - Username: `elvarg_user`
   - Password: (generate strong password)
   - Grant all privileges
5. Note down database credentials

### Step 4: Install Composer (if not already installed)

SSH into your server and run:

```bash
# Check if Composer is installed
composer --version

# If not installed, install it:
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
sudo chmod +x /usr/local/bin/composer
```

---

## Part 3: Uploading Your Application

### Option A: Upload via Git (Recommended)

1. **Enable Git in Plesk**:
   - Go to **Websites & Domains** → Your domain
   - Click **Git**
   - Click **Enable**

2. **Connect to GitHub/GitLab**:
   - If your code is in a private repo, add SSH key or use HTTPS with token
   - Click **Add Repository**
   - Enter repository URL
   - Choose branch (e.g., `main` or `master`)
   - Set repository path to: `/httpdocs/elvarg` (or any folder name)

3. **Clone the repository**:
   - Plesk will clone your repo
   - Make sure `.env` file is NOT in the repository

### Option B: Upload via FTP/SFTP

1. **Connect via FTP**:
   - Use FileZilla or any FTP client
   - Host: Your server IP or domain
   - Username: Your Plesk FTP username
   - Password: Your Plesk password
   - Port: 21 (FTP) or 22 (SFTP)

2. **Upload files**:
   - Navigate to `/httpdocs/` folder
   - Create a folder called `elvarg` (or any name)
   - Upload all your Laravel files EXCEPT:
     - `/node_modules`
     - `/vendor` (we'll install via Composer)
     - `.env` (we'll create this manually)

### Option C: Upload via Plesk File Manager

1. Go to **Files** in Plesk
2. Navigate to `/httpdocs/`
3. Create folder `elvarg`
4. Upload a ZIP of your project
5. Extract the ZIP file

---

## Part 4: Post-Upload Configuration

### Step 1: SSH into Your Server

```bash
ssh your-username@your-server-ip
cd /var/www/vhosts/yourdomain.com/httpdocs/elvarg
```

*(Path may vary based on your Plesk setup)*

### Step 2: Install Dependencies

```bash
# Install Composer dependencies
composer install --optimize-autoloader --no-dev

# Set correct permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
# Or if using a different user:
chown -R your-plesk-user:psacln storage bootstrap/cache
```

### Step 3: Create .env File

```bash
# Copy example file
cp .env.example .env

# Edit the file
nano .env
# Or use Plesk File Manager to edit
```

**Important .env settings**:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=elvarg_db
DB_USERNAME=elvarg_user
DB_PASSWORD=your_database_password

STRIPE_KEY=pk_live_your_actual_key
STRIPE_SECRET=sk_live_your_actual_secret
STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret
```

### Step 4: Generate Application Key

```bash
php artisan key:generate
```

This will update your `.env` file with a secure `APP_KEY`.

### Step 5: Run Migrations

```bash
php artisan migrate --force
```

**Note**: `--force` is required in production mode.

### Step 6: Seed Database (Optional)

```bash
# Seed vote sites
php artisan db:seed --class=VoteSiteSeeder

# Seed products
php artisan db:seed --class=ProductSeeder

# Seed highscores test data
php artisan db:seed --class=HighscoreSeeder
```

### Step 7: Create Storage Link

```bash
php artisan storage:link
```

### Step 8: Cache Configuration

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## Part 5: Configure Document Root

**This is crucial for Laravel to work properly!**

### Method 1: Via Plesk Panel (Easiest)

1. Go to **Websites & Domains** → Your domain
2. Click **Hosting Settings**
3. Change **Document root** from `/httpdocs` to `/httpdocs/elvarg/public`
4. Click **OK**

### Method 2: Via .htaccess (Alternative)

If you can't change document root, create `/httpdocs/.htaccess`:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ elvarg/public/$1 [L]
</IfModule>
```

---

## Part 6: Configure SSL Certificate

**Required for Stripe payments!**

### Option 1: Free Let's Encrypt SSL

1. Go to **Websites & Domains** → Your domain
2. Click **SSL/TLS Certificates**
3. Click **Install** next to "Let's Encrypt"
4. Check "Secure the domain" and "Secure www subdomain"
5. Enter your email
6. Click **Get it free**

### Option 2: Upload Custom SSL

1. Go to **SSL/TLS Certificates**
2. Click **Add SSL/TLS Certificate**
3. Upload your certificate files
4. Click **Upload Certificate**

### Enable HTTPS Redirect

1. Go to **Hosting Settings**
2. Check **Permanent SEO-safe 301 redirect from HTTP to HTTPS**
3. Click **OK**

---

## Part 7: Set Up Cron Jobs (Important!)

Laravel requires a single cron job for scheduled tasks.

1. Go to **Websites & Domains** → **Scheduled Tasks**
2. Click **Add Task**
3. Configure:
   - **Command**: `cd /var/www/vhosts/yourdomain.com/httpdocs/elvarg && php artisan schedule:run >> /dev/null 2>&1`
   - **Run**: Every minute (`* * * * *`)
4. Click **OK**

---

## Part 8: Configure Queue Workers (Optional but Recommended)

For processing background jobs (emails, notifications):

### Option 1: Supervisor (Recommended)

Create supervisor config file:

```bash
sudo nano /etc/supervisor/conf.d/elvarg-worker.conf
```

Add:

```ini
[program:elvarg-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/vhosts/yourdomain.com/httpdocs/elvarg/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=your-plesk-user
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/vhosts/yourdomain.com/httpdocs/elvarg/storage/logs/worker.log
stopwaitsecs=3600
```

Restart supervisor:

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start elvarg-worker:*
```

### Option 2: Cron Job (Simple Alternative)

Add another cron job:

```bash
* * * * * cd /var/www/vhosts/yourdomain.com/httpdocs/elvarg && php artisan queue:work --stop-when-empty
```

---

## Part 9: Security Hardening

### 1. Protect .env File

Create `/httpdocs/elvarg/.htaccess` (if not exists):

```apache
<Files .env>
    Order allow,deny
    Deny from all
</Files>
```

### 2. Disable Directory Listing

In your main `.htaccess`:

```apache
Options -Indexes
```

### 3. Set Correct File Permissions

```bash
# From your Laravel root directory
find . -type f -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;
chmod -R 775 storage bootstrap/cache
```

### 4. Configure Firewall (if available)

Ensure these ports are open:
- 80 (HTTP)
- 443 (HTTPS)
- 3306 (MySQL - only from localhost)

---

## Part 10: Configure Stripe Webhook

1. Log in to Stripe Dashboard
2. Go to **Developers** → **Webhooks**
3. Click **Add endpoint**
4. Enter: `https://yourdomain.com/stripe/webhook`
5. Select events:
   - `checkout.session.completed`
   - `payment_intent.succeeded`
   - `payment_intent.payment_failed`
   - `charge.refunded`
   - `charge.dispute.created`
6. Copy webhook signing secret
7. Update `.env`:
   ```env
   STRIPE_WEBHOOK_SECRET=whsec_your_actual_secret
   ```
8. Recache config:
   ```bash
   php artisan config:cache
   ```

---

## Part 11: Testing Your Deployment

### Test Checklist:

- [ ] Visit your domain - homepage loads correctly
- [ ] Test login/register functionality
- [ ] Browse store page - products display
- [ ] Test voting system
- [ ] View highscores page
- [ ] View downloads page
- [ ] Add items to cart (must be logged in)
- [ ] Test checkout with Stripe test card: `4242 4242 4242 4242`
- [ ] Verify order appears in admin panel
- [ ] Test admin panel access (if you're admin)
- [ ] Check SSL certificate (green lock in browser)
- [ ] Test on mobile device

---

## Part 12: Troubleshooting

### Issue: 500 Internal Server Error

**Solutions**:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Enable debug temporarily:
   ```env
   APP_DEBUG=true
   ```
   ⚠️ **Remember to disable after debugging!**
3. Check file permissions
4. Clear cache: `php artisan cache:clear`

### Issue: Database Connection Error

**Solutions**:
1. Verify database credentials in `.env`
2. Test database connection via Plesk phpMyAdmin
3. Ensure database host is correct (usually `localhost`)
4. Check if database user has correct privileges

### Issue: CSS/JS Not Loading

**Solutions**:
1. Run `npm run build` locally before uploading
2. Check document root is set to `/public`
3. Verify `APP_URL` in `.env` matches your domain
4. Clear browser cache
5. Check file permissions on `/public` folder

### Issue: Stripe Webhooks Not Working

**Solutions**:
1. Ensure SSL is active (webhooks require HTTPS)
2. Verify webhook secret in `.env`
3. Check Stripe Dashboard → Webhooks → Attempts for errors
4. Test webhook URL: `curl -X POST https://yourdomain.com/stripe/webhook`
5. Check Laravel logs for webhook errors

### Issue: Storage/Upload Not Working

**Solutions**:
1. Run `php artisan storage:link`
2. Check permissions: `chmod -R 775 storage`
3. Verify disk configuration in `config/filesystems.php`

---

## Part 13: Maintenance Commands

### Update Application

```bash
# Pull latest code (if using Git)
cd /var/www/vhosts/yourdomain.com/httpdocs/elvarg
git pull origin main

# Update dependencies
composer install --optimize-autoloader --no-dev

# Run migrations
php artisan migrate --force

# Clear and cache everything
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### View Logs

```bash
# Laravel logs
tail -f storage/logs/laravel.log

# Plesk logs
tail -f /var/www/vhosts/yourdomain.com/logs/error_log
```

### Clear Cache

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

---

## Part 14: Performance Optimization

### Enable OPcache

In Plesk PHP Settings, enable:
- ✅ `opcache`
- Set `opcache.memory_consumption=128`
- Set `opcache.max_accelerated_files=10000`

### Enable Redis (if available)

1. Install Redis via Plesk Extensions
2. Update `.env`:
   ```env
   CACHE_STORE=redis
   SESSION_DRIVER=redis
   QUEUE_CONNECTION=redis

   REDIS_HOST=127.0.0.1
   REDIS_PASSWORD=null
   REDIS_PORT=6379
   ```
3. Run `php artisan config:cache`

### Optimize Composer Autoloader

```bash
composer dump-autoload --optimize
```

---

## Quick Deployment Checklist

- [ ] PHP 8.2+ installed and configured
- [ ] All required PHP extensions enabled
- [ ] MySQL database created
- [ ] Files uploaded to server
- [ ] Composer dependencies installed
- [ ] `.env` file created and configured
- [ ] Application key generated
- [ ] Database migrated
- [ ] Storage linked
- [ ] Document root set to `/public`
- [ ] SSL certificate installed
- [ ] HTTPS redirect enabled
- [ ] Cron job configured
- [ ] File permissions set correctly
- [ ] Stripe webhook configured
- [ ] Configuration cached
- [ ] Application tested thoroughly

---

## Support Resources

- **Laravel Deployment Docs**: https://laravel.com/docs/deployment
- **Plesk Documentation**: https://docs.plesk.com
- **Laravel Forge** (Alternative): https://forge.laravel.com (Automated Laravel hosting)

---

**Deployment Status**: Ready for Production
**Estimated Setup Time**: 30-60 minutes
**Difficulty Level**: Intermediate

Good luck with your deployment! 🚀
