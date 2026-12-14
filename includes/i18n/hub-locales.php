<?php
/**
 * @license MIT
 * ============================================================================
 * READ-ALONG TEACHING GUIDE (100-LEVEL COURSE EDITION)
 * ============================================================================
 * File: /includes/i18n/hub-locales.php
 * Role: Master 9-Language Registry, Cross-Portal `.raggiesoft.com` Cookie Sync,
 *       Inline Vector Flag Library, & Complete Hub Translation Dictionary
 * Domain: https://raggiesoft.com (Synchronized with `valdaura.raggiesoft.com`
 *         and `pieralta.raggiesoft.com`)
 *
 * WHAT THIS FILE IS & WHY IT EXISTS:
 *   When RaggieSoft published the novel *The Keys to Pieralta*—following four
 *   American cousins from Virginia Beach (Ben, Lucy, Maggie, and Grace) and
 *   their blended Québec family roots in Sherbrooke (Grand-maman Colette and
 *   Josée Thibault) into the fictional Alpine constitutional republic of
 *   *Republica de Valdaura* and the 700-year-old step-free fortress of
 *   *Castèld de Pieralta*—we built two multilingual sister portals:
 *     - Country Civic & Language Portal: `https://valdaura.raggiesoft.com`
 *     - Castle & Cold War Museum Portal: `https://pieralta.raggiesoft.com`
 *
 *   This file upgrades the central `https://raggiesoft.com` Hub to speak all
 *   **9 languages** used around Valdaura and *Lexicòn Valdauràn*, AND keeps
 *   the visitor's chosen language synchronized across all three properties
 *   (`raggiesoft.com` <-> `valdaura.raggiesoft.com` <-> `pieralta.raggiesoft.com`)
 *   via the shared first-party cookie `rs_valdaura_locale` on `Domain=.raggiesoft.com`!
 *
 * THE 9 SUPPORTED VALDAURA-ECOSYSTEM LANGUAGES:
 *   1. `en-us`       — English (US)       [Default on `raggiesoft.com`; Virginia Beach]
 *   2. `x-valdauran` — Valdauràn          [Native Alpine Romance state language of Valdaura]
 *   3. `fr-ca`       — Français (CA)      [Sherbrooke, Québec family heritage]
 *   4. `en-gb`       — English (UK)       [Co-official European English of Valdaura]
 *   5. `en-ca`       — English (CA)       [Canadian English guest edition]
 *   6. `de`          — Deutsch            [Co-official state language & Bavarian neighbor]
 *   7. `fr`          — Français           [Co-official European French state language]
 *   8. `cs`          — Čeština            [Eastern Bohemian neighbor & 9th Lexicòn language]
 *   9. `la`          — Latina (Romana)    [Classical Roman *Petra Alta* heritage (`SPQR`)]
 *
 * 100-LEVEL WEB & PHP CONCEPTS TAUGHT IN THIS FILE:
 *   - Parent-Domain Cookies (`Domain=.raggiesoft.com`): How a single first-party
 *     cookie set on `.raggiesoft.com` is readable by both PHP (`$_COOKIE`) on
 *     `raggiesoft.com` and JavaScript (`document.cookie`) on `valdaura.raggiesoft.com`
 *     and `pieralta.raggiesoft.com` without any tracking servers or databases!
 *   - Dialect Inheritance (`array_replace_recursive`): How `en-GB` and `en-CA`
 *     inherit cleanly from `en-US` (and `fr-CA` from `fr-FR`) while overriding
 *     regional spelling and vocabulary.
 *   - Inline `<svg>` Flags: Why embedding tiny vector flags avoids Windows 11's
 *     missing two-letter country-flag emoji limitation!
 * ============================================================================
 */

// Guard against double-inclusion if both `amanda/elara.php` and a standalone
// error view require this file during the same PHP request:
if (defined('RS_HUB_LOCALES_LOADED')) {
    return;
}
define('RS_HUB_LOCALES_LOADED', true);

// Shared cookie & `localStorage` key across `raggiesoft.com`, `valdaura.raggiesoft.com`,
// and `pieralta.raggiesoft.com`:
define('RS_HUB_LOCALE_COOKIE', 'rs_valdaura_locale');

/**
 * Returns the crisp inline `<svg>` flag markup for any of the 9 supported locales.
 * Using vector `<svg>` elements (`aria-hidden="true" focusable="false"`) guarantees
 * identical, sharp flags on Windows, macOS, iOS, Android, and Linux.
 */
function rsHubFlagSvg(string $code): string
{
    static $flags = [
        'en-us' => '<svg class="rs-hub-flag-svg" viewBox="0 0 36 24" width="24" height="16" aria-hidden="true" focusable="false"><rect width="36" height="24" fill="#ffffff"/><g fill="#b22234"><rect width="36" height="1.85" y="0"/><rect width="36" height="1.85" y="3.7"/><rect width="36" height="1.85" y="7.4"/><rect width="36" height="1.85" y="11.1"/><rect width="36" height="1.85" y="14.8"/><rect width="36" height="1.85" y="18.5"/><rect width="36" height="1.85" y="22.15"/></g><rect width="15.5" height="12.95" fill="#3c3b6e"/><g fill="#ffffff"><circle cx="3" cy="2.6" r="0.75"/><circle cx="6.2" cy="2.6" r="0.75"/><circle cx="9.4" cy="2.6" r="0.75"/><circle cx="12.6" cy="2.6" r="0.75"/><circle cx="4.6" cy="5.2" r="0.75"/><circle cx="7.8" cy="5.2" r="0.75"/><circle cx="11" cy="5.2" r="0.75"/><circle cx="3" cy="7.8" r="0.75"/><circle cx="6.2" cy="7.8" r="0.75"/><circle cx="9.4" cy="7.8" r="0.75"/><circle cx="12.6" cy="7.8" r="0.75"/><circle cx="4.6" cy="10.4" r="0.75"/><circle cx="7.8" cy="10.4" r="0.75"/><circle cx="11" cy="10.4" r="0.75"/></g></svg>',
        'x-valdauran' => '<svg class="rs-hub-flag-svg" viewBox="0 0 36 24" width="24" height="16" aria-hidden="true" focusable="false"><rect width="36" height="8" y="0" fill="#1d4f91"/><rect width="36" height="8" y="8" fill="#f0b429"/><rect width="36" height="8" y="16" fill="#b81d2a"/><path d="M14,8.5 H22 V13 C22,15.5 18,17.2 18,17.2 C18,17.2 14,15.5 14,13 Z" fill="#163c70" stroke="#ffffff" stroke-width="0.9"/><polygon points="15,13.2 16.8,10 18,12 19.3,9.8 21,13.2" fill="#ffffff"/><line x1="15.8" y1="15" x2="20.2" y2="12" stroke="#fbbf24" stroke-width="0.9"/><line x1="20.2" y1="15" x2="15.8" y2="12" stroke="#fbbf24" stroke-width="0.9"/></svg>',
        'fr-ca' => '<svg class="rs-hub-flag-svg" viewBox="0 0 36 24" width="24" height="16" aria-hidden="true" focusable="false"><rect width="36" height="24" fill="#003399"/><rect width="36" height="4" y="10" fill="#ffffff"/><rect width="4" height="24" x="16" fill="#ffffff"/><g fill="#ffffff"><path d="M8,3.2 C8.8,4.6 8.8,5.8 8,6.8 C9.2,5.8 10.3,6 10.4,7 C9.6,7.2 8.8,7 8.4,7.6 H9.6 V8.3 H6.4 V7.6 H7.6 C7.2,7 6.4,7.2 5.6,7 C5.7,6 6.8,5.8 8,6.8 C7.2,5.8 7.2,4.6 8,3.2 Z"/><path d="M28,3.2 C28.8,4.6 28.8,5.8 28,6.8 C29.2,5.8 30.3,6 30.4,7 C29.6,7.2 28.8,7 28.4,7.6 H29.6 V8.3 H26.4 V7.6 H27.6 C27.2,7 26.4,7.2 25.6,7 C25.7,6 26.8,5.8 28,6.8 C27.2,5.8 27.2,4.6 28,3.2 Z"/><path d="M8,15.2 C8.8,16.6 8.8,17.8 8,18.8 C9.2,17.8 10.3,18 10.4,19 C9.6,19.2 8.8,19 8.4,19.6 H9.6 V20.3 H6.4 V19.6 H7.6 C7.2,19 6.4,19.2 5.6,19 C5.7,18 6.8,17.8 8,18.8 C7.2,17.8 7.2,16.6 8,15.2 Z"/><path d="M28,15.2 C28.8,16.6 28.8,17.8 28,18.8 C29.2,17.8 30.3,18 30.4,19 C29.6,19.2 28.8,19 28.4,19.6 H29.6 V20.3 H26.4 V19.6 H27.6 C27.2,19 26.4,19.2 25.6,19 C25.7,18 26.8,17.8 28,18.8 C27.2,17.8 27.2,16.6 28,15.2 Z"/></g></svg>',
        'en-gb' => '<svg class="rs-hub-flag-svg" viewBox="0 0 36 24" width="24" height="16" aria-hidden="true" focusable="false"><rect width="36" height="24" fill="#012169"/><path d="M0,0 L36,24 M36,0 L0,24" stroke="#ffffff" stroke-width="4.5"/><path d="M0,0 L36,24 M36,0 L0,24" stroke="#c8102e" stroke-width="2.2"/><path d="M18,0 V24 M0,12 H36" stroke="#ffffff" stroke-width="7.5"/><path d="M18,0 V24 M0,12 H36" stroke="#c8102e" stroke-width="4.5"/></svg>',
        'en-ca' => '<svg class="rs-hub-flag-svg" viewBox="0 0 36 24" width="24" height="16" aria-hidden="true" focusable="false"><rect width="9" height="24" x="0" fill="#d80621"/><rect width="18" height="24" x="9" fill="#ffffff"/><rect width="9" height="24" x="27" fill="#d80621"/><path d="M18,4.5 L19.4,8.2 L21.4,7.5 L20.5,10.6 L23.5,10.2 L22.6,12 L24.2,13.2 L20.4,14.5 L21,16.2 L18.5,15.8 L18.5,19.5 H17.5 V15.8 L15,16.2 L15.6,14.5 L11.8,13.2 L13.4,12 L12.5,10.2 L15.5,10.6 L14.6,7.5 L16.6,8.2 Z" fill="#d80621"/></svg>',
        'de' => '<svg class="rs-hub-flag-svg" viewBox="0 0 36 24" width="24" height="16" aria-hidden="true" focusable="false"><rect width="36" height="8" y="0" fill="#111111"/><rect width="36" height="8" y="8" fill="#dd0000"/><rect width="36" height="8" y="16" fill="#ffce00"/></svg>',
        'fr' => '<svg class="rs-hub-flag-svg" viewBox="0 0 36 24" width="24" height="16" aria-hidden="true" focusable="false"><rect width="12" height="24" x="0" fill="#002395"/><rect width="12" height="24" x="12" fill="#ffffff"/><rect width="12" height="24" x="24" fill="#ed2939"/></svg>',
        'cs' => '<svg class="rs-hub-flag-svg" viewBox="0 0 36 24" width="24" height="16" aria-hidden="true" focusable="false"><rect width="36" height="12" y="0" fill="#ffffff"/><rect width="36" height="12" y="12" fill="#d7141a"/><polygon points="0,0 18,12 0,24" fill="#11457e"/></svg>',
        'la' => '<svg class="rs-hub-flag-svg" viewBox="0 0 36 24" width="24" height="16" aria-hidden="true" focusable="false"><rect width="36" height="24" fill="#8b1a20"/><rect x="1.5" y="1.5" width="33" height="21" rx="1" fill="none" stroke="#e5b53a" stroke-width="1.3"/><path d="M9.5,18.2 C6.4,15.5 6.4,8.5 9.5,5.8 M26.5,18.2 C29.6,15.5 29.6,8.5 26.5,5.8" fill="none" stroke="#f0c351" stroke-width="1.4" stroke-linecap="round"/><text x="18" y="15.1" text-anchor="middle" fill="#f7d56e" font-family="Georgia,\'Times New Roman\',serif" font-size="8.4" font-weight="700" letter-spacing="0.7">SPQR</text></svg>',
    ];
    return $flags[$code] ?? $flags['en-us'];
}

/**
 * Returns the ordered metadata dictionary for all 9 supported languages.
 * Note: `portalSynced` indicates whether `valdaura.raggiesoft.com` and
 * `pieralta.raggiesoft.com` have a dedicated `/<code >` full-site route
 * (true for 8 languages; `cs` is the 9th *Lexicòn Valdauràn* corpus language!).
 */
function rsHubLocaleDefinitions(): array
{
    return [
        'en-us' => [
            'code' => 'en-us',
            'shortCode' => 'EN-US',
            'nativeName' => 'English (US)',
            'roleBadge' => 'Virginia Beach • Hub Default',
            'htmlLang' => 'en-US',
            'hreflang' => 'en-US',
            'ogLocale' => 'en_US',
            'urlPrefix' => '',
            'explicitPrefix' => '/en-us',
            'suppressTranslate' => false,
            'portalSynced' => true,
        ],
        'x-valdauran' => [
            'code' => 'x-valdauran',
            'shortCode' => 'VA',
            'nativeName' => 'Valdauràn',
            'roleBadge' => 'Republica de Valdaura',
            'htmlLang' => 'x-valdauran',
            'hreflang' => 'x-valdauran',
            'ogLocale' => 'en_GB',
            'urlPrefix' => '/x-valdauran',
            'explicitPrefix' => '/x-valdauran',
            'suppressTranslate' => true,
            'portalSynced' => true,
        ],
        'fr-ca' => [
            'code' => 'fr-ca',
            'shortCode' => 'FR-CA',
            'nativeName' => 'Français (CA)',
            'roleBadge' => 'Sherbrooke, Québec',
            'htmlLang' => 'fr-CA',
            'hreflang' => 'fr-CA',
            'ogLocale' => 'fr_CA',
            'urlPrefix' => '/fr-ca',
            'explicitPrefix' => '/fr-ca',
            'suppressTranslate' => false,
            'portalSynced' => true,
        ],
        'en-gb' => [
            'code' => 'en-gb',
            'shortCode' => 'EN-GB',
            'nativeName' => 'English (UK)',
            'roleBadge' => 'European Co-Official',
            'htmlLang' => 'en-GB',
            'hreflang' => 'en-GB',
            'ogLocale' => 'en_GB',
            'urlPrefix' => '/en-gb',
            'explicitPrefix' => '/en-gb',
            'suppressTranslate' => false,
            'portalSynced' => true,
        ],
        'en-ca' => [
            'code' => 'en-ca',
            'shortCode' => 'EN-CA',
            'nativeName' => 'English (CA)',
            'roleBadge' => 'Canadian Guest Edition',
            'htmlLang' => 'en-CA',
            'hreflang' => 'en-CA',
            'ogLocale' => 'en_CA',
            'urlPrefix' => '/en-ca',
            'explicitPrefix' => '/en-ca',
            'suppressTranslate' => false,
            'portalSynced' => true,
        ],
        'de' => [
            'code' => 'de',
            'shortCode' => 'DE',
            'nativeName' => 'Deutsch',
            'roleBadge' => 'Bavaria & Co-Official',
            'htmlLang' => 'de-DE',
            'hreflang' => 'de',
            'ogLocale' => 'de_DE',
            'urlPrefix' => '/de',
            'explicitPrefix' => '/de',
            'suppressTranslate' => false,
            'portalSynced' => true,
        ],
        'fr' => [
            'code' => 'fr',
            'shortCode' => 'FR',
            'nativeName' => 'Français',
            'roleBadge' => 'European Co-Official',
            'htmlLang' => 'fr-FR',
            'hreflang' => 'fr-FR',
            'ogLocale' => 'fr_FR',
            'urlPrefix' => '/fr',
            'explicitPrefix' => '/fr',
            'suppressTranslate' => false,
            'portalSynced' => true,
        ],
        'cs' => [
            'code' => 'cs',
            'shortCode' => 'CS',
            'nativeName' => 'Čeština',
            'roleBadge' => 'Bohemia • Lexicòn',
            'htmlLang' => 'cs-CZ',
            'hreflang' => 'cs',
            'ogLocale' => 'cs_CZ',
            'urlPrefix' => '/cs',
            'explicitPrefix' => '/cs',
            'suppressTranslate' => false,
            'portalSynced' => false,
        ],
        'la' => [
            'code' => 'la',
            'shortCode' => 'LA',
            'nativeName' => 'Latina (Romana)',
            'roleBadge' => 'Petra Alta • SPQR',
            'htmlLang' => 'la',
            'hreflang' => 'la',
            'ogLocale' => 'la_IT',
            'urlPrefix' => '/la',
            'explicitPrefix' => '/la',
            'suppressTranslate' => false,
            'portalSynced' => true,
        ],
    ];
}

/**
 * Persists `$localeCode` to the shared `.raggiesoft.com` cookie so switching
 * languages on `raggiesoft.com` immediately carries over to `valdaura.raggiesoft.com`
 * and `pieralta.raggiesoft.com` (and vice versa!).
 *
 * Notice `'httponly' => false`: Static SSG pages on `valdaura.` and `pieralta.`
 * read `document.cookie` in JavaScript, so the cookie must remain JS-readable
 * while enforcing `SameSite=Lax` and `Secure` over HTTPS.
 */
