<?php
/**
 * ============================================================================
 * READ-ALONG TEACHING GUIDE (100-LEVEL COURSE EDITION)
 * ============================================================================
 * File: /pages/home.php
 * Role: Multilingual Root Homepage View ("The Global Y-Junction" — `https://raggiesoft.com/`)
 * Route Manifests:
 *   - `/data/routes/core.json` -> `"/"` (`"view": "pages/home"`)
 *   - `/data/routes/locales.json` -> `"/x-valdauran"`, `"/fr-ca"`, `"/en-gb"`,
 *     `"/en-ca"`, `"/de"`, `"/fr"`, `"/cs"`, `"/la"` (`"view": "pages/home"`)
 *
 * WHAT THIS FILE DOES (PLAIN-ENGLISH OVERVIEW):
 * Serves the front door of the entire RaggieSoft ecosystem (`https://raggiesoft.com/`)
 * inside `<main id="main-content">`, localized across all **9 Valdaura-ecosystem
 * languages** (`en-us`, `x-valdauran`, `fr-ca`, `en-gb`, `en-ca`, `de`, `fr`, `cs`, `la`)
 * and synchronized bidirectionally with `valdaura.raggiesoft.com` and
 * `pieralta.raggiesoft.com`:
 *   1. Y-Junction Split Hero (`<section class="split-hero-container">`): Lets
 *      visitors immediately choose between Michael P. Ragsdale's professional
 *      engineering portfolio ("The Architect" -> `michaelpragsdale.com`) and
 *      the independent music & book universe ("Creative Works" -> Engine Room
 *      Records & Ocean View Archives).
 *   2. Timezone-Aware "Second Star to the Right" Tribute Spotlight (`America/New_York` Eastern Time):
 *      - Through `2026-11-28`: Displayed the initial 30-day **Sir Patrick Stewart (1940–2026)**
 *        callout card linking to `/in-memoriam`.
 *      - Returns quietly for 24 hours on `2027-10-28` (1st anniversary of his passing)
 *        and every summer on `July 13` (his birthday, `2027+`) as
 *        *"Remembering Sir Patrick Stewart (1940–2026)"* (previewable via `?tribute=preview`).
 *   3. AI Transparency Notice (`role="alert"`): Prominent disclosure linking to
 *      `/about/ai-disclaimer`.
 *   4. Multilingual World Spotlight (`<section id="valdaura-multilingual-spotlight">`):
 *      Explains WHY RaggieSoft speaks nine languages—connecting Ben, Lucy, Maggie,
 *      and Grace in Virginia Beach and Grand-maman Colette & Josée Thibault in
 *      Sherbrooke, Québec to *Republica de Valdaura* and *Castèld de Pieralta*—with:
 *        - A 1-click 9-flag instant language switcher bar synced across all three sites
 *        - Three illustrated cards linking directly to **The Book** (*The Keys to Pieralta*),
 *          **The Country** (*Republica de Valdaura* + *Lexicòn Valdauràn*), and
 *          **The Castle** (*Castèld de Pieralta* & Checkpoint Delta Museum).
 *   5. Global Subdomain Constellations Grid (`<section id="network-spokes">`):
 *      Renders the 4 core RaggieSoft front-door pillars via `includes/components/card.php`,
 *      followed by *The Uncharted Waystation* (Global Directory), *Jessica's Study*
 *      (Behind the Scenes), and the `CC BY-SA 4.0 & MIT` Open Culture banner.
 *
 * INPUTS:
 * - `$cdnBaseUrl` (from `amanda/elara.php`) and `rsHubT()` / `rsHubHref()` /
 *   `rsHubSisterPortalHref()` from `includes/i18n/hub-locales.php`.
 * ============================================================================
 */

$rsHomeLocale = rsHubActiveLocale();
$rsHomeLocaleDef = rsHubActiveLocaleDef();
$rsHomeAllLocales = rsHubLocaleDefinitions();
$pageTitle = rsHubT('meta.pageTitle');
?>

