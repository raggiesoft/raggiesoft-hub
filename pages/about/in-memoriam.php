<?php
/**
 * ============================================================================
 * READ-ALONG TEACHING GUIDE (100-LEVEL COURSE EDITION)
 * ============================================================================
 * File: /pages/about/in-memoriam.php
 * Role: Permanent Creator's Cosmic Tribute to Sir Patrick Stewart (1940–2026)
 * Routes:
 *   - `https://raggiesoft.com/in-memoriam` (`/data/routes/core.json` — canonical,
 *     sets `"schemaType": "MemorialTribute"` which triggers `includes/header.php`'s
 *     specialized Schema.org `@graph` and `og:type="article"` tags!)
 *   - `https://raggiesoft.com/about/in-memoriam` (`/data/routes/about.json` —
 *     `301` redirect to `/in-memoriam`)
 *
 * WHAT THIS FILE DOES (PLAIN-ENGLISH OVERVIEW):
 * Preserves Michael P. Ragsdale's personal tribute honoring Sir Patrick Stewart
 * (July 13, 1940 – October 28, 2026) and the five-part childhood family weeknight
 * television schedule (`Local News -> National News -> Wheel of Fortune ->
 * Jeopardy! -> Star Trek: The Next Generation`) that sparked the cosmic wonder
 * behind *The Stardust Engine*, *"Escape Velocity (Ad Astra)"*, *The Twin Moons*,
 * *Starfield Calibration*, and *Caelum-IV* (`nebulae.raggiesoft.com`).
 *
 * SUNSET, ANNUAL REMEMBRANCE, & ARCHIVAL LIFECYCLE (`$memoriamRibbonPhase`):
 * - Through `2026-11-28` (`'initial'`): Initial 30-day top-of-site `.rs-memoriam-bar`
 *   ribbon across all RaggieSoft websites.
 * - `2027-10-28` (`'anniversary_2027'`): Quiet 24-hour network-wide return marking
 *   one year since Sir Patrick Stewart's passing as *"Remembering Sir Patrick Stewart (1940–2026)"*.
 * - Every `July 13` (`2027+`, `'birthday'`): Permanent annual 24-hour summer return
 *   celebrating his birthday and the cosmic wonder his work inspired.
 * - All other days (`null`): The top site ribbon rests while THIS page (`/in-memoriam`)
 *   stands permanently in the RaggieSoft Mission Profile archive.
 *
 * WCAG 2.1 AA & CSS CUSTOM PROPERTIES (`--mem-*`):
 * - Defines semantic CSS variables (`--mem-surface`, `--mem-text`, `--mem-border-gold`,
 *   etc.) on `.memoriam-page-shell` with Light Mode defaults and Dark Mode
 *   overrides (`[data-bs-theme="dark"]` + `@media (prefers-color-scheme: dark)`),
 *   guaranteeing >= 7.0:1 readability in every color scheme.
 * ============================================================================
 *
 * In Memoriam: Sir Patrick Stewart (July 13, 1940 – October 28, 2026)
 * Second Star to the Right — A Cosmic Tribute from RaggieSoft
 * ============================================================================
 * File: pages/about/in-memoriam.php
 * Routes:
 *   - https://raggiesoft.com/in-memoriam (Primary canonical tribute URL)
 *   - https://raggiesoft.com/about/in-memoriam (Mission Profile alias)
 *
 * ARCHITECTURAL & EDITORIAL PURPOSE:
 * 1. Serves as the permanent creator's dedication and memorial page written in
 *    the personal voice of Michael P. Ragsdale (Founder & Systems Architect of
 *    RaggieSoft), honoring the life and legacy of Sir Patrick Stewart
 *    (July 13, 1940 – October 28, 2026).
 * 2. Preserves the childhood family memory that sparked the entire cosmic
 *    aesthetic of the RaggieSoft network: watching weekday evening television
 *    as a family (Local News -> National News -> Wheel of Fortune -> Jeopardy!
 *    -> Star Trek: The Next Generation) and learning from the Captain of the
 *    NCC-1701-D to look up at the night sky and wonder what is out there.
 * 3. Traces how that childhood sense of cosmic wonder directly inspired:
 *    - The Stardust Engine (https://stardust.raggiesoft.com)
 *    - "Escape Velocity (Ad Astra)" (https://music.raggiesoft.com/the-stardust-engine/1995-the-warehouse-tapes/escape-velocity-ad-astra)
 *    - The Twin Moons: Sanctuary (Zero-G) & Mile Marker 98 (https://music.raggiesoft.com/the-stardust-engine/2003-sanctuary-zero-g/moon-1-tidal-lock)
 *    - Starfield Calibration: Cosmic Tidal Lock Remixes (https://music.raggiesoft.com/the-stardust-engine/2011-starfield-calibration/the-stardust-engine)
 *    - Ocean View Archives & RaggieSoft Book Reader (https://books.raggiesoft.com)
 *    - The RaggieSoft Nebulae Observatory (https://nebulae.raggiesoft.com)
 *
 * LIFECYCLE & AUTO-EXPIRING BANNER COORDINATION:
 * - For 30 days following October 28, 2026 (through November 28, 2026 at
 *   23:59:59 EST), `raggiesoft-network.js` automatically displays a top-of-site
 *   `.rs-memoriam-bar` ribbon across all RaggieSoft properties linking here.
 * - After November 28, 2026, the temporary top ribbon sunsets automatically,
 *   while this page (`/in-memoriam`) remains permanently in the RaggieSoft
 *   Mission Profile archive alongside the permanent Creator's Dedication cards
 *   on `stardust.raggiesoft.com` and `nebulae.raggiesoft.com`.
 *
 * WCAG 2.1 AA / SECTION 508 & COPYRIGHT COMPLIANCE:
 * - 100% original typography and CSS starfield/nebula gradients—uses zero
 *   third-party studio trademarks, logos, or copyrighted celebrity photographs.
 * - Enforces >= 7.0:1 text contrast across both Light Mode (`[data-bs-theme="light"]`)
 *   and Dark Mode (`[data-bs-theme="dark"]`), with `text-wrap: balance` on
 *   headings and `text-wrap: pretty` on narrative paragraphs.
 * - Respects `@media (prefers-reduced-motion: reduce)`.
 * ============================================================================
 */