function rsHubPersistSharedCookie(string $localeCode): void
{
    $defs = rsHubLocaleDefinitions();
    if (!isset($defs[$localeCode]) || headers_sent()) {
        return;
    }
    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? 'raggiesoft.com'));
    $cleanHost = explode(':', $host)[0];
    $isRaggieDomain = ($cleanHost === 'raggiesoft.com' || str_ends_with($cleanHost, '.raggiesoft.com'));
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    setcookie(RS_HUB_LOCALE_COOKIE, $localeCode, [
        'expires' => time() + 31536000,
        'path' => '/',
        'domain' => $isRaggieDomain ? '.raggiesoft.com' : '',
        'secure' => $isHttps,
        'httponly' => false,
        'samesite' => 'Lax',
    ]);
    $_COOKIE[RS_HUB_LOCALE_COOKIE] = $localeCode;
}

/**
 * Inspects a normalized request URI (e.g., `/fr-ca/about` or `/x-valdauran` or `/about`),
 * resolves the active locale across URL prefix, `?lang=`, and `$_COOKIE['rs_valdaura_locale']`,
 * strips any leading `/<locale>` segment so Elara's route table resolves the base view cleanly,
 * and stores the active locale context in `$GLOBALS['RS_HUB_I18N']`.
 */
function rsHubResolveRequestLocale(string $requestUri): string
{
    $defs = rsHubLocaleDefinitions();
    $pathLocale = null;
    $cleanUri = $requestUri;

    // 1. Check for leading URL path prefix (`/x-valdauran`, `/fr-ca/about`, `/en-us`, etc.):
    if (preg_match('#^/([a-z]{2}(?:-[a-z]{2})?|x-valdauran)(/.*)?$#i', $requestUri, $m)) {
        $candidate = strtolower($m[1]);
        if (isset($defs[$candidate])) {
            $pathLocale = $candidate;
            $rest = isset($m[2]) && $m[2] !== '' ? $m[2] : '/';
            $cleanUri = (strlen($rest) > 1) ? rtrim($rest, '/') : '/';
        }
    }

    // 2. Check for explicit `?lang=<code>` query parameter override (intentional language switch!):
    $rawQueryLang = strtolower(trim((string) ($_GET['lang'] ?? $_GET['locale'] ?? '')));
    $queryLang = ($rawQueryLang !== '' && isset($defs[$rawQueryLang])) ? $rawQueryLang : null;

    // 3. Check shared `.raggiesoft.com` cookie (`rs_valdaura_locale`):
    $cookieLang = strtolower(trim((string) ($_COOKIE[RS_HUB_LOCALE_COOKIE] ?? '')));
    $hasValidCookie = ($cookieLang !== '' && isset($defs[$cookieLang]));

    $buildCanonicalLocalePath = static function (string $localeCode, string $baseCleanUri) use ($defs): string {
        if ($localeCode === 'en-us') {
            return $baseCleanUri;
        }
        $prefix = $defs[$localeCode]['urlPrefix'] ?? '';
        return $prefix . ($baseCleanUri === '/' ? '' : $baseCleanUri);
    };

    if ($queryLang !== null) {
        // Explicit language switch via header menu, hero pill, or Network Bar (`?lang=<code>`):
        $activeCode = $queryLang;
        $hasUserPreference = true;
        rsHubPersistSharedCookie($activeCode);

        // If the URL path still carries a different locale prefix (e.g. `/fr-ca?lang=en-us` or `/de/about?lang=fr-ca`),
        // redirect immediately to the matching canonical path in web HTTP requests:
        $expectedPathLocale = ($activeCode === 'en-us') ? null : $activeCode;
        if ($pathLocale !== $expectedPathLocale && PHP_SAPI !== 'cli' && !headers_sent()) {
            header('Cache-Control: no-store, private');
            header('Location: ' . $buildCanonicalLocalePath($activeCode, $cleanUri), true, 302);
            exit;
        }
    } elseif ($hasValidCookie) {
        // Sitewide `.raggiesoft.com` cookie exists! Never let a stale URL path slug (e.g. an old
        // `/fr-ca` tab or bookmark after switching to `de` or `en-us` on Valdaura/Pieralta) overwrite
        // the visitor's active network-wide language setting:
        $activeCode = $cookieLang;
        $hasUserPreference = true;

        if ($pathLocale !== null && $pathLocale !== $cookieLang && PHP_SAPI !== 'cli' && !headers_sent()) {
            header('Cache-Control: no-store, private');
            header('Location: ' . $buildCanonicalLocalePath($cookieLang, $cleanUri), true, 302);
            exit;
        }
    } else {
        // First-time visitor (or search crawler without cookies): serve the requested locale
        // (`$pathLocale` or Hub default `'en-us'`) with zero redirects, and stamp the shared
        // `.raggiesoft.com` cookie so hopping to `valdaura.` or `pieralta.` remembers it immediately!
        $activeCode = $pathLocale ?? 'en-us';
        $hasUserPreference = true;
        rsHubPersistSharedCookie($activeCode);
    }

    $explicitLocale = $queryLang ?? $pathLocale;

    // Determine URL prefix for internal links: keep clean bare `/` for `en-us`,
    // and `/<locale>` when active locale is one of the 8 non-default languages!
    $activePrefix = ($activeCode !== 'en-us')
        ? ($defs[$activeCode]['urlPrefix'] ?? '')
        : '';

    $GLOBALS['RS_HUB_I18N'] = [
        'code' => $activeCode,
        'explicitCode' => $explicitLocale,
        'hasPreference' => $hasUserPreference,
        'baseUri' => $cleanUri,
        'urlPrefix' => $activePrefix,
        'def' => $defs[$activeCode],
    ];

    return $cleanUri;
}

/**
 * Returns the active locale code (e.g., `'en-us'`, `'x-valdauran'`, `'fr-ca'`).
 */
function rsHubActiveLocale(): string
{
    if (empty($GLOBALS['RS_HUB_I18N'])) {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        rsHubResolveRequestLocale($uri);
    }
    return $GLOBALS['RS_HUB_I18N']['code'] ?? 'en-us';
}

/**
 * Returns the active locale definition array from `rsHubLocaleDefinitions()`.
 */
function rsHubActiveLocaleDef(): array
{
    $defs = rsHubLocaleDefinitions();
    $code = rsHubActiveLocale();
    return $defs[$code] ?? $defs['en-us'];
}

/**
 * Returns the stripped canonical base route (e.g., `'/'`, `'/about'`, `'/in-memoriam'`).
 */
function rsHubBaseUri(): string
{
    rsHubActiveLocale();
    return $GLOBALS['RS_HUB_I18N']['baseUri'] ?? '/';
}

/**
 * Builds an internal `raggiesoft.com` link for `$basePath` (e.g., `'/'`, `'/about'`),
 * preserving the active locale prefix (or switching to `$targetLocale` when building
 * flag-switcher links!).
 *
 * Notice: Whenever `$isExplicitSwitch = true` (used on every language-picker option),
 * we append `?lang=<targetLocale>` across ALL 9 languages so the server and sibling
 * portals distinguish an intentional language change from a stale bookmarked URL slug!
 * Client JS (`header.php` & `elara-spa.js`) immediately strips `?lang=` via
 * `history.replaceState` so the address bar stays clean.
 */
function rsHubHref(string $basePath = '/', ?string $targetLocale = null, bool $isExplicitSwitch = false): string
{
    $defs = rsHubLocaleDefinitions();
    $normalizedPath = ($basePath === '' || $basePath === '/') ? '/' : ('/' . ltrim($basePath, '/'));

    if ($targetLocale !== null && isset($defs[$targetLocale])) {
        $prefix = $defs[$targetLocale]['urlPrefix'];
        $dest = ($targetLocale === 'en-us')
            ? $normalizedPath
            : ($prefix . ($normalizedPath === '/' ? '' : $normalizedPath));
        if ($isExplicitSwitch) {
            return $dest . (str_contains($dest, '?') ? '&' : '?') . 'lang=' . rawurlencode($targetLocale);
        }
        return $dest;
    }

    rsHubActiveLocale();
    $activeCode = $GLOBALS['RS_HUB_I18N']['code'] ?? 'en-us';
    if ($activeCode !== 'en-us') {
        $prefix = $defs[$activeCode]['urlPrefix'] ?? '';
        return $prefix . ($normalizedPath === '/' ? '' : $normalizedPath);
    }
    return $normalizedPath;
}

/**
 * Builds a language-synchronized cross-domain link to `https://valdaura.raggiesoft.com`
 * or `https://pieralta.raggiesoft.com`!
 *
 * Always routes directly to `https://<portal>/<activeLocale><subPath>` for all 8
 * shared portal languages (including default `en-us` -> `/en-us` and `x-valdauran` -> `/x-valdauran`)
 * so Valdaura and Castèld de Pieralta open immediately in the exact same language
 * shown on `raggiesoft.com`!
 */
function rsHubSisterPortalHref(string $portalOrigin, string $subPath = '/', ?string $localeOverride = null): string
{
    $defs = rsHubLocaleDefinitions();
    $origin = rtrim($portalOrigin, '/');
    $cleanSub = ($subPath === '' || $subPath === '/') ? '/' : ('/' . ltrim($subPath, '/'));

    rsHubActiveLocale();
    $code = $localeOverride ?? ($GLOBALS['RS_HUB_I18N']['code'] ?? 'en-us');

    if (isset($defs[$code]) && !empty($defs[$code]['portalSynced'])) {
        return $origin . '/' . $code . ($cleanSub === '/' ? '' : $cleanSub);
    }
    return $origin . ($cleanSub === '/' ? '/' : $cleanSub);
}

/**
 * Returns the complete 9-language translation tree for `raggiesoft.com`.
 * Regional English (`en-gb`, `en-ca`) inherits cleanly from `en-us`, and
 * Québécois French (`fr-ca`) inherits cleanly from `fr` with authentic
 * Sherbrooke / OQLF overrides!
 */