<style>
    /* ==========================================================================
     * 1. THE Y-JUNCTION SPLIT HERO (WCAG 2.1 AA High-Contrast Dark Surface)
     * ========================================================================== */
    .split-hero-container {
        min-height: 76vh;
        display: flex;
        flex-direction: column;
        background-color: #070b14;
        color: #ffffff;
    }

    .split-pane {
        position: relative;
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        transition: all 0.5s cubic-bezier(0.25, 0.8, 0.25, 1);
        border-bottom: 1px solid rgba(255, 255, 255, 0.16);
    }

    .pane-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        transition: transform 0.8s ease;
        z-index: 0;
    }

    .pane-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        /* 82% opacity guarantees >= 7:1 AAA contrast for foreground text over nebula/starfield art */
        background-color: rgba(4, 7, 14, 0.82);
        transition: background-color 0.5s ease;
        z-index: 1;
    }

    .pane-content {
        position: relative;
        z-index: 2;
        text-align: center;
        color: #ffffff !important;
        padding: 3rem 1.5rem;
        max-width: 620px;
    }

    /* High-contrast subtitles calibrated specifically for dark hero panes (>= 9.8:1 contrast) */
    .hero-subtitle-architect {
        color: #7dd3fc !important; /* Sky-300: 11.8:1 on #04070e */
        font-weight: 600 !important;
        letter-spacing: 0.08em;
    }

    .hero-subtitle-creative {
        color: #fda4af !important; /* Rose-300: 10.1:1 on #04070e */
        font-weight: 600 !important;
        letter-spacing: 0.08em;
    }

    .hero-lead {
        color: #f1f5f9 !important; /* Slate-100: 17.1:1 on #04070e */
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.95);
    }

    /* High-contrast outlined hero buttons on permanent dark background */
    .split-hero-container .btn-outline {
        background-color: rgba(15, 23, 42, 0.85) !important;
        color: #ffffff !important;
        border-color: rgba(255, 255, 255, 0.75) !important;
    }

    .split-hero-container .btn-outline:hover {
        background-color: #ffffff !important;
        color: #090d16 !important;
        border-color: #ffffff !important;
    }

    /* Avatar Styling */
    .pane-avatar {
        width: 130px;
        height: 130px;
        object-fit: cover;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.85);
    }

    /* Desktop Hover Dynamics */
    @media (min-width: 992px) {
        .split-hero-container {
            flex-direction: row;
        }
        .split-pane {
            border-bottom: none;
            border-right: 1px solid rgba(255, 255, 255, 0.16);
        }
        .split-pane:last-child {
            border-right: none;
        }
        .split-pane:hover {
            flex: 1.2;
        }
        .split-pane:hover .pane-overlay {
            background-color: rgba(4, 7, 14, 0.72);
        }
        .split-pane:hover .pane-bg {
            transform: scale(1.04);
        }
    }

    .hero-title {
        color: #ffffff !important;
        text-shadow: 0px 4px 15px rgba(0, 0, 0, 0.95), 0px 1px 3px rgba(0, 0, 0, 1);
    }

    /* ==========================================================================
     * 2. VALDAURA MULTILINGUAL WORLD SPOTLIGHT (Light & Dark >= 4.5:1 Contrast)
     * ========================================================================== */
    .rs-valdaura-spotlight-shell {
        border-radius: 1rem;
        border: 1px solid rgba(29, 79, 145, 0.28);
        background: linear-gradient(180deg, rgba(29, 79, 145, 0.06) 0%, rgba(240, 180, 41, 0.05) 100%);
    }

    [data-bs-theme="dark"] .rs-valdaura-spotlight-shell {
        border-color: rgba(125, 211, 252, 0.32);
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.82) 0%, rgba(23, 37, 84, 0.48) 100%);
    }

    .rs-valdaura-eyebrow {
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

    [data-bs-theme="dark"] .rs-valdaura-eyebrow {
        background-color: #1e3a8a;
        color: #fef08a;
        border: 1px solid rgba(250, 204, 21, 0.45);
    }

    .rs-valdaura-flag-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        justify-content: center;
    }

    .rs-valdaura-flag-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.42rem 0.75rem;
        border-radius: 999px;
        text-decoration: none;
        font-size: 0.83rem;
        font-weight: 600;
        background-color: var(--bs-body-bg);
        color: var(--bs-body-color);
        border: 1px solid rgba(100, 116, 139, 0.38);
        transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .rs-valdaura-flag-pill:hover,
    .rs-valdaura-flag-pill:focus-visible {
        border-color: #1d4f91;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(29, 79, 145, 0.16);
    }

    [data-bs-theme="dark"] .rs-valdaura-flag-pill:hover,
    [data-bs-theme="dark"] .rs-valdaura-flag-pill:focus-visible {
        border-color: #7dd3fc;
        box-shadow: 0 4px 12px rgba(56, 189, 248, 0.18);
    }

    .rs-valdaura-flag-pill.is-active {
        background-color: #1d4f91;
        color: #ffffff;
        border-color: #1d4f91;
        font-weight: 700;
        box-shadow: 0 4px 14px rgba(29, 79, 145, 0.26);
    }

    [data-bs-theme="dark"] .rs-valdaura-flag-pill.is-active {
        background-color: #2563eb;
        color: #ffffff;
        border-color: #93c5fd;
    }

    /* ==========================================================================
     * 3. GLOBAL SUBDOMAIN CONSTELLATIONS (DaisyUI .card Responsive Grid)
     * ========================================================================== */
    .constellation-grid-row {
        --rg-gutter-x: 1.5rem;
        --rg-gutter-y: 1.5rem;
        row-gap: 1.5rem;
    }

    /* Ensure DaisyUI .card stretches cleanly to equal height across grid columns */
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

    /* WCAG 2.1 AA High-Contrast Category Pill Badge (>= 8.5:1 in both Light & Dark Mode) */
    .constellation-stack-badge {
        display: inline-flex;
        align-items: center;
        height: auto !important;
        min-height: 1.65rem;
        max-width: 100%;
        padding: 0.28rem 0.7rem;
        font-size: 0.72rem;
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

    @media (prefers-color-scheme: dark) {
        :root:not([data-bs-theme="light"]) .constellation-stack-badge {
            background-color: #162a45;
            color: #bae6fd;
            border-color: rgba(56, 189, 248, 0.35);
        }
    }

    /* Responsive 4-column XL layout for the 4 Front-Door Constellation Cards */
    @media (min-width: 1200px) {
        .col-xl-3-constellation {
            flex: 0 0 auto;
            width: 25%;
        }
    }

    /* Accessibility: Reduced Motion Override */
    @media (prefers-reduced-motion: reduce) {
        .split-pane,
        .pane-bg,
        .pane-overlay,
        .rs-valdaura-flag-pill,
        .card.constellation-wa-card {
            transition: none !important;
            transform: none !important;
        }
        @media (min-width: 992px) {
            .split-pane:hover {
                flex: 1 !important;
            }
            .split-pane:hover .pane-bg {
                transform: none !important;
            }
        }
    }
</style>

<?php /* SECTION 1: Y-Junction Split Hero (`data-bs-theme="dark"` locks >= 7:1 dark-surface contrast even when OS Light Mode is active) */ ?>
<section class="split-hero-container w-100 wa-dark" data-bs-theme="dark" aria-label="Main Navigation Routing">
    
    <?php /* Left/Top Pane: "The Architect" -> Professional Engineering Portfolio & RaggieSoft Media */ ?>
    <div class="split-pane bg-dark">
        <div class="pane-bg" style="background-image: url('<?php echo $cdnBaseUrl; ?>/common/patterns/stars-transparent.png'); background-color: #0a0e14; background-size: auto;"></div>
        <div class="pane-overlay"></div>
        
        <div class="pane-content d-flex flex-column align-items-center h-100 justify-content-center">
            <img src="<?php echo $cdnBaseUrl; ?>/raggiesoft-corporate/images/logos/logo-michael.png" alt="Michael P. Ragsdale" class="rounded-circle border border-primary border-3 pane-avatar mb-3">
            <h1 class="display-4 fw-bold text-uppercase brand-font hero-title mb-2"><?php echo htmlspecialchars(rsHubT('hero.archTitle')); ?></h1>
            <h2 class="h5 hero-subtitle-architect mb-4 text-uppercase"><?php echo htmlspecialchars(rsHubT('hero.archSub')); ?></h2>
            <p class="lead hero-lead mb-4">
                <?php echo htmlspecialchars(rsHubT('hero.archLead')); ?>
            </p>
            <div class="d-flex flex-wrap gap-3 justify-content-center mt-auto">
                <a href="https://michaelpragsdale.com" class="btn btn-primary btn-lg rounded-0 fw-bold px-4 shadow-sm text-uppercase">
                    <i class="ph-duotone ph-user-focus" aria-hidden="true"></i> <?php echo htmlspecialchars(rsHubT('hero.archBtnPortfolio')); ?>
                </a>
                <a href="https://raggiesoftstudio.com/" class="btn btn-neutral btn-outline btn-lg rounded-0 fw-bold px-4 shadow-sm text-uppercase">
                    <i class="ph-duotone ph-toolbox" aria-hidden="true"></i> <?php echo htmlspecialchars(rsHubT('hero.archBtnStudio')); ?>
                </a>
                <a href="https://corporate.raggiesoft.com/" class="btn btn-neutral btn-outline btn-lg rounded-0 fw-bold px-4 shadow-sm text-uppercase">
                    <i class="ph-duotone ph-building" aria-hidden="true"></i> <?php echo htmlspecialchars(rsHubT('hero.archBtnMedia')); ?>
                </a>
            </div>
        </div>
    </div>

    <?php /* Right/Bottom Pane: "Creative Works" -> Engine Room Records & Ocean View Archives */ ?>
    <div class="split-pane bg-black">
        <div class="pane-bg" style="background-image: url('<?php echo $cdnBaseUrl; ?>/stardust-engine/images/stardust-nebula.jpg');"></div>
        <div class="pane-overlay"></div>
        
        <div class="pane-content d-flex flex-column align-items-center h-100 justify-content-center">
            <img src="<?php echo $cdnBaseUrl; ?>/raggiesoft-lore/family/images/logos/logo-family.png" alt="Michael and Paige" class="rounded-circle border border-danger border-3 pane-avatar mb-3">
            <h1 class="display-4 fw-bold text-uppercase brand-font hero-title mb-2"><?php echo htmlspecialchars(rsHubT('hero.creativeTitle')); ?></h1>
            <h2 class="h5 hero-subtitle-creative mb-4 text-uppercase"><?php echo htmlspecialchars(rsHubT('hero.creativeSub')); ?></h2>
            <p class="lead hero-lead mb-4">
                <?php echo htmlspecialchars(rsHubT('hero.creativeLead')); ?>
            </p>
            <div class="d-flex flex-wrap gap-3 justify-content-center mt-auto">
                <a href="https://engineroom.raggiesoft.com/" class="btn btn-error btn-lg rounded-0 fw-bold px-4 shadow-sm text-uppercase">
                    <i class="ph-duotone ph-disc" aria-hidden="true"></i> <?php echo htmlspecialchars(rsHubT('hero.creativeBtnMusic')); ?>
                </a>
                <a href="https://books.raggiesoft.com/" class="btn btn-neutral btn-outline btn-lg rounded-0 fw-bold px-4 shadow-sm text-uppercase">
                    <i class="ph-duotone ph-bank" aria-hidden="true"></i> <?php echo htmlspecialchars(rsHubT('hero.creativeBtnBooks')); ?>
                </a>
            </div>
        </div>
    </div>

</section>

<div class="container mt-4 mb-2">
    <?php
    /**
     * EASTERN TIME (`America/New_York`) TRIBUTE SCHEDULE:
     * 1. Initial 30-Day Tribute Window: Active through `2026-11-28`.
     * 2. Quiet 24-Hour Annual Return (`'remembrance'`):
     *    - One-time 1st anniversary of his passing on `2027-10-28`.
     *    - Every summer on his birthday, `July 13` (`2027+`).
     *    - Previewable anytime in a single tab via `?tribute=preview`.
     */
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
    <?php /* "Second Star to the Right" Sir Patrick Stewart Tribute Spotlight Card */ ?>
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

    <?php /* Accessible `role="alert"` Transparency Notice linking directly to `/about/ai-disclaimer` */ ?>
    <div role="alert" class="alert alert-info shadow-sm rounded-0 d-flex align-items-start gap-3">
        <i class="ph-duotone ph-robot text-primary fs-3 shrink-0 mt-1" aria-hidden="true"></i>
        <div>
            <h2 class="alert-heading h6 fw-bold mb-1 text-uppercase letter-spacing-1 text-body"><?php echo htmlspecialchars(rsHubT('alerts.aiHeading')); ?></h2>
            <p class="mb-0 small text-body">
                <?php echo htmlspecialchars(rsHubT('alerts.aiBody')); ?>
                <a href="<?php echo htmlspecialchars(rsHubHref('/about/ai-disclaimer')); ?>" class="fw-bold text-primary border-bottom border-primary text-decoration-none"><?php echo htmlspecialchars(rsHubT('alerts.aiLink')); ?></a>
            </p>
        </div>
    </div>
</div>

<?php /* SECTION 2: MULTILINGUAL WORLD SPOTLIGHT — Why RaggieSoft Speaks 9 Languages (Book + Country + Castle) */ ?>
<section id="valdaura-multilingual-spotlight" class="py-4 bg-body text-body" aria-labelledby="valdaura-spotlight-title">
  <div class="container">
    <div class="rs-valdaura-spotlight-shell p-4 p-lg-5 shadow-sm">
      <div class="text-center mx-auto mb-4" style="max-width: 56rem;">
        <div class="mb-2">
          <span class="rs-valdaura-eyebrow">
            <i class="ph-duotone ph-translate" aria-hidden="true"></i>
            <?php echo htmlspecialchars(rsHubT('valdaura.eyebrow')); ?>
          </span>
        </div>
        <h2 id="valdaura-spotlight-title" class="h3 fw-bold text-body mb-3">
          <?php echo htmlspecialchars(rsHubT('valdaura.title')); ?>
        </h2>
        <p class="text-body mb-2" style="line-height: 1.65;">
          <?php echo htmlspecialchars(rsHubT('valdaura.lead')); ?>
        </p>
        <p class="small text-body-secondary mb-0">
          <?php echo htmlspecialchars(rsHubT('valdaura.OriginNote')); ?>
        </p>
      </div>

      <?php /* 1-Click 9-Language Synchronized Bar (`raggiesoft.com` <-> `valdaura.raggiesoft.com` <-> `pieralta.raggiesoft.com`) */ ?>
      <div class="mb-4 pb-3 border-bottom">
        <p class="text-center small fw-bold text-uppercase text-body-secondary mb-2">
          <i class="ph-duotone ph-arrows-left-right text-primary me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('valdaura.pickerHeading')); ?>
        </p>
        <div class="rs-valdaura-flag-bar" role="group" aria-label="<?php echo htmlspecialchars(rsHubT('meta.langMenuLabel')); ?>">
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
              class="rs-valdaura-flag-pill<?php echo $isPillActive ? ' is-active' : ''; ?><?php echo !empty($locMeta['suppressTranslate']) ? ' notranslate' : ''; ?>"
              <?php echo $isPillActive ? 'aria-current="true"' : ''; ?>
            >
              <?php echo rsHubFlagSvg($locCode); ?>
              <span><?php echo htmlspecialchars($locMeta['nativeName']); ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <?php
        // Three Illustrated Cards Highlighting:
        //   1. The Novel (`https://books.raggiesoft.com/pieralta`)
        //   2. The Country (`https://valdaura.raggiesoft.com` + `/learn/lexicon`)
        //   3. The Castle (`https://pieralta.raggiesoft.com` + `/visit`)
        $valdauraTriptych = [
          [
            'imgSrc' => $cdnBaseUrl . '/raggiesoft-books/images/scenes/pieralta/e004-c004-p001-four-cousins-ramparts.jpg',
            'imgAlt' => 'Ben, Lucy, Maggie, and Grace on the sunlit ramparts of Castèld de Pieralta overlooking Valdaura',
            'fallbackText' => 'The Keys to Pieralta',
            'aspectRatio' => '16:9',
            'badge' => rsHubT('valdaura.bookBadge'),
            'title' => rsHubT('valdaura.bookTitle'),
            'description' => htmlspecialchars(rsHubT('valdaura.bookDesc')),
            'buttonProps' => [
              'href' => 'https://books.raggiesoft.com/pieralta',
              'text' => rsHubT('valdaura.bookPrimaryCta'),
              'variant' => 'brand',
              'icon' => 'ph-duotone ph-key',
              'iconPosition' => 'before',
              'fullWidth' => true
            ],
            'secondaryButtons' => [
              [
                'href' => 'https://backstage.raggiesoft.com/books/pieralta',
                'text' => rsHubT('valdaura.bookSecondaryCta'),
                'variant' => 'neutral',
                'appearance' => 'outlined',
                'size' => 'small',
                'icon' => 'ph-duotone ph-film-slate'
              ]
            ]
          ],
          [
            'imgSrc' => $cdnBaseUrl . '/raggiesoft-valdaura/images/og/valdaura-home.jpg',
            'imgAlt' => 'Republica de Valdaura — Puont-Aurel and the Alpine Golden Valley',
            'fallbackText' => 'Republica de Valdaura',
            'aspectRatio' => '16:9',
            'badge' => rsHubT('valdaura.countryBadge'),
            'title' => rsHubT('valdaura.countryTitle'),
            'titleLang' => 'x-valdauran',
            'suppressTitleTranslate' => true,
            'description' => htmlspecialchars(rsHubT('valdaura.countryDesc')),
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
                'variant' => 'neutral',
                'appearance' => 'outlined',
                'size' => 'small',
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
            'title' => rsHubT('valdaura.castleTitle'),
            'titleLang' => 'x-valdauran',
            'suppressTitleTranslate' => true,
            'description' => htmlspecialchars(rsHubT('valdaura.castleDesc')),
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
                'variant' => 'neutral',
                'appearance' => 'outlined',
                'size' => 'small',
                'icon' => 'ph-duotone ph-person-arms-spread'
              ]
            ]
          ]
        ];
      ?>

      <div class="row constellation-grid-row justify-content-center">
        <?php foreach ($valdauraTriptych as $triptychProps): ?>
          <div class="col-12 col-lg-4 d-flex">
            <?php
              $props = $triptychProps;
              include __DIR__ . '/../includes/components/card.php';
            ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section id="network-spokes" class="py-5 bg-body text-body" aria-labelledby="spokes-title">
  <div class="container">
    
    <div class="text-center border-bottom pb-3 mb-4">
        <h2 id="spokes-title" class="h4 fw-bold text-uppercase text-body mb-1">
            <i class="ph-duotone ph-compass me-2 text-primary" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('spokes.heading')); ?>
        </h2>
        <p class="small text-body-secondary mb-0">
            <?php echo htmlspecialchars(rsHubT('spokes.sub')); ?>
        </p>
    </div>

    <?php
      /**
       * DRY Front-Door Homepage Pillars (4 Focused Entry Doors -> 1 Clean Row of 4 on XL Desktop):
       *   - Novels & Story Crossroads (`https://books.raggiesoft.com`)
       *   - Original Music & Lyrics (`https://music.raggiesoft.com`)
       *   - RaggieSoft Launcher (`https://launcher.raggiesoft.com`)
       *   - Creator Portfolio & Licensing (`https://michaelpragsdale.com`)
       */
      $constellations = [
        [
          'imgSrc' => $cdnBaseUrl . '/raggiesoft-books/images/og/contemporary_v2.jpg',
          'imgAlt' => 'Ocean View Archives Book Reader and RaggieSoft Story Crossroads',
          'fallbackText' => 'Novels & Story Crossroads',
          'aspectRatio' => '16:9',
          'badge' => rsHubT('spokes.booksBadge'),
          'title' => rsHubT('spokes.booksTitle'),
          'description' => htmlspecialchars(rsHubT('spokes.booksDesc')),
          'buttonProps' => [
            'href' => 'https://books.raggiesoft.com/',
            'text' => rsHubT('spokes.booksBtn'),
            'variant' => 'brand',
            'icon' => 'ph-duotone ph-book-open',
            'iconPosition' => 'before',
            'fullWidth' => true
          ],
          'secondaryButtons' => [
            [
              'href' => 'https://crossroads.raggiesoft.com/',
              'text' => rsHubT('spokes.booksSec1'),
              'variant' => 'neutral',
              'appearance' => 'outlined',
              'size' => 'small',
              'icon' => 'ph-duotone ph-signpost'
            ],
            [
              'href' => 'https://backstage.raggiesoft.com/',
              'text' => rsHubT('spokes.booksSec2'),
              'variant' => 'neutral',
              'appearance' => 'outlined',
              'size' => 'small',
              'icon' => 'ph-duotone ph-film-slate'
            ]
          ]
        ],
        [
          'imgSrc' => $cdnBaseUrl . '/engine-room-records/images/og/engine-room-og.jpg',
          'imgAlt' => 'Engine Room Records and The Listening Room',
          'fallbackText' => 'Engine Room Records',
          'aspectRatio' => '16:9',
          'badge' => rsHubT('spokes.musicBadge'),
          'title' => rsHubT('spokes.musicTitle'),
          'description' => htmlspecialchars(rsHubT('spokes.musicDesc')),
          'buttonProps' => [
            'href' => 'https://music.raggiesoft.com/',
            'text' => rsHubT('spokes.musicBtn'),
            'variant' => 'danger',
            'icon' => 'ph-duotone ph-headphones',
            'iconPosition' => 'before',
            'fullWidth' => true
          ],
          'secondaryButtons' => [
            [
              'href' => 'https://engineroom.raggiesoft.com/',
              'text' => rsHubT('spokes.musicSec1'),
              'variant' => 'neutral',
              'appearance' => 'outlined',
              'size' => 'small',
              'icon' => 'ph-duotone ph-disc'
            ],
            [
              'href' => 'https://stardust.raggiesoft.com/',
              'text' => rsHubT('spokes.musicSec2'),
              'variant' => 'neutral',
              'appearance' => 'outlined',
              'size' => 'small',
              'icon' => 'ph-duotone ph-rocket-launch'
            ]
          ]
        ],
        [
          'imgSrc' => $cdnBaseUrl . '/raggiesoft-launcher/images/og-launcher.jpg',
          'imgAlt' => 'RaggieSoft Launcher — One calm home for Book Reader, The Listening Room, Backstage, and StoreTrainer',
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
              'href' => 'https://raggiesoftstudio.com/',
              'text' => rsHubT('spokes.appsSec1'),
              'variant' => 'neutral',
              'appearance' => 'outlined',
              'size' => 'small',
              'icon' => 'ph-duotone ph-toolbox'
            ],
            [
              'href' => 'https://storetrainer.raggiesoft.com/',
              'text' => rsHubT('spokes.appsSec2'),
              'variant' => 'neutral',
              'appearance' => 'outlined',
              'size' => 'small',
              'icon' => 'ph-duotone ph-game-controller'
            ]
          ]
        ],
        [
          'imgSrc' => $cdnBaseUrl . '/common/images/mragsdale-social.jpg',
          'imgAlt' => 'Michael P. Ragsdale Portfolio and RaggieSoft Media Licensing',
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
              'variant' => 'neutral',
              'appearance' => 'outlined',
              'size' => 'small',
              'icon' => 'ph-duotone ph-bank'
            ],
            [
              'href' => rsHubHref('/about/family'),
              'text' => rsHubT('spokes.portSec2'),
              'variant' => 'neutral',
              'appearance' => 'outlined',
              'size' => 'small',
              'icon' => 'ph-duotone ph-heartbeat'
            ]
          ]
        ]
      ];
    ?>

    <?php /* Render the 4 Core Front-Door Pillars in one balanced 4-column desktop grid */ ?>
    <div class="row constellation-grid-row justify-content-center">
      <?php foreach ($constellations as $cardProps): ?>
        <div class="col-12 col-md-6 col-xl-3-constellation d-flex">
          <?php
            $props = $cardProps;
            include __DIR__ . '/../includes/components/card.php';
          ?>
        </div>
      <?php endforeach; ?>
    </div>

    <?php /* Dedicated DRY Gateways: Waystation = Global Directory | Jessica = Story Behind Every Project */ ?>
    <div class="row constellation-grid-row mt-4">
      <div class="col-12 col-lg-6 d-flex">
        <div class="card constellation-wa-card bg-base-200 border border-base-300 shadow-sm w-100">
          <div class="card-body d-flex flex-column justify-content-between gap-3">
            <div>
              <span class="constellation-stack-badge mb-2"><?php echo htmlspecialchars(rsHubT('spokes.wayBadge')); ?></span>
              <h3 class="h5 fw-bold mb-2 text-body">
                <i class="ph-duotone ph-compass-rose me-1 text-primary" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('spokes.wayTitle')); ?>
              </h3>
              <p class="small text-body-secondary mb-0">
                <?php echo htmlspecialchars(rsHubT('spokes.wayDesc')); ?>
              </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <a href="https://waystation.raggiesoft.com/realms" class="btn btn-primary fw-bold">
                <i class="ph-duotone ph-map-trifold me-1" aria-hidden="true"></i> <?php echo htmlspecialchars(rsHubT('spokes.wayBtn1')); ?>
              </a>
              <a href="https://books.raggiesoft.com/waystation" class="btn btn-neutral btn-outline">
                <i class="ph-duotone ph-book-open-text me-1" aria-hidden="true"></i> <?php echo htmlspecialchars(rsHubT('spokes.wayBtn2')); ?>
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-6 d-flex">
        <div class="card constellation-wa-card bg-base-200 border border-base-300 shadow-sm w-100">
          <div class="card-body d-flex flex-column justify-content-between gap-3">
            <div>
              <span class="constellation-stack-badge mb-2"><?php echo htmlspecialchars(rsHubT('spokes.jesBadge')); ?></span>
              <h3 class="h5 fw-bold mb-2 text-body">
                <i class="ph-duotone ph-shield-check me-1 text-primary" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('spokes.jesTitle')); ?>
              </h3>
              <p class="small text-body-secondary mb-0">
                <?php echo htmlspecialchars(rsHubT('spokes.jesDesc')); ?>
              </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <a href="https://jessica.raggiesoft.com/directory" class="btn btn-primary fw-bold">
                <i class="ph-duotone ph-chats-circle me-1" aria-hidden="true"></i> <?php echo htmlspecialchars(rsHubT('spokes.jesBtn1')); ?>
              </a>
              <a href="https://jessica.raggiesoft.com/seed-story" class="btn btn-neutral btn-outline">
                <i class="ph-duotone ph-plant me-1" aria-hidden="true"></i> <?php echo htmlspecialchars(rsHubT('spokes.jesBtn2')); ?>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php /* Open-Culture CC BY-SA 4.0 & MIT Callout Card at the bottom of the Constellation directory */ ?>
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