$pageTitle = "In Memoriam: Sir Patrick Stewart (1940–2026) | RaggieSoft";
$pageTheme = "raggiesoft";

// Resolve the active tribute window strictly in `America/New_York` Eastern Time:
//   - `'initial'`:          Initial 30-day mourning window (`<= 2026-11-28`).
//   - `'anniversary_2027'`: One-time 24-hour 1st anniversary on `2027-10-28`.
//   - `'birthday'`:         Annual 24-hour summer birthday celebration on `July 13` (`2027+`),
//                           or when previewed via `?tribute=preview`.
//   - `null`:               Permanent archival state on all other days.
$rsMemNow = new DateTimeImmutable('now', new DateTimeZone('America/New_York'));
$rsMemYmd = $rsMemNow->format('Y-m-d');
$rsMemYear = (int) $rsMemNow->format('Y');
$rsMemMd = $rsMemNow->format('m-d');
$rsMemParam = strtolower((string) ($_GET['tribute'] ?? $_GET['memoriam'] ?? ''));
$rsMemPreviewOn = in_array($rsMemParam, ['1', 'true', 'on', 'preview'], true);
$rsMemPreviewOff = in_array($rsMemParam, ['0', 'false', 'off', 'normal'], true);

$memoriamRibbonPhase = null;
if (!$rsMemPreviewOff) {
    if ($rsMemYmd <= '2026-11-28') {
        $memoriamRibbonPhase = 'initial';
    } elseif ($rsMemYmd === '2027-10-28') {
        $memoriamRibbonPhase = 'anniversary_2027';
    } elseif ($rsMemPreviewOn || ($rsMemYear >= 2027 && $rsMemMd === '07-13')) {
        $memoriamRibbonPhase = 'birthday';
    }
}
?>

