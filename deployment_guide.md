# EduPortal: Production Deployment Guide

Since **EduPortal** is built with **Laravel 11** and **SQLite**, it is incredibly lightweight and portable. Because SQLite stores the entire database in a single local file, you do **not** need to configure separate MySQL or PostgreSQL database servers, making deployment fast and straightforward!

Below are the three best methods to deploy your application, ranging from traditional Shared Hosting (cPanel) to modern Cloud Platforms (Render & Railway).

---

## 🛠️ Step 1: Prepare the Application for Production

Regardless of where you deploy, always execute these configuration steps first:

1.  **Configure the Environment (`.env`):**
    Open your `.env` file and set the following values for production:
    ```env
    APP_NAME=EduPortal
    APP_ENV=production
    APP_DEBUG=false
    APP_URL=https://yourdomain.com  # Replace with your actual domain URL
    ```
2.  **Generate a Secure Production Application Key:**
    ```bash
    php artisan key:generate
    ```
3.  **Optimize the Application Caches:**
    Compile configurations, routes, and views so Laravel doesn't have to compile them on every request:
    ```bash
    php artisan optimize
    ```

---

## 📂 Method A: cPanel Shared Hosting (Traditional & Popular)
*Best for: Hostinger, Bluehost, Namecheap, GoDaddy, or college server allocations.*

Since shared hosting servers serve from the `public_html` folder, use these steps to set it up:

### 1. Compress Your Project
Zip your project folder. To keep the zip file small, **do not** include the `vendor` or `node_modules` folders. (You will install these directly on the server).

### 2. Upload and Extract in cPanel
1.  Log into your hosting **cPanel** and open the **File Manager**.
2.  Upload your zip file to the root directory (outside `/public_html` is recommended for security, e.g., `/home/username/online-course-system`).
3.  Extract the files there.

### 3. Configure the Web Root (`public_html`)
Laravel serves files out of the `/public` directory. For shared hosting, you have two choices:
*   **Option 1 (Recommended):** If your hosting allows you to change the Document Root of your domain, point it directly to `/home/username/online-course-system/public`.
*   **Option 2 (Fallback):** If you cannot change the root, copy all contents *inside* the `/public` folder and paste them directly into `/public_html`. Then, edit the `index.php` file inside `/public_html` to fix the autoloader paths:
    ```php
    // Change this:
    require __DIR__.'/../vendor/autoload.php';
    // To point to your real folder outside public_html:
    require __DIR__.'/../online-course-system/vendor/autoload.php';

    // Change this:
    $app = require_once __DIR__.'/../bootstrap/app.php';
    // To:
    $app = require_once __DIR__.'/../online-course-system/bootstrap/app.php';
    ```

### 4. Create the SQLite Database File
1.  Ensure you have an empty file at `/database/database.sqlite`.
2.  In cPanel File Manager, right-click `database.sqlite` and set permissions to **`775`** or **`777`** (write access).
3.  Set the permission of the entire `/storage` and `/bootstrap/cache` folders to **`775`** (write access) so Laravel can write logs and session data.

### 5. Install Dependencies & Run Database
If your hosting provides SSH terminal access:
```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan db:seed --force
```
If you do not have SSH terminal access, you can run these commands by adding temporary custom routes at the top of your `routes/web.php` file and loading them in your browser once:
```php
Route::get('/deploy-db', function() {
    Artisan::call('migrate:fresh', ['--force' => true]);
    Artisan::call('db:seed', ['--force' => true]);
    return "Database successfully migrated and seeded!";
});
```
*(Make sure to delete this temporary route immediately after running it!)*

---

## ☁️ Method B: Render (Free, Cloud-Based & Automated)
*Best for: Quick, free online showcases directly connected to your GitHub repository.*

Render allows you to deploy web services directly from GitHub.

### 1. Push Code to GitHub
Create a GitHub repository and push your project code there (excluding `.env`, `vendor`, and `node_modules` as defined in your `.gitignore`).

### 2. Set Up a Render Web Service
1.  Log into [Render](https://render.com) and click **New > Web Service**.
2.  Connect your GitHub repository.
3.  Set the following configuration values:
    *   **Runtime:** `PHP`
    *   **Build Command:** 
        ```bash
        composer install --no-dev --optimize-autoloader && php artisan optimize
        ```
    *   **Start Command:**
        ```bash
        node_modules/.bin/vite build && php artisan migrate --force && php artisan db:seed --force && apache2-foreground-bootstrap
        ```
        *(Or use the default PHP startup command pointing to `public/index.php` depending on Render's PHP template environment).*

### 3. Add Environment Variables
Under the **Environment** tab in Render, add your variables:
*   `APP_KEY` = *(Paste your generated 32-character base64 key)*
*   `APP_ENV` = `production`
*   `APP_DEBUG` = `false`
*   `DB_CONNECTION` = `sqlite`
*   `DB_DATABASE` = `/var/data/database.sqlite`

### 4. Setup Persistent Storage (Crucial for SQLite!)
Because Render containers are ephemeral (they reset on every build), you **must** attach a persistent disk to prevent your SQLite database from being wiped out:
1.  Go to **Disks** > **Add Disk**.
2.  **Name:** `eduportal-db`
3.  **Mount Path:** `/var/data`
4.  **Size:** `1GB` (more than enough for SQLite).
5.  Update your `DB_DATABASE` environment variable to point to `/var/data/database.sqlite`.

---

## 🚂 Method C: Railway (Fastest, Highly Scalable Cloud)
*Best for: Modern cloud hosting with instant GitHub deployments.*

### 1. Create a Railway Project
1.  Log into [Railway.app](https://railway.app).
2.  Click **New Project > Deploy from GitHub** and select your repository.

### 2. Define Variables
Add these variables in the **Variables** tab:
*   `APP_KEY` = *(Your generated application key)*
*   `APP_ENV` = `production`
*   `APP_DEBUG` = `false`
*   `DB_CONNECTION` = `sqlite`
*   `DB_DATABASE` = `/app/database/database.sqlite`

### 3. Add a Volume (Persistent Disk)
To prevent your SQLite file from resetting when Railway builds a new container:
1.  Go to your service settings, click **Volume > Add Volume**.
2.  Mount the volume at `/app/database`.
3.  Railway will preserve your SQLite database across all restarts and updates!
