<?php
/**
 * @license MIT
 * ============================================================================
 * READ-ALONG TEACHING GUIDE (100-LEVEL COURSE EDITION)
 * ============================================================================
 * File: /includes/components/navigation/hub-locale-picker.php
 * Role: Native Editorial 9-Flag Language Switcher for `<header>` on `raggiesoft.com`
 * Domain: https://raggiesoft.com (Synchronized across `*.raggiesoft.com`)
 *
 * WHAT THIS FILE DOES (PLAIN-ENGLISH OVERVIEW):
 *   Integrates a cohesive, native-feeling 9-language selector right into the
 *   sticky site header across every page of `raggiesoft.com`:
 *     1. Desktop (`>= 768px`): Separated from the primary nav links by a subtle
 *        hairline divider, renders a calm `.btn-ghost` pill matching the exact
 *        typography and hover feel of the rest of the header (`[Flag] English (US) ▾`
 *        on wide viewports, `[Flag] EN-US ▾` on compact tablet/laptop widths).
 *        Opening it reveals an editorial two-column card sheet with each language's
 *        flag, native title, heritage subtitle, active checkmark, and quick portals
 *        for *Republica de Valdaura* and *Castèld de Pieralta*.
 *     2. Mobile (`< 768px`): Inside the expanded hamburger drawer (`#navbarCollapse`),
 *        renders a clean 3-column tap grid of all 9 flags so phone users can
 *        switch languages in one tap without opening a nested dropdown.
 *     3. Accessibility: Supports `Escape`-key dismissal with focus return to
 *        `<summary>`, `aria-current="true"` active announcement, and `translate="no"`
 *        protection on Valdauràn labels.
 * ============================================================================
 */

$rsPickerActive = rsHubActiveLocale();
$rsPickerDef = rsHubActiveLocaleDef();
$rsPickerBase = rsHubBaseUri();
$rsPickerLocales = rsHubLocaleDefinitions();
?>
<style>
  .rs-hub-flag-svg {
    display: inline-block;
    vertical-align: middle;
    border-radius: 3px;
    box-shadow: 0 0 0 1px rgba(15, 23, 42, 0.18);
    flex-shrink: 0;
  }
  [data-bs-theme="dark"] .rs-hub-flag-svg {
    box-shadow: 0 0 0 1px rgba(248, 250, 252, 0.28);
  }
  .rs-hub-locale-divider {
    width: 1px;
    height: 1.35rem;
    background-color: rgba(100, 116, 139, 0.28);
    margin: 0 0.2rem 0 0.35rem;
    flex-shrink: 0;
  }
  .rs-hub-locale-trigger {
    font-size: 0.82rem !important;
    padding: 0.3rem 0.6rem !important;
    min-height: 2.05rem !important;
    border-radius: 999px !important;
    background-color: rgba(100, 116, 139, 0.08) !important;
    border: 1px solid rgba(100, 116, 139, 0.24) !important;
    transition: background-color 0.16s ease, border-color 0.16s ease;
  }
  .rs-hub-locale-trigger:hover,
  details[open] > .rs-hub-locale-trigger {
    background-color: rgba(29, 79, 145, 0.12) !important;
    border-color: rgba(29, 79, 145, 0.45) !important;
  }
  [data-bs-theme="dark"] .rs-hub-locale-trigger {
    background-color: rgba(148, 163, 184, 0.1) !important;
    border-color: rgba(148, 163, 184, 0.28) !important;
  }
  [data-bs-theme="dark"] .rs-hub-locale-trigger:hover,
  [data-bs-theme="dark"] details[open] > .rs-hub-locale-trigger {
    background-color: rgba(56, 189, 248, 0.16) !important;
    border-color: rgba(125, 211, 252, 0.5) !important;
  }
  .rs-hub-locale-trigger-full {
    display: none;
  }
  @media (min-width: 1320px) {
    .rs-hub-locale-trigger-full {
      display: inline;
    }
    .rs-hub-locale-trigger-short {
      display: none;
    }
  }
  .rs-hub-locale-panel {
    width: 24.5rem;
    max-width: calc(100vw - 1.5rem);
    background-color: var(--bs-body-bg) !important;
    border: 1px solid rgba(100, 116, 139, 0.28) !important;
    border-radius: 0.85rem !important;
    box-shadow: 0 18px 40px rgba(15, 23, 42, 0.18) !important;
  }
  [data-bs-theme="dark"] .rs-hub-locale-panel {
    border-color: rgba(148, 163, 184, 0.3) !important;
    box-shadow: 0 20px 44px rgba(0, 0, 0, 0.62) !important;
  }
  .rs-hub-locale-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.38rem;
  }
  .rs-hub-locale-option {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.45rem;
    padding: 0.48rem 0.6rem;
    border-radius: 0.6rem;
    text-decoration: none;
    border: 1px solid rgba(100, 116, 139, 0.16);
    background-color: rgba(100, 116, 139, 0.04);
    color: inherit;
    transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.12s ease;
  }
  .rs-hub-locale-option:hover,
  .rs-hub-locale-option:focus-visible {
    background-color: rgba(29, 79, 145, 0.1);
    border-color: rgba(29, 79, 145, 0.42);
  }
  [data-bs-theme="dark"] .rs-hub-locale-option:hover,
  [data-bs-theme="dark"] .rs-hub-locale-option:focus-visible {
    background-color: rgba(56, 189, 248, 0.13);
    border-color: rgba(125, 211, 252, 0.45);
  }
  .rs-hub-locale-option.is-active {
    background-color: rgba(29, 79, 145, 0.13);
    border-color: #1d4f91;
    font-weight: 700;
  }
  [data-bs-theme="dark"] .rs-hub-locale-option.is-active {
    background-color: rgba(37, 99, 235, 0.24);
    border-color: #7dd3fc;
  }
  .rs-hub-locale-portal-strip {
    display: flex;
    flex-wrap: wrap;
    gap: 0.35rem;
  }
  .rs-hub-locale-portal-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    padding: 0.25rem 0.55rem;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 600;
    text-decoration: none;
    color: var(--bs-body-color);
    background-color: rgba(100, 116, 139, 0.1);
    border: 1px solid rgba(100, 116, 139, 0.25);
  }
  .rs-hub-locale-portal-chip:hover {
    border-color: #1d4f91;
    background-color: rgba(29, 79, 145, 0.12);
  }
  .rs-hub-locale-mobile-box {
    border-top: 1px solid rgba(100, 116, 139, 0.25);
    padding-top: 0.75rem;
    margin-top: 0.35rem;
  }
  .rs-hub-locale-mobile-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 0.4rem;
  }
  @media (max-width: 420px) {
    .rs-hub-locale-mobile-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }
