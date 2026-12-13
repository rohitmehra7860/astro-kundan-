# 🚀 Website Backend (Laravel Monolith)

A clean, highly optimized monolithic backend built from scratch using **Laravel** and **PHP 8.4-FPM**, running in a high-performance **Docker** environment. This backend provides complete backoffice management for **Blogs (Posts)**, **Services**, **Pages**, and **Shops (Products)**, alongside secure token-based REST APIs and contact lead management.

---

## 🛠️ The Premium Stack

* **Modular System Design**: A clean core monolith combined with custom self-contained modules (`app/Modules`) extending base classes to build plug-and-play features.
* **Backoffice Panel (Filament)**: A premium admin panel that handles resources recursively, consumes model policies automatically, and provides high-end layout tables with unified actions.
* **Visual Gallery & Media Picker**: Replaced standard selector dropdowns with a custom visual `ImagePicker` card displaying previews, details, and selection action links.
* **Direct AJAX File Uploads**: Integrated drag-and-drop / select file uploads inside the image selector modal. Displays live upload progress (`Uploading 42%`) using XMLHttpRequest and updates the parent form state dynamically.
* **View-Mode UX Safeguards**: Actions on the `ImagePicker` are state-aware. In read-only View mode:
  - Clicking "Choose Image" pops up a clean warning modal: *Please edit the record to select or change the image.*
  - Clicking "Remove" displays a warning toast: *Cannot remove image. Please edit the record first to make changes.*
* **Git-Safe Media Storage**: Public media is stored in the project-root `/uploads` directory and served through a portable relative `public/uploads` symlink for Docker and cPanel deployments.
* **Dynamic XML Sitemap (`/sitemap.xml`)**: Serves search-engine-ready XML sitemaps with image node extensions. Supports:
  - Published Pages (`/{slug}`)
  - Published Posts (`/blog/{slug}`)
  - Published Services (`/services/{slug}`)
  - Blog & Service Categories (`/blog/category/{slug}` or `/services/category/{slug}`)
* **Collapsible Panel Sections**: The Site Settings form is split into 8 organized collapsible cards that start collapsed by default for a clean, modern user dashboard.
* **Activity Logger (Spatie Activitylog)**: Automated database audit logs for all CRUD operations.

---

## 📦 Installed Feature Modules

The backend includes a self-contained contact leads module located in `app/Modules/ContactLeads`.

### Contact Leads Module (`app/Modules/ContactLeads`)
Manages incoming public form submissions. Key components:
* **Public Form Endpoint:** `POST /api/contact-leads` (with a rate-limiter of 5 requests/min).
* **Asynchronous Queue Mailing:** Automatically queues notifications in the background using `ContactLeadNotificationMail` to send details to receiver emails without blocking the request.
* **Safe Fallback:** Looks up receiver email lists in settings, falls back to `site_email` if empty, and wraps sending in a try-catch to keep submissions safe if the SMTP server is down.

---

## 📂 Core Structure Mapping

```
app/
├── Filament/
│   ├── Pages/
│   │   └── SiteSettings.php  (Branding, Favicon, Social, SMTP, and Script configurations)
│   ├── Shared/
│   │   ├── ImagePicker.php   (Custom visual gallery picker with View-mode locks)
│   │   └── SeoForm.php       (Unified SEO form layout schema)
│   └── Resources/
│       ├── Categories/       (BlogCategory & ServiceCategory resources)
│       ├── Media/            (Central media repository upload resource)
│       ├── Pages/            (CMS Page resource - with Dynamic Page Sections)
│       ├── Posts/            (Blog post resource)
│       └── Services/         (Service resource)
├── Http/
│   └── Controllers/
│       ├── Admin/
│       │   └── MediaUploadController.php (Handles AJAX uploads in modal picker)
│       └── Api/
│           ├── PageController.php        (Retrieves Pages & Dynamic Sections JSON)
│           ├── ServiceApiController.php  (Retrieves Services & Categories JSON)
│           └── SitemapController.php     (Generates dynamic XML sitemap payload)
├── Models/
│   ├── Setting.php           (Fast key-value cache settings)
│   ├── MediaUpload.php       (Stores media records linked via Spatie Media Library)
│   ├── Post.php / Service.php / Page.php (Models using Spatie HasMedia)
├── Modules/
│   └── ContactLeads/         (Contact form submissions, event-driven emails)
├── routes/
│   ├── api.php               (Sanctum token-based REST endpoints)
│   └── web.php               (Admin uploads, sitemap.xml, and page routes)
docker-compose.yml             (Nginx, PHP 8.4-FPM, MySQL 8.0, Redis, phpMyAdmin)
```

---

## 🚀 Step-by-Step Installation Guide

### 1. Clone the Repository & Configure Env
Copy the template `.env` file to create your environment configuration:
```bash
cp .env.example .env
```

### 2. Boot up the Docker Containers
Spin up Nginx, PHP 8.4-FPM, MySQL 8.0, Redis, and phpMyAdmin:
```bash
docker compose up -d --build
```

### 3. Run Core Migrations & Seeders
Generate your application key, run database migrations, and seed core roles and permissions:
```bash
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

### 4. Seed Module-Specific Permissions
Our modules use a custom Artisan command to scan and seed their unique permissions:
```bash
docker compose exec app php artisan module:seed
```

### 5. Configure Media Upload Storage
Gallery uploads and generated thumbnails are stored in the project-root `uploads` folder and served through `public/uploads`. The repository includes a relative symlink (`public/uploads -> ../uploads`) so the same layout works in Docker and cPanel deployments.

Ensure the PHP application user can write to `uploads`, `storage`, and `bootstrap/cache`. On MilesWeb, use cPanel File Manager or the hosting terminal to check ownership and permissions; do not make these folders world-writable. If the public link is missing, create it from the project root:
```bash
mkdir -p uploads
ln -s ../uploads public/uploads
```

The uploaded files inside `uploads/` are runtime data and are excluded from Git. Copy that folder separately when migrating media from local Docker to the live server; deploying code alone does not transfer uploaded images.

---

## 🧪 Testing & Development Tools

### 1. Running the Queue Worker
Because lead notifications and other emails are queued in the background, run this worker to process pending jobs locally:
```bash
docker compose exec app php artisan queue:work
```
*(To run emails instantly without a worker in local development, change `.env` to `QUEUE_CONNECTION=sync`).*

### 2. local Email Preview
You can view the rendering of the contact lead email in your browser by visiting:
`http://localhost:8084/preview-contact-mail`
*(Only accessible in local environment).*

### 3. Run Database Migrations
For local development, use the terminal:
```bash
docker compose exec app php artisan migrate
```
On production, run migrations through the hosting terminal or deployment process. The browser migration route is available only in the local environment.

### 4. Running PHPUnit Tests
Run the automated test suite inside Docker:
```bash
docker compose exec app php artisan test
```

---

## 🌐 MilesWeb cPanel Deployment

Gallery uploads live in the project-root `uploads/` directory, which is excluded from Git so code deployments do not overwrite user media. The repository tracks `public/uploads -> ../uploads`; make sure the symlink is present in the deployed app and PHP can write to the root `uploads/` directory.

If cPanel did not preserve the tracked link, recreate it from the Laravel project root with `ln -s ../uploads public/uploads`. Copy the `uploads/` folder separately when migrating media from local Docker; Git contains the link but not uploaded files.
