# Blueprint: IcalCafe - Website E-Commerce Cafe FnB

## Overview
Ini adalah project laravel 12 yang digunakan sebagai E-Commerce kopi dan pastry, project ini diciptakan sebagai portfolio saya sebagai seorang developer. dan ini dijual seharga Rp.1.500.000 lengkap dengan panduan setupnya. 

## Project Details
- **App Name:** IcalCafe
- **Type:** E-Commerce Makanan
- **Stack:** Blade + Vite (Frontend)
- **Target Audience:** UMKM, Pengusaha FnB

## Features

### CMS (Admin Panel)
*   **Authentication:** Single admin account (secure login/logout). No public registration.
*   **Product Management:** Full CRUD name, desc, category and stock for pastry,coffee and bread.
*   **Post Management:** Post blog for SEO Website.
*   **Analytics Dashboard:** Total posts, total website traffic, CTR.
*   **Navigation:** Clean sidebar/header for admin.
*   **SEO:** Editable meta title, meta description, and slugs.
*   **Rich Content for Posts:** Featured image with alt text, TinyMCE rich text editor.

### Public Website
*   **Pages:** Home, About, Menu, Contact, Blog (Index & Show).
*   **Design:** Modern, responsive (Desktop to Mobile), interactive animations.
*   **Colors:** (`#452829`),(`#E8D1C5`).
*   **Icons:** FontAwesome (Free).

## Implementation Plan

### 1. Setup & Configuration
*   [x] Configure `blueprint.md` (This file).
*   [x] Verify Tailwind CSS setup.
*   [x] Configure SQLite database.
*   [x] Install FontAwesome and TinyMCE.

### 2. Database & Models
*   [x] Create `Post` model and migration (title, slug, content, image, meta fields, views).
*   [x] Seed Admin User.

### 3. Backend Logic (Controllers)
*   [x] `PublicController`: Handle Home, About, Services, Contact pages.
*   [x] `MenuController`: Handle menu including checkout (using QRIS or Transfer)
*   [x] `BlogController`: Handle public blog listing and single post view.
*   [x] `Admin\AuthController`: Handle login/logout.
*   [x] `Admin\DashboardController`: Analytics logic.
*   [x] `Admin\PostController`: CRUD logic for posts.
*   [x] `Admin\ListController`: CRUD logic for menu.

### 4. Routes
*   [x] Define Web Routes (Public & Admin with Middleware).

### 5. Views & Frontend
*   [x] **Layouts:** `public-layout` (Navbar, Footer) and `admin-layout` (Sidebar, Header).
*   [x] **Home Page:** Hero, Services Snippet, Testimonials, Blog Snippet, Contact Snippet.
*   [x] **About Page:** Motivation, Founders.
*   [x] **Menu Page:** List of menu, Aesthetic with add to cart button.
*   [x] **Contact Page:** Info, Socials, Form.
*   [x] **Blog Pages:** Grid Index, Single Post View.
*   [x] **Admin Pages:** Login, Dashboard, Post List, Create/Edit Post (TinyMCE integration).

### 6. Styling & Polish
*   [x] Apply custom color palette in `tailwind.config.js` (configured in app.css).
*   [x] Add animations (fade-in, hover effects).
*   [x] Ensure responsive design.
