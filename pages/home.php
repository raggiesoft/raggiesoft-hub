<?php
/**
 * ============================================================================
 * READ-ALONG TEACHING GUIDE (100-LEVEL COURSE EDITION)
 * ============================================================================
 * File: /pages/home.php
 * Role: Refreshed Multilingual Editorial Homepage ("The RaggieSoft Cultural House")
 * Route Manifests:
 *   - `/data/routes/core.json` -> `"/"` (`"view": "pages/home"`)
 *   - `/data/routes/locales.json` -> `"/x-valdauran"`, `"/fr-ca"`, `"/en-gb"`,
 *     `"/en-ca"`, `"/de"`, `"/fr"`, `"/cs"`, `"/la"` (`"view": "pages/home"`)
 *
 * WHAT THIS FILE DOES (PLAIN-ENGLISH OVERVIEW):
 *   Serves the front door of the RaggieSoft network (`https://raggiesoft.com/`)
 *   as a warm, story-first editorial cultural house — replacing the retired
 *   50/50 split screen so visitors immediately see real novels, original albums,
 *   interactive worlds, calm desktop apps, and the latest dispatches from
 *   Hallie Sutton & Jonah Holbrook in Cloudbrook Hollow:
 *     1. Editorial Welcome Hero & Valdaura World Marquee:
 *        - Welcomes readers and listeners in all 9 languages, with an integrated
 *          language bar that remembers your choice across the entire RaggieSoft
 *          network (`rs_valdaura_locale` on `.raggiesoft.com`).
 *        - Highlights *The Keys to Pieralta*, *Republica de Valdaura* (and
 *          *Lexicòn Valdauràn*), and *Castèld de Pieralta* right above the fold.
 *        - Includes a slim, dignified Builder & Portfolio strip for visitors
 *          seeking Michael P. Ragsdale's engineering portfolio, RaggieSoft Studio,
 *          or commercial licensing.
 *     2. Time-Gated "Second Star to the Right" Tribute (Oct 28, 2027 & every July 13)
 *        and the accessible AI Transparency Notice.
 *     3. Visual Shelf 1 (`#shelf-books`): Six tactile `2:3` book covers spanning
 *        *Ocean View Archives*, *RaggieSoft Story Crossroads*, and *The Great Beyond*.
 *     4. Visual Shelf 2 (`#shelf-worlds`): Six widescreen `16:9` companion portals
 *        (*Republica de Valdaura*, *Castèld de Pieralta*, *Cedar Run*,
 *        *Story Crossroads*, *Nebulae: Caelum-IV*, and *The Great Beyond*).
 *     5. Visual Shelf 3 (`#shelf-music`): Seven original bands on *Engine Room Records*
 *        streaming with three-line synced lyrics in *The Listening Room*.
 *     6. Live Cloudbrook Hollow Dispatch Strip (`#cloudbrook-updates`): Reads the
 *        3 newest dispatches directly from `updates.raggiesoft.com`'s local JSON
 *        feed on disk in `< 1ms` (zero external network latency!).
 *     7. Guided Wings & Open Culture (`#guided-wings`): *Jessica's Study*,
 *        *The Uncharted Waystation* global directory, *RaggieSoft Launcher*,
 *        and `CC BY-SA 4.0 / MIT` open-culture licensing.
 * ============================================================================
 */

$rsHomeLocale = rsHubActiveLocale();
$rsHomeLocaleDef = rsHubActiveLocaleDef();
$rsHomeAllLocales = rsHubLocaleDefinitions();
$pageTitle = rsHubT('meta.pageTitle');

/**
 * Loads the 3 most recent studio dispatches directly from `updates.raggiesoft.com`'s
 * local `feed.json` on disk:
 *   - Production Linux VPS: `/var/www/updates.raggiesoft.com/feed.json`
 *   - Local macOS / Windows workspace: `.../raggiesoft.com/subdomains/updates/dist/feed.json`
 * Falls back gracefully to static entries if `feed.json` is absent during a cold build.
 */
