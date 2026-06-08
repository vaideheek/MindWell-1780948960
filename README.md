# MindWell — Responsive Student Mental Wellness Platform

[![Platform](https://img.shields.io/badge/platform-PHP%20%7C%20MySQL%20%7C%20Bootstrap-8A2BE2.svg)](https://github.com/vaideheek/MindWell-1780948960)
[![Accessibility](https://img.shields.io/badge/accessibility-WCAG%202.1%20AA%20Compliant-green.svg)](#-accessibility--inclusive-design)
[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

**MindWell** is a calm, accessible, and research-driven mental wellness platform designed to support university students. Built with a focus on web accessibility standards (WCAG 2.1), content usability, and minimal cognitive load, the platform provides students with evidence-based cognitive-behavioral tools, curated crisis support resources, and a personalized wellness workspace.

*Developed as a master's thesis project, this repository showcases software engineering hygiene, user-centered product strategy, and accessibility-first web practices.*

---

## 📖 Table of Contents
* [Problem Statement](#-problem-statement)
* [The Solution](#-the-solution)
* [Core Features](#-core-features)
* [System Architecture](#-system-architecture)
* [Tech Stack & Rationale](#-tech-stack--rationale)
* [Screenshots](#-screenshots)
* [Installation & Local Setup](#-installation--local-setup)
* [Database Setup & DDL Schema](#-database-setup--ddl-schema)
* [Accessibility & Inclusive Design](#-accessibility--inclusive-design)
* [SEO & Discovery Performance](#-seo--discovery-performance)
* [Product Roadmap & Future Improvements](#-product-roadmap--future-improvements)

---

## 🧠 Problem Statement
University students face high rates of stress, anxiety, and sensory fatigue. While online mental wellness resources are plentiful, the digital solutions hosting them often suffer from three major design and engineering failures:
1. **Sensory & Cognitive Overload**: Cluttered interfaces, popups, and unstructured layouts overwhelm anxious users, increasing friction and abandonment rates.
2. **Accessibility Barriers**: Lack of support for keyboard-only navigation, screen-reader users, and low-vision individuals excludes vulnerable populations.
3. **Fragile Session Security & Navigation**: Insecure cookie handling, database credential leaks on runtime exceptions, and circular redirects disrupt trust.

---

## 💡 The Solution
MindWell resolves these pain points by prioritizing emotional design, technical safety, and compliance:
* **Cognitive Ease**: Minimalist UI with high margins, a soothing palette, and content structures using progressive disclosure (e.g., collapsibles and tabs).
* **Secure and Resilient Architecture**: Parameterized SQL execution to prevent injection, strict authentication gates, and silent server-side exception logging.
* **Empathetic Personalization**: Empowering users to scale typography, disable animations, and activate high-contrast or low-light dashboards to match their neurodivergent needs.

---

## ✨ Core Features

### 1. Personalized Habit & Streak Dashboard
* **User Value**: Promotes daily wellness habits and habit-streaks.
* **Technical Flow**: Computes check-in statistics dynamically from relational data, tracks user reading paths, and saves bookmark history.
* **Customization**: Offers a dedicated **Dark Mode** dashboard layout specifically designed to reduce optical strain for late-night viewing.

### 2. Dynamic Article Hub
* **User Value**: Scannable, peer-reviewed self-help guides on sleep, stress, and mindfulness.
* **Technical Flow**: Sanitized query mapping (e.g., `?p=article&slug=[val]`) fetches content from the database. It auto-generates article Table of Contents and dynamically estimates read times.

### 3. Accessible Crisis Directory
* **User Value**: Clean, direct access to emergency phone numbers and downloadable self-help PDFs.
* **Technical Flow**: Prominently highlights high-priority elements using visual styling systems.

### 4. Interactive Profile & Accessibility Controls
* **User Value**: User settings toggle custom layout features (like high-contrast mode, reduced motion, or dark mode dashboards).
* **Technical Flow**: Handles settings data via a strict `POST`-only endpoint, database constraints, and session updates.

---

## 🏗️ System Architecture

MindWell utilizes a **Front-Controller Architecture** where all inbound traffic is captured by `index.php`. This provides a single checkpoint for session management, routing validation, and authentication gates before dynamic pages are composed:

```mermaid
sequenceDiagram
    autonumber
    actor User as Client Browser
    participant Router as index.php (Front Controller)
    participant Auth as auth.php / Session Guard
    participant DB as MySQL Database (PDO)
    participant Page as pages/[requested].php
    participant Header as partials/header.php
    
    User->>Router: HTTP Request (GET ?p=dashboard)
    Router->>Auth: Verify Active Session State
    alt Unauthenticated
        Auth-->>User: Redirect to index.php?p=signin
    else Authenticated
        Router->>Page: ob_start() & Require view file
        Page->>DB: Query User Records & Settings (Prepared Statement)
        DB-->>Page: Return Record Array
        Page-->>Router: Store HTML Output Buffer in $pageContent
        Router->>Header: Require Layout Frame (Inject $extra_head / Metadata)
        Router-->>User: Flush Compiled HTML Response (Header + $pageContent + Footer)
    end
```

---

## 🛠️ Tech Stack & Rationale

| Component | Technology | Rationale |
| :--- | :--- | :--- |
| **Backend** | PHP 8.x | Provides rapid server-side templating without compilation overhead; runs natively on lightweight hosts. |
| **Database** | MySQL 8.x | Reliable relational mapping for user settings, profile data, and content lists; enforces reference integrity. |
| **Database Driver** | PDO (PHP Data Objects) | Standardizes connection instances, abstracts SQL execution, and supports parameterized execution to prevent SQL Injection. |
| **CSS System** | Bootstrap 5.3.3 / Custom CSS | Ensures modern layouts and responsive breakpoints while keeping styling lightweight and easily editable. |
| **JavaScript** | Vanilla ES6+ | Handles form validation, UI state toggles, and countdown resets without heavy third-party framework overhead. |

---

## 📸 Screenshots
*(Mockups below represent the interface layouts)*

| Desktop Homepage | User Dashboard | Articles Directory |
| :--- | :--- | :--- |
| ![Homepage Desktop](assets/images/screenshots/home.png) | ![Dashboard View](assets/images/screenshots/dashboard.png) | ![Articles Layout](assets/images/screenshots/articles.png) |

---

## 🚀 Installation & Local Setup

Deploy and test MindWell locally using **MAMP** (macOS) or **XAMPP** (Windows/Linux):

### 1. Project Directory Placement
Clone the repository directly into your local web server's document root (e.g., `htdocs` for MAMP/XAMPP):
```bash
cd /Applications/MAMP/htdocs
# For XAMPP Windows: cd C:\xampp\htdocs
git clone https://github.com/vaideheek/MindWell-1780948960.git mindwell
```

### 2. Configure Local Database Credentials
Navigate to the root folder, locate `config.php`, and verify that the database constants match your local server ports:
```php
const DBHOST = '127.0.0.1';
const DBPORT = 8889; // MAMP MySQL default (Use 3306 for XAMPP)
const DBNAME = 'mindwell';
const DBUSER = 'root';
const DBPASS = 'root';
```

### 3. Setup the Database
Execute the [DDL Script](#-database-setup--ddl-schema) in your database management UI (e.g., **phpMyAdmin** or terminal CLI) to create the schema and populate the articles table.

### 4. Open in Browser
Start your local servers and visit:
* MAMP Default: `http://localhost:8888/mindwell/`
* XAMPP Default: `http://localhost/mindwell/`

---

## 🗄️ Database Setup & DDL Schema

Use this SQL DDL script to create the relational database layout and insert initial seed data:

```sql
CREATE DATABASE IF NOT EXISTS `mindwell` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `mindwell`;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Articles Table
CREATE TABLE IF NOT EXISTS `articles` (
  `article_id` INT AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `title` VARCHAR(255) NOT NULL,
  `summary` TEXT DEFAULT NULL,
  `content` LONGTEXT NOT NULL,
  `topic` VARCHAR(50) DEFAULT 'General',
  `read_time` INT DEFAULT 5,
  `image_url` VARCHAR(255) DEFAULT NULL,
  `author_id` INT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `published_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  FOREIGN KEY (`author_id`) REFERENCES `users`(`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 3. User Settings (Personalization & Accessibility)
CREATE TABLE IF NOT EXISTS `user_settings` (
  `setting_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL UNIQUE,
  `weekly_tips` TINYINT(1) DEFAULT 0,
  `article_reminders` TINYINT(1) DEFAULT 0,
  `show_saved_items` TINYINT(1) DEFAULT 1,
  `font_size` INT DEFAULT 16,
  `reduce_motion` TINYINT(1) DEFAULT 0,
  `high_contrast` TINYINT(1) DEFAULT 0,
  `dark_mode` TINYINT(1) DEFAULT 0,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Saved Articles Association
CREATE TABLE IF NOT EXISTS `saved_articles` (
  `user_id` INT NOT NULL,
  `article_id` INT NOT NULL,
  PRIMARY KEY (`user_id`, `article_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
  FOREIGN KEY (`article_id`) REFERENCES `articles`(`article_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- --- INITIAL SEED DATA ---
INSERT INTO `users` (`user_id`, `full_name`, `email`, `password_hash`) 
VALUES (1, 'Vaidehee Kore', 'author@mindwell.com', '$2y$10$UvT70GjNrc0qj3p1M07b/.f2rU44zN0ToxG5r2X402n21f8a2t9fG');

INSERT INTO `articles` (`slug`, `title`, `summary`, `content`, `topic`, `read_time`, `image_url`, `author_id`)
VALUES 
('managing-stress-in-daily-life', 'Managing Stress in Daily Life', 'Simple, actionable strategies to reduce everyday tension.', '<h5>Understanding Stressors</h5><p>Stress is a natural physiological response. The key is to manage it using proactive techniques...</p>', 'Stress Relief', 5, 'assets/images/anxiety1.jpg', 1),
('coping-with-anxiety', 'Coping with Anxiety', 'How to reframe anxious thoughts and practice mindfulness.', '<h5>Reframing Thoughts</h5><p>Anxiety often arises from unhelpful thought patterns. Cognitive labeling and grounding exercises can help...</p>', 'Mindfulness', 6, 'assets/images/anxiety2.jpg', 1);
```

---

## ♿ Accessibility & Inclusive Design

MindWell is designed to comply with **WCAG 2.1 AA** standards to ensure all students can navigate the site:
* **Skip to Content Anchor**: Hidden, keyboard-focusable layout anchor (`href="#main"`) allows keyboard and screen-reader users to skip main navigation loops.
* **Layout Structure**: Strictly maintains a single, clear `<main>` wrapper and nested section layouts, resolving overlapping markup.
* **Dynamic Control Toggles**: User dashboard updates apply custom accessibility settings:
  * **Reduced Motion**: Disables styling keyframe animations and transition timers.
  * **High Contrast**: Enforces strict dark-and-light color boundaries for low-vision reading.
  * **Typography Scaling**: Dynamically adjusts layout root `rem` variables to support reading comfort.

---

## 🔍 SEO & Discovery Performance

Optimized to align with search engine visibility indexing:
* **JSON-LD Schema**: Automatically injects dynamic Google schema configurations into reading headers, providing support for rich Google card snippets:
  * `Article` Schema: Exports headline, author name, date published, and category.
  * `BreadcrumbList` Schema: Documents navigation paths to clarify page hierarchies.
* **Canonical URL Tags**: Generates canonical links programmatically to avoid multi-route duplicate indexing issues.
* **Crawl Directives**: Employs a custom `robots.txt` that protects private routes (e.g., `Disallow: /?p=dashboard`) and links directly to `sitemap.xml`.

---

## 🔮 Product Roadmap & Future Improvements

To transition the prototype into a production-grade service, the following roadmaps are proposed:

```
Difficulty (H) |  [Service Worker]             [Real-time Search]
               |  (Offline Reading)            (API Filter Hub)
               |
Difficulty (L) |                               [Diagnostic Quiz]
               |                               (Self-Reflection Tool)
               +-------------------------------------------------------
                                  Business/User Value (High)
```

1. **Self-Guided Assessment Quiz (PM Priority)**: Add a simple self-check widget to suggest database articles based on a user's current self-reported mood.
2. **Real-time API Search & Filter (Engineering Priority)**: Build an asynchronous search API endpoint using AJAX/Fetch to query databases instantly without page reloads.
3. **PWA Offline Reading Support (Strategic Value)**: Set up Service Workers to cache database articles locally, allowing students to access mindfulness techniques even when offline.
