<?php
/**
 * @license MIT
 * ============================================================================
 * READ-ALONG TEACHING GUIDE (100-LEVEL COURSE EDITION)
 * ============================================================================
 * File: /includes/components/navigation/hub-locale-picker.php
 * Role: Universal 9-Flag Language Switcher for `<header>` on `raggiesoft.com`
 * Domain: https://raggiesoft.com (Synchronized with `valdaura.raggiesoft.com`
 *         and `pieralta.raggiesoft.com`)
 *
 * WHAT THIS FILE DOES (PLAIN-ENGLISH OVERVIEW):
 *   Renders an accessible 9-language selector right inside the sticky site
 *   header across every page of `raggiesoft.com`:
 *     1. Desktop (`>= 768px`): A compact DaisyUI 5 `<details class="dropdown dropdown-end">`
 *        pill showing the active language's crisp inline `<svg>` flag and short
 *        code (`EN-US`, `VA`, `FR-CA`, `EN-GB`, `EN-CA`, `DE`, `FR`, `CS`, `LA`).
 *        Clicking or pressing `Enter`/`Space` opens a two-column popover menu
 *        showing all 9 languages and a reminder that your choice carries across
 *        RaggieSoft Hub, *Republica de Valdaura*, and *Castèld de Pieralta*.
 *     2. Mobile (`< 768px`): Inside the expanded hamburger drawer (`#navbarCollapse`),
 *        renders a direct 3-column tap grid of all 9 flags so phone users can
 *        switch languages in a single tap without opening a nested menu!
 *
 * TEACHING NOTE ON `data-set-locale` & `aria-current="true"`:
 *   - Every language link carries `data-set-locale="<code>"`, intercepted in the
 *     capture phase by `includes/header.php` so both `localStorage` and the shared
 *     `.raggiesoft.com` cookie update immediately before navigation.
 *   - `aria-current="true"` tells screen readers (VoiceOver, NVDA, JAWS) which
 *     of the 9 languages is currently active.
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
    box-shadow: 0 0 0 1px rgba(15, 23, 42, 0.22);
    flex-shrink: 0;
  }
  [data-bs-theme="dark"] .rs-hub-flag-svg {
    box-shadow: 0 0 0 1px rgba(248, 250, 252, 0.28);
  }
  .rs-hub-locale-trigger {
    font-size: 0.8rem !important;
    padding: 0.28rem 0.55rem !important;
    min-height: 2rem !important;
    border: 1px solid rgba(100, 116, 139, 0.35) !important;
  }
  .rs-hub-locale-panel {
    width: 22rem;
    max-width: calc(100vw - 1.5rem);
  }
  .rs-hub-locale-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.35rem;
  }
  .rs-hub-locale-option {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.45rem 0.55rem;
    border-radius: 0.5rem;
    text-decoration: none;
    border: 1px solid transparent;
    color: inherit;
    transition: background-color 0.15s ease, border-color 0.15s ease;
  }
  .rs-hub-locale-option:hover,
  .rs-hub-locale-option:focus-visible {
    background-color: rgba(13, 110, 253, 0.1);
    border-color: rgba(13, 110, 253, 0.35);
  }
  .rs-hub-locale-option.is-active {
    background-color: rgba(13, 110, 253, 0.14);
    border-color: rgba(13, 110, 253, 0.65);
    font-weight: 700;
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

<!-- Desktop (`>= 768px`) Compact Flag Popover Menu -->
<details class="dropdown dropdown-end d-none d-md-inline-block ms-md-1 rs-hub-locale-dropdown">
  <summary
    class="btn btn-ghost rs-hub-locale-trigger d-inline-flex align-items-center gap-1 text-body"
    aria-label="<?php echo htmlspecialchars(rsHubT('meta.langMenuLabel') . ': ' . $rsPickerDef['nativeName']); ?>"
  >
    <?php echo rsHubFlagSvg($rsPickerActive); ?>
    <span class="fw-bold"><?php echo htmlspecialchars($rsPickerDef['shortCode']); ?></span>
    <i class="ph-bold ph-caret-down small opacity-75" aria-hidden="true"></i>
  </summary>

  <div class="dropdown-content bg-base-200 rounded-box z-50 p-3 shadow-lg border border-base-300 mt-1 rs-hub-locale-panel">
    <div class="d-flex align-items-center justify-content-between pb-2 mb-2 border-bottom border-base-300">
      <span class="small fw-bold text-uppercase text-body">
        <i class="ph-duotone ph-translate text-primary me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('meta.langMenuLabel')); ?>
      </span>
      <span class="badge badge-primary badge-sm">9</span>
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
          <?php echo rsHubFlagSvg($locCode); ?>
          <span class="d-flex flex-column lh-sm overflow-hidden">
            <span class="small text-truncate text-body"><?php echo htmlspecialchars($locMeta['nativeName']); ?></span>
            <span class="text-body-secondary" style="font-size: 0.68rem;"><?php echo htmlspecialchars($locMeta['shortCode']); ?></span>
          </span>
        </a>
      <?php endforeach; ?>
    </div>

    <p class="mb-0 mt-2 pt-2 border-top border-base-300 text-body-secondary" style="font-size: 0.72rem; line-height: 1.35;">
      <i class="ph-duotone ph-arrows-left-right text-primary me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('meta.langSyncedHint')); ?>
    </p>
  </div>
</details>

<!-- Mobile (`< 768px`) Direct 1-Tap Flag Grid Inside Hamburger Drawer -->
<div class="d-block d-md-none w-100 rs-hub-locale-mobile-box" aria-label="<?php echo htmlspecialchars(rsHubT('meta.langMenuLabel')); ?>">
  <div class="small fw-bold text-uppercase text-body mb-2">
    <i class="ph-duotone ph-translate text-primary me-1" aria-hidden="true"></i><?php echo htmlspecialchars(rsHubT('meta.langMenuLabel')); ?>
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
        <?php echo rsHubFlagSvg($locCode); ?>
        <span class="small text-truncate text-body"><?php echo htmlspecialchars($locMeta['shortCode']); ?></span>
      </a>
    <?php endforeach; ?>
  </div>
  <p class="mb-0 mt-2 text-body-secondary" style="font-size: 0.72rem;">
    <?php echo htmlspecialchars(rsHubT('meta.langSyncedHint')); ?>
  </p>
</div>