function rsHubTranslations(): array
{
    static $compiled = null;
    if ($compiled !== null) {
        return $compiled;
    }

    $enUs = [
        'meta' => [
            'pageTitle' => 'RaggieSoft™ | Stories, Original Music & Apps',
            'ogTitle' => 'RaggieSoft | Stories, Original Music & Apps',
            'ogDesc' => 'Explore free full-length novels, original albums with synced lyrics, multilingual worlds, and desktop apps across RaggieSoft.',
            'skipToMain' => 'Skip to main content',
            'langMenuLabel' => 'Language',
            'langSyncedHint' => 'Synced across RaggieSoft Hub, Republica de Valdaura & Castèld de Pieralta',
            'subpageNoteTitle' => 'Multilingual Hub Navigation Active',
            'subpageNoteBody' => 'Site navigation, footers, the RaggieSoft Hub front door, Republica de Valdaura, and Castèld de Pieralta are localized in your chosen language, while this archival dossier appears in its original English text.',
            'subpageBackHub' => 'Localized Hub Home',
        ],
        'nav' => [
            'home' => 'Home',
            'architect' => 'The Architect',
            'creative' => 'Creative Works',
            'media' => 'RaggieSoft Media',
            'mission' => 'Mission Profile',
            'memoriam' => 'In Memoriam',
            'contact' => 'Contact',
            'portfolioCv' => 'Executive Portfolio & CV',
            'studioSuite' => 'RaggieSoft Studio (Software Suite)',
            'openSourceLab' => 'Open-Source Lab (raggiesoft.dev)',
            'studioFamily' => 'The Studio Family',
            'caseStudies' => 'Operational Case Studies',
            'contactCard' => 'Contact Card',
            'multimediaGroup' => 'Multimedia & Audio',
            'literatureGroup' => 'Literature, Languages & Lore',
            'valdauraGroup' => 'Valdaura & Pieralta (9 Languages)',
            'valdauraCountry' => 'Republica de Valdaura (Country Portal)',
            'pieraltaCastle' => 'Castèld de Pieralta (Castle & Museum)',
            'pieraltaBook' => 'The Keys to Pieralta (Novel)',
            'lexiconApp' => 'Lexicòn Valdauràn (9-Language Dictionary)',
            'contactChannels' => 'Contact Channels',
            'contactFaq' => 'Contact FAQ',
            'noSolicitation' => 'No-Solicitation Policy',
            'scamWarning' => 'Job Scam Warning',
        ],
        'hero' => [
            'archTitle' => 'The Architect',
            'archSub' => 'Infrastructure & Operations',
            'archLead' => 'Systems architecture, open-source development, and the professional portfolio of Michael P. Ragsdale.',
            'archBtnPortfolio' => 'View Portfolio',
            'archBtnStudio' => 'RaggieSoft Studio',
            'archBtnMedia' => 'RaggieSoft Media',
            'creativeTitle' => 'Creative Works',
            'creativeSub' => 'Music, Novels & Living Worlds',
            'creativeLead' => '100% independent audio production, interactive worlds, and CC BY-SA 4.0 literary universes.',
            'creativeBtnMusic' => 'Engine Room Records',
            'creativeBtnBooks' => 'Ocean View Archives',
        ],
        'alerts' => [
            'memoriamEyebrowInitial' => 'Second Star to the Right • In Memoriam (1940–2026)',
            'memoriamEyebrowRemember' => 'Second Star to the Right • Remembering Sir Patrick Stewart (1940–2026)',
            'memoriamBody' => 'Remembering Sir Patrick Stewart (July 13, 1940 – October 28, 2026)—the Captain of the NCC-1701-D who taught a kid watching weeknight television with his family to look up at the cosmos and wonder what is out there, inspiring The Stardust Engine, “Escape Velocity (Ad Astra),” and The Twin Moons.',
            'memoriamCta' => 'Read Creator’s Tribute',
            'aiHeading' => 'Transparency Notice',
            'aiBody' => 'RaggieSoft™ is a multimedia storytelling and world-building project. Certain music, artwork, and narrative elements across this network are created with the assistance of Artificial Intelligence.',
            'aiLink' => 'Read the full AI Disclaimer.',
        ],
        'valdaura' => [
            'eyebrow' => 'New Multilingual World • 9 Synced Languages Across Hub, Country & Castle',
            'title' => 'Why RaggieSoft Now Speaks Nine Languages',
            'lead' => 'In our illustrated novel The Keys to Pieralta, eighteen-year-old Benedict “Ben” Brown and his Virginia Beach cousins Lucy, Maggie, and Grace—together with their blended Québec family roots in Sherbrooke (Grand-maman Colette and Josée Thibault)—inherit Castèld de Pieralta, a 700-year-old mountain sanctuary fortress in the Alpine constitutional republic of Republica de Valdaura. Choose any of Valdaura’s nine neighborhood and guest languages below, and your preference follows you automatically across RaggieSoft.com, the Republic’s civic portal, and the Castle!',
            'OriginNote' => 'American & Canadian English (EN-US / EN-CA) and Québécois French (FR-CA) sit alongside Valdauràn, British English (EN-GB), German (DE), European French (FR), Czech (CS — Puorta d’Orient), and Classical Roman Latin (LA — Roman Petra Alta).',
            'pickerHeading' => 'Switch Language Across All Three Sites in One Click:',
            'bookBadge' => '1. The Illustrated Novel • Ocean View Archives',
            'bookTitle' => 'The Keys to Pieralta',
            'bookDesc' => 'Follow Ben, Lucy, Maggie, Grace, and fourteen family members from a rainy Saturday in Virginia Beach and French class in Sherbrooke to unsealing forty-two 1938 Roman chests and rebuilding a step-free Alpine sanctuary.',
            'bookPrimaryCta' => 'Read The Keys to Pieralta',
            'bookSecondaryCta' => 'Backstage Dossiers',
            'countryBadge' => '2. The Alpine Republic • Civic & Language Portal',
            'countryTitle' => 'Republica de Valdaura',
            'countryDesc' => 'Explore the Golden Valley between Bavaria and Bohemia: constitutional history since 1888, 100% fare-free electric TPV trains, and the interactive 6-rule Valdauràn language academy & 459-word 9-language dictionary.',
            'countryPrimaryCta' => 'Visit Republica de Valdaura',
            'countrySecondaryCta' => 'Open Lexicòn Valdauràn',
            'castleBadge' => '3. The Fortress & Cold War Museum • Visitor Guide',
            'castleTitle' => 'Castèld de Pieralta',
            'castleDesc' => 'Step inside the 13th-century ridge fortress made step-free through a hidden Roman wine-hoist elevator, explore the 75-cm Treasury vitrines, and compare 1988 vs. 2003 at the Checkpoint Delta Border Museum.',
            'castlePrimaryCta' => 'Tour Castèld de Pieralta',
            'castleSecondaryCta' => 'Plan a Step-Free Visit',
        ],
        'spokes' => [
            'heading' => 'Start Exploring RaggieSoft',
            'sub' => 'Jump straight into our books, original music, or desktop apps—or visit our single Global Directory and Behind-the-Scenes Story Guide below.',
            'booksBadge' => 'Books & Interactive Fiction',
            'booksTitle' => 'Read Novels & Crossroads',
            'booksDesc' => 'Read full-length contemporary and cosmic novels in Ocean View Archives or choose your own coequal path in RaggieSoft Story Crossroads—always free and ad-free.',
            'booksBtn' => 'Open Book Reader',
            'booksSec1' => 'Story Crossroads',
            'booksSec2' => 'Backstage Extras',
            'musicBadge' => 'Original Music & Lyrics',
            'musicTitle' => 'Stream Music & Lyrics',
            'musicDesc' => 'Stream full albums across seven original bands—from 1980s synth-rock to acoustic folk and winter symphonies—with synchronized sing-along lyrics in The Listening Room.',
            'musicBtn' => 'Open Listening Room',
            'musicSec1' => 'Meet All 7 Bands',
            'musicSec2' => 'Stardust Engine',
            'appsBadge' => 'Desktop App Suite',
            'appsTitle' => 'RaggieSoft Launcher',
            'appsDesc' => 'Enjoy Book Reader, The Listening Room, Backstage, and StoreTrainer offline on your computer from one calm, account-free desktop home with easy one-click updates.',
            'appsBtn' => 'Explore Desktop Apps',
            'appsSec1' => 'RaggieSoft Studio',
            'appsSec2' => 'StoreTrainer',
            'portBadge' => 'Portfolio & Open Culture',
            'portTitle' => 'Portfolio & Licensing',
            'portDesc' => 'Explore founder Michael P. Ragsdale’s professional portfolio and resume alongside Creative Commons open-culture and commercial licensing details.',
            'portBtn' => 'Creator Portfolio',
            'portSec1' => 'RaggieSoft Media',
            'portSec2' => 'Studio Family',
            'wayBadge' => 'Global Directory • Search All Portals',
            'wayTitle' => 'The Uncharted Waystation (Global Directory)',
            'wayDesc' => 'Looking for every destination across RaggieSoft—including Republica de Valdaura, Castèld de Pieralta, Cedar Run, Nebulae: Caelum-IV, the Lore Encyclopedia, and more? Visit Nolan & Gwen Lennox and Mallory Walsh’s searchable portal map in one central place.',
            'wayBtn1' => 'Browse Global Directory',
            'wayBtn2' => 'Read Waystation Novel',
            'jesBadge' => 'Behind the Scenes • Why Each Project Exists',
            'jesTitle' => 'Jessica’s Study (The Story Behind the Projects)',
            'jesDesc' => 'Curious about the personal story behind every book, band, and desktop app? Meet Michael’s big sister Jessica—who shares the November 2006 rescue & studio origin, explains why each project was created, and shows how Rachel (“Bug”) tests every page beside him.',
            'jesBtn1' => 'Read Stories Behind the Projects',
            'jesBtn2' => 'Nov 2006 Seed Story',
            'openBadge' => 'Open Culture • CC BY-SA 4.0 & MIT Licensed',
            'openTitle' => 'Free to Read, Stream, and Share',
            'openDesc' => 'Every novel, song, and open-source project across the RaggieSoft network is published freely for readers, listeners, and fellow creators to enjoy.',
            'openBtn1' => 'Read Novels',
            'openBtn2' => 'Listen to Music',
            'openBtn3' => 'Cosmic Dedication (Ad Astra)',
        ],
        'editorial' => [
            'heroEyebrow' => 'Independent Stories • Original Music • Living Worlds • Calm Apps',
            'heroTitle' => 'Stories, Music, and Worlds Built With Heart',
            'heroLead' => 'Welcome to RaggieSoft — the independent creative house of Ocean View Archives novels, RaggieSoft Story Crossroads interactive fiction, original bands on Engine Room Records, multilingual companion worlds, and account-free desktop apps.',
            'ctaBooks' => 'Read Novels',
            'ctaMusic' => 'Stream Music',
            'ctaWorlds' => 'Explore Worlds',
            'ctaApps' => 'Desktop Apps',
            'langBarLabel' => 'Your language is remembered across the RaggieSoft network:',
            'builderLabel' => 'Engineering, Software Suite & Licensing:',
            'builderPortfolio' => 'Michael P. Ragsdale (Portfolio & CV)',
            'builderStudio' => 'RaggieSoft Studio (8 Tools)',
            'builderDev' => 'Open-Source Lab',
            'builderMedia' => 'Commercial Licensing',
            'shelfBooksEyebrow' => 'Ocean View Archives & Story Crossroads',
            'shelfBooksTitle' => 'Read Full-Length Novels & Interactive Paths',
            'shelfBooksSub' => 'Pick up a contemporary family drama, an Alpine castle inheritance, a wilderness Story Crossroads adventure, or a cosmic chronicle — always free and ad-free.',
            'shelfBooksAll' => 'Browse Full Book Library',
            'bookPieraltaTag' => 'Alpine Sanctuary Novel',
            'bookCedarTag' => 'Interactive Story Crossroads',
            'bookAdAstraTag' => 'Stardate 49601 Sci-Fi',
            'bookStardustTag' => '1980s–2010s Band Chronicle',
            'bookRachelTag' => 'Family & Resilience',
            'bookOrchardTag' => 'The Great Beyond Companion',
            'shelfWorldsEyebrow' => 'Interactive Companion Portals',
            'shelfWorldsTitle' => 'Step Inside the Living Worlds',
            'shelfWorldsSub' => 'Explore standalone civic portals, museum guides, nine-language dictionaries, wilderness launchpads, and planetary observatories built alongside the books.',
            'worldValdauraDesc' => 'Constitutional history since 1888, fare-free TPV valley trains, and the 459-word, 9-language Lexicòn Valdauràn academy.',
            'worldPieraltaDesc' => 'Tour the step-free 13th-century ridge fortress, 75 cm Roman Treasury vitrines, and the 1988 vs. 2003 Checkpoint Delta Museum.',
            'worldCedarDesc' => 'Trail maps, ranger dispatches, and multi-route wilderness choices across the Pacific Northwest.',
            'worldCrossroadsDesc' => 'Coequal branching novels curated by Architects Rowan & Iris Hawthorne — every route is canon.',
            'worldNebulaeDesc' => 'Interactive planetary survey and cosmic atlas of Caelum-IV and the Twin Moons.',
            'worldBeyondDesc' => 'Grand Concourse Zero — quiet miniature stop-motion companion volumes curated by The Timekeeper.',
            'shelfMusicEyebrow' => 'Engine Room Records & The Listening Room',
            'shelfMusicTitle' => 'Stream Original Albums With Synced Lyrics',
            'shelfMusicSub' => 'Meet the bands of Engine Room Records and sing along with three-line synchronized lyrics in The Listening Room.',
            'shelfMusicCta' => 'Open The Listening Room',
            'bandStardustGenre' => '1980s Arena Synth-Rock',
            'bandFirelightGenre' => 'Symphonic Folk & Fantasy',
            'bandCrimsonGenre' => 'Electronic & Synth Drama',
            'bandPrismsGenre' => 'Alternative & Atmospheric Rock',
            'bandManaGenre' => 'Instrumental & Acoustic',
            'bandArcticGenre' => 'Cinematic Winter Orchestra',
            'bandPaperGenre' => 'Indie Heartland & Songcraft',
            'updatesEyebrow' => 'Cloudbrook Hollow Dispatch Desk • Hallie Sutton & Jonah Holbrook',
            'updatesTitle' => 'Latest Studio Updates',
            'updatesSub' => 'Fresh notes from Hallie and Jonah’s oak desk in Cloudbrook Hollow whenever new chapters, songs, languages, or app updates go live.',
            'updatesAllCta' => 'Read All Studio Updates',
            'updatesReadEntry' => 'Read Dispatch',
            'guidesEyebrow' => 'Guided Wings & Everyday Software',
            'guidesTitle' => 'Find Your Way Around the House',
            'guidesSub' => 'Meet the people and stories behind RaggieSoft, search every destination in one map, or download calm offline apps for your computer.',
        ],
        'footer' => [
            'tagline' => 'Original stories, interactive worlds, and music since 1997. Home of Ocean View Archives, RaggieSoft Story Crossroads, and Engine Room Records.',
            'constellations' => 'Constellations',
            'explore' => 'Explore',
            'connect' => 'Connect',
            'accessibility' => 'Accessibility',
            'contentLabel' => 'Content',
            'codeLabel' => 'Code',
            'officialStore' => 'Official Store',
            'careersAlert' => 'Careers (Fraud Alert)',
            'privacy' => 'Privacy',
            'terms' => 'Terms',
            'licenses' => 'Licenses',
            'aiDisclaimer' => 'AI Disclaimer',
            'fictitiousDisclaimer' => 'Fictitious Disclaimer: Unless explicitly marked as real-world portfolio credentials, all bands, characters, nations and landmarks (including Republica de Valdaura, Castèld de Pieralta, Puont-Aurel, and Checkpoint Delta), universities (including Commonwealth Polytechnic Institute / CPI, The Forgers, The Ironheads, The Crucible, Virginia Dominion University / VDU, Piedmont Virginia University / PVU, and Monongahela State University / MSU), corporations (including OmniCorp, Apex Records, Prairie Coachworks, and Sainte-Claire), transit agencies (Blue Ridge Transit, TPV), legal filings, and events depicted on this network are works of fiction. Any resemblance to actual persons, living or dead, institutions, or events is purely coincidental.',
        ],
    ];

    // British English (`en-gb`): Co-official European English of Republica de Valdaura
    $enGb = array_replace_recursive($enUs, [
        'meta' => [
            'ogDesc' => 'Explore free full-length novels, original albums with synchronised lyrics, multilingual worlds, and desktop apps across RaggieSoft.',
        ],
        'valdaura' => [
            'eyebrow' => 'New Multilingual World • 9 Synchronised Languages Across Hub, Country & Castle',
            'lead' => 'In our illustrated novel The Keys to Pieralta, eighteen-year-old Benedict “Ben” Brown and his Virginia Beach cousins Lucy, Maggie, and Grace—together with their blended Québec family roots in Sherbrooke (Grand-maman Colette and Josée Thibault)—inherit Castèld de Pieralta, a 700-year-old mountain sanctuary fortress in the Alpine constitutional republic of Republica de Valdaura. Choose any of Valdaura’s nine neighbourhood and guest languages below, and your preference follows you automatically across RaggieSoft.com, the Republic’s civic portal, and the Castle!',
            'castleDesc' => 'Step inside the 13th-century ridge fortress made step-free through a hidden Roman wine-hoist lift, explore the 75-cm Treasury vitrines, and compare 1988 vs. 2003 at the Checkpoint Delta Border Museum.',
        ],
        'spokes' => [
            'musicDesc' => 'Stream full albums across seven original bands—from 1980s synth-rock to acoustic folk and winter symphonies—with synchronised sing-along lyrics in The Listening Room.',
        ],
        'editorial' => [
            'shelfMusicSub' => 'Meet the bands of Engine Room Records and sing along with three-line synchronised lyrics in The Listening Room.',
        ],
    ]);

    // Canadian English (`en-ca`): Keeps Canadian `-our`/`-re` spelling with North American `elevator`
    $enCa = array_replace_recursive($enGb, [
        'valdaura' => [
            'castleDesc' => 'Step inside the 13th-century ridge fortress made step-free through a hidden Roman wine-hoist elevator, explore the 75-cm Treasury vitrines, and compare 1988 vs. 2003 at the Checkpoint Delta Border Museum.',
        ],
    ]);

    // Native Valdauràn (`x-valdauran`): Strictly obeys all 6 Vulgar Latin -> Valdauràn sound laws & Rule 6 grave accents!
    $xValdauran = [
        'meta' => [
            'pageTitle' => 'RaggieSoft™ | Romàns, Musica Originàlda e Mondes Viùs',
            'ogTitle' => 'RaggieSoft | Romàns, Musica Originàlda e Aplicaziòns',
            'ogDesc' => 'Exploràtz de romàns complèts gratuìts, d’albùms originàlds amb paraulas sincronizadas e els portàlds de Valdaura e Castèld de Pieralta.',
            'skipToMain' => 'Passàr al contengùld principàld',
            'langMenuLabel' => 'Lengua',
            'langSyncedHint' => 'Sincronizàld entre RaggieSoft, Republica de Valdaura e Castèld de Pieralta',
            'subpageNoteTitle' => 'Navigaziòn Multilengua Activa en Valdauràn',
            'subpageNoteBody' => 'Els menùs, el pè de pagina, l’acuèld principàld de RaggieSoft, Republica de Valdaura e Castèld de Pieralta sòn tradùits dins vòstra lengua, mentre que aqueste dossièr d’archìu demòra dins son tèxt anglés d’origina.',
            'subpageBackHub' => 'Tornàr a l’Acuèld en Valdauràn',
        ],
        'nav' => [
            'home' => 'Acuèld',
            'architect' => 'L’Arquitèct',
            'creative' => 'Òbras Creativas',
            'media' => 'RaggieSoft Media',
            'mission' => 'Perfìld de Missiòn',
            'memoriam' => 'En Memòria',
            'contact' => 'Contàct',
            'portfolioCv' => 'Portafòli Professionàld e CV',
            'studioSuite' => 'RaggieSoft Studio (Suita Logiciàlda)',
            'openSourceLab' => 'Laboratòri Còdi Dubèrt (raggiesoft.dev)',
            'studioFamily' => 'La Familha de l’Estudiò',
            'caseStudies' => 'Estudis de Cas Operacionàlds',
            'contactCard' => 'Carta de Contàct',
            'multimediaGroup' => 'Multimedia e Àudio',
            'literatureGroup' => 'Literatùra, Lenguas e Univèrs',
            'valdauraGroup' => 'Valdaura e Pieralta (9 Lenguas)',
            'valdauraCountry' => 'Republica de Valdaura (Portàld del Paìs)',
            'pieraltaCastle' => 'Castèld de Pieralta (Castèld e Musèu)',
            'pieraltaBook' => 'The Keys to Pieralta (El Romàn)',
            'lexiconApp' => 'Lexicòn Valdauràn (Diccionari 9 Lenguas)',
            'contactChannels' => 'Canàlds de Contàct',
            'contactFaq' => 'Questiòns Frequentas',
            'noSolicitation' => 'Politica Sensa Sollicitaziòn',
            'scamWarning' => 'Alèrta contra las Fraudas',
        ],
        'hero' => [
            'archTitle' => 'L’Arquitèct',
            'archSub' => 'Infrastructùra e Operaziòns',
            'archLead' => 'Arquitectùra de sistèmas, desvolopamènt en còdi dubèrt e portafòli professionàld de Michael P. Ragsdale.',
            'archBtnPortfolio' => 'Veire el Portafòli',
            'archBtnStudio' => 'RaggieSoft Studio',
            'archBtnMedia' => 'RaggieSoft Media',
            'creativeTitle' => 'Òbras Creativas',
            'creativeSub' => 'Musica, Romàns e Mondes Viùs',
            'creativeLead' => 'Produzziòn àudio 100 % independenta, mondes interactìus e univèrs literaris jos licéncia CC BY-SA 4.0.',
            'creativeBtnMusic' => 'Engine Room Records',
            'creativeBtnBooks' => 'Ocean View Archives',
        ],
        'alerts' => [
            'memoriamEyebrowInitial' => 'Segonda Estèla a Dreita • En Memòria (1940–2026)',
            'memoriamEyebrowRemember' => 'Segonda Estèla a Dreita • En Sovèni de Sir Patrick Stewart (1940–2026)',
            'memoriamBody' => 'En sovèni de Sir Patrick Stewart (13 de julhèt de 1940 – 28 d’octòbre de 2026) — el Capitàni del NCC-1701-D qu’ensenhèc a un enfant davant la televisiòn familhàlda a agachàr el còsmos amb meravilha, inspirant The Stardust Engine, « Escape Velocity (Ad Astra) » e The Twin Moons.',
            'memoriamCta' => 'Legìr l’Omenatge del Creaduor',
            'aiHeading' => 'Avìs de Transparéncia',
            'aiBody' => 'RaggieSoft™ ès un projècte multimèdia de racòntes e de creaziòn d’univèrs. Cèrtas musicas, illustraciòns e elements narratìus d’aqueste resèu sòn creàlds amb l’ajuda de l’Intelligéncia Artificiàlda.',
            'aiLink' => 'Legìr l’Avìs Complèt sus l’IA.',
        ],
        'valdaura' => [
            'eyebrow' => 'Nòu Monde Multilengua • 9 Lenguas Sincronizadas Entre Acuèld, Paìs e Castèld',
            'title' => 'Perqué RaggieSoft Parla Ara Nòu Lenguas',
            'lead' => 'Dins nòstre romàn illustràld The Keys to Pieralta, el jove Benedict « Ben » Brown (dètz-e-uèit ans) e sas tres cosinas de Virginia Beach — Lucy, Maggie e Grace — amb lor familha quebequesa de Sherbrooke (Grand-maman Colette e Josée Thibault), erètan de Castèld de Pieralta : una fortalesa-santuari de sèt siègles al còr de la Republica de Valdaura. Escolhètz quina que sià de las nòu lenguas çai-jòs e vòstra preferéncia vos seguirà automaticamènt entre RaggieSoft.com, el portàld de la Republica e el Castèld !',
            'OriginNote' => 'L’anglés nòrd-americàn (EN-US / EN-CA) e el francés canadjàn de Sherbrooke (FR-CA) s’unìsson al valdauràn, a l’anglés europèu (EN-GB), a l’alemànd (DE), al francés europèu (FR), al chèc (CS — Puorta d’Orient) e al latìn romàn classìc (LA — Petra Alta).',
            'pickerHeading' => 'Cambiàr de Lengua sus els Tres Sìtis en Un Sol Clic :',
            'bookBadge' => '1. El Romàn Illustràld • Ocean View Archives',
            'bookTitle' => 'The Keys to Pieralta',
            'bookDesc' => 'Seguètz Ben, Lucy, Maggie, Grace e catòrze membres de lor familha dempuèi Virginia Beach e Sherbrooke fins a l’obertura de quaranta-dos còfres romàns de 1938 e la renaissénça d’un santuari alpìn sensa escalèrs.',
            'bookPrimaryCta' => 'Legìr The Keys to Pieralta',
            'bookSecondaryCta' => 'Dossièrs Backstage',
            'countryBadge' => '2. La Republica Alpina • Portàld Civìc e Lengua',
            'countryTitle' => 'Republica de Valdaura',
            'countryDesc' => 'Descuobrètz la Vald d’Aur entre Bavièra e Boèmia : l’istòria constitucionàlda dempuèi 1888, els trens electrìcs TPV 100 % gratuìts, l’acadèmia de las sièis règlas del valdauràn e el diccionari de 459 mots en nòu lenguas.',
            'countryPrimaryCta' => 'Visitàr Republica de Valdaura',
            'countrySecondaryCta' => 'Dobrìr Lexicòn Valdauràn',
            'castleBadge' => '3. La Fortalesa e Musèu • Guida dels Visitaires',
            'castleTitle' => 'Castèld de Pieralta',
            'castleDesc' => 'Intràtz dins la fortalesa del siègle XIII renduda accessibla sensa escalèrs gràcias a un ascensuor romàn secrèt, admiràtz las vitrinas de 75 cm del Tesòr e comparàtz 1988 e 2003 al Musèu de Checkpoint Delta.',
            'castlePrimaryCta' => 'Visitàr Castèld de Pieralta',
            'castleSecondaryCta' => 'Preparàr una Visita Sensa Escalèrs',
        ],
        'spokes' => [
            'heading' => 'Comenzàr a Exploràr RaggieSoft',
            'sub' => 'Intràtz dirèctament dins nòstres libres, nòstra musica originàlda o nòstras aplicaziòns d’ordenaduor — o visitàtz l’Annuari Globàld e l’Estudi de Jessica çai-jòs.',
            'booksBadge' => 'Libres e Ficziòn Interactiva',
            'booksTitle' => 'Legìr Romàns e Crossroads',
            'booksDesc' => 'Legètz de romàns complèts dins Ocean View Archives o escolhètz vòstra pròpria rota dins RaggieSoft Story Crossroads — tostemps gratuìt e sensa publicitàld.',
            'booksBtn' => 'Dobrìr Book Reader',
            'booksSec1' => 'Story Crossroads',
            'booksSec2' => 'Bonus Backstage',
            'musicBadge' => 'Musica Originàlda e Paraulas',
            'musicTitle' => 'Escotàr Musica e Paraulas',
            'musicDesc' => 'Escotàtz d’albùms complèts de sèt grops originàlds — del synth-rock dels ans 1980 fins al folk acustìc e a las sinfonias d’ivèrn — amb paraulas sincronizadas dins The Listening Room.',
            'musicBtn' => 'Dobrìr The Listening Room',
            'musicSec1' => 'Vèire els 7 Grops',
            'musicSec2' => 'Stardust Engine',
            'appsBadge' => 'Aplicaziòns d’Ordenaduor',
            'appsTitle' => 'RaggieSoft Launcher',
            'appsDesc' => 'Aprofitàtz de Book Reader, The Listening Room, Backstage e StoreTrainer fòra linha sus vòstre ordenaduor dempuèi un espaci calme e sensa còmpte.',
            'appsBtn' => 'Exploràr las Aplicaziòns',
            'appsSec1' => 'RaggieSoft Studio',
            'appsSec2' => 'StoreTrainer',
            'portBadge' => 'Portafòli e Cultùra Dubèrta',
            'portTitle' => 'Portafòli e Licéncias',
            'portDesc' => 'Consultàtz el portafòli professionàld e el CV del fundaduor Michael P. Ragsdale al costàld de las licéncias dubèrtas Creative Commons e comerciàldas.',
            'portBtn' => 'Portafòli del Creaduor',
            'portSec1' => 'RaggieSoft Media',
            'portSec2' => 'Familha de l’Estudiò',
            'wayBadge' => 'Annuari Globàld • Cercàr Tots els Portàlds',
            'wayTitle' => 'The Uncharted Waystation (Annuari Globàld)',
            'wayDesc' => 'Cercàtz cada destinaziòn de RaggieSoft — inclòs Republica de Valdaura, Castèld de Pieralta, Cedar Run, Nebulae : Caelum-IV e l’Enciclopèdia Lore ? Visitàtz la mapa de Nolan e Gwen Lennox e Mallory Walsh.',
            'wayBtn1' => 'Percòrrer l’Annuari Globàld',
            'wayBtn2' => 'Legìr el Romàn Waystation',
            'jesBadge' => 'En Coulissas • Perqué Cada Projècte Existìs',
            'jesTitle' => 'L’Estudi de Jessica (L’Istòria dels Projèctes)',
            'jesDesc' => 'Volètz conéisser l’istòria personàlda darrièr cada libre, cada grop e cada aplicaziòn ? Rescontràtz Jessica, la sorèlda ainada de Michael, que conta el salvamènt de novembre de 2006 amb Rachel (« Bug »).',
            'jesBtn1' => 'Legìr las Istòrias dels Projèctes',
            'jesBtn2' => 'Racònte d’Origina (Nov 2006)',
            'openBadge' => 'Cultùra Dubèrta • Licéncias CC BY-SA 4.0 e MIT',
            'openTitle' => 'Gratuìt per Legìr, Escotàr e Partatjàr',
            'openDesc' => 'Cada romàn, canzòn e projècte en còdi dubèrt del resèu RaggieSoft ès publicàld liuramènt pel plasèr dels lectuors, audituors e creaduors.',
            'openBtn1' => 'Legìr els Romàns',
            'openBtn2' => 'Escotàr la Musica',
            'openBtn3' => 'Dedicaziòn Cosmica (Ad Astra)',
        ],
        'editorial' => [
            'heroEyebrow' => 'Istòrias Independentas • Musica Originàlda • Mondes Viùs • Aplicaziòns Calmas',
            'heroTitle' => 'Istòrias, Musica e Mondes Bastìts amb el Còr',
            'heroLead' => 'Benvengùlds a RaggieSoft — l’ostàld creatìu independent dels romàns Ocean View Archives, dels racòntes interactìus RaggieSoft Story Crossroads, dels grops originàlds d’Engine Room Records, dels mondes multilenguas e de las aplicaziòns sensa còmpte.',
            'ctaBooks' => 'Legìr els Romàns',
            'ctaMusic' => 'Escotàr la Musica',
            'ctaWorlds' => 'Exploràr els Mondes',
            'ctaApps' => 'Aplicaziòns',
            'langBarLabel' => 'Vòstra lengua ès memorizada sus tot el resèu RaggieSoft :',
            'builderLabel' => 'Engenharià, Suita Logiciàlda e Licéncias :',
            'builderPortfolio' => 'Michael P. Ragsdale (Portafòli e CV)',
            'builderStudio' => 'RaggieSoft Studio (8 Aisinas)',
            'builderDev' => 'Laboratòri Còdi Dubèrt',
            'builderMedia' => 'Licéncias Comerciàldas',
            'shelfBooksEyebrow' => 'Ocean View Archives e Story Crossroads',
            'shelfBooksTitle' => 'Legìr Romàns Complèts e Camìns Interactìus',
            'shelfBooksSub' => 'Descuobrètz un drama familhàld contemporanèu, un eretatge alpìn, una aventura Story Crossroads en natura o una cronica cosmica — tostemps gratuìt e sensa publicitàld.',
            'shelfBooksAll' => 'Percòrrer Tota la Bibliotèca',
            'bookPieraltaTag' => 'Romàn del Santuari Alpìn',
            'bookCedarTag' => 'Aventura Story Crossroads',
            'bookAdAstraTag' => 'Sciéncia-Ficziòn Stardate 49601',
            'bookStardustTag' => 'Cronica Musicala 1980–2010',
            'bookRachelTag' => 'Familha e Resiliéncia',
            'bookOrchardTag' => 'Volùm The Great Beyond',
            'shelfWorldsEyebrow' => 'Portàlds Companhòns Interactìus',
            'shelfWorldsTitle' => 'Intràtz Dins els Mondes Viùs',
            'shelfWorldsSub' => 'Exploràtz de portàlds civìcs, de guidas de musèu, un diccionari en nòu lenguas, de mapas forestièras e d’observatòris planetaris bastìts al costàld dels libres.',
            'worldValdauraDesc' => 'Istòria constitucionàlda dempuèi 1888, trens electrìcs gratuìts TPV e l’acadèmia Lexicòn Valdauràn de 459 mots en 9 lenguas.',
            'worldPieraltaDesc' => 'Visitàtz la fortalesa del siègle XIII sensa escalèrs, las vitrinas romanas de 75 cm e el Musèu Checkpoint Delta (1988 vs 2003).',
            'worldCedarDesc' => 'Mapas de sendièrs, cronicas dels gardas e rotas multiplas dins las forèsts del Nòrd-Oèst Pacifìc.',
            'worldCrossroadsDesc' => 'Romàns a brancas coegàldas concebùlds per Rowan e Iris Hawthorne — cada rota ès canonica.',
            'worldNebulaeDesc' => 'Observatòri planetari interactìu e atlàs cosmìc de Caelum-IV e de las Lunas Bessonas.',
            'worldBeyondDesc' => 'Grand Concourse Zero — volùms companhòns en miniatura presentàlds pel Gardiàn del Temps.',
            'shelfMusicEyebrow' => 'Engine Room Records e The Listening Room',
            'shelfMusicTitle' => 'Escotàr d’Albùms Originàlds amb Paraulas Sincronizadas',
            'shelfMusicSub' => 'Rescontràtz els grops d’Engine Room Records e cantàtz amb las paraulas sincronizadas sus tres linhas dins The Listening Room.',
            'shelfMusicCta' => 'Dobrìr The Listening Room',
            'bandStardustGenre' => 'Synth-Rock d’Arèna dels Ans 1980',
            'bandFirelightGenre' => 'Folk Sinfonìc e Fantasia',
            'bandCrimsonGenre' => 'Drama Electronìc e Synth',
            'bandPrismsGenre' => 'Rock Alternatìu e Atmosferìc',
            'bandManaGenre' => 'Instrumentàld e Acustìc',
            'bandArcticGenre' => 'Orquèstra Cinematografica d’Ivèrn',
            'bandPaperGenre' => 'Rock Indie e Canzòns d’Autuor',
            'updatesEyebrow' => 'Burèu de Cloudbrook Hollow • Hallie Sutton e Jonah Holbrook',
            'updatesTitle' => 'Darrièras Novèlas de l’Estudiò',
            'updatesSub' => 'Messatges frescs dempuèi la taula de casse de Hallie e Jonah a Cloudbrook Hollow cada còp que de capìtols, canzòns o lenguas novèlas arribon.',
            'updatesAllCta' => 'Legìr Totas las Novèlas',
            'updatesReadEntry' => 'Legìr la Novèla',
            'guidesEyebrow' => 'Alas Guidàldas e Aplicaziòns Quotidienas',
            'guidesTitle' => 'Trobàr Vòstre Camìn Dins l’Ostàld',
            'guidesSub' => 'Rescontràtz las personas e las istòrias darrièr RaggieSoft, cercàtz cada destinaziòn sus una mapa o telecargàtz d’aplicaziòns calmas.',
        ],
        'footer' => [
            'tagline' => 'Istòrias originàldas, mondes interactìus e musica dempuèi 1997. Ostàld d’Ocean View Archives, RaggieSoft Story Crossroads e Engine Room Records.',
            'constellations' => 'Constellaciòns',
            'explore' => 'Exploràr',
            'connect' => 'Contactàr',
            'accessibility' => 'Accessibilitàld',
            'contentLabel' => 'Contengùld',
            'codeLabel' => 'Còdi',
            'officialStore' => 'Botiga Oficiàlda',
            'careersAlert' => 'Carrièras (Alèrta Frauda)',
            'privacy' => 'Confidencialitàld',
            'terms' => 'Condiciòns',
            'licenses' => 'Licéncias',
            'aiDisclaimer' => 'Avìs sus l’IA',
            'fictitiousDisclaimer' => 'Avìs d’Entitàlds Fictivas : Levàld las referéncias professionalas reàldas del portafòli, tots els grops, personatges, naciòns e lòcs (inclòs Republica de Valdaura, Castèld de Pieralta, Puont-Aurel, Cuont Benedìt Pier de Valbrun e Checkpoint Delta), universitàlds (CPI, VDU, PVU, MSU), entrepresas (OmniCorp, Apex Records, Prairie Coachworks, Sainte-Claire), resèus de transpuort (Blue Ridge Transit, TPV) e evenimènts presentàlds sus aqueste resèu sòn d’òbras de ficziòn.',
        ],
    ];

    // European French (`fr`): Co-official state language of Republica de Valdaura
    $fr = [
        'meta' => [
            'pageTitle' => 'RaggieSoft™ | Romans, Musique Originale et Applications',
            'ogTitle' => 'RaggieSoft | Romans, Musique Originale et Applications',
            'ogDesc' => 'Découvrez gratuitement nos romans complets, nos albums originaux avec paroles synchronisées et nos univers multilingues sur RaggieSoft.',
            'skipToMain' => 'Aller au contenu principal',
            'langMenuLabel' => 'Langue',
            'langSyncedHint' => 'Synchronisé entre RaggieSoft, Republica de Valdaura et Castèld de Pieralta',
            'subpageNoteTitle' => 'Navigation Multilingue Active en Français',
            'subpageNoteBody' => 'Les menus, le pied de page, l’accueil principal de RaggieSoft, Republica de Valdaura et Castèld de Pieralta s’affichent dans votre langue, tandis que ce dossier d’archive demeure dans son texte anglais d’origine.',
            'subpageBackHub' => 'Accueil RaggieSoft en Français',
        ],
        'nav' => [
            'home' => 'Accueil',
            'architect' => 'L’Architecte',
            'creative' => 'Œuvres Créatives',
            'media' => 'RaggieSoft Media',
            'mission' => 'Profil de Mission',
            'memoriam' => 'In Memoriam',
            'contact' => 'Contact',
            'portfolioCv' => 'Portfolio Professionnel et CV',
            'studioSuite' => 'RaggieSoft Studio (Suite Logicielle)',
            'openSourceLab' => 'Laboratoire Open-Source (raggiesoft.dev)',
            'studioFamily' => 'La Famille du Studio',
            'caseStudies' => 'Études de Cas Opérationnelles',
            'contactCard' => 'Carte de Contact',
            'multimediaGroup' => 'Multimédia et Audio',
            'literatureGroup' => 'Littérature, Langues et Univers',
            'valdauraGroup' => 'Valdaura et Pieralta (9 Langues)',
            'valdauraCountry' => 'Republica de Valdaura (Portail du Pays)',
            'pieraltaCastle' => 'Castèld de Pieralta (Château et Musée)',
            'pieraltaBook' => 'The Keys to Pieralta (Le Roman)',
            'lexiconApp' => 'Lexicòn Valdauràn (Dictionnaire 9 Langues)',
            'contactChannels' => 'Canaux de Contact',
            'contactFaq' => 'Foire aux Questions',
            'noSolicitation' => 'Politique de Non-Sollicitation',
            'scamWarning' => 'Alerte aux Fraudes d’Emploi',
        ],
        'hero' => [
            'archTitle' => 'L’Architecte',
            'archSub' => 'Infrastructure et Opérations',
            'archLead' => 'Architecture logicielle, développement libre et portfolio professionnel de Michael P. Ragsdale.',
            'archBtnPortfolio' => 'Voir le Portfolio',
            'archBtnStudio' => 'RaggieSoft Studio',
            'archBtnMedia' => 'RaggieSoft Media',
            'creativeTitle' => 'Œuvres Créatives',
            'creativeSub' => 'Musique, Romans et Mondes Vivants',
            'creativeLead' => 'Production audio 100 % indépendante, mondes interactifs et univers littéraires sous licence CC BY-SA 4.0.',
            'creativeBtnMusic' => 'Engine Room Records',
            'creativeBtnBooks' => 'Ocean View Archives',
        ],
        'alerts' => [
            'memoriamEyebrowInitial' => 'Deuxième Étoile à Droite • In Memoriam (1940–2026)',
            'memoriamEyebrowRemember' => 'Deuxième Étoile à Droite • En Souvenir de Sir Patrick Stewart (1940–2026)',
            'memoriamBody' => 'En souvenir de Sir Patrick Stewart (13 juillet 1940 – 28 octobre 2026) — le Capitaine du NCC-1701-D qui apprit à un enfant regardant la télévision en famille à lever les yeux vers le cosmos avec émerveillement, inspirant The Stardust Engine, « Escape Velocity (Ad Astra) » et The Twin Moons.',
            'memoriamCta' => 'Lire l’Hommage du Créateur',
            'aiHeading' => 'Avis de Transparence',
            'aiBody' => 'RaggieSoft™ est un projet multimédia de narration et de création d’univers. Certaines musiques, illustrations et œuvres narratives de ce réseau sont créées avec l’assistance de l’intelligence artificielle.',
            'aiLink' => 'Lire la déclaration complète sur l’IA.',
        ],
        'valdaura' => [
            'eyebrow' => 'Nouvel Univers Multilingue • 9 Langues Synchronisées entre le Portail, le Pays et le Château',
            'title' => 'Pourquoi RaggieSoft Parle Désormais Neuf Langues',
            'lead' => 'Dans notre roman illustré The Keys to Pieralta, Benedict « Ben » Brown (dix-huit ans) et ses cousines de Virginia Beach — Lucy, Maggie et Grace — accompagnés de leurs racines familiales québécoises à Sherbrooke (Grand-maman Colette et Josée Thibault), héritent de Castèld de Pieralta, une forteresse-sanctuaire de 700 ans au cœur de la république alpine de Republica de Valdaura. Choisissez l’une des neuf langues ci-dessous : votre préférence vous suivra automatiquement sur RaggieSoft.com, le portail de la République et celui du Château !',
            'OriginNote' => 'L’anglais nord-américain (EN-US / EN-CA) et le français canadien de Sherbrooke (FR-CA) côtoient le valdauràn, l’anglais britannique (EN-GB), l’allemand (DE), le français européen (FR), le tchèque (CS — Puorta d’Orient) et le latin romain classique (LA — Petra Alta).',
            'pickerHeading' => 'Changer de Langue sur les Trois Sites en Un Seul Clic :',
            'bookBadge' => '1. Le Roman Illustré • Ocean View Archives',
            'bookTitle' => 'The Keys to Pieralta',
            'bookDesc' => 'Suivez Ben, Lucy, Maggie, Grace et quatorze membres de leur famille depuis Virginia Beach et Sherbrooke jusqu’à l’ouverture de quarante-deux coffres romains scellés en 1938 et la renaissance d’un sanctuaire alpin sans marches.',
            'bookPrimaryCta' => 'Lire The Keys to Pieralta',
            'bookSecondaryCta' => 'Dossiers Backstage',
            'countryBadge' => '2. La République Alpine • Portail Civique et Langue',
            'countryTitle' => 'Republica de Valdaura',
            'countryDesc' => 'Explorez la Vallée d’Or entre la Bavière et la Bohême : son histoire constitutionnelle depuis 1888, ses trains électriques TPV 100 % gratuits, l’académie des six règles du valdauràn et le dictionnaire de 459 mots en neuf langues.',
            'countryPrimaryCta' => 'Visiter Republica de Valdaura',
            'countrySecondaryCta' => 'Ouvrir Lexicòn Valdauràn',
            'castleBadge' => '3. La Forteresse et le Musée • Guide des Visiteurs',
            'castleTitle' => 'Castèld de Pieralta',
            'castleDesc' => 'Découvrez la forteresse du XIIIe siècle rendue accessible sans marches grâce à un monte-charge romain dissimulé, les vitrines du Trésor à 75 cm et le musée frontalier de Checkpoint Delta (1988 vs 2003).',
            'castlePrimaryCta' => 'Visiter Castèld de Pieralta',
            'castleSecondaryCta' => 'Préparer une Visite Accessible',
        ],
        'spokes' => [
            'heading' => 'Commencer à Explorer RaggieSoft',
            'sub' => 'Plongez directement dans nos romans, notre musique originale ou nos applications de bureau — ou consultez notre Annuaire Global et le Bureau de Jessica ci-dessous.',
            'booksBadge' => 'Livres et Fiction Interactive',
            'booksTitle' => 'Lire Romans et Crossroads',
            'booksDesc' => 'Lisez des romans complets dans Ocean View Archives ou choisissez votre propre itinéraire dans RaggieSoft Story Crossroads — toujours gratuit et sans publicité.',
            'booksBtn' => 'Ouvrir Book Reader',
            'booksSec1' => 'Story Crossroads',
            'booksSec2' => 'Bonus Backstage',
            'musicBadge' => 'Musique Originale et Paroles',
            'musicTitle' => 'Écouter Musique et Paroles',
            'musicDesc' => 'Écoutez les albums complets de sept groupes originaux — du synth-rock des années 1980 au folk acoustique et aux symphonies d’hiver — avec paroles synchronisées dans The Listening Room.',
            'musicBtn' => 'Ouvrir The Listening Room',
            'musicSec1' => 'Découvrir les 7 Groupes',
            'musicSec2' => 'Stardust Engine',
            'appsBadge' => 'Applications pour Ordinateur',
            'appsTitle' => 'RaggieSoft Launcher',
            'appsDesc' => 'Profitez de Book Reader, The Listening Room, Backstage et StoreTrainer hors ligne sur votre ordinateur depuis un accueil calme et sans compte.',
            'appsBtn' => 'Explorer les Applications',
            'appsSec1' => 'RaggieSoft Studio',
            'appsSec2' => 'StoreTrainer',
            'portBadge' => 'Portfolio et Culture Libre',
            'portTitle' => 'Portfolio et Licences',
            'portDesc' => 'Consultez le portfolio professionnel et le CV du fondateur Michael P. Ragsdale ainsi que nos licences libres Creative Commons et commerciales.',
            'portBtn' => 'Portfolio du Créateur',
            'portSec1' => 'RaggieSoft Media',
            'portSec2' => 'Famille du Studio',
            'wayBadge' => 'Annuaire Global • Tous les Portails',
            'wayTitle' => 'The Uncharted Waystation (Annuaire Global)',
            'wayDesc' => 'Vous cherchez toutes les destinations RaggieSoft — dont Republica de Valdaura, Castèld de Pieralta, Cedar Run, Nebulae : Caelum-IV et l’Encyclopédie Lore ? Explorez la carte de Nolan et Gwen Lennox et Mallory Walsh.',
            'wayBtn1' => 'Parcourir l’Annuaire Global',
            'wayBtn2' => 'Lire le Roman Waystation',
            'jesBadge' => 'En Coulisses • L’Histoire de Chaque Projet',
            'jesTitle' => 'Le Bureau de Jessica (L’Histoire des Projets)',
            'jesDesc' => 'Curieux de connaître l’histoire personnelle derrière chaque livre, groupe et application ? Rencontrez Jessica, la sœur aînée de Michael, qui raconte le sauvetage de novembre 2006 aux côtés de Rachel (« Bug »).',
            'jesBtn1' => 'Lire l’Histoire des Projets',
            'jesBtn2' => 'Récit Fondateur (Nov 2006)',
            'openBadge' => 'Culture Libre • Licences CC BY-SA 4.0 et MIT',
            'openTitle' => 'Gratuit à Lire, Écouter et Partager',
            'openDesc' => 'Chaque roman, chanson et projet libre du réseau RaggieSoft est publié gratuitement pour le plaisir des lecteurs, auditeurs et créateurs.',
            'openBtn1' => 'Lire les Romans',
            'openBtn2' => 'Écouter la Musique',
            'openBtn3' => 'Dédicace Cosmique (Ad Astra)',
        ],
        'editorial' => [
            'heroEyebrow' => 'Histoires Indépendantes • Musique Originale • Mondes Vivants • Applications Calmes',
            'heroTitle' => 'Des Histoires, de la Musique et des Mondes Créés avec Cœur',
            'heroLead' => 'Bienvenue sur RaggieSoft — la maison créative indépendante des romans Ocean View Archives, des récits interactifs RaggieSoft Story Crossroads, des groupes originaux d’Engine Room Records, d’univers compagnons multilingues et d’applications sans compte.',
            'ctaBooks' => 'Lire les Romans',
            'ctaMusic' => 'Écouter la Musique',
            'ctaWorlds' => 'Explorer les Mondes',
            'ctaApps' => 'Applications',
            'langBarLabel' => 'Votre langue est mémorisée sur l’ensemble du réseau RaggieSoft :',
            'builderLabel' => 'Ingénierie, Suite Logicielle et Licences :',
            'builderPortfolio' => 'Michael P. Ragsdale (Portfolio et CV)',
            'builderStudio' => 'RaggieSoft Studio (8 Outils)',
            'builderDev' => 'Laboratoire Open-Source',
            'builderMedia' => 'Licences Commerciales',
            'shelfBooksEyebrow' => 'Ocean View Archives et Story Crossroads',
            'shelfBooksTitle' => 'Lire des Romans Complets et des Récits à Embranchements',
            'shelfBooksSub' => 'Plongez dans un drame familial contemporain, un héritage alpin, une aventure Story Crossroads en pleine nature ou une chronique cosmique — toujours gratuit et sans publicité.',
            'shelfBooksAll' => 'Parcourir Toute la Bibliothèque',
            'bookPieraltaTag' => 'Roman du Sanctuaire Alpin',
            'bookCedarTag' => 'Récit Interactif Story Crossroads',
            'bookAdAstraTag' => 'Science-Fiction Stardate 49601',
            'bookStardustTag' => 'Chronique Musicale 1980–2010',
            'bookRachelTag' => 'Famille et Résilience',
            'bookOrchardTag' => 'Volume The Great Beyond',
            'shelfWorldsEyebrow' => 'Portails Compagnons Interactifs',
            'shelfWorldsTitle' => 'Entrez dans les Mondes Vivants',
            'shelfWorldsSub' => 'Explorez des portails civiques, des guides de musée, un dictionnaire en neuf langues, des cartes sauvages et des observatoires planétaires conçus aux côtés des livres.',
            'worldValdauraDesc' => 'Histoire constitutionnelle depuis 1888, trains électriques gratuits TPV et académie Lexicòn Valdauràn de 459 mots en 9 langues.',
            'worldPieraltaDesc' => 'Visitez la forteresse du XIIIe siècle sans marches, les vitrines romaines à 75 cm et le musée Checkpoint Delta (1988 vs 2003).',
            'worldCedarDesc' => 'Cartes des sentiers, carnets de gardes forestiers et choix multiples au cœur du Nord-Ouest Pacifique.',
            'worldCrossroadsDesc' => 'Romans interactifs à voies coégales conçus par Rowan et Iris Hawthorne — chaque itinéraire est canonique.',
            'worldNebulaeDesc' => 'Observatoire planétaire interactif et atlas cosmique de Caelum-IV et des Lunes Jumelles.',
            'worldBeyondDesc' => 'Grand Concourse Zero — volumes compagnons en miniature présentés par Le Gardien du Temps.',
            'shelfMusicEyebrow' => 'Engine Room Records et The Listening Room',
            'shelfMusicTitle' => 'Écouter des Albums Originaux avec Paroles Synchronisées',
            'shelfMusicSub' => 'Découvrez les groupes d’Engine Room Records et suivez les paroles synchronisées sur trois lignes dans The Listening Room.',
            'shelfMusicCta' => 'Ouvrir The Listening Room',
            'bandStardustGenre' => 'Synth-Rock d’Arène des Années 1980',
            'bandFirelightGenre' => 'Folk Symphonique et Fantaisie',
            'bandCrimsonGenre' => 'Drame Électronique et Synthé',
            'bandPrismsGenre' => 'Rock Alternatif et Atmosphérique',
            'bandManaGenre' => 'Instrumental et Acoustique',
            'bandArcticGenre' => 'Orchestre Cinématographique d’Hiver',
            'bandPaperGenre' => 'Rock Indie et Chanson Narrative',
            'updatesEyebrow' => 'Bureau de Cloudbrook Hollow • Hallie Sutton et Jonah Holbrook',
            'updatesTitle' => 'Dernières Nouvelles du Studio',
            'updatesSub' => 'Nouvelles fraîches rédigées depuis le bureau en chêne de Hallie et Jonah à Cloudbrook Hollow à chaque sortie de chapitres, chansons, langues ou applications.',
            'updatesAllCta' => 'Lire Toutes les Nouvelles',
            'updatesReadEntry' => 'Lire la Dépêche',
            'guidesEyebrow' => 'Ailes Guidées et Logiciels du Quotidien',
            'guidesTitle' => 'Vous Repérer dans la Maison',
            'guidesSub' => 'Rencontrez les personnes et les histoires derrière RaggieSoft, cherchez chaque destination sur une carte ou téléchargez des applications hors ligne.',
        ],
        'footer' => [
            'tagline' => 'Histoires originales, mondes interactifs et musique depuis 1997. Foyer d’Ocean View Archives, RaggieSoft Story Crossroads et Engine Room Records.',
            'constellations' => 'Constellations',
            'explore' => 'Explorer',
            'connect' => 'Nous Joindre',
            'accessibility' => 'Accessibilité',
            'contentLabel' => 'Contenu',
            'codeLabel' => 'Code',
            'officialStore' => 'Boutique Officielle',
            'careersAlert' => 'Carrières (Alerte Fraude)',
            'privacy' => 'Confidentialité',
            'terms' => 'Conditions',
            'licenses' => 'Licences',
            'aiDisclaimer' => 'Avis sur l’IA',
            'fictitiousDisclaimer' => 'Avis d’Entités Fictives : Sauf mention explicite dans le portfolio professionnel, tous les groupes, personnages, pays et lieux (y compris Republica de Valdaura, Castèld de Pieralta, Puont-Aurel et Checkpoint Delta), universités (CPI, VDU, PVU, MSU), entreprises (OmniCorp, Apex Records, Prairie Coachworks, Sainte-Claire), réseaux de transport (Blue Ridge Transit, TPV) et événements présentés sur ce réseau sont des œuvres de fiction.',
        ],
    ];

    // Québécois / Canadian French (`fr-ca`): Authentic Sherbrooke / OQLF nuance honoring Grand-maman Colette & Josée Thibault!
    $frCa = array_replace_recursive($fr, [
        'meta' => [
            'subpageNoteTitle' => 'Navigation Multilingue Active — Français (Canada)',
            'subpageBackHub' => 'Accueil RaggieSoft en Français (CA)',
        ],
        'nav' => [
            'contactCard' => 'Coordonnées et Courriel',
            'contactFaq' => 'Questions Fréquentes (FAQ)',
        ],
        'valdaura' => [
            'lead' => 'Dans notre roman illustré The Keys to Pieralta, Benedict « Ben » Brown (dix-huit ans) et ses cousines de Virginia Beach — Lucy, Maggie et Grace — unis à leur famille québécoise de Sherbrooke en Estrie (Grand-maman Colette et Josée Thibault), héritent de Castèld de Pieralta, une forteresse-sanctuaire de 700 ans au cœur de la république alpine de Republica de Valdaura. Choisissez l’une des neuf langues ci-dessous : votre préférence vous suit automatiquement entre RaggieSoft.com, le portail du pays et celui du château !',
            'OriginNote' => 'Offerte à la demande personnelle du Cuont Benedìt pour sa famille de Sherbrooke, l’édition en français québécois (FR-CA) accompagne l’anglais nord-américain (EN-US / EN-CA), le valdauràn, l’anglais britannique (EN-GB), l’allemand (DE), le français européen (FR), le tchèque (CS) et le latin romain classique (LA).',
        ],
        'footer' => [
            'officialStore' => 'Boutique Officielle',
        ],
    ]);

    // German (`de`): Co-official state language & Western Bavarian neighbor
    $de = [
        'meta' => [
            'pageTitle' => 'RaggieSoft™ | Romane, Originalmusik & Anwendungen',
            'ogTitle' => 'RaggieSoft | Romane, Originalmusik & Anwendungen',
            'ogDesc' => 'Entdecken Sie kostenlose Romane, Originalalben mit synchronisierten Liedtexten, mehrsprachige Welten und Desktop-Anwendungen von RaggieSoft.',
            'skipToMain' => 'Zum Hauptinhalt springen',
            'langMenuLabel' => 'Sprache',
            'langSyncedHint' => 'Synchronisiert zwischen RaggieSoft, Republica de Valdaura und Castèld de Pieralta',
            'subpageNoteTitle' => 'Mehrsprachige Navigation auf Deutsch aktiv',
            'subpageNoteBody' => 'Menüs, Fußzeile, die RaggieSoft-Startseite sowie Republica de Valdaura und Castèld de Pieralta sind in Ihrer gewählten Sprache verfügbar, während dieses Archivdokument im englischen Originaltext angezeigt wird.',
            'subpageBackHub' => 'Deutsche Hub-Startseite',
        ],
        'nav' => [
            'home' => 'Startseite',
            'architect' => 'Der Architekt',
            'creative' => 'Kreative Werke',
            'media' => 'RaggieSoft Media',
            'mission' => 'Leitbild & Profil',
            'memoriam' => 'In Memoriam',
            'contact' => 'Kontakt',
            'portfolioCv' => 'Berufsportfolio & Lebenslauf',
            'studioSuite' => 'RaggieSoft Studio (Software-Suite)',
            'openSourceLab' => 'Open-Source-Labor (raggiesoft.dev)',
            'studioFamily' => 'Die Studio-Familie',
            'caseStudies' => 'Operative Fallstudien',
            'contactCard' => 'Kontaktkarte',
            'multimediaGroup' => 'Multimedia & Audio',
            'literatureGroup' => 'Literatur, Sprachen & Welten',
            'valdauraGroup' => 'Valdaura & Pieralta (9 Sprachen)',
            'valdauraCountry' => 'Republica de Valdaura (Landesportal)',
            'pieraltaCastle' => 'Castèld de Pieralta (Burg & Museum)',
            'pieraltaBook' => 'The Keys to Pieralta (Der Roman)',
            'lexiconApp' => 'Lexicòn Valdauràn (9-Sprachen-Wörterbuch)',
            'contactChannels' => 'Kontaktwege',
            'contactFaq' => 'Häufige Fragen (FAQ)',
            'noSolicitation' => 'Keine Werbeanfragen',
            'scamWarning' => 'Warnung vor Job-Betrug',
        ],
        'hero' => [
            'archTitle' => 'Der Architekt',
            'archSub' => 'Infrastruktur & Betrieb',
            'archLead' => 'Systemarchitektur, Open-Source-Entwicklung und das berufliche Portfolio von Michael P. Ragsdale.',
            'archBtnPortfolio' => 'Portfolio ansehen',
            'archBtnStudio' => 'RaggieSoft Studio',
            'archBtnMedia' => 'RaggieSoft Media',
            'creativeTitle' => 'Kreative Werke',
            'creativeSub' => 'Musik, Romane & Lebendige Welten',
            'creativeLead' => '100 % unabhängige Musikproduktion, interaktive Welten und literarische Universen unter CC BY-SA 4.0.',
            'creativeBtnMusic' => 'Engine Room Records',
            'creativeBtnBooks' => 'Ocean View Archives',
        ],
        'alerts' => [
            'memoriamEyebrowInitial' => 'Zweiter Stern rechts • In Memoriam (1940–2026)',
            'memoriamEyebrowRemember' => 'Zweiter Stern rechts • In Erinnerung an Sir Patrick Stewart (1940–2026)',
            'memoriamBody' => 'In dankbarer Erinnerung an Sir Patrick Stewart (13. Juli 1940 – 28. Oktober 2026) — den Captain der NCC-1701-D, der einem Kind beim abendlichen Familienfernsehen beibrachte, staunend zu den Sternen aufzublicken und damit The Stardust Engine, „Escape Velocity (Ad Astra)“ und The Twin Moons inspirierte.',
            'memoriamCta' => 'Würdigung des Gründers lesen',
            'aiHeading' => 'Transparenzhinweis',
            'aiBody' => 'RaggieSoft™ ist ein multimediales Erzähl- und Weltenbauprojekt. Ausgewählte Musikstücke, Illustrationen und narrative Elemente in diesem Netzwerk entstehen mit Unterstützung künstlicher Intelligenz.',
            'aiLink' => 'Vollständigen KI-Hinweis lesen.',
        ],
        'valdaura' => [
            'eyebrow' => 'Neue mehrsprachige Welt • 9 synchronisierte Sprachen über Hub, Republik & Burg',
            'title' => 'Warum RaggieSoft jetzt neun Sprachen spricht',
            'lead' => 'In unserem illustrierten Roman The Keys to Pieralta erben der achtzehnjährige Benedict „Ben“ Brown und seine Cousinen Lucy, Maggie und Grace aus Virginia Beach — gemeinsam mit ihrer frankokanadischen Familie aus Sherbrooke (Grand-maman Colette und Josée Thibault) — die 700 Jahre alte Bergfestung Castèld de Pieralta in der alpinen Verfassungsrepublik Republica de Valdaura zwischen Bayern und Böhmen. Wählen Sie unten eine der neun Sprachen: Ihre Einstellung begleitet Sie automatisch über RaggieSoft.com, das Landesportal und das Burgportal!',
            'OriginNote' => 'Nordamerikanisches Englisch (EN-US / EN-CA) und Québecer Französisch (FR-CA) ergänzen Valdauràn, britisches Englisch (EN-GB), Deutsch (DE), europäisches Französisch (FR), Tschechisch (CS — Puorta d’Orient) und klassisches römisches Latein (LA — Petra Alta).',
            'pickerHeading' => 'Sprache für alle drei Websites mit einem Klick wählen:',
            'bookBadge' => '1. Der illustrierte Roman • Ocean View Archives',
            'bookTitle' => 'The Keys to Pieralta',
            'bookDesc' => 'Begleiten Sie Ben, Lucy, Maggie, Grace und vierzehn Familienmitglieder von Virginia Beach und Sherbrooke bis zur Öffnung von zweiundvierzig römischen Truhen aus dem Jahr 1938 und dem barrierefreien Umbau einer Alpenfestung.',
            'bookPrimaryCta' => 'The Keys to Pieralta lesen',
            'bookSecondaryCta' => 'Backstage-Dossiers',
            'countryBadge' => '2. Die Alpenrepublik • Bürger- & Sprachportal',
            'countryTitle' => 'Republica de Valdaura',
            'countryDesc' => 'Entdecken Sie das Goldene Tal zwischen Bayern und Böhmen: Verfassungsgeschichte seit 1888, 100 % kostenlose elektrische TPV-Bahnen, die Valdauràn-Sprachakademie und das 459-Wörter-Lexikon in neun Sprachen.',
            'countryPrimaryCta' => 'Republica de Valdaura besuchen',
            'countrySecondaryCta' => 'Lexicòn Valdauràn öffnen',
            'castleBadge' => '3. Festung & Grenzmuseum • Besucherführer',
            'castleTitle' => 'Castèld de Pieralta',
            'castleDesc' => 'Erkunden Sie die stufenfrei erschlossene Felsenburg aus dem 13. Jahrhundert mit ihrem römischen Weinaufzug, den 75-cm-Schatzkammervitrinen und dem Grenzmuseum Checkpoint Delta (1988 vs. 2003).',
            'castlePrimaryCta' => 'Castèld de Pieralta entdecken',
            'castleSecondaryCta' => 'Barrierefreien Besuch planen',
        ],
        'spokes' => [
            'heading' => 'RaggieSoft entdecken',
            'sub' => 'Starten Sie direkt in unsere Bücher, Originalmusik oder Desktop-Apps — oder besuchen Sie unten unser Gesamtverzeichnis und Jessicas Arbeitszimmer.',
            'booksBadge' => 'Bücher & Interaktive Romane',
            'booksTitle' => 'Romane & Crossroads lesen',
            'booksDesc' => 'Lesen Sie vollständige Romane in den Ocean View Archives oder wählen Sie Ihren eigenen gleichwertigen Weg in RaggieSoft Story Crossroads — dauerhaft kostenlos und werbefrei.',
            'booksBtn' => 'Book Reader öffnen',
            'booksSec1' => 'Story Crossroads',
            'booksSec2' => 'Backstage-Extras',
            'musicBadge' => 'Originalmusik & Liedtexte',
            'musicTitle' => 'Musik & Texte streamen',
            'musicDesc' => 'Hören Sie ganze Alben von sieben Originalbands — von 80er-Synth-Rock bis Akustik-Folk und Wintersinfonien — mit synchronisierten Texten im Listening Room.',
            'musicBtn' => 'Listening Room öffnen',
            'musicSec1' => 'Alle 7 Bands',
            'musicSec2' => 'Stardust Engine',
            'appsBadge' => 'Desktop-Anwendungen',
            'appsTitle' => 'RaggieSoft Launcher',
            'appsDesc' => 'Nutzen Sie Book Reader, The Listening Room, Backstage und StoreTrainer offline auf Ihrem Computer von einer ruhigen Startzentrale ohne Benutzerkonto.',
            'appsBtn' => 'Desktop-Apps entdecken',
            'appsSec1' => 'RaggieSoft Studio',
            'appsSec2' => 'StoreTrainer',
            'portBadge' => 'Portfolio & Freie Kultur',
            'portTitle' => 'Portfolio & Lizenzen',
            'portDesc' => 'Sehen Sie das berufliche Portfolio und den Lebenslauf von Gründer Michael P. Ragsdale sowie unsere offenen Creative-Commons- und kommerziellen Lizenzen ein.',
            'portBtn' => 'Gründer-Portfolio',
            'portSec1' => 'RaggieSoft Media',
            'portSec2' => 'Studio-Familie',
            'wayBadge' => 'Gesamtverzeichnis • Alle Portale durchsuchen',
            'wayTitle' => 'The Uncharted Waystation (Gesamtverzeichnis)',
            'wayDesc' => 'Suchen Sie alle Ziele im RaggieSoft-Netzwerk — darunter Republica de Valdaura, Castèld de Pieralta, Cedar Run, Nebulae: Caelum-IV und die Lore-Enzyklopädie? Besuchen Sie die Portalkarte von Nolan & Gwen Lennox und Mallory Walsh.',
            'wayBtn1' => 'Gesamtverzeichnis öffnen',
            'wayBtn2' => 'Waystation-Roman lesen',
            'jesBadge' => 'Hinter den Kulissen • Warum jedes Projekt existiert',
            'jesTitle' => 'Jessicas Arbeitszimmer (Die Geschichten dahinter)',
            'jesDesc' => 'Neugierig auf die persönliche Geschichte hinter jedem Buch, jeder Band und jeder App? Lernen Sie Michaels große Schwester Jessica kennen, die von der Rettung im November 2006 und den Tests mit Rachel („Bug“) erzählt.',
            'jesBtn1' => 'Projektgeschichten lesen',
            'jesBtn2' => 'Ursprungsgeschichte (Nov 2006)',
            'openBadge' => 'Freie Kultur • CC BY-SA 4.0 & MIT-Lizenzen',
            'openTitle' => 'Frei zum Lesen, Hören und Teilen',
            'openDesc' => 'Jeder Roman, jedes Lied und jedes Open-Source-Projekt im RaggieSoft-Netzwerk wird frei für Leserinnen, Hörer und Kreative veröffentlicht.',
            'openBtn1' => 'Romane lesen',
            'openBtn2' => 'Musik hören',
            'openBtn3' => 'Kosmische Widmung (Ad Astra)',
        ],
        'editorial' => [
            'heroEyebrow' => 'Unabhängige Geschichten • Originalmusik • Lebendige Welten • Ruhige Apps',
            'heroTitle' => 'Geschichten, Musik und Welten mit Herz gebaut',
            'heroLead' => 'Willkommen bei RaggieSoft — dem unabhängigen Kreativhaus hinter den Romanen der Ocean View Archives, den interaktiven RaggieSoft Story Crossroads, den Originalbands von Engine Room Records, mehrsprachigen Begleitwelten und kontofreien Desktop-Anwendungen.',
            'ctaBooks' => 'Romane lesen',
            'ctaMusic' => 'Musik hören',
            'ctaWorlds' => 'Welten erkunden',
            'ctaApps' => 'Desktop-Apps',
            'langBarLabel' => 'Ihre Spracheinstellung wird im gesamten RaggieSoft-Netzwerk gespeichert:',
            'builderLabel' => 'Technik, Software-Suite & Lizenzen:',
            'builderPortfolio' => 'Michael P. Ragsdale (Portfolio & CV)',
            'builderStudio' => 'RaggieSoft Studio (8 Werkzeuge)',
            'builderDev' => 'Open-Source-Labor',
            'builderMedia' => 'Kommerzielle Lizenzen',
            'shelfBooksEyebrow' => 'Ocean View Archives & Story Crossroads',
            'shelfBooksTitle' => 'Vollständige Romane & Interaktive Wege lesen',
            'shelfBooksSub' => 'Wählen Sie zwischen zeitgenössischem Familiendrama, einem alpinen Burgerbe, einem Story-Crossroads-Wildnisabenteuer oder einer Weltraumchronik — stets kostenlos und werbefrei.',
            'shelfBooksAll' => 'Gesamte Bibliothek durchsuchen',
            'bookPieraltaTag' => 'Alpiner Zufluchtsroman',
            'bookCedarTag' => 'Interaktive Story Crossroads',
            'bookAdAstraTag' => 'Sci-Fi · Stardate 49601',
            'bookStardustTag' => 'Bandchronik 1980er–2010er',
            'bookRachelTag' => 'Familie & Zusammenhalt',
            'bookOrchardTag' => 'The Great Beyond Begleitband',
            'shelfWorldsEyebrow' => 'Interaktive Begleitportale',
            'shelfWorldsTitle' => 'Treten Sie ein in lebendige Welten',
            'shelfWorldsSub' => 'Erkunden Sie Bürgerportale, Museumsführer, ein neunsprachiges Wörterbuch, Wildniskarten und Planetenobservatorien rund um unsere Bücher.',
            'worldValdauraDesc' => 'Verfassungsgeschichte seit 1888, kostenlose TPV-Talbahnen und das neunsprachige Lexicòn Valdauràn mit 459 Stichwörtern.',
            'worldPieraltaDesc' => 'Entdecken Sie die stufenfreie Burg aus dem 13. Jahrhundert, 75-cm-Schatzvitrinen und das Museum Checkpoint Delta (1988 vs. 2003).',
            'worldCedarDesc' => 'Wanderkarten, Ranger-Berichte und verzweigte Wildniswege im Pazifischen Nordwesten.',
            'worldCrossroadsDesc' => 'Gleichwertige verzweigte Romane von Rowan & Iris Hawthorne — jeder Pfad ist Kanon.',
            'worldNebulaeDesc' => 'Interaktiver Planetenatlas und Beobachtungsstation für Caelum-IV und die Zwillingsmonde.',
            'worldBeyondDesc' => 'Grand Concourse Zero — stille Stop-Motion-Begleitbände, kuratiert vom Hüter der Zeit.',
            'shelfMusicEyebrow' => 'Engine Room Records & The Listening Room',
            'shelfMusicTitle' => 'Originalalben mit synchronisierten Liedtexten streamen',
            'shelfMusicSub' => 'Lernen Sie die Bands von Engine Room Records kennen und lesen Sie dreizeilig synchronisierte Liedtexte im Listening Room mit.',
            'shelfMusicCta' => 'Listening Room öffnen',
            'bandStardustGenre' => '80er-Arena-Synth-Rock',
            'bandFirelightGenre' => 'Symphonischer Folk & Fantasy',
            'bandCrimsonGenre' => 'Elektronik- & Synth-Drama',
            'bandPrismsGenre' => 'Alternative & Atmosphärischer Rock',
            'bandManaGenre' => 'Instrumental & Akustik',
            'bandArcticGenre' => 'Sinfonisches Winterorchester',
            'bandPaperGenre' => 'Indie-Rock & Erzählkunst',
            'updatesEyebrow' => 'Cloudbrook Hollow Redaktion • Hallie Sutton & Jonah Holbrook',
            'updatesTitle' => 'Neueste Studio-Meldungen',
            'updatesSub' => 'Frische Notizen vom Eichenschreibtisch von Hallie und Jonah in Cloudbrook Hollow zu neuen Kapiteln, Liedern, Sprachen und App-Updates.',
            'updatesAllCta' => 'Alle Studio-Meldungen lesen',
            'updatesReadEntry' => 'Meldung lesen',
            'guidesEyebrow' => 'Geführte Rundgänge & Alltagsprogramme',
            'guidesTitle' => 'Wegweiser durch das Haus',
            'guidesSub' => 'Lernen Sie die Menschen und Geschichten hinter RaggieSoft kennen, durchsuchen Sie alle Portale oder laden Sie ruhige Offline-Apps herunter.',
        ],
        'footer' => [
            'tagline' => 'Eigene Geschichten, interaktive Welten und Musik seit 1997. Heimat von Ocean View Archives, RaggieSoft Story Crossroads und Engine Room Records.',
            'constellations' => 'Konstellationen',
            'explore' => 'Entdecken',
            'connect' => 'Verbinden',
            'accessibility' => 'Barrierefreiheit',
            'contentLabel' => 'Inhalte',
            'codeLabel' => 'Code',
            'officialStore' => 'Offizieller Shop',
            'careersAlert' => 'Karriere (Betrugswarnung)',
            'privacy' => 'Datenschutz',
            'terms' => 'Nutzungsbedingungen',
            'licenses' => 'Lizenzen',
            'aiDisclaimer' => 'KI-Hinweis',
            'fictitiousDisclaimer' => 'Hinweis zu fiktiven Werken: Sofern nicht ausdrücklich als reale berufliche Referenzen gekennzeichnet, sind sämtliche Bands, Figuren, Staaten und Orte (einschließlich Republica de Valdaura, Castèld de Pieralta, Puont-Aurel und Checkpoint Delta), Universitäten (CPI, VDU, PVU, MSU), Unternehmen (OmniCorp, Apex Records, Prairie Coachworks, Sainte-Claire), Verkehrsbetriebe (Blue Ridge Transit, TPV) und Ereignisse Werke der Fiktion.',
        ],
    ];

    // Czech (`cs`): Eastern Puorta d'Orient / Svatý Brod & Plzeň neighbor & 9th Lexicòn Valdauràn language!
    $cs = [
        'meta' => [
            'pageTitle' => 'RaggieSoft™ | Romány, Původní Hudba a Aplikace',
            'ogTitle' => 'RaggieSoft | Romány, Původní Hudba a Aplikace',
            'ogDesc' => 'Objevte bezplatné romány, původní hudební alba se synchronizovanými texty, vícejazyčné světy a desktopové aplikace sítě RaggieSoft.',
            'skipToMain' => 'Přeskočit na hlavní obsah',
            'langMenuLabel' => 'Jazyk',
            'langSyncedHint' => 'Propojeno se světem Republica de Valdaura, Castèld de Pieralta a slovníkem Lexicòn Valdauràn',
            'subpageNoteTitle' => 'Vícejazyčná navigace v češtině je aktivní',
            'subpageNoteBody' => 'Navigace, zápatí, hlavní brána RaggieSoft i devítijazyčný slovník Lexicòn Valdauràn podporují češtinu, zatímco tento archivní dokument zůstává v původním anglickém znění.',
            'subpageBackHub' => 'Hlavní stránka v češtině',
        ],
        'nav' => [
            'home' => 'Domů',
            'architect' => 'Architekt',
            'creative' => 'Tvůrčí Díla',
            'media' => 'RaggieSoft Media',
            'mission' => 'Poslání a Profil',
            'memoriam' => 'In Memoriam',
            'contact' => 'Kontakt',
            'portfolioCv' => 'Profesní Portfolio a Životopis',
            'studioSuite' => 'RaggieSoft Studio (Softwarová Sada)',
            'openSourceLab' => 'Open-Source Laboratoř (raggiesoft.dev)',
            'studioFamily' => 'Rodina Studia',
            'caseStudies' => 'Provozní Případové Studie',
            'contactCard' => 'Kontaktní Vizitka',
            'multimediaGroup' => 'Multimédia a Zvuk',
            'literatureGroup' => 'Literatura, Jazyky a Světy',
            'valdauraGroup' => 'Valdaura a Pieralta (9 Jazyků)',
            'valdauraCountry' => 'Republica de Valdaura (Portál Republiky)',
            'pieraltaCastle' => 'Castèld de Pieralta (Hrad a Muzeum)',
            'pieraltaBook' => 'The Keys to Pieralta (Román)',
            'lexiconApp' => 'Lexicòn Valdauràn (Slovník v 9 Jazycích)',
            'contactChannels' => 'Kontaktní Kanály',
            'contactFaq' => 'Časté Dotazy (FAQ)',
            'noSolicitation' => 'Zásady Nevyžádaných Nabídek',
            'scamWarning' => 'Varování před Podvody',
        ],
        'hero' => [
            'archTitle' => 'Architekt',
            'archSub' => 'Infrastruktura a Provoz',
            'archLead' => 'Systémová architektura, vývoj otevřeného softwaru a profesní portfolio Michaela P. Ragsdalea.',
            'archBtnPortfolio' => 'Zobrazit Portfolio',
            'archBtnStudio' => 'RaggieSoft Studio',
            'archBtnMedia' => 'RaggieSoft Media',
            'creativeTitle' => 'Tvůrčí Díla',
            'creativeSub' => 'Hudba, Romány a Živé Světy',
            'creativeLead' => '100% nezávislá hudební tvorba, interaktivní světy a literární vesmíry pod licencí CC BY-SA 4.0.',
            'creativeBtnMusic' => 'Engine Room Records',
            'creativeBtnBooks' => 'Ocean View Archives',
        ],
        'alerts' => [
            'memoriamEyebrowInitial' => 'Druhá hvězda vpravo • In Memoriam (1940–2026)',
            'memoriamEyebrowRemember' => 'Druhá hvězda vpravo • Vzpomínka na Sira Patricka Stewarta (1940–2026)',
            'memoriamBody' => 'S vděčností vzpomínáme na Sira Patricka Stewarta (13. července 1940 – 28. října 2026) — kapitána lodi NCC-1701-D, který naučil chlapce sledujícího s rodinou večerní televizi vzhlížet ke hvězdám s úžasem a inspiroval The Stardust Engine, „Escape Velocity (Ad Astra)“ i The Twin Moons.',
            'memoriamCta' => 'Přečíst Věnování Tvůrce',
            'aiHeading' => 'Oznámení o Transparentnosti',
            'aiBody' => 'RaggieSoft™ je multimediální vypravěčský projekt. Vybraná hudba, ilustrace a příběhové prvky v této síti vznikají s pomocí umělé inteligence.',
            'aiLink' => 'Přečíst úplné prohlášení o AI.',
        ],
        'valdaura' => [
            'eyebrow' => 'Nový Vícejazyčný Svět • 9 Jazyků Od Východní Brány Čech až po Sherbrooke a Virginii',
            'title' => 'Proč RaggieSoft Nyní Mluví Devíti Jazyky',
            'lead' => 'V našem ilustrovaném románu The Keys to Pieralta zdědí osmnáctiletý Benedict „Ben“ Brown a jeho sestřenice Lucy, Maggie a Grace z Virginia Beach — spolu s quebeckou větví rodiny ze Sherbrooke (Grand-maman Colette a Josée Thibault) — sedmsetletou horskou pevnost Castèld de Pieralta v alpské ústavní republice Republica de Valdaura na pomezí Bavorska a Čech (Svatý Brod a Plzeň). Vyberte si níže kterýkoli z devíti jazyků údolí a hostů!',
            'OriginNote' => 'Čeština (CS — východní soused u přechodu Puorta d’Orient / Brod nad Lesy a devátý jazyk slovníku Lexicòn Valdauràn) doplňuje valdaurànštinu, americkou, britskou a kanadskou angličtinu, québeckou i evropskou francouzštinu, němčinu a klasickou římskou latinu (SPQR).',
            'pickerHeading' => 'Přepnout Jazyk Jedním Kliknutím:',
            'bookBadge' => '1. Ilustrovaný Román • Ocean View Archives',
            'bookTitle' => 'The Keys to Pieralta',
            'bookDesc' => 'Sledujte Bena, Lucy, Maggie, Grace a čtrnáct členů rodiny od deštivé soboty ve Virginii až po otevření dvaačtyřiceti římských truhel z roku 1938 a bezbariérovou obnovu alpského útočiště.',
            'bookPrimaryCta' => 'Číst The Keys to Pieralta',
            'bookSecondaryCta' => 'Archivy Backstage',
            'countryBadge' => '2. Alpská Republika • Občanský a Jazykový Portál',
            'countryTitle' => 'Republica de Valdaura',
            'countryDesc' => 'Poznejte Zlaté údolí mezi Bavorskem a Čechami: ústavní dějiny od roku 1888, bezplatné elektrické vlaky TPV s přímými spoji BohemiaRail na Plzeň a Prahu a slovník 459 slov v devíti jazycích včetně češtiny.',
            'countryPrimaryCta' => 'Navštívit Republica de Valdaura',
            'countrySecondaryCta' => 'Otevřít Lexicòn Valdauràn (CS)',
            'castleBadge' => '3. Pevnost a Muzeum Studené Války • Průvodce',
            'castleTitle' => 'Castèld de Pieralta',
            'castleDesc' => 'Projděte si hrad ze 13. století zpřístupněný bez jediného schodu římským vinným výtahem, vitríny pokladnice ve výšce 75 cm a hraniční muzeum Checkpoint Delta (1988 vs. 2003).',
            'castlePrimaryCta' => 'Prohlédnout Castèld de Pieralta',
            'castleSecondaryCta' => 'Naplánovat Bezbariérovou Návštěvu',
        ],
        'spokes' => [
            'heading' => 'Začněte Objevovat RaggieSoft',
            'sub' => 'Vstupte přímo do našich knih, původní hudby nebo aplikací pro počítač — anebo navštivte Celkový rozcestník a Jessičinu pracovnu níže.',
            'booksBadge' => 'Knihy a Interaktivní Beletrie',
            'booksTitle' => 'Romány a Story Crossroads',
            'booksDesc' => 'Čtěte celovečerní romány v Ocean View Archives nebo si zvolte vlastní rovnocennou cestu v RaggieSoft Story Crossroads — vždy zdarma a bez reklam.',
            'booksBtn' => 'Otevřít Book Reader',
            'booksSec1' => 'Story Crossroads',
            'booksSec2' => 'Bonusy Backstage',
            'musicBadge' => 'Původní Hudba a Texty',
            'musicTitle' => 'Poslouchat Hudbu a Texty',
            'musicDesc' => 'Streamujte celá alba sedmi původních kapel — od synth-rocku 80. let až po akustický folk a zimní symfonie — se synchronizovanými texty v The Listening Room.',
            'musicBtn' => 'Otevřít Listening Room',
            'musicSec1' => 'Všech 7 Kapel',
            'musicSec2' => 'Stardust Engine',
            'appsBadge' => 'Sada Desktopových Aplikací',
            'appsTitle' => 'RaggieSoft Launcher',
            'appsDesc' => 'Užívejte si Book Reader, The Listening Room, Backstage a StoreTrainer offline na počítači z jednoho klidného domova bez nutnosti účtu.',
            'appsBtn' => 'Prozkoumat Aplikace',
            'appsSec1' => 'RaggieSoft Studio',
            'appsSec2' => 'StoreTrainer',
            'portBadge' => 'Portfolio a Otevřená Kultura',
            'portTitle' => 'Portfolio a Licence',
            'portDesc' => 'Prohlédněte si profesní portfolio a životopis zakladatele Michaela P. Ragsdalea spolu s otevřenými licencemi Creative Commons a komerčními podmínkami.',
            'portBtn' => 'Portfolio Tvůrce',
            'portSec1' => 'RaggieSoft Media',
            'portSec2' => 'Rodina Studia',
            'wayBadge' => 'Celkový Rozcestník • Všechny Portály',
            'wayTitle' => 'The Uncharted Waystation (Celkový Rozcestník)',
            'wayDesc' => 'Hledáte všechna místa sítě RaggieSoft — včetně Republica de Valdaura, Castèld de Pieralta, Cedar Run, Nebulae: Caelum-IV a Encyklopedie Lore? Navštivte mapu Nolana a Gwen Lennoxových a Mallory Walshové.',
            'wayBtn1' => 'Projít Celkový Rozcestník',
            'wayBtn2' => 'Číst Román Waystation',
            'jesBadge' => 'Ze Zákulisí • Proč Každý Projekt Vznikl',
            'jesTitle' => 'Jessičina Pracovna (Příběhy Projektů)',
            'jesDesc' => 'Zajímá vás osobní příběh za každou knihou, kapelou a aplikací? Poznejte Michaelovu starší sestru Jessicu, která vypráví o záchraně z listopadu 2006 a testování s Rachel („Bug“).',
            'jesBtn1' => 'Číst Příběhy Projektů',
            'jesBtn2' => 'Kořeny Studia (Listopad 2006)',
            'openBadge' => 'Otevřená Kultura • Licence CC BY-SA 4.0 a MIT',
            'openTitle' => 'Zdarma ke Čtení, Poslechu a Sdílení',
            'openDesc' => 'Každý román, píseň i open-source projekt v síti RaggieSoft je svobodně publikován pro radost čtenářů, posluchačů a tvůrců.',
            'openBtn1' => 'Číst Romány',
            'openBtn2' => 'Poslouchat Hudbu',
            'openBtn3' => 'Kosmické Věnování (Ad Astra)',
        ],
        'editorial' => [
            'heroEyebrow' => 'Nezávislé Příběhy • Původní Hudba • Živé Světy • Klidné Aplikace',
            'heroTitle' => 'Příběhy, Hudba a Světy Tvořené Srdcem',
            'heroLead' => 'Vítejte v RaggieSoft — nezávislém tvůrčím domově románů Ocean View Archives, interaktivních příběhů RaggieSoft Story Crossroads, původních kapel Engine Room Records, vícejazyčných světů a desktopových aplikací bez účtů.',
            'ctaBooks' => 'Číst Romány',
            'ctaMusic' => 'Poslouchat Hudbu',
            'ctaWorlds' => 'Prozkoumat Světy',
            'ctaApps' => 'Aplikace',
            'langBarLabel' => 'Váš zvolený jazyk si pamatuje celá síť RaggieSoft:',
            'builderLabel' => 'Inženýrství, Softwarová Sada a Licence:',
            'builderPortfolio' => 'Michael P. Ragsdale (Portfolio a CV)',
            'builderStudio' => 'RaggieSoft Studio (8 Nástrojů)',
            'builderDev' => 'Open-Source Laboratoř',
            'builderMedia' => 'Komerční Licence',
            'shelfBooksEyebrow' => 'Ocean View Archives a Story Crossroads',
            'shelfBooksTitle' => 'Čtěte Celé Romány a Interaktivní Cesty',
            'shelfBooksSub' => 'Vyberte si současné rodinné drama, alpské hradní dědictví, divočinu ve Story Crossroads nebo vesmírnou kroniku — vždy zdarma a bez reklam.',
            'shelfBooksAll' => 'Prohlédnout Celou Knihovnu',
            'bookPieraltaTag' => 'Román z Alpského Útočiště',
            'bookCedarTag' => 'Interaktivní Story Crossroads',
            'bookAdAstraTag' => 'Sci-Fi · Stardate 49601',
            'bookStardustTag' => 'Kronika Kapely 1980–2010',
            'bookRachelTag' => 'Rodina a Odolnost',
            'bookOrchardTag' => 'Doprovodný Svazek Great Beyond',
            'shelfWorldsEyebrow' => 'Interaktivní Doprovodné Portály',
            'shelfWorldsTitle' => 'Vstupte do Živých Světů',
            'shelfWorldsSub' => 'Prozkoumejte občanské portály, průvodce muzei, devítijazyčný slovník včetně češtiny, mapy divočiny a planetární observatoře.',
            'worldValdauraDesc' => 'Ústavní dějiny od roku 1888, bezplatné vlaky TPV a devítijazyčný slovník Lexicòn Valdauràn se 459 hesly včetně češtiny.',
            'worldPieraltaDesc' => 'Prohlédněte si bezbariérový hrad ze 13. století, vitríny ve výšce 75 cm a muzeum Checkpoint Delta (1988 vs. 2003).',
            'worldCedarDesc' => 'Mapy stezek, hlášení strážců a rozvětvené cesty divočinou severozápadního Pacifiku.',
            'worldCrossroadsDesc' => 'Rovnocenné větvené romány od architektů Rowana a Iris Hawthornových — každá cesta je kánonem.',
            'worldNebulaeDesc' => 'Interaktivní planetární průzkum a vesmírný atlas planety Caelum-IV a Dvojích měsíců.',
            'worldBeyondDesc' => 'Grand Concourse Zero — tiché miniaturní doprovodné svazky pod patronací Strážce času.',
            'shelfMusicEyebrow' => 'Engine Room Records a The Listening Room',
            'shelfMusicTitle' => 'Poslouchejte Původní Alba se Synchronizovanými Texty',
            'shelfMusicSub' => 'Poznejte kapely vydavatelství Engine Room Records a zpívejte s třířádkovými synchronizovanými texty v The Listening Room.',
            'shelfMusicCta' => 'Otevřít The Listening Room',
            'bandStardustGenre' => 'Arénový Synth-Rock 80. Let',
            'bandFirelightGenre' => 'Symfonický Folk a Fantasy',
            'bandCrimsonGenre' => 'Elektronické a Synth Drama',
            'bandPrismsGenre' => 'Alternativní a Atmosférický Rock',
            'bandManaGenre' => 'Instrumentální a Akustická Hudba',
            'bandArcticGenre' => 'Filmový Zimní Orchestr',
            'bandPaperGenre' => 'Indie Rock a Příběhové Písně',
            'updatesEyebrow' => 'Redakce Cloudbrook Hollow • Hallie Sutton a Jonah Holbrook',
            'updatesTitle' => 'Nejnovější Zprávy ze Studia',
            'updatesSub' => 'Čerstvé zprávy od dubového stolu Hallie a Jonaha v Cloudbrook Hollow při každém vydání nových kapitol, písní, jazyků či aplikací.',
            'updatesAllCta' => 'Číst Všechny Zprávy',
            'updatesReadEntry' => 'Číst Zprávu',
            'guidesEyebrow' => 'Průvodci Domem a Každodenní Aplikace',
            'guidesTitle' => 'Najděte Svou Cestu Domem',
            'guidesSub' => 'Poznejte lidi a příběhy za RaggieSoft, vyhledejte každý portál na jedné mapě nebo si stáhněte klidné offline aplikace.',
        ],
        'footer' => [
            'tagline' => 'Původní příběhy, interaktivní světy a hudba od roku 1997. Domov Ocean View Archives, RaggieSoft Story Crossroads a Engine Room Records.',
            'constellations' => 'Souhvězdí',
            'explore' => 'Objevovat',
            'connect' => 'Spojení',
            'accessibility' => 'Přístupnost',
            'contentLabel' => 'Obsah',
            'codeLabel' => 'Kód',
            'officialStore' => 'Oficiální Obchod',
            'careersAlert' => 'Kariéra (Varování před Podvody)',
            'privacy' => 'Soukromí',
            'terms' => 'Podmínky',
            'licenses' => 'Licence',
            'aiDisclaimer' => 'Prohlášení o AI',
            'fictitiousDisclaimer' => 'Upozornění na Fiktivní Skutečnosti: Není-li výslovně uvedeno jinak v profesním portfoliu, jsou všechny kapely, postavy, státy a místa (včetně Republica de Valdaura, Castèld de Pieralta, Puont-Aurel a Checkpoint Delta), univerzity (CPI, VDU, PVU, MSU), společnosti (OmniCorp, Apex Records, Prairie Coachworks, Sainte-Claire), dopravci (Blue Ridge Transit, TPV) a události na této síti dílem fikce.',
        ],
    ];

    // Restored Classical Roman Latin (`la` — Roman Petra Alta / SPQR Civic Heritage, never ecclesiastical)
    $la = [
        'meta' => [
            'pageTitle' => 'RaggieSoft™ | Fabulae, Musica Originalis et Programmata',
            'ogTitle' => 'RaggieSoft | Fabulae, Musica Originalis et Programmata',
            'ogDesc' => 'Explora fabulas integras gratuitas, alba musica cum carminibus synchronis, mundos multilingues et programmata domestica apud RaggieSoft.',
            'skipToMain' => 'Transi ad materiam primariam',
            'langMenuLabel' => 'Lingua',
            'langSyncedHint' => 'Coniuncta inter RaggieSoft, Rem Publicam Valdaurae et Castellum Petrae Altae',
            'subpageNoteTitle' => 'Navigatio Multilinguis Latina (Romana) Activa Est',
            'subpageNoteBody' => 'Indices, imae paginae, vestibulum RaggieSoft, Res Publica Valdaurae atque Castèld de Pieralta Latinitate Classica redduntur; haec autem pagina tabularii in sermone Anglico archetypo servatur.',
            'subpageBackHub' => 'Vestibulum RaggieSoft Latinum',
        ],
        'nav' => [
            'home' => 'Domus',
            'architect' => 'Architectus',
            'creative' => 'Opera Artificiosa',
            'media' => 'RaggieSoft Media',
            'mission' => 'Ratio Instituti',
            'memoriam' => 'In Memoriam',
            'contact' => 'Colloquium',
            'portfolioCv' => ' Tabularium Operum et Cursus',
            'studioSuite' => 'RaggieSoft Studio (Instrumenta)',
            'openSourceLab' => 'Officina Fontis Aperti (raggiesoft.dev)',
            'studioFamily' => 'Familia Officinae',
            'caseStudies' => 'Exempla Operum',
            'contactCard' => 'Tessera Colloquii',
            'multimediaGroup' => 'Musica et Sonus',
            'literatureGroup' => 'Litterae, Linguae et Mundi',
            'valdauraGroup' => 'Valdaura et Petra Alta (IX Linguae)',
            'valdauraCountry' => 'Republica de Valdaura (Porta Rei Publicae)',
            'pieraltaCastle' => 'Castèld de Pieralta (Arx et Museum)',
            'pieraltaBook' => 'The Keys to Pieralta (Liber)',
            'lexiconApp' => 'Lexicòn Valdauràn (Lexicon IX Linguarum)',
            'contactChannels' => 'Viae Colloquii',
            'contactFaq' => 'Quaestiones Frequentes',
            'noSolicitation' => 'Lex Contra Institores',
            'scamWarning' => 'Monitum de Fraude',
        ],
        'hero' => [
            'archTitle' => 'Architectus',
            'archSub' => 'Structura et Administratio',
            'archLead' => 'Architectura systematum, ars fontis aperti et tabularium publicum Michaelis P. Ragsdale.',
            'archBtnPortfolio' => 'Vide Tabularium',
            'archBtnStudio' => 'RaggieSoft Studio',
            'archBtnMedia' => 'RaggieSoft Media',
            'creativeTitle' => 'Opera Artificiosa',
            'creativeSub' => 'Musica, Libri et Mundi Vivi',
            'creativeLead' => 'Ars musica libera, mundi mutabiles et universa litteraria sub foedere CC BY-SA 4.0.',
            'creativeBtnMusic' => 'Engine Room Records',
            'creativeBtnBooks' => 'Ocean View Archives',
        ],
        'alerts' => [
            'memoriamEyebrowInitial' => ' Altera Stella ad Dexteram • In Memoriam (1940–2026)',
            'memoriamEyebrowRemember' => 'Altera Stella ad Dexteram • Recordatio Equitis Patricii Stewart (1940–2026)',
            'memoriamBody' => 'Grata memoria colimus Equitem Patricium Stewart (XIII Iul. MCMXL – XXVIII Oct. MMXXVI) — Praefectum navis NCC-1701-D qui puerum cum familia vesperi spectantem docuit caelum stellatum suspicere et mirari, unde orta sunt The Stardust Engine, « Escape Velocity (Ad Astra) » et The Twin Moons.',
            'memoriamCta' => 'Lege Laudationem Auctoris',
            'aiHeading' => 'Monitum Perspicuitatis',
            'aiBody' => 'RaggieSoft™ est opus narrandi et mundos fingendi. Quaedam carmina, imagines et partes fabularum in hac rete ope Artis Intellegentiae factae sunt.',
            'aiLink' => 'Lege integrum scriptum de Arte Intellegentiae.',
        ],
        'valdaura' => [
            'eyebrow' => 'Novus Mundus Multilinguis • IX Linguae Coniunctae per Vestibulum, Rem Publicam et Arcem',
            'title' => 'Cur RaggieSoft Nunc Novem Linguis Loquatur',
            'lead' => 'In libro nostro picto The Keys to Pieralta, adulēscens Benedictus « Ben » Brown eiusque consobrinae Lucia, Margareta et Gratia ex litore Virginiae — una cum stirpe familiari Quebecensi Sherbrookensi (Grand-maman Colette et Josée Thibault) — hereditate accipiunt Castèld de Pieralta, arcem septingentorum annorum super fundamenta Romana Petrae Altae in Republica Alpina Valdaurae sitam. Elige quamlibet ex novem linguis infra scriptis: electio tua per RaggieSoft.com, portam Rei Publicae et portam Arcis sponte servabitur!',
            'OriginNote' => 'Sermo Latinus Classicus (LA — SPQR, memoria stationis Romanae Petrae Altae et XLII arcarum anno MCMXXXVIII signatarum) coniungitur cum lingua Valdaurana, Anglica (EN-US / EN-GB / EN-CA), Francogallica (FR / FR-CA), Germanica (DE) et Bohemica (CS).',
            'pickerHeading' => 'Muta Linguam per Omnia Tria Sita Uno Ictu:',
            'bookBadge' => '1. Liber Pictus • Ocean View Archives',
            'bookTitle' => 'The Keys to Pieralta',
            'bookDesc' => 'Sequere Benedictum, Luciam, Margaretam, Gratiam et quattuordecim propinquos a pluvio die Saturni in Virginia usque ad reserationem XLII arcarum Romanarum anni MCMXXXVIII et restitutionem refugii Alpini sine gradibus.',
            'bookPrimaryCta' => 'Lege The Keys to Pieralta',
            'bookSecondaryCta' => ' Acta Backstage',
            'countryBadge' => '2. Res Publica Alpina • Porta Civica et Schola Linguae',
            'countryTitle' => 'Republica de Valdaura',
            'countryDesc' => 'Cognosce Vallem Auream inter Boioariam et Bohemiam: historiam liberam ab anno MDCCCLXXXVIII, tramina electrica gratuita TPV, sex leges phoneticas ex sermone Latino in Valdauranum, et lexicon CDLVIX vocabulorum.',
            'countryPrimaryCta' => ' Invisere Rem Publicam Valdaurae',
            'countrySecondaryCta' => 'Aperire Lexicòn Valdauràn',
            'castleBadge' => '3. Arx et Museum Limitis • Dux Hospitum',
            'castleTitle' => 'Castèld de Pieralta',
            'castleDesc' => 'Ingredere arcem saeculi XIII machina vinaria Romana sine ullis gradibus omnibus patefactam, thecas thesauri LXXV centimetrorum perlustra, atque annos MCMLXXXVIII et MMIII apud Checkpoint Delta compara.',
            'castlePrimaryCta' => 'Lustrare Castèld de Pieralta',
            'castleSecondaryCta' => 'Parare Adventum Sine Gradibus',
        ],
        'spokes' => [
            'heading' => 'Incipe Explorare RaggieSoft',
            'sub' => 'Ingredere recta in libros nostros, musicam originalem aut programmata domestica — vel adito Indicem Universum et Conclave Iessicae infra.',
            'booksBadge' => 'Libri et Fabulae Mutabiles',
            'booksTitle' => 'Lege Libros et Crossroads',
            'booksDesc' => 'Lege fabulas integras in Ocean View Archives aut elige proprium iter aequum in RaggieSoft Story Crossroads — semper gratis et sine nuntiis mercatoriis.',
            'booksBtn' => 'Aperire Book Reader',
            'booksSec1' => 'Story Crossroads',
            'booksSec2' => 'Additamenta Backstage',
            'musicBadge' => 'Musica Originalis et Verba',
            'musicTitle' => 'Audi Musicam et Carmina',
            'musicDesc' => 'Audi integra alba septem gregum musicorum — ab synth-rock annorum MCMLXXX ad symphonias hiemales — cum verbis synchronis in The Listening Room.',
            'musicBtn' => 'Aperire Listening Room',
            'musicSec1' => 'Omnes VII Greges',
            'musicSec2' => 'Stardust Engine',
            'appsBadge' => 'Programmata Computatralia',
            'appsTitle' => 'RaggieSoft Launcher',
            'appsDesc' => 'Utere Book Reader, The Listening Room, Backstage et StoreTrainer sine nexu retiali ex uno quieto domicilio domestico.',
            'appsBtn' => 'Explorare Programmata',
            'appsSec1' => 'RaggieSoft Studio',
            'appsSec2' => 'StoreTrainer',
            'portBadge' => 'Tabularium et Cultura Aperta',
            'portTitle' => 'Tabularium et Foedera',
            'portDesc' => 'Inspice tabularium operum et cursum vitae conditoris Michaelis P. Ragsdale una cum foederibus culturae liberae Creative Commons.',
            'portBtn' => 'Tabularium Conditoris',
            'portSec1' => 'RaggieSoft Media',
            'portSec2' => 'Familia Officinae',
            'wayBadge' => 'Index Universus • Omnes Portae',
            'wayTitle' => 'The Uncharted Waystation (Index Universus)',
            'wayDesc' => 'Quaerisne omnes locos RaggieSoft — in quibus Republica de Valdaura, Castèld de Pieralta, Cedar Run, Nebulae: Caelum-IV et Encyclopaedia Lore? Adi tabulam Nolan et Gwen Lennox atque Mallory Walsh.',
            'wayBtn1' => 'Lustrare Indicem Universum',
            'wayBtn2' => 'Legere Librum Waystation',
            'jesBadge' => 'Intra Cortinam • Cur Quodque Opus Extet',
            'jesTitle' => 'Conclave Iessicae (Historia Operum)',
            'jesDesc' => 'Cupisne scire historiam domesticam post singulos libros, greges et programmata? Cognosce Iessicam, sororem maiorem Michaelis, quae salutem Novembris MMVI cum Rachele (« Bug ») narrat.',
            'jesBtn1' => 'Legere Historias Operum',
            'jesBtn2' => 'Initium Officinae (Nov MMVI)',
            'openBadge' => 'Cultura Aperta • Foedera CC BY-SA 4.0 et MIT',
            'openTitle' => 'Liberum ad Legendum, Audiendum et Participandum',
            'openDesc' => 'Omnis liber, omne carmen et omne opus fontis aperti per RaggieSoft libere omnibus lectoribus, auditoribus et artificibus datur.',
            'openBtn1' => 'Legere Libros',
            'openBtn2' => 'Audire Musicam',
            'openBtn3' => 'Dedicatio Caelestis (Ad Astra)',
        ],
        'editorial' => [
            'heroEyebrow' => 'Fabulae Liberae • Musica Originalis • Mundi Vivi • Programmata Quieta',
            'heroTitle' => 'Fabulae, Musica et Mundi Ex Animo Conditi',
            'heroLead' => 'Salve apud RaggieSoft — domum creatricem librorum Ocean View Archives, itinerum mutabilium RaggieSoft Story Crossroads, gregum musicorum Engine Room Records, mundorum multilinguium et programmatum domesticorum.',
            'ctaBooks' => 'Legere Libros',
            'ctaMusic' => 'Audire Musicam',
            'ctaWorlds' => 'Lustrare Mundos',
            'ctaApps' => 'Programmata',
            'langBarLabel' => 'Lingua electa per omne rete RaggieSoft memoria tenetur:',
            'builderLabel' => 'Ars Fabrilis, Instrumenta et Foedera:',
            'builderPortfolio' => 'Michael P. Ragsdale (Tabularium et Cursus)',
            'builderStudio' => 'RaggieSoft Studio (VIII Instrumenta)',
            'builderDev' => 'Officina Fontis Aperti',
            'builderMedia' => 'Foedera Mercatoria',
            'shelfBooksEyebrow' => 'Ocean View Archives et Story Crossroads',
            'shelfBooksTitle' => 'Lege Libros Integros et Vias Mutabiles',
            'shelfBooksSub' => 'Sume fabulam familiarem hodiernam, hereditatem arcis Alpinae, iter silvestre Story Crossroads aut annales caelestes — semper gratis.',
            'shelfBooksAll' => 'Omnem Bibliothecam Lustrare',
            'bookPieraltaTag' => 'Liber Refugii Alpini',
            'bookCedarTag' => 'Iter Mutabile Story Crossroads',
            'bookAdAstraTag' => 'Fabula Caelestis · 49601',
            'bookStardustTag' => 'Annales Musici MCMLXXX–MMX',
            'bookRachelTag' => 'Familia et Constantia',
            'bookOrchardTag' => 'Volumen The Great Beyond',
            'shelfWorldsEyebrow' => 'Portae Comites Vivae',
            'shelfWorldsTitle' => 'Ingredere in Mundos Vivos',
            'shelfWorldsSub' => 'Perlustra portas civicas, duces museorum, lexicon novem linguarum, tabulas silvestres et speculas caelestes iuxta libros aedificatas.',
            'worldValdauraDesc' => 'Historia libera ab anno MDCCCLXXXVIII, tramina gratuita TPV et schola Lexicòn Valdauràn CDLVIX vocabulorum in IX linguis.',
            'worldPieraltaDesc' => 'Invisere arcem saeculi XIII sine gradibus, thecas Romanas LXXV cm et Museum Stationis Delta (MCMLXXXVIII et MMIII).',
            'worldCedarDesc' => 'Tabulae callium, acta custodum silvestrium et optiones multiplices per silvas Occidentis.',
            'worldCrossroadsDesc' => 'Libri ramorum aequalium ab Architectis Rowan et Iride Hawthorne compositi.',
            'worldNebulaeDesc' => 'Specula planetaria et tabula caelestis orbis Caelum-IV ac Geminarum Lunarum.',
            'worldBeyondDesc' => 'Grand Concourse Zero — volumina quieta sub cura Custodis Temporis servata.',
            'shelfMusicEyebrow' => 'Engine Room Records et The Listening Room',
            'shelfMusicTitle' => 'Audi Alba Originalia cum Carminibus Synchronis',
            'shelfMusicSub' => 'Cognosce greges Engine Room Records et concine cum verbis trium versuum in The Listening Room.',
            'shelfMusicCta' => 'Aperire The Listening Room',
            'bandStardustGenre' => 'Synth-Rock Amphitheatri MCMLXXX',
            'bandFirelightGenre' => ' carmina Symphonica et Fabulae',
            'bandCrimsonGenre' => 'Ars Electronica et Synth',
            'bandPrismsGenre' => 'Modus Alternus et Aetherius',
            'bandManaGenre' => 'Concentus Sine Voce et Chordae',
            'bandArcticGenre' => 'Symphonia Hiemalis',
            'bandPaperGenre' => 'Carmina Domestica et Narratio',
            'updatesEyebrow' => 'Mensa Querna Cloudbrook Hollow • Hallia Sutton et Ionas Holbrook',
            'updatesTitle' => 'Novissima Nuntia Officinae',
            'updatesSub' => 'Epistulae recentes ex mensa querna Halliae et Ionae in Cloudbrook Hollow quotiescumque nova capita, carmina, linguae aut programmata prodeunt.',
            'updatesAllCta' => 'Omnia Nuntia Legere',
            'updatesReadEntry' => 'Legere Nuntium',
            'guidesEyebrow' => 'Alae Ductae et Programmata Quotidiana',
            'guidesTitle' => 'Inveni Viam per Domum',
            'guidesSub' => 'Cognosce homines et causas post RaggieSoft, quaere omnes portas in una tabula aut sume programmata quieta domestica.',
        ],
        'footer' => [
            'tagline' => 'Fabulae novae, mundi vivi et musica ab anno MCMXCVII. Domus Ocean View Archives, RaggieSoft Story Crossroads et Engine Room Records.',
            'constellations' => 'Sidera',
            'explore' => 'Explorare',
            'connect' => 'Coniungi',
            'accessibility' => 'Facilitas Aditus',
            'contentLabel' => 'Materia',
            'codeLabel' => 'Codex',
            'officialStore' => 'Taberna Publica',
            'careersAlert' => 'Munera (Monitum Fraudis)',
            'privacy' => 'Secreta Privata',
            'terms' => 'Leges Usus',
            'licenses' => 'Foedera',
            'aiDisclaimer' => 'Monitum de IA',
            'fictitiousDisclaimer' => 'Monitum de Rebus Fictis: Nisi aperte inter vera testimonia cursus publici notantur, omnes greges musici, personae, res publicae et arces (in quibus Republica de Valdaura, Castèld de Pieralta, Puont-Aurel et Checkpoint Delta), academiae (CPI, VDU, PVU, MSU), societates (OmniCorp, Apex Records, Prairie Coachworks, Sainte-Claire), cursus publici (Blue Ridge Transit, TPV) atque res gestae fictae sunt.',
        ],
    ];

    $compiled = [
        'en-us' => $enUs,
        'x-valdauran' => $xValdauran,
        'fr-ca' => $frCa,
        'en-gb' => $enGb,
        'en-ca' => $enCa,
        'de' => $de,
        'fr' => $fr,
        'cs' => $cs,
        'la' => $la,
    ];
    return $compiled;
}

