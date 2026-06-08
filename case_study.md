# Case Study: MindWell — Accessible Student Mental Wellness Platform

## 1. Overview
**MindWell** is a research-driven, mobile-responsive web application designed to deliver calm, evidence-informed mental health resources to university students. Built utilizing a structured front-controller PHP architecture and a relational MySQL database, the platform prioritizes inclusive user experience, web accessibility (WCAG), and search engine optimization (SEO) to bridge the gap between digital utility and emotional comfort.

* **Project Duration**: 12 Weeks (Thesis & Prototype Implementation)
* **Target Audience**: University students experiencing academic stress and neurodivergent users requiring low cognitive load interfaces.
* **Core Technology Stack**: PHP 8.x, MySQL, Vanilla CSS3, Bootstrap 5.3.3, Vanilla JavaScript, PDO (PHP Data Objects).

---

## 2. Problem
University students suffer from elevated levels of academic stress, sleep disruption, and anxiety. While mental wellness advice is abundant online, current platforms suffer from three core deficiencies:
1. **High Cognitive Load**: Cluttered layouts, busy navigation bars, and dense texts increase the user's sensory strain.
2. **Poor Accessibility (A11y)**: Most platforms fail WCAG keyboard-navigation and color-contrast compliance, excluding visually and motor-impaired users.
3. **Broken User Paths**: Unstructured authentication sequences, dead endpoints, and complex routing systems increase user drop-off rates.

---

## 3. Goal
The primary objective of this project was to engineer a clean, functional web application that makes self-guided stress management actionable. The target metrics were:
* **System Stability**: 100% stable routing flow with authenticated state guards.
* **Low Sensory Friction**: A minimalist interface achieving AAA/AA contrast ratings.
* **Technical Quality**: Prepared database queries, secure session control, and zero structural DOM errors.
* **Discoverability**: Search engine optimized routes with structured data schemas for Google indexing.

---

## 4. My Role
As the **Lead Software Engineer & Product Designer**, I owned the end-to-end lifecycle of the prototype:
* **Database & Architecture Design**: Designed the relational schema and coded the routing architecture.
* **Frontend Development**: Implemented the custom design system, responsive structures, and accessibility states.
* **Security & Optimization**: Refactored vulnerable query components, secured auth sessions, and integrated JSON-LD schema metadata.

---

## 5. Research & Planning
The development strategy was grounded in **Emotional Design** and **User Centered Design (UCD)** methodologies:
* **Cognitive Load Analysis**: Researched color psychology to establish a soft-palette styling system (featuring muted greens and warm brand alerts).
* **Technical Constraints Mapping**: Opted for a lightweight front-controller architecture over complex frameworks to maximize page load speeds and simplify local host deployment (MAMP/XAMPP).
* **Data Flow Architecture**:
  ```
  [User Action] ---> [index.php (Router & Auth Gate)] ---> [MySQL Database (PDO)]
                              |
                              +---> [Dynamic Page Rendering (Buffered HTML)]
                              |
                              +---> [Unified Header / Footer Layout wrapper]
  ```

---

## 6. Design Decisions
* **Visual Hierarchy**: Isolated high-alert prompts (e.g., "Need Urgent Help?") using contrasting red callout containers, keeping regular reading options in soft, neutral grid structures.
* **Sensory Adaptability**: Designed a dedicated low-contrast **Dark Mode** dashboard to assist users suffering from sensory overload or reading late at night.
* **Progressive Disclosure**: Employed collapsible FAQ panels and grid filters to prevent information density overload.

---

## 7. Technical Implementation
* **Unified Front-Controller**: Built single-entry routing in `index.php`, sanitizing the `?p=` parameter against a strict whitelist of allowed pages.
* **Personalized Workspace**: Developed a secure dashboard displaying habit streaks, user-profile metrics, and saved articles.
* **Dynamic Article Hydration**: Structured dynamic reading pathways utilizing clean URL slug queries (e.g., `?p=article&slug=coping-with-anxiety`) pulling rich formatted text directly from MySQL.
* **Settings Persistency Flow**:
  * Form submissions on `?p=settings` are securely validation-checked via a POST-only gate.
  * Settings are updated or inserted dynamically in the `user_settings` table via `INSERT ... ON DUPLICATE KEY UPDATE` equivalents using parameterized SQL.

---

## 8. Accessibility Features
* **Skip to Main Content Link**: Embedded a visually hidden, keyboard-focusable anchor (`href="#main"`) at the top of the viewport to allow screen-reader users to skip main navigation menus.
* **Semantic Heading Hierarchy**: Ensured logical heading structures across all views, eliminating nested `<main>` tags and duplicate `<h1>` headers.
* **Responsive Interactions**: Disabled interactive elements like coming-soon newsletter forms dynamically, updating screen-reader announcements to prevent input confusion.

---

## 9. SEO & Digital Marketing Features
* **JSON-LD Schema Integration**: Programmatically injected schema metadata arrays into the document `<head>` representing `Article` and `BreadcrumbList` formats for rich Google search snippet cards.
* **Canonical Anchoring**: Injected `<link rel="canonical">` coordinates to prevent search engines from penalizing duplicate route structures.
* **Crawl Optimization**: Updated `robots.txt` paths to map query-parameters (e.g., `Disallow: /?p=dashboard`) and directed crawlers to the centralized `sitemap.xml`.

---

## 10. Challenges & Solutions

### Challenge 1: Infinite Redirection and Auth Session Warnings
* *Issue*: Users faced duplicate `session_start()` warnings and infinite loops when trying to access authenticated pages.
* *Solution*: Unified the session checks in `index.php` and the auth gates. Re-organized the execution stack so session validation, header redirects, and exit sequences execute before any HTML output buffer starts.

### Challenge 2: Fragile Settings Saves and Parameter Leaks
* *Issue*: Form data was failing to update, and SQL errors were printed to the user screen, exposing table names.
* *Solution*: Re-engineered `settings_save.php` to accept only `POST` requests and route exceptions to PHP error logs, rendering a clean status message on the user's dashboard.

---

## 11. Results
* **Performance & SEO**: Achieved excellent Lighthouse performance and SEO scores due to clean semantic code and schema tagging.
* **Accessibility**: wave.webaim.org checks confirmed zero critical contrast or structural errors across main reading flows.
* **Stability**: Passed all black-box auth test paths, showing zero broken routing loops or session leaks.

---

## 12. Future Improvements
* **Advanced Search Filters**: Integrate client-side reactive queries for real-time article filtering.
* **Personalized Assessment Logic**: Build client-side diagnostic questionnaires to automatically suggest relevant articles.
* **Offline Access**: Implement service workers to allow offline article reading.
