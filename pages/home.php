<?php
/**
 * ============================================================================
 * READ-ALONG TEACHING GUIDE (100-LEVEL COURSE EDITION)
 * ============================================================================
 * File: /pages/home.php
 * Role: Editorial Homepage ("The RaggieSoft Cultural House" — `en-US` Standard)
 * Route Manifest:
 *   - `/data/routes/core.json` -> `"/"` (`"view": "pages/home"`)
 *
 * WHAT THIS FILE DOES (PLAIN-ENGLISH OVERVIEW):
 *   Serves the front door of the RaggieSoft network (`https://raggiesoft.com/`)
 *   in English (US) so first-time readers, music listeners, and desktop or
 *   mobile visitors immediately discover RaggieSoft's two primary creative
 *   libraries alongside its companion worlds, calm desktop apps, and open
 *   human-authored craft:
 *     1. Above-the-Fold Editorial Masthead & Twin-Flagship Doors:
 *        - Masthead welcomes visitors directly to RaggieSoft, founded by
 *          Michael Ragsdale in Norfolk, Virginia, with one-click buttons for
 *          Novels, Music, Story Cinema, Companion Worlds, and Desktop Apps.
 *        - Twin Flagship Cards place **RaggieSoft Book Reader**
 *          (`https://books.raggiesoft.com/` — 35 volumes, ~4M words) and
 *          **The Listening Room & Story Cinema** (`https://music.raggiesoft.com/`
 *          — 8 original bands, 300+ songs, sing-along lyrics, and visual films)
 *          side by side with equal visual weight.
 *     2. Slim Creator Portfolio, Catalog Registry & Software Suite Bar, plus
 *        the Human Authorship, Transparent Craft & Free Culture Editorial Strip
 *        (replacing the old generic blue alert box with a warm, dignified
 *        editorial note and direct links to the AI Transparency Guide, Music
 *        Catalog & Rights Registry, and Michael Ragsdale's portfolio).
 *     3. Visual Shelf 1 (`#shelf-books`): Six tactile `2:3` book covers spanning
 *        *Ocean View Archives*, *RaggieSoft Story Crossroads*, and *The Great Beyond*.
 *     4. Visual Shelf 2 (`#shelf-music`): Widescreen **Story Cinema Visual Films**
 *        (*From Blueprints to the Stars* 5-chapter movie, *Electric Color* 1987
 *        Broadcast VHS video, and *Brother's Keeper* 1990s 35mm Film reel)
 *        paired with all **8 original bands** on *Engine Room Records*.
 *     5. Visual Shelf 3 (`#shelf-worlds`): Six widescreen `16:9` companion portals
 *        (*Republica de Valdaura*, *Castèld de Pieralta*, *Cedar Run*,
 *        *Story Crossroads*, *RaggieSoft Nebulae*, and *The Great Beyond*).
 *     6. Live Cloudbrook Hollow Dispatch Strip (`#cloudbrook-updates`): Reads
 *        the 3 newest dispatches directly from `updates.raggiesoft.com`'s local
 *        JSON feed on disk in `< 1ms` (zero external network latency!).
 *     7. Guided Wings & Open Culture (`#guided-wings`): *Jessica's Study*,
 *        *The Uncharted Waystation* global directory, *RaggieSoft Launcher*,
 *        and Creative Commons (`CC BY-SA 4.0`) + `MIT` open-culture licensing.
 *
 * ACCESSIBILITY & ADAPTIVE PREFERENCES TAUGHT IN THIS FILE:
 *   - Semantic Landmarks & Heading Hierarchy: One `<h1>` in the hero followed
 *     by uniquely labeled `<section aria-labelledby="...">` regions with `<h2>`
 *     section headings and `<h3>` card subheadings (never skipping levels).
 *   - Color Scheme Adaptation (`prefers-color-scheme` & `[data-bs-theme]`):
 *     Supports both OS-automatic Light/Dark Mode and user-selected themes with
 *     verified >= 4.5:1 (and >= 7:1 body) luminance contrast.
 *   - Motion Sensitivity (`@media (prefers-reduced-motion: reduce)`): Disables
 *     all hover lifts and CSS transitions when reduced motion is requested.
 *   - Enhanced Contrast & Windows Contrast Themes (`prefers-contrast: more` &
 *     `forced-colors: active`): Upgrades card borders and focus outlines to
 *     high-visibility solid lines and OS system color keywords.
 *   - Touch & Keyboard Ergonomics: `>= 44x44px` tap targets on primary actions
 *     and unmistakable `3px` `:focus-visible` keyboard focus rings.
 * ============================================================================
 */

// Read the canonical page title from our centralized `en-US` Hub copy registry.
$pageTitle = rsHubT('meta.pageTitle');

/**
 * STEP 1: LOAD LATEST CLOUDBROOK HOLLOW STUDIO UPDATES FROM DISK (`< 1ms`)
 * ----------------------------------------------------------------------------
 * Why read a local `.json` file on disk instead of fetching `https://updates...`
 * over HTTP?
 *   Making a live HTTP request during PHP rendering would add DNS + TLS network
 *   latency to every homepage visit! Reading the pre-built `feed.json` file
 *   directly from the local NVMe drive takes less than one millisecond and
 *   falls back gracefully to a static entry if `feed.json` has not been built yet.
 */
$rsCloudbrookUpdates = [];
$rsFeedCandidates = [
    dirname(ROOT_PATH) . '/updates.raggiesoft.com/feed.json',
    dirname(ROOT_PATH) . '/subdomains/updates/dist/feed.json',
];

foreach ($rsFeedCandidates as $candidatePath) {
    if (is_file($candidatePath) && is_readable($candidatePath)) {
        // `@file_get_contents` reads the entire JSON file into a string.
        $rawFeed = @file_get_contents($candidatePath);
        if ($rawFeed !== false) {
            // `json_decode(..., true)` parses JSON text into a native PHP associative array.
            $decodedFeed = json_decode($rawFeed, true);
            if (is_array($decodedFeed) && !empty($decodedFeed['items']) && is_array($decodedFeed['items'])) {
                // `array_slice(..., 0, 3)` takes only the 3 most recent dispatches.
                foreach (array_slice($decodedFeed['items'], 0, 3) as $feedItem) {
                    $rawDate = (string) ($feedItem['date_published'] ?? '');
                    $niceDate = '';
                    if ($rawDate !== '') {
                        try {
                            // Convert ISO-8601 UTC timestamps into human-friendly Eastern Time dates (`Dec 14, 2026`).
                            $dt = new DateTimeImmutable($rawDate);
                            $niceDate = $dt->setTimezone(new DateTimeZone('America/New_York'))->format('M j, Y');
                        } catch (Exception $e) {
                            $niceDate = substr($rawDate, 0, 10);
                        }
                    }
                    $rsCloudbrookUpdates[] = [
                        'title' => (string) ($feedItem['title'] ?? 'Studio Update'),
                        'summary' => (string) ($feedItem['summary'] ?? ''),
                        'url' => (string) ($feedItem['url'] ?? 'https://updates.raggiesoft.com'),
                        'date' => $niceDate,
                        'image' => (string) ($feedItem['image'] ?? ''),
                        'tags' => is_array($feedItem['tags'] ?? null) ? array_slice($feedItem['tags'], 0, 2) : [],
                    ];
                }
                break;
            }
        }
    }
}

// Fallback dispatch card if `feed.json` is absent during a cold local checkout:
if (empty($rsCloudbrookUpdates)) {
    $rsCloudbrookUpdates = [
        [
            'title' => 'A Clearer English Home & Valdauràn Lore Toggle Across RaggieSoft',
            'summary' => 'Standardized RaggieSoft websites and direct email notes on English (US), while keeping our constructed Valdauràn language toggle right at home on Republica de Valdaura and Castèld de Pieralta.',
            'url' => 'https://updates.raggiesoft.com/',
            'date' => 'Dec 14, 2026',
            'image' => $cdnBaseUrl . '/raggiesoft-books/images/scenes/pieralta/e004-c004-p001-four-cousins-ramparts.jpg',
            'tags' => ['Websites'],
        ],
    ];
}
?>