/**
 * Looks up a dot-notated translation string (e.g., `'valdaura.title'` or `'nav.home'`)
 * for the active Hub locale, falling back gracefully to `'en-us'` if ever missing.
 */
function rsHubT(string $dotKey, ?string $localeOverride = null): string
{
    $all = rsHubTranslations();
    $code = $localeOverride ?? rsHubActiveLocale();
    $parts = explode('.', $dotKey);

    $node = $all[$code] ?? $all['en-us'];
    foreach ($parts as $p) {
        if (is_array($node) && array_key_exists($p, $node)) {
            $node = $node[$p];
        } else {
            $node = null;
            break;
        }
    }
    if (is_string($node)) {
        return trim($node);
    }

    // Fallback to `en-us` baseline:
    $fallback = $all['en-us'];
    foreach ($parts as $p) {
        if (is_array($fallback) && array_key_exists($p, $fallback)) {
            $fallback = $fallback[$p];
        } else {
            return $dotKey;
        }
    }
    return is_string($fallback) ? trim($fallback) : $dotKey;
}

/**
 * CLI Integrity & Valdauràn 6-Rule Orthography Verification Helper:
 * Verifies 100% translation key parity across all 9 locales and checks every
 * `x-valdauran` string against pre-Rule-6 unaccented forms.
 */