<style>
  /* ==========================================================================
   * IN MEMORIAM COSMIC TRIBUTE STYLES (WCAG 2.1 AA Light & Dark Mode Safe)
   * ========================================================================== */
  /* Deep-Space "Second Star to the Right" Page Backdrop (Dark & Light Safe) */
  #main-content:has(.memoriam-page-shell),
  .memoriam-cosmic-backdrop {
    background-image:
      linear-gradient(180deg, rgba(248, 250, 252, 0.88) 0%, rgba(241, 245, 249, 0.92) 100%),
      url('https://assets.raggiesoft.com/raggiesoft-corporate/images/og/in-memoriam-deep-space-bg.jpg');
    background-size: cover;
    background-position: center top;
    background-attachment: fixed;
  }

  [data-bs-theme="dark"] #main-content:has(.memoriam-page-shell),
  [data-theme="dark"] #main-content:has(.memoriam-page-shell),
  [data-bs-theme="dark"] .memoriam-cosmic-backdrop,
  [data-theme="dark"] .memoriam-cosmic-backdrop {
    background-image:
      linear-gradient(180deg, rgba(4, 7, 17, 0.35) 0%, rgba(6, 10, 24, 0.58) 100%),
      url('https://assets.raggiesoft.com/raggiesoft-corporate/images/og/in-memoriam-deep-space-bg.jpg') !important;
    background-size: cover;
    background-position: center top;
    background-attachment: fixed;
  }

  @media (prefers-color-scheme: dark) {
    :root:not([data-bs-theme="light"]):not([data-theme="light"]) #main-content:has(.memoriam-page-shell),
    :root:not([data-bs-theme="light"]):not([data-theme="light"]) .memoriam-cosmic-backdrop {
      background-image:
        linear-gradient(180deg, rgba(4, 7, 17, 0.35) 0%, rgba(6, 10, 24, 0.58) 100%),
        url('https://assets.raggiesoft.com/raggiesoft-corporate/images/og/in-memoriam-deep-space-bg.jpg') !important;
      background-size: cover;
      background-position: center top;
      background-attachment: fixed;
    }
  }

  .memoriam-page-shell {
    --mem-surface: rgba(255, 255, 255, 0.96);
    --mem-surface-elevated: #f8fafc;
    --mem-border: #cbd5e1;
    --mem-border-gold: #b45309;
    --mem-text: #0f172a;
    --mem-text-secondary: #334155;
    --mem-accent-gold: #854d0e;
    --mem-accent-cyan: #0369a1;
    --mem-badge-bg: #fef3c7;
    --mem-badge-text: #78350f;
    --mem-quote-bg: #f1f5f9;
    color: var(--mem-text);
  }

  [data-bs-theme="dark"] .memoriam-page-shell,
  [data-theme="dark"] .memoriam-page-shell {
    --mem-surface: rgba(9, 13, 24, 0.9);
    --mem-surface-elevated: rgba(15, 23, 42, 0.92);
    --mem-border: rgba(148, 163, 184, 0.35);
    --mem-border-gold: rgba(251, 191, 36, 0.6);
    --mem-text: #f8fafc;
    --mem-text-secondary: #cbd5e1;
    --mem-accent-gold: #fbbf24;
    --mem-accent-cyan: #38bdf8;
    --mem-badge-bg: rgba(251, 191, 36, 0.16);
    --mem-badge-text: #fde68a;
    --mem-quote-bg: rgba(15, 23, 42, 0.95);
  }

  @media (prefers-color-scheme: dark) {
    :root:not([data-bs-theme="light"]):not([data-theme="light"]) .memoriam-page-shell {
      --mem-surface: rgba(9, 13, 24, 0.9);
      --mem-surface-elevated: rgba(15, 23, 42, 0.92);
      --mem-border: rgba(148, 163, 184, 0.35);
      --mem-border-gold: rgba(251, 191, 36, 0.6);
      --mem-text: #f8fafc;
      --mem-text-secondary: #cbd5e1;
      --mem-accent-gold: #fbbf24;
      --mem-accent-cyan: #38bdf8;
      --mem-badge-bg: rgba(251, 191, 36, 0.16);
      --mem-badge-text: #fde68a;
      --mem-quote-bg: rgba(15, 23, 42, 0.95);
    }
  }

  /* Modern Web Guidance: improve-text-layout-and-legibility */
  .memoriam-page-shell h1,
  .memoriam-page-shell h2,
  .memoriam-page-shell h3,
  .memoriam-page-shell h4 {
    text-wrap: balance;
  }

  .memoriam-page-shell p,
  .memoriam-page-shell blockquote,
  .memoriam-page-shell li {
    text-wrap: pretty;
  }

  /* Permanent Frosted Obsidian Glass Memorial Hero over the Single Deep-Space Vista */
  .memoriam-hero {
    position: relative;
    background: linear-gradient(
      135deg,
      rgba(6, 10, 24, 0.86) 0%,
      rgba(11, 17, 36, 0.78) 55%,
      rgba(6, 10, 24, 0.84) 100%
    );
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    color: #f8fafc !important;
    border: 1.5px solid rgba(251, 191, 36, 0.65);
    border-radius: 1rem;
    padding: 3rem 2rem;
    box-shadow: 0 24px 55px rgba(0, 0, 0, 0.65);
    overflow: hidden;
  }

  .memoriam-hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.32rem 0.85rem;
    border-radius: 999px;
    background-color: rgba(251, 191, 36, 0.16);
    border: 1px solid rgba(251, 191, 36, 0.6);
    color: #fde68a !important;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 0.76rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: 1.15rem;
  }

  .memoriam-hero-title {
    color: #ffffff !important;
    font-family: 'Audiowide', system-ui, sans-serif;
    letter-spacing: 0.03em;
    margin-bottom: 0.5rem;
  }

  .memoriam-hero-dates {
    color: #fbbf24 !important;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 1.05rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin-bottom: 1.25rem;
  }

  .memoriam-hero-lead {
    color: #e2e8f0 !important;
    max-width: 72ch;
    margin: 0 auto;
    font-size: 1.1rem;
    line-height: 1.7;
  }

  /* High-Contrast Hero & Card Secondary Buttons (WCAG 2.1 AA >= 14.5:1) */
  .memoriam-btn-hero-secondary {
    background-color: rgba(15, 23, 42, 0.92) !important;
    color: #ffffff !important;
    border: 1.5px solid rgba(248, 250, 252, 0.85) !important;
    font-weight: 700 !important;
    transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
  }

  .memoriam-btn-hero-secondary:hover,
  .memoriam-btn-hero-secondary:focus-visible {
    background-color: #ffffff !important;
    color: #090d16 !important;
    border-color: #ffffff !important;
  }

  .memoriam-btn-card-secondary {
    background-color: var(--mem-surface-elevated) !important;
    color: var(--mem-text) !important;
    border: 1.5px solid var(--mem-border-gold) !important;
    font-weight: 600 !important;
    transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
  }

  .memoriam-btn-card-secondary:hover,
  .memoriam-btn-card-secondary:focus-visible {
    background-color: #fbbf24 !important;
    color: #090d16 !important;
    border-color: #fbbf24 !important;
  }

  /* Narrative & Pillar Cards */
  .memoriam-card {
    background-color: var(--mem-surface);
    color: var(--mem-text);
    border: 1px solid var(--mem-border);
    border-radius: 0.85rem;
    padding: 1.75rem;
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.25);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    height: 100%;
  }

  .memoriam-card-gold {
    border-color: var(--mem-border-gold);
  }

  .memoriam-section-eyebrow {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 0.74rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--mem-accent-gold);
    display: block;
    margin-bottom: 0.35rem;
  }

  /* Weekday Evening TV Schedule Timeline List */
  .tv-schedule-list {
    list-style: none;
    padding: 0;
    margin: 1.25rem 0;
    display: flex;
    flex-direction: column;
    gap: 0.65rem;
  }

  .tv-schedule-item {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    padding: 0.75rem 1rem;
    border-radius: 0.65rem;
    background-color: var(--mem-surface-elevated);
    border: 1px solid var(--mem-border);
    font-weight: 600;
  }

  .tv-schedule-item.is-highlight {
    border-color: var(--mem-border-gold);
    background-color: var(--mem-badge-bg);
    color: var(--mem-badge-text);
    font-weight: 700;
  }

  .tv-schedule-step {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 999px;
    background-color: var(--mem-accent-cyan);
    color: #ffffff;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 0.78rem;
    font-weight: 800;
    flex-shrink: 0;
  }

  .tv-schedule-item.is-highlight .tv-schedule-step {
    background-color: #d97706;
    color: #ffffff;
  }

  .memoriam-blockquote {
    background-color: var(--mem-quote-bg);
    border-left: 4px solid var(--mem-border-gold);
    border-radius: 0 0.75rem 0.75rem 0;
    padding: 1.25rem 1.5rem;
    margin: 1.5rem 0;
    color: var(--mem-text);
    font-size: 1.05rem;
    line-height: 1.7;
  }

  .memoriam-pill-badge {
    display: inline-block;
    padding: 0.22rem 0.65rem;
    border-radius: 999px;
    background-color: var(--mem-badge-bg);
    color: var(--mem-badge-text);
    border: 1px solid var(--mem-border-gold);
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 0.65rem;
  }

  .memoriam-page-shell a:focus-visible,
  .memoriam-page-shell .btn:focus-visible {
    outline: 3px solid var(--mem-accent-cyan);
    outline-offset: 2px;
  }
