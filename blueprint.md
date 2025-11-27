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
*   **Colors:** (`#452829`),(`(232, 209, 197)`).
*   **Icons:** FontAwesome (Free).

## Implementation Plan

### 1. Setup & Configuration
*   [ ] Configure `blueprint.md` (This file).
*   [ ] Verify Tailwind CSS setup.
*   [ ] Configure SQLite database.
*   [ ] Install FontAwesome and TinyMCE.

### 2. Database & Models
*   [ ] Create `Post` model and migration (title, slug, content, image, meta fields, views).
*   [ ] Seed Admin User.

### 3. Backend Logic (Controllers)
*   [ ] `PublicController`: Handle Home, About, Services, Contact pages.
*   [ ] `MenuController`: Handle menu including checkout (using QRIS or Transfer)
*   [ ] `BlogController`: Handle public blog listing and single post view.
*   [ ] `Admin\AuthController`: Handle login/logout.
*   [ ] `Admin\DashboardController`: Analytics logic.
*   [ ] `Admin\PostController`: CRUD logic for posts.
*   [ ] `Admin\ListController`: CRUD logic for menu.

### 4. Routes
*   [ ] Define Web Routes (Public & Admin with Middleware).

### 5. Views & Frontend
*   [ ] **Layouts:** `public-layout` (Navbar, Footer) and `admin-layout` (Sidebar, Header).
*   [ ] **Home Page:** Hero, Services Snippet, Testimonials, Blog Snippet, Contact Snippet.
*   [ ] **About Page:** Motivation, Founders.
*   [ ] **Menu Page:** List of menu, Aesthetic with add to cart button.
*   [ ] **Contact Page:** Info, Socials, Form.
*   [ ] **Blog Pages:** Grid Index, Single Post View.
*   [ ] **Admin Pages:** Login, Dashboard, Post List, Create/Edit Post (TinyMCE integration).

### 6. Styling & Polish
*   [ ] Apply custom color palette in `tailwind.config.js`.
*   [ ] Add animations (fade-in, hover effects).
*   [ ] Ensure responsive design.