# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Running the site

This is a hand-written PHP site served via XAMPP. Start Apache from the XAMPP control panel and visit `http://localhost/Navaacharan/`. **There is no build step** — CSS and JS are authored by hand and edited directly.

## Design

Editorial / "Anthropic-style" look: warm ivory pages (`--ivory: #F7F4EE`) with a few dramatic near-black sections (`--black: #16130F`) for the hero, CTA bands and footer. One restrained warm **clay** accent (`--clay: #C05E3B`). The whole site uses **one typeface, Inter** (variable: weight, italic, optical size — large headlines automatically use its Display cut), loaded from Google Fonts in [head.php](head.php) and referenced via the single `--font` token. Don't add a second font; for emphasis in headlines use `<em class="accent-i">` (Inter italic). All design tokens live as CSS custom properties at the top of [css/main.css](css/main.css); change colours, fonts, spacing and radius there.

## Architecture

### PHP includes pattern
Every page is a thin PHP file that sets a few variables, then includes three shared partials:

```php
<?php
$page_title       = '…';   // <title> + OG title
$page_description = '…';   // meta + OG description
$page_slug        = 'home'; // marks the active nav link: home|about|services|cybersecurity|industries|contact
include 'head.php';        // <!DOCTYPE>, <head> (meta/fonts/CSS), opening <body>
include 'header.php';      // fixed navbar + mobile panel
?>
<!-- page-specific sections here -->
<?php include 'footer.php'; ?>  // footer + <script> + closing </body></html>
```

- [head.php](head.php) — full document head. Reads `$page_title` / `$page_description` / `$page_slug`. `$base` is defined here (derived from `dirname($_SERVER['SCRIPT_NAME'])`, so it auto-adapts to a subfolder like `/Navaacharan` locally or `` at the production web root) and reused by header/footer for asset/link URLs.
- [header.php](header.php) — nav links live in the `$nav` array; the logo is `images/logo.png` (the "NAVAACHARAN / by Systematrix." lockup), used in the header, mobile panel and footer. Active link is set from `$page_slug`.
- [footer.php](footer.php) — dark footer, contact details, loads `js/main.js`, closes the document.
- [cyber-services.php](cyber-services.php) — `return`s the 8 cybersecurity services (slug, title, short label, one-liner, detail copy, "what's included"). Pages load it with `$cyber_services = require 'cyber-services.php';` — used by `cybersecurity.php` (cards + detail blocks), `services.php` (summary cards). Edit service copy here, not in the pages.

### Styles — `css/main.css`
The **only** stylesheet. Single hand-written file, organised top-to-bottom: tokens → reset → typography → layout → components (header, hero, cards, steps, pillars, timeline, tech stack, contact form, footer) → reveal animations → utilities. No SASS, no Gulp, no vendor CSS.

### JS — `js/main.js`
Vanilla, no dependencies. Handles: hero load reveal (`body.loaded`), sticky-header solid state on scroll, mobile nav toggle, `IntersectionObserver` scroll reveals for `[data-reveal]` elements, and the contact-form AJAX submit. All animation respects `prefers-reduced-motion`.

### Animations
- Add `data-reveal` (optionally `data-reveal-delay="1..4"`) to any element to fade-and-rise it into view on scroll.
- The hero headline uses `.reveal-line > span` for a staggered load reveal.
- Dark/light section rhythm is set with `.section--dark` / `.section--alt` classes. `.section--dark` is reserved for cybersecurity content; everything else alternates ivory / `.section--alt`. Cybersecurity is presented as an established discipline — don't frame it as new (no "New" badges or launch announcements).

### Pages
| File | Route | Nav slug |
|------|-------|----------|
| `index.php` | Home | `home` |
| `who-we-are.php` | About | `about` |
| `services.php` | Services (+ cybersecurity summary, tech stack) | `services` |
| `cybersecurity.php` | Cybersecurity landing page (services, detail blocks, FAQs) | `cybersecurity` |
| `industries.php` | Industries / sectors (+ security line per sector) | `industries` |
| `contact.php` | Contact details (email, phone, office) — no form | `contact` |

### Contact form / email (currently unused)
The contact form was removed from [contact.php](contact.php); the page now lists email, phone and office only. The backend is kept in case the form returns: a `<form data-contact>` posts fields `name, email, phone, subject, service, comment` to [email-templates/contact-form.php](email-templates/contact-form.php), which sends via PHP `mail()` to `info@navaacharan.com` and returns JSON `{alert, message}`. `js/main.js` submits via `fetch` and renders the response inline in `.form__status`. Actual delivery depends on the local `mail()`/SMTP configuration.

### Assets
- `images/favicon-package/` — navy "N" mark: `favicon.svg`, `favicon.ico` (16/32/48), `favicon-16/32/48/512.png`, `apple-touch-icon.png` (180, full-bleed). Linked from [head.php](head.php) with a `?v=` cache-buster (`$icon_ver`, the mtime of `favicon.svg`).
- `images/logo.png` — transparent two-line logo lockup (1019×168, ~6:1). Cache-busted with `$logo_ver` in [head.php](head.php); display heights are set on `.brand__logo` in [css/main.css](css/main.css).
- `images/og.png` — 1200×630 social-share image referenced by the OG tags (add/replace as needed).