</style>

<div class="container py-4 py-md-5 memoriam-page-shell">

  <?php /* Semantic `<header>` hero monument (`data-theme="dark"` locks gold/slate contrast over the frosted obsidian glass panel) */ ?>
  <!-- =====================================================================
       1. HERO MONUMENT: SECOND STAR TO THE RIGHT
       ===================================================================== -->
  <header class="memoriam-hero text-center mb-5" data-theme="dark" data-bs-theme="dark">
    <div class="memoriam-hero-eyebrow">
      <span aria-hidden="true">✦</span>
      <span>Second Star to the Right &bull; Creator&rsquo;s Cosmic Tribute</span>
    </div>
    <h1 class="display-5 fw-bold memoriam-hero-title">
      In Memoriam: Sir Patrick Stewart
    </h1>
    <p class="memoriam-hero-dates">
      July 13, 1940 &ndash; October 28, 2026
    </p>
    <p class="memoriam-hero-lead">
      To the Captain of the <em>NCC-1701-D</em> who taught a kid watching weeknight television with his family to look up at the night sky, wonder what is out there, and believe that humanity&rsquo;s finest frontier is reached through curiosity, empathy, and imagination.
    </p>
    <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
      <a href="https://stardust.raggiesoft.com" class="btn btn-warning fw-bold">
        <i class="ph-duotone ph-rocket-launch me-1" aria-hidden="true"></i> Visit The Stardust Engine
      </a>
      <a href="https://music.raggiesoft.com/the-stardust-engine/1995-the-warehouse-tapes/escape-velocity-ad-astra" class="btn memoriam-btn-hero-secondary">
        <i class="ph-duotone ph-headphones me-1" aria-hidden="true"></i> Listen to &ldquo;Escape Velocity (Ad Astra)&rdquo;
      </a>
      <a href="https://nebulae.raggiesoft.com" class="btn memoriam-btn-hero-secondary">
        <i class="ph-duotone ph-planet me-1" aria-hidden="true"></i> Explore Caelum-IV (Nebulae)
      </a>
      <a href="/about" class="btn memoriam-btn-hero-secondary">
        <i class="ph-duotone ph-arrow-left me-1" aria-hidden="true"></i> Mission Profile
      </a>
    </div>
  </header>

  <!-- =====================================================================
       2. PERSONAL LETTER FROM MICHAEL P. RAGSDALE: WEEKNIGHT TELEVISION
       ===================================================================== -->
  <div class="row g-4 mb-5">
    <div class="col-lg-7">
      <article class="memoriam-card memoriam-card-gold" aria-labelledby="living-room-heading">
        <span class="memoriam-section-eyebrow">A Personal Note from Michael P. Ragsdale</span>
        <h2 id="living-room-heading" class="h3 fw-bold mb-3">
          Five Shows Every Weeknight, and the Hour That Opened the Universe
        </h2>

        <p>
          When I was a kid, weekday evening television in our house wasn&rsquo;t background noise&mdash;it was a shared family ritual. Every Monday through Friday evening, sitting together in the living room, our television schedule always followed the exact same five-part cadence:
        </p>

        <?php /* Ordered list `<ol role="list">` (`list-style: none` in CSS otherwise strips list semantics in WebKit VoiceOver unless `role="list"` is explicitly preserved!) */ ?>
        <ol class="tv-schedule-list" role="list" aria-label="Childhood weekday evening family television schedule">
          <li class="tv-schedule-item">
            <span class="tv-schedule-step" aria-hidden="true">1</span>
            <span>Local News</span>
          </li>
          <li class="tv-schedule-item">
            <span class="tv-schedule-step" aria-hidden="true">2</span>
            <span>National News</span>
          </li>
          <li class="tv-schedule-item">
            <span class="tv-schedule-step" aria-hidden="true">3</span>
            <span><em>Wheel of Fortune</em></span>
          </li>
          <li class="tv-schedule-item">
            <span class="tv-schedule-step" aria-hidden="true">4</span>
            <span><em>Jeopardy!</em></span>
          </li>
          <li class="tv-schedule-item is-highlight">
            <span class="tv-schedule-step" aria-hidden="true">5</span>
            <span><em>Star Trek: The Next Generation</em> &mdash; Aboard the <em>NCC-1701-D</em></span>
          </li>
        </ol>

        <p>
          The news anchored us in the real world of the day; <em>Wheel of Fortune</em> and <em>Jeopardy!</em> got everyone in the room calling out letters and answers together. And then, right after <em>Jeopardy!</em> wrapped up, the living room quieted down as the brass fanfare swelled, the stars streaked past the screen, and a steady, unmistakable voice invited us to explore the unknown.
        </p>

        <blockquote class="memoriam-blockquote">
          <p class="mb-2 fw-semibold">
            &ldquo;If we didn&rsquo;t watch <em>Star Trek: The Next Generation</em> as a family when I was little, I never would&rsquo;ve had the mind to want to wonder what is out there. And if I never wondered what was out there, I never would&rsquo;ve had the imagination to build a network of websites, songs, and stories themed to the cosmos.&rdquo;
          </p>
          <footer class="small opacity-75">
            &mdash; <strong>Michael P. Ragsdale</strong>, Founder &amp; Architect of RaggieSoft
          </footer>
        </blockquote>

        <p class="mb-0">
          As the Captain of the <em>NCC-1701-D</em>, Sir Patrick Stewart showed a kid watching weeknight television that leadership didn&rsquo;t mean being the loudest voice in the room. It meant listening closely, defending the dignity of others, treating science and art as twin halves of the human spirit, and looking out at a vast, intimidating universe with calm curiosity instead of fear.
        </p>
      </article>
    </div>

    <div class="col-lg-5">
      <aside class="memoriam-card d-flex flex-column justify-content-between" aria-labelledby="legacy-compass-heading">
        <div>
          <span class="memoriam-section-eyebrow">The Moral &amp; Creative Compass</span>
          <h2 id="legacy-compass-heading" class="h4 fw-bold mb-3">
            Why the Bridge of the <em>NCC-1701-D</em> Matters Here
          </h2>
          <p>
            Every creative universe has a point of ignition&mdash;an early memory that quietly shapes everything built decades later. Across the RaggieSoft network, our recurring themes trace straight back to those weeknights in front of the family television:
          </p>
          <ul class="ps-3 mb-4">
            <li class="mb-2">
              <strong>The Cosmos as a Sanctuary:</strong> Space in our stories isn&rsquo;t a cold void; it is a place of wonder, mathematical harmony, and refuge.
            </li>
            <li class="mb-2">
              <strong>Dignity &amp; Principle Over Profit:</strong> Whether it is <a href="https://stardust.raggiesoft.com/story/nine-figure-refusal">The Stardust Engine walking away from a predatory corporate contract</a> or keeping our code and creative archives open under MIT and CC BY-SA 4.0 licenses, integrity always comes first.
            </li>
            <li class="mb-0">
              <strong>No One Left Behind:</strong> Every ship, stage, and web application we build is engineered around universal accessibility and chosen family.
            </li>
          </ul>
        </div>

        <?php /* Dynamic status notice driven by `$memoriamRibbonPhase`: reflects the active 24-hour remembrance on Oct 28, 2027 & every July 13, or permanent archival copy on all other days */ ?>
        <div class="p-3 rounded-3 border" style="background-color: var(--mem-surface-elevated); border-color: var(--mem-border) !important;">
          <div class="small fw-bold text-uppercase mb-1" style="color: var(--mem-accent-gold);">
            <i class="ph-duotone ph-shooting-star me-1" aria-hidden="true"></i> Network Observatory Status
          </div>
          <?php if ($memoriamRibbonPhase === 'initial'): ?>
            <p class="small mb-0" style="color: var(--mem-text-secondary);">
              <strong>30-Day Network-Wide Tribute Active (Oct 28 &ndash; Nov 28, 2026):</strong> All RaggieSoft properties currently carry the top-of-site <em>&ldquo;Second Star to the Right&rdquo;</em> memorial ribbon. After November 28, 2026, the top ribbon will sunset automatically while this dedication page remains permanently in the archive.
            </p>
          <?php elseif ($memoriamRibbonPhase === 'anniversary_2027'): ?>
            <p class="small mb-0" style="color: var(--mem-text-secondary);">
              <strong>First-Year Remembrance Active (October 28, 2027):</strong> Today across the RaggieSoft network, our <em>&ldquo;Second Star to the Right&rdquo;</em> ribbon returns for twenty-four hours to mark one year since Sir Patrick Stewart&rsquo;s passing&mdash;continuing each summer on his July 13 birthday.
            </p>
          <?php elseif ($memoriamRibbonPhase === 'birthday'): ?>
            <p class="small mb-0" style="color: var(--mem-text-secondary);">
              <strong>Annual Birthday Remembrance Active (July 13):</strong> Today across the RaggieSoft network, our <em>&ldquo;Second Star to the Right&rdquo;</em> ribbon returns for twenty-four hours in celebration of Sir Patrick Stewart&rsquo;s July 13 birthday and the lifelong sense of cosmic wonder his work inspired.
            </p>
          <?php else: ?>
            <p class="small mb-0" style="color: var(--mem-text-secondary);">
              <strong>Permanent Archival Dedication &amp; Annual July 13 Return:</strong> Following our initial 30-day tribute (Oct 28 &ndash; Nov 28, 2026), this page stands permanently in the RaggieSoft Mission Profile archive&mdash;returning across the network for twenty-four hours on October 28, 2027, and every summer on Sir Patrick Stewart&rsquo;s July 13 birthday.
            </p>
          <?php endif; ?>
        </div>
      </aside>
    </div>
  </div>

  <!-- =====================================================================
       3. THE COSMIC LINEAGE: HOW THAT SPARK BUILT THIS NETWORK
       ===================================================================== -->
  <section class="mb-5" aria-labelledby="cosmic-lineage-heading">
    <div class="border-bottom pb-3 mb-4" style="border-color: var(--mem-border) !important;">
      <span class="memoriam-section-eyebrow">From the Living Room to the Stars</span>
      <h2 id="cosmic-lineage-heading" class="h3 fw-bold mb-1">
        Where That Childhood Wonder Lives Across RaggieSoft
      </h2>
      <p class="mb-0" style="color: var(--mem-text-secondary);">
        Every cosmic title, progressive rock suite, and star-chart on this network carries a piece of that weeknight television inspiration.
      </p>
    </div>

    <div class="row g-4">
      <!-- Card 1: The Stardust Engine -->
      <div class="col-md-6">
        <article class="memoriam-card d-flex flex-column justify-content-between">
          <div>
            <span class="memoriam-pill-badge">1. The Band &amp; The Cosmic Portal</span>
            <h3 class="h5 fw-bold mb-2">
              <a href="https://stardust.raggiesoft.com" class="text-decoration-none" style="color: var(--mem-text);">
                The Stardust Engine (<code>stardust.raggiesoft.com</code>)
              </a>
            </h3>
            <p class="small" style="color: var(--mem-text-secondary);">
              In our lore, when siblings Ryan and Cassidy O&rsquo;Connell and their twin cousins Evan and Tyler Wright formed their band at CPI in 1986, they named it after the very first song they wrote together&mdash;<a href="https://music.raggiesoft.com/the-stardust-engine/1987-electric-color/the-stardust-engine"><strong>&ldquo;The Stardust Engine&rdquo;</strong></a>&mdash;celebrating their shared love of the cosmos (<em>&ldquo;Stardust&rdquo;</em>) and the rockets to get you there (<em>&ldquo;Engine&rdquo;</em>). That title only exists because a kid grew up looking toward the stars at 8:00 PM on weeknights.
            </p>
          </div>
          <div class="d-flex flex-wrap gap-2 mt-3">
            <a href="https://stardust.raggiesoft.com" class="btn btn-sm btn-primary text-white fw-bold">
              <i class="ph-duotone ph-rocket-launch me-1" aria-hidden="true"></i> Explore Stardust Portal
            </a>
            <a href="https://books.raggiesoft.com/stardust-engine" class="btn btn-sm memoriam-btn-card-secondary">
              <i class="ph-duotone ph-book-open me-1" aria-hidden="true"></i> Read Band Novel
            </a>
          </div>
        </article>
      </div>

      <!-- Card 2: Escape Velocity (Ad Astra) -->
      <div class="col-md-6">
        <article class="memoriam-card d-flex flex-column justify-content-between">
          <div>
            <span class="memoriam-pill-badge">2. The 15:33 Four-Movement Suite</span>
            <h3 class="h5 fw-bold mb-2">
              <a href="https://music.raggiesoft.com/the-stardust-engine/1995-the-warehouse-tapes/escape-velocity-ad-astra" class="text-decoration-none" style="color: var(--mem-text);">
                &ldquo;Escape Velocity (Ad Astra)&rdquo; (1995 / 2016)
              </a>
            </h3>
            <p class="small" style="color: var(--mem-text-secondary);">
              Cassidy O&rsquo;Connell&rsquo;s four-movement progressive rock autobiography&mdash;known to fans simply as <strong>&ldquo;Ad Astra&rdquo;</strong>&mdash;charts a literal voyage from terrestrial confinement into weightless deep space (<em>Movement III: The Cosmos</em>) before landing on a new exoplanet horizon (<em>Movement IV: Re-entry &mdash; The New World</em>). Both the 15:33 studio master on <em>The Warehouse Tapes</em> and the 13:03 live stadium performance on <em>Live at the Crucible</em> are love letters to cosmic exploration.
            </p>
          </div>
          <div class="d-flex flex-wrap gap-2 mt-3">
            <a href="https://music.raggiesoft.com/the-stardust-engine/1995-the-warehouse-tapes/escape-velocity-ad-astra" class="btn btn-sm btn-primary text-white fw-bold">
              <i class="ph-duotone ph-headphones me-1" aria-hidden="true"></i> Stream 1995 Studio Suite (15:33)
            </a>
            <a href="https://music.raggiesoft.com/the-stardust-engine/2016-live-at-the-crucible/escape-velocity-ad-astra" class="btn btn-sm memoriam-btn-card-secondary">
              <i class="ph-duotone ph-waveform me-1" aria-hidden="true"></i> Stream 2016 Crucible Live (13:03)
            </a>
          </div>
        </article>
      </div>

      <!-- Card 3: The Twin Moons -->
      <div class="col-md-6">
        <article class="memoriam-card d-flex flex-column justify-content-between">
          <div>
            <span class="memoriam-pill-badge">3. Dual Planetarium Concept Albums</span>
            <h3 class="h5 fw-bold mb-2">
              <a href="https://music.raggiesoft.com/the-stardust-engine/2003-sanctuary-zero-g/moon-1-tidal-lock" class="text-decoration-none" style="color: var(--mem-text);">
                <em>The Twin Moons</em>: <em>Sanctuary (Zero-G)</em> &amp; <em>Mile Marker 98</em> (2003)
              </a>
            </h3>
            <p class="small" style="color: var(--mem-text-secondary);">
              Classic science fiction taught us that astrophysical phenomena&mdash;synchronous tidal locks, periapsis slingshots, the Goldilocks zone, and the Roche limit&mdash;are also mirrors for human loyalty and survival. Our 2003 dual planetarium project pairs Cassidy&rsquo;s zero-gravity <em>Cosmic Tidal Lock Sound&trade;</em> on <a href="https://music.raggiesoft.com/the-stardust-engine/2003-sanctuary-zero-g/moon-1-tidal-lock"><em>Sanctuary (Zero-G)</em></a> with Ryan&rsquo;s heavy-rock orbital rescue on <a href="https://music.raggiesoft.com/the-stardust-engine/2003-mile-marker-98/moon-2-roche-limit"><em>Mile Marker 98</em></a>, uniting on <a href="https://music.raggiesoft.com/the-stardust-engine/2003-mile-marker-98/twin-moons-touchdown"><em>&ldquo;Twin Moons: Touchdown.&rdquo;</em></a>
            </p>
          </div>
          <div class="d-flex flex-wrap gap-2 mt-3">
            <a href="https://music.raggiesoft.com/the-stardust-engine/2003-sanctuary-zero-g/moon-1-tidal-lock" class="btn btn-sm btn-primary text-white fw-bold">
              <i class="ph-duotone ph-planet me-1" aria-hidden="true"></i> Moon 1: Sanctuary (Zero-G)
            </a>
            <a href="https://music.raggiesoft.com/the-stardust-engine/2003-mile-marker-98/moon-2-roche-limit" class="btn btn-sm memoriam-btn-card-secondary">
              <i class="ph-duotone ph-meteor me-1" aria-hidden="true"></i> Moon 2: Mile Marker 98
            </a>
          </div>
        </article>
      </div>

      <!-- Card 4: Starfield Calibration (Cosmic Tidal Lock Remixes) -->
      <div class="col-md-6">
        <article class="memoriam-card d-flex flex-column justify-content-between">
          <div>
            <span class="memoriam-pill-badge">4. Cosmic Tidal Lock&trade; Remix Album</span>
            <h3 class="h5 fw-bold mb-2">
              <a href="https://music.raggiesoft.com/the-stardust-engine/2011-starfield-calibration/the-stardust-engine" class="text-decoration-none" style="color: var(--mem-text);">
                <em>Starfield Calibration</em> (2011)
              </a>
            </h3>
            <p class="small" style="color: var(--mem-text-secondary);">
              A 14-track <em>Cosmic Tidal Lock&trade;</em> remix album of classic Stardust Engine songs&mdash;led by <a href="https://music.raggiesoft.com/the-stardust-engine/2011-starfield-calibration/the-stardust-engine"><strong><em>&ldquo;The Stardust Engine (Cosmic Tidal Lock Mix)&rdquo;</em></strong></a> (<em>&ldquo;We were looking for a signal / A beacon in the endless black&rdquo;</em>) alongside <a href="https://music.raggiesoft.com/the-stardust-engine/2011-starfield-calibration/electric-color"><em>&ldquo;Electric Color,&rdquo;</em></a> <a href="https://music.raggiesoft.com/the-stardust-engine/2011-starfield-calibration/my-anchor-holds"><em>&ldquo;My Anchor Holds,&rdquo;</em></a> and <a href="https://music.raggiesoft.com/the-stardust-engine/2011-starfield-calibration/the-horizon-line"><em>&ldquo;The Horizon Line&rdquo;</em></a> inside a zero-gravity planetarium dome. I never would have done these remixes if Captain Picard hadn&rsquo;t given me the curiosity to look up and wonder what&rsquo;s out there.
            </p>
          </div>
          <div class="d-flex flex-wrap gap-2 mt-3">
            <a href="https://music.raggiesoft.com/the-stardust-engine/2011-starfield-calibration" class="btn btn-sm btn-primary text-white fw-bold">
              <i class="ph-duotone ph-planet me-1" aria-hidden="true"></i> Stream Starfield Calibration (14 Tracks)
            </a>
            <a href="https://music.raggiesoft.com/the-stardust-engine/2011-starfield-calibration/the-stardust-engine" class="btn btn-sm memoriam-btn-card-secondary">
              <i class="ph-duotone ph-headphones me-1" aria-hidden="true"></i> &ldquo;The Stardust Engine&rdquo; (Cosmic Tidal Lock Mix)
            </a>
          </div>
        </article>
      </div>

      <!-- Card 5: Nebulae (Caelum-IV) & Escape Velocity: Ad Astra Chronicles -->
      <div class="col-12">
        <article class="memoriam-card d-flex flex-column justify-content-between">
          <div>
            <span class="memoriam-pill-badge">5. The New World &amp; Star Date Chronicles</span>
            <h3 class="h5 fw-bold mb-2">
              <a href="https://nebulae.raggiesoft.com" class="text-decoration-none" style="color: var(--mem-text);">
                RaggieSoft Nebulae (Caelum-IV) &amp; <em>Escape Velocity: Ad Astra</em>
              </a>
            </h3>
            <p class="small" style="color: var(--mem-text-secondary);">
              During Movement IV of <em>&ldquo;Escape Velocity (Ad Astra),&rdquo;</em> Cassidy and her family set down aboard the <em>U.S.S. Aethelgard</em> on <strong>Caelum-IV</strong> (<a href="https://nebulae.raggiesoft.com"><code>nebulae.raggiesoft.com</code></a>)&mdash;a tidally locked, purple-ocean moon orbiting the ringed super-Jovian Vespera (<em>Kepler-442c</em>) where the living biosphere pulses at 120.0 BPM. Follow their exploration in the <a href="https://books.raggiesoft.com/ad-astra"><strong><em>Escape Velocity: Ad Astra</em></strong></a> book series (logged at <code>Stardate 49601.0</code>) alongside <a href="https://books.raggiesoft.com/knox"><strong><em>Project: KNOX</em></strong></a>.
            </p>
          </div>
          <div class="d-flex flex-wrap gap-2 mt-3">
            <a href="https://nebulae.raggiesoft.com" class="btn btn-sm btn-primary text-white fw-bold">
              <i class="ph-duotone ph-planet me-1" aria-hidden="true"></i> Explore Caelum-IV (Nebulae)
            </a>
            <a href="https://books.raggiesoft.com/ad-astra" class="btn btn-sm memoriam-btn-card-secondary">
              <i class="ph-duotone ph-book-open-text me-1" aria-hidden="true"></i> Read Ad Astra (Stardate 49601)
            </a>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- =====================================================================
       4. CLOSING BENEDICTION & LEGAL / FICTITIOUS ENTITIES DISCLAIMER
       ===================================================================== -->
  <section class="memoriam-card memoriam-card-gold text-center mb-4" aria-labelledby="closing-tribute-heading">
    <span class="memoriam-section-eyebrow">Ad Astra Per Aspera (To the Stars Through Hardships)</span>
    <h2 id="closing-tribute-heading" class="h4 fw-bold mb-2">
      &ldquo;Where to? Second star to the right, and straight on &rsquo;til morning!&rdquo;
    </h2>
    <p class="mx-auto mb-2" style="max-width: 68ch; color: var(--mem-text-secondary);">
      Whenever someone visits a RaggieSoft property, streams a cosmic synth-rock suite in <a href="https://music.raggiesoft.com">RaggieSoft Engine Room</a>, explores <a href="https://nebulae.raggiesoft.com">Caelum-IV on Nebulae</a>, or reads a chapter in the <a href="https://books.raggiesoft.com">RaggieSoft Book Reader</a>, a quiet part of that experience owes its existence to a family sitting together in the living room after <em>Jeopardy!</em> and looking out at the stars from the bridge of the <em>NCC-1701-D</em>.
    </p>
    <p class="mb-0 fw-bold" style="color: var(--mem-accent-gold);">
      <em>Ad astra per aspera</em>, Captain. Thank you for the stars.
    </p>
  </section>

  <?php /* `role="note"` landmark clarifying non-commercial creator attribution and the RaggieSoft Fictitious Persons & Entities Disclaimer */ ?>
  <div class="p-3 rounded-3 border small" style="background-color: var(--mem-surface-elevated); border-color: var(--mem-border) !important; color: var(--mem-text-secondary);" role="note" aria-label="Editorial and Fictitious Entities Disclaimer">
    <strong>Editorial Tribute &amp; Fictitious Entities Notice:</strong> This page is a non-commercial, personal creator&rsquo;s tribute written by <strong>Michael P. Ragsdale</strong> honoring the life and cultural impact of <strong>Sir Patrick Stewart (1940–2026)</strong>. <em>Star Trek: The Next Generation</em> and <em>NCC-1701-D</em> are referenced strictly for historical commentary and personal attribution; RaggieSoft is wholly independent and is not affiliated with or endorsed by Paramount Global. All RaggieSoft narrative characters, bands (including <em>The Stardust Engine</em>), universities (including <em>Commonwealth Polytechnic Institute / CPI</em>, <em>The Forgers</em>, and <em>The Crucible</em>), corporations (including <em>OmniCorp</em>, <em>Apex Records</em>, <em>Prairie Coachworks</em>, and <em>Sainte-Claire</em>), transit agencies (<em>Blue Ridge Transit</em>), in-universe legal filings, and any entity with <strong>&ldquo;LLC&rdquo;</strong> in its name (including <em>Engine Room Records, LLC</em>) are works of fiction. Any resemblance to actual persons (living or dead), businesses, institutions, or events is purely coincidental.
  </div>

</div>