function rsHubVerifyTranslations(): array
{
    $all = rsHubTranslations();
    $flatten = function (array $tree, string $prefix = '') use (&$flatten): array {
        $out = [];
        foreach ($tree as $k => $v) {
            $path = $prefix === '' ? (string) $k : ($prefix . '.' . $k);
            if (is_array($v)) {
                $out = array_merge($out, $flatten($v, $path));
            } else {
                $out[$path] = (string) $v;
            }
        }
        return $out;
    };

    $baseKeys = array_keys($flatten($all['en-us']));
    $errors = [];

    foreach ($all as $code => $tree) {
        $flat = $flatten($tree);
        foreach ($baseKeys as $reqKey) {
            if (!isset($flat[$reqKey]) || trim($flat[$reqKey]) === '') {
                $errors[] = "Missing or empty key [{$code}]: {$reqKey}";
            }
        }
        foreach (array_keys($flat) as $extraKey) {
            if (!in_array($extraKey, $baseKeys, true)) {
                $errors[] = "Unexpected extra key [{$code}]: {$extraKey}";
            }
        }
    }

    // Enforce Valdauràn 6-rule sound-law & final-stress grave-accent orthography:
    $forbiddenValdauran = [
        '/\bCasteld\b/' => 'Castèld',
        '/\bBenedit\b/' => 'Benedìt',
        '/\bPrincipald\b/' => 'Principàld',
        '/\bPrivald\b/' => 'Privàld',
        '/\bUniversitald\b/' => 'Universitàld',
        '/\bOspitald\b/' => 'Ospitàld',
        '/\bEscud\b/' => 'Escùd',
        '/\bPorta\b/' => 'Puorta',
    ];
    foreach ($flatten($all['x-valdauran']) as $k => $text) {
        foreach ($forbiddenValdauran as $pattern => $fix) {
            if (preg_match($pattern, $text)) {
                $errors[] = "Valdauràn 6-Rule violation in x-valdauran[{$k}]: matched {$pattern} -> use {$fix}";
            }
        }
    }

    return [
        'locales' => count($all),
        'keysPerLocale' => count($baseKeys),
        'errors' => $errors,
    ];
}