$rsCloudbrookUpdates = [];
$rsFeedCandidates = [
    dirname(ROOT_PATH) . '/updates.raggiesoft.com/feed.json',
    dirname(ROOT_PATH) . '/subdomains/updates/dist/feed.json',
];
foreach ($rsFeedCandidates as $candidatePath) {
    if (is_file($candidatePath) && is_readable($candidatePath)) {
        $rawFeed = @file_get_contents($candidatePath);
        if ($rawFeed !== false) {
            $decodedFeed = json_decode($rawFeed, true);
            if (is_array($decodedFeed) && !empty($decodedFeed['items']) && is_array($decodedFeed['items'])) {
                foreach (array_slice($decodedFeed['items'], 0, 3) as $feedItem) {
                    $rawDate = (string) ($feedItem['date_published'] ?? '');
                    $niceDate = '';
                    if ($rawDate !== '') {
                        try {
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

if (empty($rsCloudbrookUpdates)) {
    $rsCloudbrookUpdates = [
        [
            'title' => 'Nine Languages on the RaggieSoft Front Door — Connected to Valdaura & Castèld de Pieralta',
            'summary' => 'Browse RaggieSoft.com in nine languages remembered automatically across Republica de Valdaura and Castèld de Pieralta.',
            'url' => 'https://updates.raggiesoft.com/',
            'date' => 'Dec 13, 2026',
            'image' => $cdnBaseUrl . '/raggiesoft-books/images/scenes/pieralta/e004-c004-p001-four-cousins-ramparts.jpg',
            'tags' => ['Websites', 'Books & Crossroads'],
        ],
    ];
}
?>

<style>
    /* ==========================================================================
     * 1. EDITORIAL CULTURAL HOUSE HERO (Light & Dark Mode >= 4.5:1 Contrast)
     * ========================================================================== */
    .rs-ed-hero {
        position: relative;
        overflow: hidden;
        padding: 2.75rem 0 2.25rem;
        background:
            radial-gradient(circle at 14% 18%, rgba(29, 79, 145, 0.1) 0%, transparent 48%),
            radial-gradient(circle at 86% 24%, rgba(217, 119, 6, 0.09) 0%, transparent 46%),
            var(--bs-body-bg);
        border-bottom: 1px solid rgba(100, 116, 139, 0.22);
    }

    [data-bs-theme="dark"] .rs-ed-hero {
        background:
            radial-gradient(circle at 14% 18%, rgba(56, 189, 248, 0.14) 0%, transparent 50%),
            radial-gradient(circle at 86% 24%, rgba(245, 158, 11, 0.12) 0%, transparent 48%),
            linear-gradient(180deg, #070c18 0%, #0b1120 100%);
        border-bottom-color: rgba(148, 163, 184, 0.22);
    }

    .rs-ed-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.3rem 0.8rem;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        background-color: #1d4f91;
        color: #ffffff;
    }

    [data-bs-theme="dark"] .rs-ed-kicker {
        background-color: rgba(30, 58, 138, 0.9);
        color: #fef08a;
        border: 1px solid rgba(250, 204, 21, 0.42);
    }

    .rs-ed-hero-title {
        font-size: clamp(2rem, 3.8vw, 3.05rem);
        font-weight: 800;
        line-height: 1.14;
        letter-spacing: -0.02em;
        color: var(--bs-body-color);
    }

    .rs-ed-hero-lead {
        font-size: 1.06rem;
        line-height: 1.66;
        max-width: 44rem;
        color: var(--bs-secondary-color, var(--bs-body-color));
    }

    /* Integrated At-Home 9-Language Strip Inside Hero */
    .rs-ed-lang-box {
        border-radius: 0.9rem;
        padding: 0.85rem 1rem;
        background-color: rgba(100, 116, 139, 0.06);
        border: 1px solid rgba(100, 116, 139, 0.24);
    }

    [data-bs-theme="dark"] .rs-ed-lang-box {
        background-color: rgba(15, 23, 42, 0.72);
        border-color: rgba(148, 163, 184, 0.26);
    }

    .rs-ed-flag-row {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
    }

    .rs-ed-flag-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.32rem 0.65rem;
        border-radius: 999px;
        font-size: 0.79rem;
        font-weight: 600;
        text-decoration: none;
        background-color: var(--bs-body-bg);
        color: var(--bs-body-color);
        border: 1px solid rgba(100, 116, 139, 0.32);
        transition: border-color 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
    }

    .rs-ed-flag-pill:hover,
    .rs-ed-flag-pill:focus-visible {
        border-color: #1d4f91;
        transform: translateY(-1px);
    }

    [data-bs-theme="dark"] .rs-ed-flag-pill:hover,
    [data-bs-theme="dark"] .rs-ed-flag-pill:focus-visible {
        border-color: #7dd3fc;
    }

    .rs-ed-flag-pill.is-active {
        background-color: #1d4f91;
        color: #ffffff;
        border-color: #1d4f91;
        font-weight: 700;
    }

    [data-bs-theme="dark"] .rs-ed-flag-pill.is-active {
        background-color: #1d4ed8;
        color: #ffffff;
        border-color: #93c5fd;
    }

    /* Inline WCAG 2.1 AAA Dark-Mode Button Safeguard (mirrors `raggiesoft-grid.css?v=20261213e`
       so `.btn-neutral.btn-outline` and `.btn-primary` never fall back to DaisyUI's `#08080a`
       dark neutral token even if a visitor's browser cached an older stylesheet) */
    [data-bs-theme="dark"] .btn.btn-neutral.btn-outline,
    [data-theme="dark"] .btn.btn-neutral.btn-outline {
        background-color: rgba(30, 41, 59, 0.72) !important;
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
        background-color: #4338ca !important;
        color: #ffffff !important;
        border-color: #6366f1 !important;
    }

    /* Featured Right-Column Valdaura / Pieralta Triptych Showcase Card */
    .rs-ed-marquee-card {
        border-radius: 1rem;
        overflow: hidden;
        background-color: var(--bs-body-bg);
        border: 1px solid rgba(29, 79, 145, 0.28);
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.09);
    }

    [data-bs-theme="dark"] .rs-ed-marquee-card {
        background-color: #111827;
        border-color: rgba(125, 211, 252, 0.3);
        box-shadow: 0 16px 38px rgba(0, 0, 0, 0.45);
    }

    .rs-ed-marquee-links {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.45rem;
    }

    .rs-ed-marquee-door {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
        padding: 0.6rem 0.8rem;
        border-radius: 0.65rem;
        text-decoration: none;
        color: var(--bs-body-color);
        background-color: rgba(100, 116, 139, 0.06);
        border: 1px solid rgba(100, 116, 139, 0.22);
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .rs-ed-marquee-door:hover,
    .rs-ed-marquee-door:focus-visible {
        background-color: rgba(29, 79, 145, 0.1);
        border-color: #1d4f91;
    }

    [data-bs-theme="dark"] .rs-ed-marquee-door:hover,
    [data-bs-theme="dark"] .rs-ed-marquee-door:focus-visible {
        background-color: rgba(56, 189, 248, 0.14);
        border-color: #7dd3fc;
    }

    /* Slim Builder / Portfolio / B2B Strip Below Hero */
    .rs-ed-builder-strip {
        background-color: rgba(100, 116, 139, 0.07);
        border-bottom: 1px solid rgba(100, 116, 139, 0.2);
        padding: 0.7rem 0;
    }

    [data-bs-theme="dark"] .rs-ed-builder-strip {
        background-color: rgba(15, 23, 42, 0.85);
        border-bottom-color: rgba(148, 163, 184, 0.2);
    }

    /* ==========================================================================
     * 2. VISUAL SHELVES (2:3 Book Covers, 16:9 Worlds, 7 Bands, & Updates)
     * ========================================================================== */
    .rs-shelf-header {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        padding-bottom: 0.9rem;
        margin-bottom: 1.5rem;
        border-bottom: 1px solid rgba(100, 116, 139, 0.22);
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
        color: var(--bs-body-color);
        border-radius: 0.8rem;
        overflow: hidden;
        background-color: var(--bs-body-bg);
        border: 1px solid rgba(100, 116, 139, 0.25);
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    [data-bs-theme="dark"] .rs-book-jacket-card {
        background-color: #111827;
        border-color: rgba(148, 163, 184, 0.25);
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.35);
    }

    .rs-book-jacket-card:hover,
    .rs-book-jacket-card:focus-visible {
        transform: translateY(-4px);
        border-color: #1d4f91;
        box-shadow: 0 14px 28px rgba(29, 79, 145, 0.18);
    }

    [data-bs-theme="dark"] .rs-book-jacket-card:hover,
    [data-bs-theme="dark"] .rs-book-jacket-card:focus-visible {
        border-color: #7dd3fc;
        box-shadow: 0 14px 28px rgba(56, 189, 248, 0.18);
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

    /* 7-Band Music Shelf Grid */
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
        color: var(--bs-body-color);
        border-radius: 0.85rem;
        overflow: hidden;
        background-color: var(--bs-body-bg);
        border: 1px solid rgba(100, 116, 139, 0.25);
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
        transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
    }

    [data-bs-theme="dark"] .rs-band-card {
        background-color: #111827;
        border-color: rgba(148, 163, 184, 0.25);
    }

    .rs-band-card:hover,
    .rs-band-card:focus-visible {
        transform: translateY(-3px);
        border-color: #dc2626;
        box-shadow: 0 12px 24px rgba(220, 38, 38, 0.15);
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

    [data-bs-theme="dark"] .card.constellation-wa-card:hover {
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

    [data-bs-theme="dark"] .constellation-stack-badge {
        background-color: #162a45;
        color: #bae6fd;
        border-color: rgba(56, 189, 248, 0.35);
    }

    @media (min-width: 1200px) {
        .col-xl-3-constellation {
            flex: 0 0 auto;
            width: 25%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .rs-ed-flag-pill,
        .rs-book-jacket-card,
        .rs-band-card,
        .card.constellation-wa-card {
            transition: none !important;
            transform: none !important;
        }
    }
</style>

<?php /* SECTION 1: EDITORIAL CULTURAL HOUSE HERO + FEATURED VALDAURA / PIERALTA MARQUEE */ ?>
<section class="rs-ed-hero" aria-labelledby="rs-ed-hero-heading">
  <div class="container">
    <div class="row align-items-center gy-4">
      <div class="col-12 col-lg-7">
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

        <div class="d-flex flex-wrap gap-2 mb-4">
          <a href="https://books.raggiesoft.com/" class="btn btn-primary fw-bold px-4">
            <i class="ph-duotone ph-book-open me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.ctaBooks')); ?>
          </a>
          <a href="https://music.raggiesoft.com/" class="btn btn-error fw-bold px-4">
            <i class="ph-duotone ph-headphones me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.ctaMusic')); ?>
          </a>
          <a href="#shelf-worlds" class="btn btn-neutral btn-outline fw-bold px-3">
            <i class="ph-duotone ph-compass me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.ctaWorlds')); ?>
          </a>
          <a href="https://launcher.raggiesoft.com/" class="btn btn-neutral btn-outline fw-bold px-3">
            <i class="ph-duotone ph-desktop me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.ctaApps')); ?>
          </a>
        </div>

        <?php /* At-Home 9-Language Welcome Bar — Remembers Preference Across the Entire RaggieSoft Network */ ?>
        <div class="rs-ed-lang-box">
          <div class="small fw-bold text-body mb-2">
            <i class="ph-duotone ph-translate text-primary me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.langBarLabel')); ?>
          </div>
          <div class="rs-ed-flag-row" role="group" aria-label="<?php echo htmlspecialchars(rsHubT('meta.langMenuLabel')); ?>">
            <?php foreach ($rsHomeAllLocales as $locCode => $locMeta): ?>
              <?php
                $isPillActive = ($locCode === $rsHomeLocale);
                $pillHref = rsHubHref('/', $locCode, true);
              ?>
              <a
                href="<?php echo htmlspecialchars($pillHref); ?>"
                data-set-locale="<?php echo htmlspecialchars($locCode); ?>"
                hreflang="<?php echo htmlspecialchars($locMeta['hreflang']); ?>"
                lang="<?php echo htmlspecialchars($locMeta['htmlLang']); ?>"
                <?php echo !empty($locMeta['suppressTranslate']) ? 'translate="no"' : ''; ?>
                class="rs-ed-flag-pill<?php echo $isPillActive ? ' is-active' : ''; ?><?php echo !empty($locMeta['suppressTranslate']) ? ' notranslate' : ''; ?>"
                <?php echo $isPillActive ? 'aria-current="true"' : ''; ?>
              >
                <?php echo rsHubFlagSvg($locCode); ?>
                <span><?php echo htmlspecialchars($locMeta['nativeName']); ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <?php /* Right Column: Featured Multilingual World Marquee (The Keys to Pieralta + Republica de Valdaura + Castèld de Pieralta) */ ?>
      <div class="col-12 col-lg-5">
        <div class="rs-ed-marquee-card">
          <div style="position: relative; aspect-ratio: 16 / 9; background-color: #0b1120; overflow: hidden;">
            <img
              src="<?php echo htmlspecialchars($cdnBaseUrl . '/raggiesoft-books/images/scenes/pieralta/e004-c004-p001-four-cousins-ramparts.jpg'); ?>"
              alt="Ben, Lucy, Maggie, and Grace on the sunlit stone ramparts of Castèld de Pieralta overlooking the Golden Valley of Valdaura"
              style="width: 100%; height: 100%; object-fit: cover; display: block;"
            >
          </div>
          <div class="p-3 p-md-4">
            <span class="constellation-stack-badge mb-2"><?php echo htmlspecialchars(rsHubT('valdaura.eyebrow')); ?></span>
            <h2 class="h5 fw-bold text-body mb-2"><?php echo htmlspecialchars(rsHubT('valdaura.title')); ?></h2>
            <p class="small text-body-secondary mb-3" style="line-height: 1.55;">
              <?php echo htmlspecialchars(rsHubT('valdaura.OriginNote')); ?>
            </p>
            <div class="rs-ed-marquee-links">
              <a href="https://books.raggiesoft.com/pieralta" class="rs-ed-marquee-door">
                <span class="d-flex align-items-center gap-2">
                  <i class="ph-duotone ph-key text-primary fs-5" aria-hidden="true"></i>
                  <span>
                    <strong class="d-block small text-body"><?php echo htmlspecialchars(rsHubT('valdaura.bookTitle')); ?></strong>
                    <span class="text-body-secondary" style="font-size: 0.75rem;"><?php echo htmlspecialchars(rsHubT('valdaura.bookPrimaryCta')); ?></span>
                  </span>
                </span>
                <i class="ph-bold ph-arrow-right small text-primary" aria-hidden="true"></i>
              </a>
              <a href="<?php echo htmlspecialchars(rsHubSisterPortalHref('https://valdaura.raggiesoft.com')); ?>" class="rs-ed-marquee-door">
                <span class="d-flex align-items-center gap-2">
                  <i class="ph-duotone ph-mountains text-success fs-5" aria-hidden="true"></i>
                  <span>
                    <strong class="d-block small text-body" lang="x-valdauran" translate="no">Republica de Valdaura &amp; Lexic&ograve;n</strong>
                    <span class="text-body-secondary" style="font-size: 0.75rem;"><?php echo htmlspecialchars(rsHubT('valdaura.countryPrimaryCta')); ?></span>
                  </span>
                </span>
                <i class="ph-bold ph-arrow-right small text-primary" aria-hidden="true"></i>
              </a>
              <a href="<?php echo htmlspecialchars(rsHubSisterPortalHref('https://pieralta.raggiesoft.com')); ?>" class="rs-ed-marquee-door">
                <span class="d-flex align-items-center gap-2">
                  <i class="ph-duotone ph-castle-turret text-warning fs-5" aria-hidden="true"></i>
                  <span>
                    <strong class="d-block small text-body" lang="x-valdauran" translate="no">Cast&egrave;ld de Pieralta</strong>
                    <span class="text-body-secondary" style="font-size: 0.75rem;"><?php echo htmlspecialchars(rsHubT('valdaura.castlePrimaryCta')); ?></span>
                  </span>
                </span>
                <i class="ph-bold ph-arrow-right small text-primary" aria-hidden="true"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php /* Slim Builder, Software Suite & Engineering Portfolio Strip */ ?>
<div class="rs-ed-builder-strip">
  <div class="container d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-2">
    <span class="small fw-bold text-body-secondary">
      <i class="ph-duotone ph-briefcase text-primary me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('editorial.builderLabel')); ?>
    </span>
    <div class="d-flex flex-wrap gap-2">
      <a href="https://michaelpragsdale.com" class="btn btn-ghost btn-xs fw-semibold text-body">
        <i class="ph-duotone ph-user-focus text-primary" aria-hidden="true"></i> <?php echo htmlspecialchars(rsHubT('editorial.builderPortfolio')); ?>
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

<div class="container mt-4 mb-2">
    <?php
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

    <div role="alert" class="alert alert-info shadow-sm rounded-3 d-flex align-items-start gap-3 py-3">
        <i class="ph-duotone ph-robot text-primary fs-4 shrink-0 mt-1" aria-hidden="true"></i>
        <div>
            <h2 class="alert-heading h6 fw-bold mb-1 text-uppercase letter-spacing-1 text-body"><?php echo htmlspecialchars(rsHubT('alerts.aiHeading')); ?></h2>
            <p class="mb-0 small text-body">
                <?php echo htmlspecialchars(rsHubT('alerts.aiBody')); ?>
                <a href="<?php echo htmlspecialchars(rsHubHref('/about/ai-disclaimer')); ?>" class="fw-bold text-primary border-bottom border-primary text-decoration-none"><?php echo htmlspecialchars(rsHubT('alerts.aiLink')); ?></a>
            </p>
        </div>
    </div>
</div>

<?php /* SECTION 2 (SHELF 1): READ FULL-LENGTH NOVELS & INTERACTIVE STORY CROSSROADS (`2:3` Book Covers) */ ?>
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

<?php /* SECTION 3 (SHELF 2): STEP INSIDE THE LIVING COMPANION WORLDS (`16:9` Portals) */ ?>
<section id="shelf-worlds" class="py-5 bg-body-tertiary border-top border-bottom text-body" aria-labelledby="shelf-worlds-heading">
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

<?php /* SECTION 4 (SHELF 3): STREAM ORIGINAL MUSIC & SING-ALONG LYRICS (7 Engine Room Bands) */ ?>
<section id="shelf-music" class="py-5 bg-body text-body" aria-labelledby="shelf-music-heading">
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
        <a href="https://engineroom.raggiesoft.com/" class="btn btn-neutral btn-outline btn-sm fw-semibold">
          <i class="ph-duotone ph-disc me-1" aria-hidden="true"></i>Engine Room Records
        </a>
      </div>
    </div>

    <?php
      $rsBands = [
        [
          'name' => 'The Stardust Engine',
          'genre' => rsHubT('editorial.bandStardustGenre'),
          'href' => 'https://stardust.raggiesoft.com/',
          'listenHref' => 'https://music.raggiesoft.com/the-stardust-engine',
          'img' => $cdnBaseUrl . '/engine-room-records/artists/the-stardust-engine/social-preview.jpg',
        ],
        [
          'name' => 'Firelight',
          'genre' => rsHubT('editorial.bandFirelightGenre'),
          'href' => 'https://engineroom.raggiesoft.com/artists/firelight',
          'listenHref' => 'https://music.raggiesoft.com/firelight',
          'img' => $cdnBaseUrl . '/engine-room-records/artists/firelight/social-preview.jpg',
        ],
        [
          'name' => 'Crimson Node',
          'genre' => rsHubT('editorial.bandCrimsonGenre'),
          'href' => 'https://engineroom.raggiesoft.com/artists/crimson-node',
          'listenHref' => 'https://music.raggiesoft.com/crimson-node',
          'img' => $cdnBaseUrl . '/engine-room-records/artists/crimson-node/social-preview.jpg',
        ],
        [
          'name' => 'Fractured Prisms',
          'genre' => rsHubT('editorial.bandPrismsGenre'),
          'href' => 'https://engineroom.raggiesoft.com/artists/fractured-prisms',
          'listenHref' => 'https://music.raggiesoft.com/fractured-prisms',
          'img' => $cdnBaseUrl . '/engine-room-records/artists/fractured-prisms/social-preview.jpg',
        ],
        [
          'name' => 'Mana Canvas',
          'genre' => rsHubT('editorial.bandManaGenre'),
          'href' => 'https://engineroom.raggiesoft.com/artists/mana-canvas',
          'listenHref' => 'https://music.raggiesoft.com/mana-canvas',
          'img' => $cdnBaseUrl . '/engine-room-records/artists/mana-canvas/social-preview.jpg',
        ],
        [
          'name' => 'The Arctic Symphony Project',
          'genre' => rsHubT('editorial.bandArcticGenre'),
          'href' => 'https://engineroom.raggiesoft.com/artists/the-arctic-symphony-project',
          'listenHref' => 'https://music.raggiesoft.com/the-arctic-symphony-project',
          'img' => $cdnBaseUrl . '/engine-room-records/artists/the-arctic-symphony-project/social-preview.jpg',
        ],
        [
          'name' => 'The Paper Wall',
          'genre' => rsHubT('editorial.bandPaperGenre'),
          'href' => 'https://engineroom.raggiesoft.com/artists/the-paper-wall',
          'listenHref' => 'https://music.raggiesoft.com/the-paper-wall',
          'img' => $cdnBaseUrl . '/engine-room-records/artists/the-paper-wall/social-preview.jpg',
        ],
        [
          'name' => 'The Listening Room',
          'genre' => rsHubT('spokes.musicBadge'),
          'href' => 'https://music.raggiesoft.com/',
          'listenHref' => 'https://music.raggiesoft.com/',
          'img' => $cdnBaseUrl . '/engine-room-records/images/og/engine-room-og.jpg',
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

<?php /* SECTION 5 (OPTION C): LATEST STUDIO UPDATES FROM CLOUDBROOK HOLLOW (Hallie Sutton & Jonah Holbrook) */ ?>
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

<?php /* SECTION 6: GUIDED WINGS (JESSICA & WAYSTATION), DESKTOP APPS & OPEN CULTURE */ ?>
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
            'href' => 'https://michaelpragsdale.com',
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