</style>

<span class="d-none d-md-inline-block rs-hub-locale-divider" aria-hidden="true"></span>

<!-- Desktop (`>= 768px`) Cohesive Editorial Flag Popover Menu -->
<details class="dropdown dropdown-end d-none d-md-inline-block rs-hub-locale-dropdown">
  <summary
    class="btn btn-ghost rs-hub-locale-trigger d-inline-flex align-items-center gap-2 text-body"
    aria-label="<?php echo htmlspecialchars(rsHubT('meta.langMenuLabel') . ': ' . $rsPickerDef['nativeName']); ?>"
  >
    <?php echo rsHubFlagSvg($rsPickerActive); ?>
    <span class="fw-semibold rs-hub-locale-trigger-full"<?php echo !empty($rsPickerDef['suppressTranslate']) ? ' lang="x-valdauran" translate="no"' : ''; ?>><?php echo htmlspecialchars($rsPickerDef['nativeName']); ?></span>
    <span class="fw-bold rs-hub-locale-trigger-short"><?php echo htmlspecialchars($rsPickerDef['shortCode']); ?></span>
    <i class="ph-bold ph-caret-down small opacity-75" aria-hidden="true"></i>
  </summary>

  <div class="dropdown-content z-50 p-3 mt-2 rs-hub-locale-panel">
    <div class="d-flex align-items-center justify-content-between pb-2 mb-2 border-bottom">
      <span class="small fw-bold text-uppercase text-body" style="letter-spacing: 0.04em;">
        <i class="ph-duotone ph-translate text-primary me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('meta.langMenuLabel')); ?>
      </span>
      <span class="small text-body-secondary"><?php echo htmlspecialchars($rsPickerDef['nativeName']); ?></span>
    </div>

    <div class="rs-hub-locale-grid" role="group" aria-label="<?php echo htmlspecialchars(rsHubT('meta.langMenuLabel')); ?>">
      <?php foreach ($rsPickerLocales as $locCode => $locMeta): ?>
        <?php
          $isLocCurrent = ($locCode === $rsPickerActive);
          $locHref = rsHubHref($rsPickerBase, $locCode, true);
        ?>
        <a
          href="<?php echo htmlspecialchars($locHref); ?>"
          data-set-locale="<?php echo htmlspecialchars($locCode); ?>"
          hreflang="<?php echo htmlspecialchars($locMeta['hreflang']); ?>"
          lang="<?php echo htmlspecialchars($locMeta['htmlLang']); ?>"
          <?php echo !empty($locMeta['suppressTranslate']) ? 'translate="no"' : ''; ?>
          class="rs-hub-locale-option<?php echo $isLocCurrent ? ' is-active' : ''; ?><?php echo !empty($locMeta['suppressTranslate']) ? ' notranslate' : ''; ?>"
          <?php echo $isLocCurrent ? 'aria-current="true"' : ''; ?>
        >
          <span class="d-flex align-items-center gap-2 overflow-hidden">
            <?php echo rsHubFlagSvg($locCode); ?>
            <span class="d-flex flex-column lh-sm overflow-hidden">
              <span class="small text-truncate text-body"><?php echo htmlspecialchars($locMeta['nativeName']); ?></span>
              <span class="text-body-secondary text-truncate" style="font-size: 0.67rem;"><?php echo htmlspecialchars($locMeta['roleBadge']); ?></span>
            </span>
          </span>
          <?php if ($isLocCurrent): ?>
            <i class="ph-fill ph-check-circle text-primary flex-shrink-0" aria-hidden="true"></i>
          <?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>

    <div class="mt-2 pt-2 border-top">
      <div class="rs-hub-locale-portal-strip mb-2">
        <a href="https://music.raggiesoft.com/" class="rs-hub-locale-portal-chip">
          <i class="ph-duotone ph-headphones text-error" aria-hidden="true"></i>
          <span>The Listening Room</span>
        </a>
        <a href="<?php echo htmlspecialchars(rsHubSisterPortalHref('https://valdaura.raggiesoft.com')); ?>" class="rs-hub-locale-portal-chip">
          <i class="ph-duotone ph-mountains text-primary" aria-hidden="true"></i>
          <span lang="x-valdauran" translate="no">Republica de Valdaura</span>
        </a>
        <a href="<?php echo htmlspecialchars(rsHubSisterPortalHref('https://pieralta.raggiesoft.com')); ?>" class="rs-hub-locale-portal-chip">
          <i class="ph-duotone ph-castle-turret text-warning" aria-hidden="true"></i>
          <span lang="x-valdauran" translate="no">Cast&egrave;ld de Pieralta</span>
        </a>
        <a href="<?php echo htmlspecialchars(rsHubSisterPortalHref('https://valdaura.raggiesoft.com', '/learn/lexicon')); ?>" class="rs-hub-locale-portal-chip">
          <i class="ph-duotone ph-book-bookmark text-success" aria-hidden="true"></i>
          <span lang="x-valdauran" translate="no">Lexic&ograve;n</span>
        </a>
      </div>
      <p class="mb-0 text-body-secondary" style="font-size: 0.72rem; line-height: 1.38;">
        <i class="ph-duotone ph-check-fat text-primary me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('meta.langSyncedHint')); ?>
      </p>
    </div>
  </div>