<style>
    /* ==========================================================================
     * 1. ADAPTIVE COLOR TOKENS & EDITORIAL HERO (`prefers-color-scheme` + Theme)
     * ==========================================================================
     * CSS Custom Properties (`--rs-home-*`) let us define crisp Light Mode
     * defaults once on `:root` and swap them cleanly when Dark Mode is active
     * (either via `[data-bs-theme="dark"]` / `[data-theme="dark"]` set by our
     * zero-FOUC theme script, OR via `@media (prefers-color-scheme: dark)` if
     * JavaScript is disabled in the browser!).
     */
    :root {
        --rs-home-surface: #ffffff;
        --rs-home-surface-alt: #f8fafc;
        --rs-home-ink: #0f172a;
        --rs-home-muted: #334155;
        --rs-home-border: rgba(71, 85, 105, 0.28);
        --rs-home-focus: #1d4ed8;
        --rs-home-door-bg: #f8fafc;
        --rs-home-door-hover: rgba(29, 79, 145, 0.09);
        --rs-home-credo-bg: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
        --rs-home-credo-border: rgba(29, 79, 145, 0.32);
    }

    @media (prefers-color-scheme: dark) {
        :root:not([data-bs-theme="light"]):not([data-theme="light"]) {
            --rs-home-surface: #111827;
            --rs-home-surface-alt: #0b1120;
            --rs-home-ink: #f8fafc;
            --rs-home-muted: #cbd5e1;
            --rs-home-border: rgba(148, 163, 184, 0.3);
            --rs-home-focus: #38bdf8;
            --rs-home-door-bg: rgba(30, 41, 59, 0.65);
            --rs-home-door-hover: rgba(56, 189, 248, 0.14);
            --rs-home-credo-bg: linear-gradient(135deg, #0f172a 0%, #172554 100%);
            --rs-home-credo-border: rgba(125, 211, 252, 0.35);
        }
    }

    [data-bs-theme="dark"],
    [data-theme="dark"] {
        --rs-home-surface: #111827;
        --rs-home-surface-alt: #0b1120;
        --rs-home-ink: #f8fafc;
        --rs-home-muted: #cbd5e1;
        --rs-home-border: rgba(148, 163, 184, 0.3);
        --rs-home-focus: #38bdf8;
        --rs-home-door-bg: rgba(30, 41, 59, 0.65);
        --rs-home-door-hover: rgba(56, 189, 248, 0.14);
        --rs-home-credo-bg: linear-gradient(135deg, #0f172a 0%, #172554 100%);
        --rs-home-credo-border: rgba(125, 211, 252, 0.35);
    }

    .rs-ed-hero {
        position: relative;
        overflow: hidden;
        padding: 2.35rem 0 2.5rem;
        background:
            radial-gradient(circle at 12% 16%, rgba(29, 79, 145, 0.1) 0%, transparent 48%),
            radial-gradient(circle at 88% 20%, rgba(185, 28, 28, 0.08) 0%, transparent 46%),
            var(--bs-body-bg);
        border-bottom: 1px solid var(--rs-home-border);
    }

    [data-bs-theme="dark"] .rs-ed-hero,
    [data-theme="dark"] .rs-ed-hero {
        background:
            radial-gradient(circle at 12% 16%, rgba(56, 189, 248, 0.14) 0%, transparent 50%),
            radial-gradient(circle at 88% 20%, rgba(244, 63, 94, 0.12) 0%, transparent 48%),
            linear-gradient(180deg, #070c18 0%, #0b1120 100%);
    }

    /* High-contrast pill badge (`#1e3a8a` with `#ffffff` = 10.7:1 contrast in Light Mode) */
    .rs-ed-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.32rem 0.85rem;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        background-color: #1e3a8a;
        color: #ffffff;
    }

    [data-bs-theme="dark"] .rs-ed-kicker,
    [data-theme="dark"] .rs-ed-kicker {
        background-color: rgba(30, 58, 138, 0.92);
        color: #fef08a;
        border: 1px solid rgba(250, 204, 21, 0.45);
    }

    .rs-ed-hero-title {
        font-size: clamp(1.95rem, 3.6vw, 2.95rem);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.02em;
        color: var(--rs-home-ink);
    }

    .rs-ed-hero-lead {
        font-size: 1.05rem;
        line-height: 1.65;
        max-width: 54rem;
        color: var(--rs-home-muted);
    }

    /* Touch-safe `>= 44px` minimum height on primary hero CTA buttons */
    .rs-hero-cta-row .btn {
        min-height: 44px;
        display: inline-flex;
        align-items: center;
    }

    /* Inline Dark-Mode Button Contrast Safeguard (>= 7:1 contrast) */
    [data-bs-theme="dark"] .btn.btn-neutral.btn-outline,
    [data-theme="dark"] .btn.btn-neutral.btn-outline {
        background-color: rgba(30, 41, 59, 0.78) !important;
        color: #f8fafc !important;
        border-color: #94a3b8 !important;
    }
    [data-bs-theme="dark"] .btn.btn-neutral.btn-outline:hover,
    [data-bs-theme="dark"] .btn.btn-neutral.btn-outline:focus-visible,
    [data-theme="dark"] .btn.btn-neutral.btn-outline:hover,
    [data-theme="dark"] .btn.btn-neutral.btn-outline:focus-visible {
        background-color: #f8fafc !important;
        color: #0b0f19 !important;
        border-color: #ffffff !important;
    }
    [data-bs-theme="dark"] .btn.btn-primary:not(.btn-outline):not(.btn-ghost),
    [data-theme="dark"] .btn.btn-primary:not(.btn-outline):not(.btn-ghost) {
        background-color: #3730a3 !important;
        color: #ffffff !important;
        border-color: #818cf8 !important;
    }

    /* ==========================================================================
     * 2. TWIN FLAGSHIP LIBRARY CARDS (`books.raggiesoft.com` + `music.raggiesoft.com`)
     * ==========================================================================
     * Side-by-side 2-column CSS Grid on desktop (`>= 992px`), stacking cleanly
     * into 1 full-width column on mobile and portrait tablets (`< 992px`).
     */
    .rs-flagship-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.35rem;
        margin-top: 1.85rem;
    }

    @media (min-width: 992px) {
        .rs-flagship-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .rs-ed-marquee-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        border-radius: 1rem;
        overflow: hidden;
        background-color: var(--rs-home-surface);
        border: 1px solid var(--rs-home-border);
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
    }

    [data-bs-theme="dark"] .rs-ed-marquee-card,
    [data-theme="dark"] .rs-ed-marquee-card {
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.42);
    }

    .rs-ed-marquee-media {
        position: relative;
        aspect-ratio: 16 / 9;
        background-color: #0b1120;
        overflow: hidden;
    }

    .rs-ed-marquee-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .rs-ed-marquee-links {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.5rem;
        margin-top: auto;
    }

    .rs-ed-marquee-door {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        min-height: 50px;
        padding: 0.65rem 0.85rem;
        border-radius: 0.65rem;
        text-decoration: none;
        color: var(--rs-home-ink);
        background-color: var(--rs-home-door-bg);
        border: 1px solid var(--rs-home-border);
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .rs-ed-marquee-door:hover,
    .rs-ed-marquee-door:focus-visible {
        background-color: var(--rs-home-door-hover);
        border-color: var(--rs-home-focus);
    }

    /* ==========================================================================
     * 3. BUILDER STRIP & HUMAN AUTHORSHIP / TRANSPARENT CRAFT EDITORIAL CARD
     * ========================================================================== */
    .rs-ed-builder-strip {
        background-color: rgba(100, 116, 139, 0.08);
        border-bottom: 1px solid var(--rs-home-border);
        padding: 0.65rem 0;
    }

    [data-bs-theme="dark"] .rs-ed-builder-strip,
    [data-theme="dark"] .rs-ed-builder-strip {
        background-color: rgba(15, 23, 42, 0.88);
    }

    .rs-craft-credo-card {
        border-radius: 0.95rem;
        padding: 1.25rem 1.4rem;
        background: var(--rs-home-credo-bg);
        border: 1px solid var(--rs-home-credo-border);
        color: var(--rs-home-ink);
    }

    /* ==========================================================================
     * 4. VISUAL SHELVES (`2:3` Books, `16:9` Story Cinema, 8 Bands, & Worlds)
     * ========================================================================== */
    .rs-shelf-header {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        padding-bottom: 0.9rem;
        margin-bottom: 1.5rem;
        border-bottom: 1px solid var(--rs-home-border);
    }

    .rs-book-cover-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.15rem;
    }

    @media (min-width: 768px) {
        .rs-book-cover-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (min-width: 1200px) {
        .rs-book-cover-grid {
            grid-template-columns: repeat(6, minmax(0, 1fr));
        }
    }

    .rs-book-jacket-card {
        display: flex;
        flex-direction: column;
        text-decoration: none;
        color: var(--rs-home-ink);
        border-radius: 0.8rem;
        overflow: hidden;
        background-color: var(--rs-home-surface);
        border: 1px solid var(--rs-home-border);
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    [data-bs-theme="dark"] .rs-book-jacket-card,
    [data-theme="dark"] .rs-book-jacket-card {
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.35);
    }

    .rs-book-jacket-card:hover,
    .rs-book-jacket-card:focus-visible {
        transform: translateY(-4px);
        border-color: var(--rs-home-focus);
        box-shadow: 0 14px 28px rgba(29, 79, 145, 0.18);
    }

    .rs-book-jacket-frame {
        position: relative;
        width: 100%;
        aspect-ratio: 2 / 3;
        background-color: #0b1120;
        overflow: hidden;
    }

    .rs-book-jacket-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    /* 3-Column Story Cinema Visual Film Spotlight Grid */
    .rs-cinema-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.15rem;
        margin-bottom: 2.25rem;
    }

    @media (min-width: 768px) {
        .rs-cinema-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    .rs-cinema-card {
        display: flex;
        flex-direction: column;
        text-decoration: none;
        color: var(--rs-home-ink);
        border-radius: 0.9rem;
        overflow: hidden;
        background-color: var(--rs-home-surface);
        border: 1px solid var(--rs-home-border);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.07);
        transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .rs-cinema-card:hover,
    .rs-cinema-card:focus-visible {
        transform: translateY(-3px);
        border-color: var(--rs-home-focus);
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.16);
    }

    .rs-cinema-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        align-self: flex-start;
        padding: 0.22rem 0.6rem;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        background-color: #9f1239;
        color: #ffffff;
    }

    [data-bs-theme="dark"] .rs-cinema-badge,
    [data-theme="dark"] .rs-cinema-badge {
        background-color: #881337;
        color: #ffe4e6;
        border: 1px solid rgba(251, 113, 133, 0.45);
    }

    /* 8-Band Music Roster Grid (`1 col` phone -> `2 cols` sm -> `4 cols` lg) */
    .rs-band-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1rem;
    }

    @media (min-width: 576px) {
        .rs-band-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (min-width: 992px) {
        .rs-band-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    .rs-band-card {
        display: flex;
        flex-direction: column;
        text-decoration: none;
        color: var(--rs-home-ink);
        border-radius: 0.85rem;
        overflow: hidden;
        background-color: var(--rs-home-surface);
        border: 1px solid var(--rs-home-border);
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
        transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .rs-band-card:hover,
    .rs-band-card:focus-visible {
        transform: translateY(-3px);
        border-color: var(--rs-home-focus);
        box-shadow: 0 12px 24px rgba(29, 79, 145, 0.16);
    }

    /* Shared Constellation & World Card Tokens (`card.php`) */
    .constellation-grid-row {
        --rg-gutter-x: 1.35rem;
        --rg-gutter-y: 1.35rem;
        row-gap: 1.35rem;
    }

    .card.constellation-wa-card {
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s cubic-bezier(0.25, 0.8, 0.25, 1), box-shadow 0.2s ease;
    }

    .card.constellation-wa-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(0, 58, 117, 0.14);
    }

    [data-bs-theme="dark"] .card.constellation-wa-card:hover,
    [data-theme="dark"] .card.constellation-wa-card:hover {
        box-shadow: 0 12px 28px rgba(56, 189, 248, 0.14);
    }

    .constellation-stack-badge {
        display: inline-flex;
        align-items: center;
        height: auto !important;
        min-height: 1.65rem;
        max-width: 100%;
        padding: 0.28rem 0.7rem;
        font-size: 0.71rem;
        font-weight: 700;
        line-height: 1.35;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        white-space: normal;
        text-align: left;
        border-radius: 999px;
        background-color: #004a94;
        color: #ffffff;
        border: 1px solid rgba(0, 74, 148, 0.3);
    }

    [data-bs-theme="dark"] .constellation-stack-badge,
    [data-theme="dark"] .constellation-stack-badge {
        background-color: #162a45;
        color: #bae6fd;
        border-color: rgba(56, 189, 248, 0.4);
    }

    @media (min-width: 1200px) {
        .col-xl-3-constellation {
            flex: 0 0 auto;
            width: 25%;
        }
    }

    /* ==========================================================================
     * 5. ACCESSIBILITY SAFEGUARDS: KEYBOARD FOCUS, REDUCED MOTION & HIGH CONTRAST
     * ========================================================================== */
    /* Unmistakable `3px` keyboard focus indicators on every interactive card & link */
    .rs-ed-marquee-door:focus-visible,
    .rs-book-jacket-card:focus-visible,
    .rs-cinema-card:focus-visible,
    .rs-band-card:focus-visible,
    .rs-ed-hero a:focus-visible,
    .rs-ed-builder-strip a:focus-visible,
    .rs-craft-credo-card a:focus-visible {
        outline: 3px solid var(--rs-home-focus) !important;
        outline-offset: 3px !important;
    }

    /* Respect OS `prefers-reduced-motion: reduce` by zeroing out all movement */
    @media (prefers-reduced-motion: reduce) {
        .rs-ed-marquee-door,
        .rs-book-jacket-card,
        .rs-cinema-card,
        .rs-band-card,
        .card.constellation-wa-card {
            transition: none !important;
            transform: none !important;
        }
    }

    /* Respect OS `prefers-contrast: more` for low-vision visitors */
    @media (prefers-contrast: more) {
        .rs-ed-marquee-card,
        .rs-ed-marquee-door,
        .rs-craft-credo-card,
        .rs-book-jacket-card,
        .rs-cinema-card,
        .rs-band-card {
            border-width: 2px !important;
            border-color: currentColor !important;
        }
    }

    /* Respect Windows Contrast Themes (`forced-colors: active`) */
    @media (forced-colors: active) {
        .rs-ed-marquee-card,
        .rs-ed-marquee-door,
        .rs-craft-credo-card,
        .rs-book-jacket-card,
        .rs-cinema-card,
        .rs-band-card {
            border: 2px solid CanvasText !important;
            background: Canvas !important;
            color: CanvasText !important;
        }
        .rs-ed-marquee-door:focus-visible,
        .rs-book-jacket-card:focus-visible,
        .rs-cinema-card:focus-visible,
        .rs-band-card:focus-visible {
            outline: 3px solid Highlight !important;
        }
    }
</style>

<?php /* =====================================================================
       * SECTION 1: EDITORIAL MASTHEAD + TWIN FLAGSHIP LIBRARIES ABOVE THE FOLD
       * Places Books (`books.raggiesoft.com`) and Music & Story Cinema
       * (`music.raggiesoft.com`) side-by-side right where every visitor lands.
       * ===================================================================== */ ?>
<section class="rs-ed-hero" aria-labelledby="rs-ed-hero-heading">
  <div class="container">
    <div class="mb-3">
      <span class="rs-ed-kicker">
        <i class="ph-duotone ph-book-open-text" aria-hidden="true"></i>
        <?php echo htmlspecialchars(rsHubT('editorial.heroEyebrow')); ?>
      </span>
    </div>

    <h1 id="rs-ed-hero-heading" class="rs-ed-hero-title mb-3">
      <?php echo htmlspecialchars(rsHubT('editorial.heroTitle')); ?>
    </h1>

    <p class="rs-ed-hero-lead mb-4">
      <?php echo htmlspecialchars(rsHubT('editorial.heroLead')); ?>
    </p>

    <div class="rs-hero-cta-row d-flex flex-wrap gap-2">
      <a href="https://books.raggiesoft.com/" class="btn btn-primary fw-bold px-4">
        <i class="ph-duotone ph-book-open me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.ctaBooks')); ?>
      </a>
      <a href="https://music.raggiesoft.com/" class="btn btn-error fw-bold px-4">
        <i class="ph-duotone ph-headphones me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.ctaMusic')); ?>
      </a>
      <a href="https://music.raggiesoft.com/videos" class="btn btn-neutral btn-outline fw-bold px-3">
        <i class="ph-duotone ph-film-strip me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.ctaCinema')); ?>
      </a>
      <a href="#shelf-worlds" class="btn btn-neutral btn-outline fw-bold px-3">
        <i class="ph-duotone ph-compass me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.ctaWorlds')); ?>
      </a>
      <a href="https://launcher.raggiesoft.com/" class="btn btn-neutral btn-outline fw-bold px-3">
        <i class="ph-duotone ph-desktop me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.ctaApps')); ?>
      </a>
    </div>

    <?php /* Two Equal Flagship Doors: (1) Books & Interactive Fiction, (2) Music & Story Cinema */ ?>
    <div class="rs-flagship-grid">

      <?php /* FLAGSHIP DOOR 1: RaggieSoft Book Reader (`https://books.raggiesoft.com/`) */ ?>
      <article class="rs-ed-marquee-card" aria-labelledby="rs-flagship-books-heading">
        <div class="rs-ed-marquee-media">
          <img
            src="<?php echo htmlspecialchars($cdnBaseUrl . '/raggiesoft-books/images/scenes/pieralta/e004-c004-p001-four-cousins-ramparts.jpg'); ?>"
            alt="Ben, Lucy, Maggie, and Grace standing on the sunlit stone ramparts of Castèld de Pieralta overlooking the Alpine Golden Valley"
          >
        </div>
        <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
          <span class="constellation-stack-badge mb-2"><?php echo htmlspecialchars(rsHubT('editorial.flagshipBooksBadge')); ?></span>
          <h2 id="rs-flagship-books-heading" class="h4 fw-bold text-body mb-2"><?php echo htmlspecialchars(rsHubT('editorial.flagshipBooksTitle')); ?></h2>
          <p class="small text-body-secondary mb-3" style="line-height: 1.6;">
            <?php echo htmlspecialchars(rsHubT('editorial.flagshipBooksDesc')); ?>
          </p>
          <div class="rs-ed-marquee-links">
            <a href="https://books.raggiesoft.com/" class="rs-ed-marquee-door">
              <span class="d-flex align-items-center gap-2">
                <i class="ph-duotone ph-books text-primary fs-4 flex-shrink-0" aria-hidden="true"></i>
                <span>
                  <strong class="d-block small text-body"><?php echo htmlspecialchars(rsHubT('editorial.flagshipBooksDoor1Title')); ?></strong>
                  <span class="text-body-secondary" style="font-size: 0.76rem;"><?php echo htmlspecialchars(rsHubT('editorial.flagshipBooksDoor1Sub')); ?></span>
                </span>
              </span>
              <i class="ph-bold ph-arrow-right small text-primary flex-shrink-0" aria-hidden="true"></i>
            </a>
            <a href="https://crossroads.raggiesoft.com/" class="rs-ed-marquee-door">
              <span class="d-flex align-items-center gap-2">
                <i class="ph-duotone ph-signpost text-success fs-4 flex-shrink-0" aria-hidden="true"></i>
                <span>
                  <strong class="d-block small text-body"><?php echo htmlspecialchars(rsHubT('editorial.flagshipBooksDoor2Title')); ?></strong>
                  <span class="text-body-secondary" style="font-size: 0.76rem;"><?php echo htmlspecialchars(rsHubT('editorial.flagshipBooksDoor2Sub')); ?></span>
                </span>
              </span>
              <i class="ph-bold ph-arrow-right small text-primary flex-shrink-0" aria-hidden="true"></i>
            </a>
            <a href="https://books.raggiesoft.com/pieralta" class="rs-ed-marquee-door">
              <span class="d-flex align-items-center gap-2">
                <i class="ph-duotone ph-key text-warning fs-4 flex-shrink-0" aria-hidden="true"></i>
                <span>
                  <strong class="d-block small text-body"><?php echo htmlspecialchars(rsHubT('editorial.flagshipBooksDoor3Title')); ?></strong>
                  <span class="text-body-secondary" style="font-size: 0.76rem;"><?php echo htmlspecialchars(rsHubT('editorial.flagshipBooksDoor3Sub')); ?></span>
                </span>
              </span>
              <i class="ph-bold ph-arrow-right small text-primary flex-shrink-0" aria-hidden="true"></i>
            </a>
          </div>
        </div>
      </article>

      <?php /* FLAGSHIP DOOR 2: The Listening Room & Story Cinema (`https://music.raggiesoft.com/`) */ ?>
      <article class="rs-ed-marquee-card" aria-labelledby="rs-flagship-music-heading">
        <div class="rs-ed-marquee-media">
          <img
            src="<?php echo htmlspecialchars($cdnBaseUrl . '/raggiesoft-books/images/scenes/ad-astra/e001-c001-p001-subterranean-silo-alpha.jpg'); ?>"
            alt="The five-person crew of The Stardust Engine preparing the starship U.S.S. Ad Astra inside Subterranean Launch Silo Alpha"
          >
        </div>
        <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
          <span class="constellation-stack-badge mb-2"><?php echo htmlspecialchars(rsHubT('editorial.flagshipMusicBadge')); ?></span>
          <h2 id="rs-flagship-music-heading" class="h4 fw-bold text-body mb-2"><?php echo htmlspecialchars(rsHubT('editorial.flagshipMusicTitle')); ?></h2>
          <p class="small text-body-secondary mb-3" style="line-height: 1.6;">
            <?php echo htmlspecialchars(rsHubT('editorial.flagshipMusicDesc')); ?>
          </p>
          <div class="rs-ed-marquee-links">
            <a href="https://music.raggiesoft.com/" class="rs-ed-marquee-door">
              <span class="d-flex align-items-center gap-2">
                <i class="ph-duotone ph-headphones text-danger fs-4 flex-shrink-0" aria-hidden="true"></i>
                <span>
                  <strong class="d-block small text-body"><?php echo htmlspecialchars(rsHubT('editorial.flagshipMusicDoor1Title')); ?></strong>
                  <span class="text-body-secondary" style="font-size: 0.76rem;"><?php echo htmlspecialchars(rsHubT('editorial.flagshipMusicDoor1Sub')); ?></span>
                </span>
              </span>
              <i class="ph-bold ph-arrow-right small text-primary flex-shrink-0" aria-hidden="true"></i>
            </a>
            <a href="https://music.raggiesoft.com/videos" class="rs-ed-marquee-door">
              <span class="d-flex align-items-center gap-2">
                <i class="ph-duotone ph-film-strip text-primary fs-4 flex-shrink-0" aria-hidden="true"></i>
                <span>
                  <strong class="d-block small text-body"><?php echo htmlspecialchars(rsHubT('editorial.flagshipMusicDoor2Title')); ?></strong>
                  <span class="text-body-secondary" style="font-size: 0.76rem;"><?php echo htmlspecialchars(rsHubT('editorial.flagshipMusicDoor2Sub')); ?></span>
                </span>
              </span>
              <i class="ph-bold ph-arrow-right small text-primary flex-shrink-0" aria-hidden="true"></i>
            </a>
            <a href="https://music.raggiesoft.com/playlists/ad-astra-evolution" class="rs-ed-marquee-door">
              <span class="d-flex align-items-center gap-2">
                <i class="ph-duotone ph-rocket-launch text-warning fs-4 flex-shrink-0" aria-hidden="true"></i>
                <span>
                  <strong class="d-block small text-body"><?php echo htmlspecialchars(rsHubT('editorial.flagshipMusicDoor3Title')); ?></strong>
                  <span class="text-body-secondary" style="font-size: 0.76rem;"><?php echo htmlspecialchars(rsHubT('editorial.flagshipMusicDoor3Sub')); ?></span>
                </span>
              </span>
              <i class="ph-bold ph-arrow-right small text-primary flex-shrink-0" aria-hidden="true"></i>
            </a>
          </div>
        </div>
      </article>

    </div>
  </div>
</section>

<?php /* Slim Creator Portfolio, Catalog Registry, Software Suite & Licensing Bar */ ?>
<div class="rs-ed-builder-strip">
  <div class="container d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-2">
    <span class="small fw-bold text-body-secondary">
      <i class="ph-duotone ph-briefcase text-primary me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.builderLabel')); ?>
    </span>
    <div class="d-flex flex-wrap gap-2">
      <a href="https://michaelpragsdale.com/" class="btn btn-ghost btn-xs fw-semibold text-body">
        <i class="ph-duotone ph-user-focus text-primary" aria-hidden="true"></i> <?php echo htmlspecialchars(rsHubT('editorial.builderPortfolio')); ?>
      </a>
      <a href="https://engineroom.raggiesoft.com/isrc" class="btn btn-ghost btn-xs fw-semibold text-body">
        <i class="ph-duotone ph-disc text-danger" aria-hidden="true"></i> <?php echo htmlspecialchars(rsHubT('editorial.builderRegistry')); ?>
      </a>
      <a href="https://raggiesoftstudio.com/" class="btn btn-ghost btn-xs fw-semibold text-body">
        <i class="ph-duotone ph-toolbox text-success" aria-hidden="true"></i> <?php echo htmlspecialchars(rsHubT('editorial.builderStudio')); ?>
      </a>
      <a href="https://raggiesoft.dev/" class="btn btn-ghost btn-xs fw-semibold text-body">
        <i class="ph-duotone ph-terminal-window text-info" aria-hidden="true"></i> <?php echo htmlspecialchars(rsHubT('editorial.builderDev')); ?>
      </a>
      <a href="https://corporate.raggiesoft.com/licensing" class="btn btn-ghost btn-xs fw-semibold text-body">
        <i class="ph-duotone ph-scales text-warning" aria-hidden="true"></i> <?php echo htmlspecialchars(rsHubT('editorial.builderMedia')); ?>
      </a>
    </div>
  </div>
</div>

<?php /* =====================================================================
       * SECTION 1B: TIME-GATED IN MEMORIAM CARD + HUMAN AUTHORSHIP & CRAFT CREDO
       * Uses a calm `<section>` landmark rather than `role="alert"` so screen
       * readers are never interrupted upon page arrival.
       * ===================================================================== */ ?>
<section class="container mt-4 mb-2" aria-labelledby="rs-craft-credo-heading">
    <?php
    // Timezone-locked (`America/New_York`) schedule for Sir Patrick Stewart's tribute:
    $rsEasternTz = new DateTimeZone('America/New_York');
    $rsEasternNow = new DateTimeImmutable('now', $rsEasternTz);
    $rsEasternYmd = $rsEasternNow->format('Y-m-d');
    $rsEasternYear = (int) $rsEasternNow->format('Y');
    $rsEasternMd = $rsEasternNow->format('m-d');
    $rsTributeParam = strtolower((string) ($_GET['tribute'] ?? $_GET['memoriam'] ?? ''));
    $rsTributePreviewOn = in_array($rsTributeParam, ['1', 'true', 'on', 'preview'], true);
    $rsTributePreviewOff = in_array($rsTributeParam, ['0', 'false', 'off', 'normal'], true);

    $rsMemoriamPhase = null;
    if (!$rsTributePreviewOff) {
        if ($rsTributePreviewOn) {
            $rsMemoriamPhase = 'remembrance';
        } elseif ($rsEasternYmd <= '2026-11-28') {
            $rsMemoriamPhase = 'initial';
        } elseif ($rsEasternYmd === '2027-10-28' || ($rsEasternYear >= 2027 && $rsEasternMd === '07-13')) {
            $rsMemoriamPhase = 'remembrance';
        }
    }
    $rsMemoriamEyebrow = ($rsMemoriamPhase === 'initial')
        ? rsHubT('alerts.memoriamEyebrowInitial')
        : rsHubT('alerts.memoriamEyebrowRemember');

    if ($rsMemoriamPhase !== null):
    ?>
    <div class="card mb-3 border shadow-sm" style="background: linear-gradient(90deg, #040711 0%, #0b132b 50%, #040711 100%); border-color: rgba(251, 191, 36, 0.55) !important; color: #f8fafc;" data-bs-theme="dark">
        <div class="card-body py-3 px-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <div class="small fw-bold text-uppercase mb-1" style="color: #fde68a; letter-spacing: 0.06em;">
                    <i class="ph-duotone ph-shooting-star me-1" aria-hidden="true"></i> <?php echo htmlspecialchars($rsMemoriamEyebrow); ?>
                </div>
                <p class="mb-0 small" style="color: #e2e8f0;">
                    <?php echo htmlspecialchars(rsHubT('alerts.memoriamBody')); ?>
                </p>
            </div>
            <div class="flex-shrink-0">
                <a href="<?php echo htmlspecialchars(rsHubHref('/in-memoriam')); ?>" class="btn btn-warning btn-sm fw-bold text-nowrap">
                    <i class="ph-duotone ph-book-open-text me-1" aria-hidden="true"></i> <?php echo htmlspecialchars(rsHubT('alerts.memoriamCta')); ?>
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="rs-craft-credo-card shadow-sm">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
            <div style="max-width: 52rem;">
                <span class="constellation-stack-badge mb-2">
                    <i class="ph-duotone ph-feather me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.credoEyebrow')); ?>
                </span>
                <h2 id="rs-craft-credo-heading" class="h5 fw-bold mb-1"><?php echo htmlspecialchars(rsHubT('editorial.credoTitle')); ?></h2>
                <p class="mb-0 small" style="line-height: 1.6; color: var(--rs-home-muted);">
                    <?php echo htmlspecialchars(rsHubT('editorial.credoBody')); ?>
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                <a href="<?php echo htmlspecialchars(rsHubHref('/about/ai-disclaimer')); ?>" class="btn btn-primary btn-sm fw-bold">
                    <i class="ph-duotone ph-book-open-text me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.credoCtaAi')); ?>
                </a>
                <a href="https://engineroom.raggiesoft.com/isrc" class="btn btn-neutral btn-outline btn-sm fw-semibold">
                    <i class="ph-duotone ph-scales me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.credoCtaRegistry')); ?>
                </a>
                <a href="https://michaelpragsdale.com/" class="btn btn-neutral btn-outline btn-sm fw-semibold">
                    <i class="ph-duotone ph-user-focus me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.credoCtaPortfolio')); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php /* =====================================================================
       * SECTION 2 (SHELF 1): READ FULL-LENGTH NOVELS & INTERACTIVE CROSSROADS
       * Six tactile `2:3` book covers linking straight into `books.raggiesoft.com`.
       * ===================================================================== */ ?>
<section id="shelf-books" class="py-5 bg-body text-body" aria-labelledby="shelf-books-heading">
  <div class="container">
    <div class="rs-shelf-header">
      <div style="max-width: 44rem;">
        <span class="constellation-stack-badge mb-2"><?php echo htmlspecialchars(rsHubT('editorial.shelfBooksEyebrow')); ?></span>
        <h2 id="shelf-books-heading" class="h3 fw-bold text-body mb-1"><?php echo htmlspecialchars(rsHubT('editorial.shelfBooksTitle')); ?></h2>
        <p class="small text-body-secondary mb-0"><?php echo htmlspecialchars(rsHubT('editorial.shelfBooksSub')); ?></p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="https://books.raggiesoft.com/" class="btn btn-primary btn-sm fw-bold">
          <i class="ph-duotone ph-books me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.shelfBooksAll')); ?>
        </a>
        <a href="https://crossroads.raggiesoft.com/" class="btn btn-neutral btn-outline btn-sm fw-semibold">
          <i class="ph-duotone ph-signpost me-1" aria-hidden="true"></i>Story Crossroads
        </a>
      </div>
    </div>

    <?php
      $rsFeaturedBooks = [
        [
          'title' => 'The Keys to Pieralta',
          'tag' => rsHubT('editorial.bookPieraltaTag'),
          'href' => 'https://books.raggiesoft.com/pieralta',
          'cover' => $cdnBaseUrl . '/raggiesoft-books/images/covers/2x3/pieralta.jpg',
        ],
        [
          'title' => 'Cedar Run',
          'tag' => rsHubT('editorial.bookCedarTag'),
          'href' => 'https://cedarrun.raggiesoft.com/',
          'cover' => $cdnBaseUrl . '/raggiesoft-books/images/covers/2x3/cedar-run.jpg',
        ],
        [
          'title' => 'Escape Velocity: Ad Astra',
          'tag' => rsHubT('editorial.bookAdAstraTag'),
          'href' => 'https://books.raggiesoft.com/ad-astra',
          'cover' => $cdnBaseUrl . '/raggiesoft-books/images/covers/2x3/ad-astra.jpg',
        ],
        [
          'title' => 'The Stardust Engine',
          'tag' => rsHubT('editorial.bookStardustTag'),
          'href' => 'https://books.raggiesoft.com/stardust-engine',
          'cover' => $cdnBaseUrl . '/raggiesoft-books/images/covers/2x3/stardust-engine.jpg',
        ],
        [
          'title' => 'Rachel',
          'tag' => rsHubT('editorial.bookRachelTag'),
          'href' => 'https://books.raggiesoft.com/rachel',
          'cover' => $cdnBaseUrl . '/raggiesoft-books/images/covers/2x3/rachel.jpg',
        ],
        [
          'title' => 'Orchard Light',
          'tag' => rsHubT('editorial.bookOrchardTag'),
          'href' => 'https://greatbeyond.raggiesoft.com/',
          'cover' => $cdnBaseUrl . '/raggiesoft-books/images/covers/2x3/orchard-light.jpg',
        ],
      ];
    ?>
    <div class="rs-book-cover-grid">
      <?php foreach ($rsFeaturedBooks as $bk): ?>
        <a href="<?php echo htmlspecialchars($bk['href']); ?>" class="rs-book-jacket-card">
          <div class="rs-book-jacket-frame">
            <img
              src="<?php echo htmlspecialchars($bk['cover']); ?>"
              alt="<?php echo htmlspecialchars($bk['title'] . ' — ' . $bk['tag']); ?>"
              loading="lazy"
            >
          </div>
          <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
            <strong class="small fw-bold text-body d-block mb-1" style="line-height: 1.3;"><?php echo htmlspecialchars($bk['title']); ?></strong>
            <span class="text-body-secondary" style="font-size: 0.74rem;"><?php echo htmlspecialchars($bk['tag']); ?></span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php /* =====================================================================
       * SECTION 3 (SHELF 2): ORIGINAL MUSIC, STORY CINEMA FILMS & ALL 8 BANDS
       * Spotlights widescreen Story Cinema music videos first, followed by all
       * 8 original bands on Engine Room Records (`https://music.raggiesoft.com/`).
       * ===================================================================== */ ?>
<section id="shelf-music" class="py-5 bg-body-tertiary border-top border-bottom text-body" aria-labelledby="shelf-music-heading">
  <div class="container">
    <div class="rs-shelf-header">
      <div style="max-width: 46rem;">
        <span class="constellation-stack-badge mb-2"><?php echo htmlspecialchars(rsHubT('editorial.shelfMusicEyebrow')); ?></span>
        <h2 id="shelf-music-heading" class="h3 fw-bold text-body mb-1"><?php echo htmlspecialchars(rsHubT('editorial.shelfMusicTitle')); ?></h2>
        <p class="small text-body-secondary mb-0"><?php echo htmlspecialchars(rsHubT('editorial.shelfMusicSub')); ?></p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="https://music.raggiesoft.com/" class="btn btn-error btn-sm fw-bold">
          <i class="ph-duotone ph-headphones me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.shelfMusicCta')); ?>
        </a>
        <a href="https://music.raggiesoft.com/videos" class="btn btn-primary btn-sm fw-bold">
          <i class="ph-duotone ph-film-strip me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.shelfMusicVideosCta')); ?>
        </a>
        <a href="https://engineroom.raggiesoft.com/" class="btn btn-neutral btn-outline btn-sm fw-semibold">
          <i class="ph-duotone ph-disc me-1" aria-hidden="true"></i>Engine Room Records
        </a>
      </div>
    </div>

    <?php /* Part A: Featured Story Cinema Visual Films (3 Widescreen `16:9` Visual Showcases) */ ?>
    <h3 class="h6 fw-bold text-uppercase text-body-secondary mb-3" style="letter-spacing: 0.05em;">
      <i class="ph-duotone ph-film-strip text-danger me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.cinemaSubheading')); ?>
    </h3>
    <?php
      $rsCinemaFilms = [
        [
          'badge' => '5-Chapter Visual Movie • 42 Min',
          'title' => 'From Blueprints to the Stars: U.S.S. Ad Astra',
          'desc' => 'Watch 75 continuous Story Cinema scenes tracing The Stardust Engine from their 1986 farmhouse basement blueprints to deep space.',
          'href' => 'https://music.raggiesoft.com/playlists/ad-astra-evolution',
          'img' => $cdnBaseUrl . '/raggiesoft-books/images/scenes/ad-astra/e001-c001-p001-subterranean-silo-alpha.jpg',
          'alt' => 'The Stardust Engine crew aboard U.S.S. Ad Astra in From Blueprints to the Stars Story Cinema',
        ],
        [
          'badge' => '1987 Broadcast VHS Video',
          'title' => '“Electric Color” — 1987 Music Television Tape',
          'desc' => 'Authentic 1987 broadcast VHS edition complete with lower-third television credits, neon stage blinds, and synchronized lyrics.',
          'href' => 'https://music.raggiesoft.com/the-stardust-engine/1987-electric-color/electric-color',
          'img' => $cdnBaseUrl . '/raggiesoft-books/images/scenes/stardust-engine/slides-1987-electric-color-vhs/ec87-01-monochrome-blinds-neon-switch-p2-chyron.jpg',
          'alt' => '1987 Broadcast VHS television frame from The Stardust Engine music video Electric Color',
        ],
        [
          'badge' => '1990s 35mm Film Story Cinema',
          'title' => '“Brother’s Keeper” — 1990s 35mm Photo Reel',
          'desc' => 'Warm acoustic spotlight flashing back through ten candid 35mm color-negative prints of Ryan, Cassidy, Holly, Evan, and Tyler.',
          'href' => 'https://music.raggiesoft.com/the-stardust-engine/2008-our-own-frequency/brother-s-keeper',
          'img' => $cdnBaseUrl . '/raggiesoft-books/images/scenes/stardust-engine/slides-1990-brothers-keeper/bk08-00-middle-aged-studio-intro.jpg',
          'alt' => 'Ryan on acoustic guitar in his manual wheelchair beside Cassidy at the grand piano introducing Brother’s Keeper',
        ],
      ];
    ?>
    <div class="rs-cinema-grid">
      <?php foreach ($rsCinemaFilms as $film): ?>
        <a href="<?php echo htmlspecialchars($film['href']); ?>" class="rs-cinema-card">
          <div style="position: relative; aspect-ratio: 16 / 9; background-color: #0b1120; overflow: hidden;">
            <img
              src="<?php echo htmlspecialchars($film['img']); ?>"
              alt="<?php echo htmlspecialchars($film['alt']); ?>"
              loading="lazy"
              style="width: 100%; height: 100%; object-fit: cover; display: block;"
            >
          </div>
          <div class="p-3 p-md-4 d-flex flex-column justify-content-between gap-2 flex-grow-1">
            <div>
              <span class="rs-cinema-badge mb-2">
                <i class="ph-fill ph-play-circle" aria-hidden="true"></i><?php echo htmlspecialchars($film['badge']); ?>
              </span>
              <strong class="d-block fw-bold text-body mb-1" style="font-size: 0.98rem; line-height: 1.35;"><?php echo htmlspecialchars($film['title']); ?></strong>
              <p class="small text-body-secondary mb-0" style="line-height: 1.55;"><?php echo htmlspecialchars($film['desc']); ?></p>
            </div>
            <span class="small fw-bold text-primary mt-1">
              Watch in The Listening Room <i class="ph-bold ph-arrow-right" aria-hidden="true"></i>
            </span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>

    <?php /* Part B: All 8 Original Bands on Engine Room Records (`4x2` Grid) */ ?>
    <h3 class="h6 fw-bold text-uppercase text-body-secondary mb-3" style="letter-spacing: 0.05em;">
      <i class="ph-duotone ph-disc text-primary me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.bandsSubheading')); ?>
    </h3>
    <?php
      $rsBands = [
        [
          'name' => 'The Stardust Engine',
          'genre' => rsHubT('editorial.bandStardustGenre'),
          'listenHref' => 'https://music.raggiesoft.com/the-stardust-engine',
          'img' => $cdnBaseUrl . '/engine-room-records/artists/the-stardust-engine/social-preview.jpg',
        ],
        [
          'name' => 'The Paper Wall',
          'genre' => rsHubT('editorial.bandPaperGenre'),
          'listenHref' => 'https://music.raggiesoft.com/the-paper-wall',
          'img' => $cdnBaseUrl . '/engine-room-records/artists/the-paper-wall/social-preview.jpg',
        ],
        [
          'name' => 'Firelight',
          'genre' => rsHubT('editorial.bandFirelightGenre'),
          'listenHref' => 'https://music.raggiesoft.com/firelight',
          'img' => $cdnBaseUrl . '/engine-room-records/artists/firelight/social-preview.jpg',
        ],
        [
          'name' => 'Crimson Node',
          'genre' => rsHubT('editorial.bandCrimsonGenre'),
          'listenHref' => 'https://music.raggiesoft.com/crimson-node',
          'img' => $cdnBaseUrl . '/engine-room-records/artists/crimson-node/social-preview.jpg',
        ],
        [
          'name' => 'Fractured Prisms',
          'genre' => rsHubT('editorial.bandPrismsGenre'),
          'listenHref' => 'https://music.raggiesoft.com/fractured-prisms',
          'img' => $cdnBaseUrl . '/engine-room-records/artists/fractured-prisms/social-preview.jpg',
        ],
        [
          'name' => 'Mana Canvas',
          'genre' => rsHubT('editorial.bandManaGenre'),
          'listenHref' => 'https://music.raggiesoft.com/mana-canvas',
          'img' => $cdnBaseUrl . '/engine-room-records/artists/mana-canvas/social-preview.jpg',
        ],
        [
          'name' => 'The Arctic Symphony Project',
          'genre' => rsHubT('editorial.bandArcticGenre'),
          'listenHref' => 'https://music.raggiesoft.com/the-arctic-symphony-project',
          'img' => $cdnBaseUrl . '/engine-room-records/artists/the-arctic-symphony-project/social-preview.jpg',
        ],
        [
          'name' => 'The Hoshizora Ensemble',
          'genre' => rsHubT('editorial.bandHoshizoraGenre'),
          'listenHref' => 'https://music.raggiesoft.com/the-hoshizora-ensemble',
          'img' => $cdnBaseUrl . '/engine-room-records/artists/the-hoshizora-ensemble/social-preview.jpg',
        ],
      ];
    ?>
    <div class="rs-band-grid">
      <?php foreach ($rsBands as $band): ?>
        <a href="<?php echo htmlspecialchars($band['listenHref']); ?>" class="rs-band-card">
          <div style="position: relative; aspect-ratio: 16 / 9; background-color: #0b1120; overflow: hidden;">
            <img
              src="<?php echo htmlspecialchars($band['img']); ?>"
              alt="<?php echo htmlspecialchars($band['name'] . ' — ' . $band['genre']); ?>"
              loading="lazy"
              style="width: 100%; height: 100%; object-fit: cover; display: block;"
            >
          </div>
          <div class="p-3 d-flex align-items-center justify-content-between gap-2 flex-grow-1">
            <div>
              <strong class="d-block small fw-bold text-body"><?php echo htmlspecialchars($band['name']); ?></strong>
              <span class="text-body-secondary" style="font-size: 0.75rem;"><?php echo htmlspecialchars($band['genre']); ?></span>
            </div>
            <i class="ph-fill ph-play-circle text-danger fs-4 flex-shrink-0" aria-hidden="true"></i>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php /* =====================================================================
       * SECTION 4 (SHELF 3): STEP INSIDE THE LIVING COMPANION WORLDS (`16:9`)
       * ===================================================================== */ ?>
<section id="shelf-worlds" class="py-5 bg-body text-body" aria-labelledby="shelf-worlds-heading">
  <div class="container">
    <div class="rs-shelf-header">
      <div style="max-width: 46rem;">
        <span class="constellation-stack-badge mb-2"><?php echo htmlspecialchars(rsHubT('editorial.shelfWorldsEyebrow')); ?></span>
        <h2 id="shelf-worlds-heading" class="h3 fw-bold text-body mb-1"><?php echo htmlspecialchars(rsHubT('editorial.shelfWorldsTitle')); ?></h2>
        <p class="small text-body-secondary mb-0"><?php echo htmlspecialchars(rsHubT('editorial.shelfWorldsSub')); ?></p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="https://lore.raggiesoft.com/" class="btn btn-neutral btn-outline btn-sm fw-semibold">
          <i class="ph-duotone ph-globe-hemisphere-west me-1" aria-hidden="true"></i>Lore Encyclopedia
        </a>
        <a href="https://backstage.raggiesoft.com/" class="btn btn-neutral btn-outline btn-sm fw-semibold">
          <i class="ph-duotone ph-film-slate me-1" aria-hidden="true"></i>RaggieSoft Backstage
        </a>
      </div>
    </div>

    <?php
      $rsLivingWorlds = [
        [
          'imgSrc' => $cdnBaseUrl . '/raggiesoft-valdaura/images/og/valdaura-home.jpg',
          'imgAlt' => 'Republica de Valdaura — Puont-Aurel and the Alpine Golden Valley',
          'fallbackText' => 'Republica de Valdaura',
          'aspectRatio' => '16:9',
          'badge' => rsHubT('valdaura.countryBadge'),
          'title' => 'Republica de Valdaura',
          'titleLang' => 'x-valdauran',
          'suppressTitleTranslate' => true,
          'description' => htmlspecialchars(rsHubT('editorial.worldValdauraDesc')),
          'buttonProps' => [
            'href' => rsHubSisterPortalHref('https://valdaura.raggiesoft.com'),
            'text' => rsHubT('valdaura.countryPrimaryCta'),
            'variant' => 'brand',
            'icon' => 'ph-duotone ph-mountains',
            'iconPosition' => 'before',
            'fullWidth' => true
          ],
          'secondaryButtons' => [
            [
              'href' => rsHubSisterPortalHref('https://valdaura.raggiesoft.com', '/learn/lexicon'),
              'text' => rsHubT('valdaura.countrySecondaryCta'),
              'icon' => 'ph-duotone ph-translate'
            ]
          ]
        ],
        [
          'imgSrc' => $cdnBaseUrl . '/raggiesoft-valdaura/images/og/pieralta-home.jpg',
          'imgAlt' => 'Castèld de Pieralta ridge fortress above the Golden Valley of Valdaura',
          'fallbackText' => 'Castèld de Pieralta',
          'aspectRatio' => '16:9',
          'badge' => rsHubT('valdaura.castleBadge'),
          'title' => 'Castèld de Pieralta',
          'titleLang' => 'x-valdauran',
          'suppressTitleTranslate' => true,
          'description' => htmlspecialchars(rsHubT('editorial.worldPieraltaDesc')),
          'buttonProps' => [
            'href' => rsHubSisterPortalHref('https://pieralta.raggiesoft.com'),
            'text' => rsHubT('valdaura.castlePrimaryCta'),
            'variant' => 'danger',
            'icon' => 'ph-duotone ph-castle-turret',
            'iconPosition' => 'before',
            'fullWidth' => true
          ],
          'secondaryButtons' => [
            [
              'href' => rsHubSisterPortalHref('https://pieralta.raggiesoft.com', '/visit'),
              'text' => rsHubT('valdaura.castleSecondaryCta'),
              'icon' => 'ph-duotone ph-person-arms-spread'
            ]
          ]
        ],
        [
          'imgSrc' => $cdnBaseUrl . '/raggiesoft-books/images/covers/og/cedar-run.jpg',
          'imgAlt' => 'Cedar Run Pacific Northwest Wilderness Guide and Story Crossroads Launchpad',
          'fallbackText' => 'Cedar Run',
          'aspectRatio' => '16:9',
          'badge' => 'Story Crossroads • Pacific Northwest',
          'title' => 'Cedar Run',
          'description' => htmlspecialchars(rsHubT('editorial.worldCedarDesc')),
          'buttonProps' => [
            'href' => 'https://cedarrun.raggiesoft.com/',
            'text' => 'Explore Cedar Run',
            'variant' => 'brand',
            'icon' => 'ph-duotone ph-tree-evergreen',
            'iconPosition' => 'before',
            'fullWidth' => true
          ],
          'secondaryButtons' => [
            [
              'href' => 'https://books.raggiesoft.com/cedar-run',
              'text' => rsHubT('editorial.ctaBooks'),
              'icon' => 'ph-duotone ph-book-open'
            ]
          ]
        ],
        [
          'imgSrc' => $cdnBaseUrl . '/raggiesoft-books/images/covers/og/story-crossroads-imprint.jpg',
          'imgAlt' => 'RaggieSoft Story Crossroads Interactive Novel Imprint',
          'fallbackText' => 'Story Crossroads',
          'aspectRatio' => '16:9',
          'badge' => 'Interactive Fiction Imprint',
          'title' => 'RaggieSoft Story Crossroads',
          'description' => htmlspecialchars(rsHubT('editorial.worldCrossroadsDesc')),
          'buttonProps' => [
            'href' => 'https://crossroads.raggiesoft.com/',
            'text' => 'Visit Story Crossroads',
            'variant' => 'brand',
            'icon' => 'ph-duotone ph-signpost',
            'iconPosition' => 'before',
            'fullWidth' => true
          ]
        ],
        [
          'imgSrc' => $cdnBaseUrl . '/nebulae/images/og-ad-astra-landing.jpg',
          'imgAlt' => 'RaggieSoft Nebulae — Caelum-IV Planetary Survey and Twin Moons Atlas',
          'fallbackText' => 'Nebulae: Caelum-IV',
          'aspectRatio' => '16:9',
          'badge' => 'Cosmic Observatory • Caelum-IV',
          'title' => 'RaggieSoft Nebulae',
          'description' => htmlspecialchars(rsHubT('editorial.worldNebulaeDesc')),
          'buttonProps' => [
            'href' => 'https://nebulae.raggiesoft.com/',
            'text' => 'Launch Observatory',
            'variant' => 'brand',
            'icon' => 'ph-duotone ph-planet',
            'iconPosition' => 'before',
            'fullWidth' => true
          ]
        ],
        [
          'imgSrc' => $cdnBaseUrl . '/raggiesoft-greatbeyond/images/main-lobby-cathedral-wide.jpg',
          'imgAlt' => 'The Great Beyond — Grand Concourse Zero Miniature Station',
          'fallbackText' => 'The Great Beyond',
          'aspectRatio' => '16:9',
          'badge' => 'Grand Concourse Zero • Companion Volumes',
          'title' => 'The Great Beyond',
          'description' => htmlspecialchars(rsHubT('editorial.worldBeyondDesc')),
          'buttonProps' => [
            'href' => 'https://greatbeyond.raggiesoft.com/',
            'text' => 'Enter Grand Concourse Zero',
            'variant' => 'brand',
            'icon' => 'ph-duotone ph-train',
            'iconPosition' => 'before',
            'fullWidth' => true
          ]
        ],
      ];
    ?>
    <div class="row constellation-grid-row">
      <?php foreach ($rsLivingWorlds as $worldCard): ?>
        <div class="col-12 col-md-6 col-lg-4 d-flex">
          <?php
            $props = $worldCard;
            include __DIR__ . '/../includes/components/card.php';
          ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php /* =====================================================================
       * SECTION 5: LATEST STUDIO UPDATES FROM CLOUDBROOK HOLLOW
       * Curated by Hallie Sutton & Jonah Holbrook (`https://updates.raggiesoft.com/`).
       * ===================================================================== */ ?>
<section id="cloudbrook-updates" class="py-5 bg-body-tertiary border-top border-bottom text-body" aria-labelledby="cloudbrook-updates-heading">
  <div class="container">
    <div class="rs-shelf-header">
      <div style="max-width: 46rem;">
        <span class="constellation-stack-badge mb-2"><?php echo htmlspecialchars(rsHubT('editorial.updatesEyebrow')); ?></span>
        <h2 id="cloudbrook-updates-heading" class="h3 fw-bold text-body mb-1"><?php echo htmlspecialchars(rsHubT('editorial.updatesTitle')); ?></h2>
        <p class="small text-body-secondary mb-0"><?php echo htmlspecialchars(rsHubT('editorial.updatesSub')); ?></p>
      </div>
      <div>
        <a href="https://updates.raggiesoft.com/" class="btn btn-primary btn-sm fw-bold">
          <i class="ph-duotone ph-newspaper me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.updatesAllCta')); ?>
        </a>
      </div>
    </div>

    <div class="row constellation-grid-row">
      <?php foreach ($rsCloudbrookUpdates as $upd): ?>
        <div class="col-12 col-lg-4 d-flex">
          <article class="card constellation-wa-card bg-body border shadow-sm w-100 overflow-hidden">
            <?php if (!empty($upd['image'])): ?>
              <div style="position: relative; aspect-ratio: 16 / 9; background-color: #0b1120; overflow: hidden;">
                <img
                  src="<?php echo htmlspecialchars($upd['image']); ?>"
                  alt="<?php echo htmlspecialchars($upd['title']); ?>"
                  loading="lazy"
                  style="width: 100%; height: 100%; object-fit: cover; display: block;"
                >
              </div>
            <?php endif; ?>
            <div class="card-body d-flex flex-column justify-content-between gap-3 p-4">
              <div>
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                  <span class="small fw-bold text-primary"><?php echo htmlspecialchars($upd['date']); ?></span>
                  <?php if (!empty($upd['tags'])): ?>
                    <span class="badge bg-base-200 text-body-secondary border"><?php echo htmlspecialchars(implode(' • ', $upd['tags'])); ?></span>
                  <?php endif; ?>
                </div>
                <h3 class="h6 fw-bold text-body mb-2" style="line-height: 1.4;">
                  <a href="<?php echo htmlspecialchars($upd['url']); ?>" class="text-decoration-none link-body-emphasis">
                    <?php echo htmlspecialchars($upd['title']); ?>
                  </a>
                </h3>
                <p class="small text-body-secondary mb-0" style="line-height: 1.55;">
                  <?php echo htmlspecialchars($upd['summary']); ?>
                </p>
              </div>
              <div>
                <a href="<?php echo htmlspecialchars($upd['url']); ?>" class="btn btn-neutral btn-outline btn-sm fw-semibold">
                  <i class="ph-duotone ph-book-open-text me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.updatesReadEntry')); ?>
                </a>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php /* =====================================================================
       * SECTION 6: GUIDED WINGS (JESSICA & WAYSTATION), DESKTOP APPS & OPEN CULTURE
       * ===================================================================== */ ?>
<section id="guided-wings" class="py-5 bg-body text-body" aria-labelledby="guided-wings-heading">
  <div class="container">
    <div class="rs-shelf-header">
      <div style="max-width: 46rem;">
        <span class="constellation-stack-badge mb-2"><?php echo htmlspecialchars(rsHubT('editorial.guidesEyebrow')); ?></span>
        <h2 id="guided-wings-heading" class="h3 fw-bold text-body mb-1"><?php echo htmlspecialchars(rsHubT('editorial.guidesTitle')); ?></h2>
        <p class="small text-body-secondary mb-0"><?php echo htmlspecialchars(rsHubT('editorial.guidesSub')); ?></p>
      </div>
    </div>

    <?php
      $rsGuidedWings = [
        [
          'imgSrc' => $cdnBaseUrl . '/raggiesoft-jessica/images/jessica-sanctuary-hero.jpg',
          'imgAlt' => 'Jessica’s Study — The Heart and Personal Stories Behind Every RaggieSoft Project',
          'fallbackText' => 'Jessica’s Study',
          'aspectRatio' => '16:9',
          'badge' => rsHubT('spokes.jesBadge'),
          'title' => rsHubT('spokes.jesTitle'),
          'description' => htmlspecialchars(rsHubT('spokes.jesDesc')),
          'buttonProps' => [
            'href' => 'https://jessica.raggiesoft.com/directory',
            'text' => rsHubT('spokes.jesBtn1'),
            'variant' => 'brand',
            'icon' => 'ph-duotone ph-shield-check',
            'iconPosition' => 'before',
            'fullWidth' => true
          ],
          'secondaryButtons' => [
            [
              'href' => 'https://jessica.raggiesoft.com/seed-story',
              'text' => rsHubT('spokes.jesBtn2'),
              'icon' => 'ph-duotone ph-plant'
            ]
          ]
        ],
        [
          'imgSrc' => $cdnBaseUrl . '/raggiesoft-books/images/covers/og/waystation.jpg',
          'imgAlt' => 'The Uncharted Waystation — Searchable Global Directory of All RaggieSoft Portals',
          'fallbackText' => 'The Uncharted Waystation',
          'aspectRatio' => '16:9',
          'badge' => rsHubT('spokes.wayBadge'),
          'title' => rsHubT('spokes.wayTitle'),
          'description' => htmlspecialchars(rsHubT('spokes.wayDesc')),
          'buttonProps' => [
            'href' => 'https://waystation.raggiesoft.com/realms',
            'text' => rsHubT('spokes.wayBtn1'),
            'variant' => 'brand',
            'icon' => 'ph-duotone ph-compass-rose',
            'iconPosition' => 'before',
            'fullWidth' => true
          ],
          'secondaryButtons' => [
            [
              'href' => 'https://books.raggiesoft.com/waystation',
              'text' => rsHubT('spokes.wayBtn2'),
              'icon' => 'ph-duotone ph-book-open-text'
            ]
          ]
        ],
        [
          'imgSrc' => $cdnBaseUrl . '/raggiesoft-launcher/images/og-launcher.jpg',
          'imgAlt' => 'RaggieSoft Launcher — Calm Desktop Home for Book Reader, The Listening Room, Backstage, and StoreTrainer',
          'fallbackText' => 'RaggieSoft Launcher',
          'aspectRatio' => '16:9',
          'badge' => rsHubT('spokes.appsBadge'),
          'title' => rsHubT('spokes.appsTitle'),
          'description' => htmlspecialchars(rsHubT('spokes.appsDesc')),
          'buttonProps' => [
            'href' => 'https://launcher.raggiesoft.com/',
            'text' => rsHubT('spokes.appsBtn'),
            'variant' => 'brand',
            'icon' => 'ph-duotone ph-rocket-launch',
            'iconPosition' => 'before',
            'fullWidth' => true
          ],
          'secondaryButtons' => [
            [
              'href' => 'https://storetrainer.raggiesoft.com/',
              'text' => rsHubT('spokes.appsSec2'),
              'icon' => 'ph-duotone ph-game-controller'
            ],
            [
              'href' => 'https://raggiesoftstudio.com/',
              'text' => rsHubT('spokes.appsSec1'),
              'icon' => 'ph-duotone ph-toolbox'
            ]
          ]
        ],
        [
          'imgSrc' => $cdnBaseUrl . '/common/images/mragsdale-social.jpg',
          'imgAlt' => 'Michael P. Ragsdale Portfolio and RaggieSoft Open-Culture Licensing',
          'fallbackText' => 'Portfolio & Licensing',
          'aspectRatio' => '16:9',
          'badge' => rsHubT('spokes.portBadge'),
          'title' => rsHubT('spokes.portTitle'),
          'description' => htmlspecialchars(rsHubT('spokes.portDesc')),
          'buttonProps' => [
            'href' => 'https://michaelpragsdale.com/',
            'text' => rsHubT('spokes.portBtn'),
            'variant' => 'brand',
            'icon' => 'ph-duotone ph-briefcase',
            'iconPosition' => 'before',
            'fullWidth' => true
          ],
          'secondaryButtons' => [
            [
              'href' => 'https://corporate.raggiesoft.com/',
              'text' => rsHubT('spokes.portSec1'),
              'icon' => 'ph-duotone ph-bank'
            ],
            [
              'href' => rsHubHref('/about/family'),
              'text' => rsHubT('spokes.portSec2'),
              'icon' => 'ph-duotone ph-heartbeat'
            ]
          ]
        ],
      ];
    ?>

    <div class="row constellation-grid-row">
      <?php foreach ($rsGuidedWings as $wingCard): ?>
        <div class="col-12 col-md-6 col-xl-3-constellation d-flex">
          <?php
            $props = $wingCard;
            include __DIR__ . '/../includes/components/card.php';
          ?>
        </div>
      <?php endforeach; ?>
    </div>

    <?php /* Open-Culture CC BY-SA 4.0 & MIT Callout Card */ ?>
    <div class="mt-5">
      <div class="card bg-base-200 border border-base-300 shadow-sm">
        <div class="card-body">
          <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 p-2">
            <div>
              <span class="constellation-stack-badge mb-2"><?php echo htmlspecialchars(rsHubT('spokes.openBadge')); ?></span>
              <h3 class="h5 fw-bold mb-1 text-body"><?php echo htmlspecialchars(rsHubT('spokes.openTitle')); ?></h3>
              <p class="mb-0 small text-body-secondary">
                <?php echo htmlspecialchars(rsHubT('spokes.openDesc')); ?>
              </p>
            </div>
            <div class="flex-shrink-0 d-flex flex-wrap gap-2">
              <a href="https://books.raggiesoft.com/" class="btn btn-primary">
                <i class="ph-duotone ph-book-open" aria-hidden="true"></i> <?php echo htmlspecialchars(rsHubT('spokes.openBtn1')); ?>
              </a>
              <a href="https://music.raggiesoft.com/" class="btn btn-neutral btn-outline">
                <i class="ph-duotone ph-headphones" aria-hidden="true"></i> <?php echo htmlspecialchars(rsHubT('spokes.openBtn2')); ?>
              </a>
              <a href="<?php echo htmlspecialchars(rsHubHref('/in-memoriam')); ?>" class="btn btn-neutral btn-outline">
                <i class="ph-duotone ph-shooting-star" aria-hidden="true"></i> <?php echo htmlspecialchars(rsHubT('spokes.openBtn3')); ?>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