</details>

<!-- Mobile (`< 768px`) Direct 1-Tap Flag Grid Inside Hamburger Drawer -->
<div class="d-block d-md-none w-100 rs-hub-locale-mobile-box" aria-label="<?php echo htmlspecialchars(rsHubT('meta.langMenuLabel')); ?>">
  <div class="d-flex align-items-center justify-content-between mb-2">
    <span class="small fw-bold text-uppercase text-body">
      <i class="ph-duotone ph-translate text-primary me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('meta.langMenuLabel')); ?>
    </span>
    <span class="small text-body-secondary"><?php echo htmlspecialchars($rsPickerDef['nativeName']); ?></span>
  </div>
  <div class="rs-hub-locale-mobile-grid">
    <?php foreach ($rsPickerLocales as $locCode => $locMeta): ?>
      <?php
        $isLocCurrent = ($locCode === $rsPickerActive);
        $locHref = rsHubHref($rsPickerBase, $locCode, true);
      ?>
      <a
        href="<?php echo htmlspecialchars($locHref); ?>"
        data-set-locale="<?php echo htmlspecialchars($locCode); ?>"
        hreflang="<?php echo htmlspecialchars($locMeta['hreflang']); ?>"
        lang="<?php echo htmlspecialchars($locMeta['htmlLang']); ?>"
        <?php echo !empty($locMeta['suppressTranslate']) ? 'translate="no"' : ''; ?>
        class="rs-hub-locale-option<?php echo $isLocCurrent ? ' is-active' : ''; ?><?php echo !empty($locMeta['suppressTranslate']) ? ' notranslate' : ''; ?>"
        <?php echo $isLocCurrent ? 'aria-current="true"' : ''; ?>
      >
        <span class="d-flex align-items-center gap-1 overflow-hidden">
          <?php echo rsHubFlagSvg($locCode); ?>
          <span class="small text-truncate text-body"><?php echo htmlspecialchars($locMeta['shortCode']); ?></span>
        </span>
        <?php if ($isLocCurrent): ?>
          <i class="ph-fill ph-check-circle text-primary flex-shrink-0 small" aria-hidden="true"></i>
        <?php endif; ?>
      </a>
    <?php endforeach; ?>
  </div>
  <p class="mb-0 mt-2 text-body-secondary" style="font-size: 0.72rem;">
    <?php echo htmlspecialchars(rsHubT('meta.langSyncedHint')); ?>
  </p>
</div>
<script>
  (function () {
    if (window.__rsHubLocaleEscBound) return;
    window.__rsHubLocaleEscBound = true;
    document.addEventListener('keydown', function (ev) {
      if (ev.key === 'Escape') {
        var openPickers = document.querySelectorAll('details.rs-hub-locale-dropdown[open]');
        for (var i = 0; i < openPickers.length; i++) {
          var sum = openPickers[i].querySelector('summary');
          openPickers[i].removeAttribute('open');
          if (sum) sum.focus();
        }
      }
    });
  })();
</script>
