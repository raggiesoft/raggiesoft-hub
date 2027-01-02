<?php
/**
 * @license MIT
 * ============================================================================
 * READ-ALONG TEACHING GUIDE (100-LEVEL COURSE EDITION)
 * ============================================================================
 * File: /includes/i18n/hub-locales.php
 * Role: `en-US` Hub Copy Registry, Legacy `/<locale>` 301 Redirect Resolver,
 *       & Stale `.raggiesoft.com` Locale Cookie Cleanup
 * Domain: https://raggiesoft.com
 *
 * WHAT THIS FILE IS & WHY IT EXISTS:
 *   Centralizes the English (`en-US`) editorial, navigation, OpenGraph, and
 *   footer strings for `https://raggiesoft.com` (`rsHubT('section.key')`),
 *   while preserving seamless `301` canonical redirects for any older
 *   `/<locale>/...` bookmarks (`/fr-ca/about` -> `/about`) and expiring any
 *   legacy `rs_valdaura_locale` cookie on `Domain=.raggiesoft.com`.
 *
 *   Under the Option 2 RaggieSoft Network Language Standard:
 *     - `raggiesoft.com` and all consumer, creative, engineering, and B2B
 *       properties operate strictly in `en-US`.
 *     - Only `valdaura.raggiesoft.com` and `pieralta.raggiesoft.com` offer an
 *       opt-in, host-scoped 2-way worldbuilding toggle between `English (US)`
 *       and the constructed Romance language `Valdauràn`.
 *
 * 100-LEVEL PHP CONCEPTS TAUGHT IN THIS FILE:
 *   - Include Guards (`defined()` / `define()`): Ensuring shared helper files
 *     can never be evaluated twice during a single HTTP request.
 *   - Permanent `301` Canonical Redirects (`header('Location: ...', true, 301)`):
 *     Teaching search engines and browsers to update older `/fr-ca/...` URLs
 *     to clean slug-free paths (`/`, `/about`) without throwing `404` errors.
 *   - Dot-Notation Array Lookup (`explode('.', $dotKey)`): Organizing UI text
 *     cleanly by section (`nav.home`, `editorial.heroTitle`, `footer.tagline`).
 * ============================================================================
 */

// Guard against double-inclusion if both `amanda/elara.php` and a standalone
// error view require this file during the same PHP request:
if (defined('RS_HUB_LOCALES_LOADED')) {
    return;
}
define('RS_HUB_LOCALES_LOADED', true);

// Legacy cookie name kept solely so PHP can expire stale `.raggiesoft.com` cookies:
define('RS_HUB_LOCALE_COOKIE', 'rs_valdaura_locale');

// Retired path prefixes recognized strictly so old links `301`-redirect cleanly to `/`:
define('RS_HUB_LEGACY_LOCALE_SLUGS', [
    'en-us' => true,
    'x-valdauran' => true,
    'fr-ca' => true,
    'en-gb' => true,
    'en-ca' => true,
    'de' => true,
    'fr' => true,
    'cs' => true,
    'la' => true,
]);

/**
 * Returns the crisp inline `<svg>` US flag markup (`aria-hidden="true"`) for
 * any legacy template call expecting `rsHubFlagSvg()`.
 */
function rsHubFlagSvg(string $code = 'en-us'): string
{
    static $flags = [
        'en-us' => '<svg class="rs-hub-flag-svg" viewBox="0 0 36 24" width="24" height="16" aria-hidden="true" focusable="false"><rect width="36" height="24" fill="#ffffff"/><g fill="#b22234"><rect width="36" height="1.85" y="0"/><rect width="36" height="1.85" y="3.7"/><rect width="36" height="1.85" y="7.4"/><rect width="36" height="1.85" y="11.1"/><rect width="36" height="1.85" y="14.8"/><rect width="36" height="1.85" y="18.5"/><rect width="36" height="1.85" y="22.15"/></g><rect width="15.5" height="12.95" fill="#3c3b6e"/><g fill="#ffffff"><circle cx="3" cy="2.6" r="0.75"/><circle cx="6.2" cy="2.6" r="0.75"/><circle cx="9.4" cy="2.6" r="0.75"/><circle cx="12.6" cy="2.6" r="0.75"/><circle cx="4.6" cy="5.2" r="0.75"/><circle cx="7.8" cy="5.2" r="0.75"/><circle cx="11" cy="5.2" r="0.75"/><circle cx="3" cy="7.8" r="0.75"/><circle cx="6.2" cy="7.8" r="0.75"/><circle cx="9.4" cy="7.8" r="0.75"/><circle cx="12.6" cy="7.8" r="0.75"/><circle cx="4.6" cy="10.4" r="0.75"/><circle cx="7.8" cy="10.4" r="0.75"/><circle cx="11" cy="10.4" r="0.75"/></g></svg>',
    ];
    return $flags[$code] ?? $flags['en-us'];
}

/**
 * Returns the active `en-US` locale metadata dictionary for `raggiesoft.com`.
 */
function rsHubLocaleDefinitions(): array
{
    return [
        'en-us' => [
            'code' => 'en-us',
            'shortCode' => 'EN-US',
            'nativeName' => 'English (US)',
            'roleBadge' => 'Standard Language',
            'htmlLang' => 'en-US',
            'hreflang' => 'en-US',
            'ogLocale' => 'en_US',
            'urlPrefix' => '',
            'explicitPrefix' => '',
            'suppressTranslate' => false,
            'portalSynced' => false,
        ],
    ];
}

/**
 * Inspects a normalized request URI (e.g., `/`, `/about`, `/in-memoriam`, or a
 * legacy `/fr-ca/about` slug URL), permanently `301`-redirects any legacy `/<locale>`
 * path slug to its clean `en-US` canonical URL, expires any stale `rs_valdaura_locale`
 * cookie, and stores the active `en-us` context in `$GLOBALS['RS_HUB_I18N']`.
 */
function rsHubResolveRequestLocale(string $requestUri): string
{
    $defs = rsHubLocaleDefinitions();
    $legacyPathLocale = null;
    $cleanUri = $requestUri;

    // 1. Detect and strip any retired leading `/<locale>` path prefix (`/x-valdauran`, `/fr-ca/about`, `/en-us`, etc.):
    if (preg_match('#^/([a-z]{2}(?:-[a-z]{2})?|x-valdauran)(/.*)?$#i', $requestUri, $m)) {
        $candidate = strtolower($m[1]);
        if (isset(RS_HUB_LEGACY_LOCALE_SLUGS[$candidate])) {
            $legacyPathLocale = $candidate;
            $rest = isset($m[2]) && $m[2] !== '' ? $m[2] : '/';
            $cleanUri = (strlen($rest) > 1) ? rtrim($rest, '/') : '/';
        }
    }

    // 2. Expire any stale `.raggiesoft.com` `rs_valdaura_locale` cookie from earlier sessions:
    $activeCode = 'en-us';
    if (!empty($_COOKIE[RS_HUB_LOCALE_COOKIE]) && PHP_SAPI !== 'cli' && !headers_sent()) {
        $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
        $hostOnly = preg_replace('/:\d+$/', '', $host);
        $isRaggiesoftDomain = ($hostOnly === 'raggiesoft.com' || str_ends_with($hostOnly, '.raggiesoft.com'));
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
            || $isRaggiesoftDomain;
        setcookie(RS_HUB_LOCALE_COOKIE, '', [
            'expires' => time() - 86400,
            'path' => '/',
            'domain' => $isRaggiesoftDomain ? '.raggiesoft.com' : '',
            'secure' => $isHttps,
            'httponly' => false,
            'samesite' => 'Lax',
        ]);
        unset($_COOKIE[RS_HUB_LOCALE_COOKIE]);
    }

    // 3. Permanently `301`-redirect any retired `/<locale>/...` path to the clean `en-US` URL:
    if ($legacyPathLocale !== null && PHP_SAPI !== 'cli' && !headers_sent()) {
        header('Cache-Control: private, no-cache');
        header('Location: ' . $cleanUri, true, 301);
        exit;
    }

    $GLOBALS['RS_HUB_I18N'] = [
        'code' => $activeCode,
        'explicitCode' => null,
        'hasPreference' => false,
        'baseUri' => $cleanUri,
        'urlPrefix' => '',
        'def' => $defs[$activeCode],
    ];

    return $cleanUri;
}

/**
 * Returns the active Hub locale code (`'en-us'`).
 */
function rsHubActiveLocale(): string
{
    if (empty($GLOBALS['RS_HUB_I18N'])) {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        rsHubResolveRequestLocale($uri);
    }
    return 'en-us';
}

/**
 * Returns the active `en-US` locale definition array.
 */
function rsHubActiveLocaleDef(): array
{
    $defs = rsHubLocaleDefinitions();
    return $defs['en-us'];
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
 * Builds a clean internal `raggiesoft.com` link for `$basePath` (e.g., `'/'`, `'/about'`).
 */
function rsHubHref(string $basePath = '/', ?string $_targetLocale = null, bool $_isExplicitSwitch = false): string
{
    return ($basePath === '' || $basePath === '/') ? '/' : ('/' . ltrim($basePath, '/'));
}

/**
 * Builds a clean cross-domain link to `https://valdaura.raggiesoft.com` or
 * `https://pieralta.raggiesoft.com`.
 */
function rsHubSisterPortalHref(string $portalOrigin, string $subPath = '/', ?string $_localeOverride = null): string
{
    $origin = rtrim($portalOrigin, '/');
    $cleanSub = ($subPath === '' || $subPath === '/') ? '/' : ('/' . ltrim($subPath, '/'));
    return $origin . ($cleanSub === '/' ? '/' : $cleanSub);
}

/**
 * Returns the canonical `en-US` copy tree for `raggiesoft.com` (pruned of all
 * retired foreign-language translation tables per `llms-stardust-engine-cms.txt` §12C).
 */
function rsHubTranslations(): array
{
    static $compiled = null;
    if ($compiled !== null) {
        return $compiled;
    }

    $enUs = [
        'meta' => [
            'pageTitle' => 'RaggieSoft™ | Original Novels, Music & Story Cinema',
            'ogTitle' => 'RaggieSoft | Original Novels, Music & Story Cinema',
            'ogDesc' => 'Read free full-length novels, stream original albums with sing-along lyrics and Story Cinema™ presentations, and explore companion worlds across RaggieSoft.',
            'skipToMain' => 'Skip to main content',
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
            'literatureGroup' => 'Literature & Companion Worlds',
            'valdauraGroup' => 'Valdaura & Pieralta Companion Worlds',
            'valdauraCountry' => 'Republica de Valdaura (Country Portal)',
            'pieraltaCastle' => 'Castèld de Pieralta (Castle & Museum)',
            'pieraltaBook' => 'The Keys to Pieralta (Novel)',
            'lexiconApp' => 'Lexicòn Valdauràn (Language Academy)',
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
            'eyebrow' => 'Featured Story & Companion Worlds • Ocean View Archives',
            'title' => 'Step Inside The Keys to Pieralta & Valdaura',
            'lead' => 'In our illustrated novel The Keys to Pieralta, eighteen-year-old Benedict “Ben” Brown and his Virginia Beach cousins Lucy, Maggie, and Grace—together with their blended Québec family roots in Sherbrooke (Grand-maman Colette and Josée Thibault)—inherit Castèld de Pieralta, a 700-year-old mountain sanctuary fortress in the fictional Alpine constitutional republic of Republica de Valdaura.',
            'OriginNote' => 'In our illustrated novel The Keys to Pieralta, four Virginia Beach cousins and their Sherbrooke, Québec family inherit a 700-year-old Roman-founded fortress in the fictional Alpine republic of Valdaura — accompanied by civic and sanctuary guides with an optional constructed Valdauràn lore language toggle.',
            'bookBadge' => '1. The Illustrated Novel • Ocean View Archives',
            'bookTitle' => 'The Keys to Pieralta',
            'bookDesc' => 'Follow Ben, Lucy, Maggie, Grace, and fourteen family members from a rainy Saturday in Virginia Beach and French class in Sherbrooke to unsealing forty-two 1938 Roman chests and rebuilding a step-free Alpine sanctuary.',
            'bookPrimaryCta' => 'Read The Keys to Pieralta',
            'bookSecondaryCta' => 'Backstage Dossiers',
            'countryBadge' => '2. The Alpine Republic • Civic & Language Portal',
            'countryTitle' => 'Republica de Valdaura',
            'countryDesc' => 'Explore the Golden Valley between Bavaria and Bohemia: constitutional history since 1888, 100% fare-free electric TPV trains, and the interactive 6-rule Valdauràn language academy & dictionary.',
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
            'musicDesc' => 'Stream full albums across seven original bands—from 1980s synth-rock to acoustic folk and winter symphonies—with synchronized sing-along lyrics in RaggieSoft Engine Room.',
            'musicBtn' => 'Open Engine Room',
            'musicSec1' => 'Meet All 7 Bands',
            'musicSec2' => 'Stardust Engine',
            'appsBadge' => 'Desktop App Suite',
            'appsTitle' => 'RaggieSoft Launcher',
            'appsDesc' => 'Enjoy Book Reader, RaggieSoft Engine Room, Backstage, and StoreTrainer offline on your computer from one calm, account-free desktop home with easy one-click updates.',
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
            'openDesc' => 'Every novel, 128 kbps MP3 song stream and Community Edition archive, and open-source project across the RaggieSoft network is published freely for readers, listeners, and fellow creators to enjoy.',
            'openBtn1' => 'Read Novels',
            'openBtn2' => 'Listen to Music',
            'openBtn3' => 'Cosmic Dedication (Ad Astra)',
        ],
        'editorial' => [
            'heroEyebrow' => 'Original Novels • Music & Story Cinema • Companion Worlds • Calm Apps',
            'heroTitle' => 'Stories, Music, and Visual Worlds Built With Heart',
            'heroLead' => 'Welcome to RaggieSoft — the independent creative house founded by Michael Ragsdale in Norfolk, Virginia. Read full-length serialized novels and interactive books, stream original albums with sing-along lyrics and Story Cinema™ presentations, and explore companion worlds — always free to start, ad-free, and account-free.',
            'ctaBooks' => 'Read Novels',
            'ctaMusic' => 'Listen to Music',
            'ctaCinema' => 'Watch Story Cinema',
            'ctaWorlds' => 'Explore Worlds',
            'ctaApps' => 'Desktop Apps',
            'flagshipBooksBadge' => 'Ocean View Archives & Story Crossroads',
            'flagshipBooksTitle' => 'RaggieSoft Book Reader',
            'flagshipBooksDesc' => 'Read original contemporary dramas, cosmic adventures, and interactive Story Crossroads novels with comfortable reading themes and offline saving on books.raggiesoft.com.',
            'flagshipBooksDoor1Title' => 'Open RaggieSoft Book Reader',
            'flagshipBooksDoor1Sub' => 'Step into the Ocean View Archives digital library on books.raggiesoft.com',
            'flagshipBooksDoor2Title' => 'Explore RaggieSoft Story Crossroads',
            'flagshipBooksDoor2Sub' => 'Interactive branching novels where every route you choose is canon',
            'flagshipBooksDoor3Title' => 'Browse Full Book Catalog & Reading Guides',
            'flagshipBooksDoor3Sub' => 'Find your next novel across contemporary, sci-fi, fantasy, and companion series',
            'flagshipMusicBadge' => 'Engine Room Records & Story Cinema',
            'flagshipMusicTitle' => 'RaggieSoft Engine Room',
            'flagshipMusicDesc' => 'Stream original concept albums, rock operas, and acoustic records with line-by-line sing-along lyrics and full-screen Story Cinema on music.raggiesoft.com.',
            'flagshipMusicDoor1Title' => 'Open RaggieSoft Engine Room',
            'flagshipMusicDoor1Sub' => 'Stream the complete Engine Room Records catalog free on music.raggiesoft.com',
            'flagshipMusicDoor2Title' => 'Watch Story Cinema™',
            'flagshipMusicDoor2Sub' => 'Full-screen Story Cinema™ presentations, retro broadcast VHS editions, and 35mm editions',
            'flagshipMusicDoor3Title' => 'Explore Story Playlists & Radio',
            'flagshipMusicDoor3Sub' => 'Continuous multi-chapter visual albums, curated playlists, and non-stop radio',
            'credoEyebrow' => 'Human Authorship • Transparent Studio Craft • Free Culture',
            'credoTitle' => 'Written by Hand, Transparently Produced, and Shared Freely',
            'credoBody' => 'Every novel, character, world, and song lyric across RaggieSoft is written by Michael Ragsdale in Norfolk, Virginia. Recordings and visual illustrations pair human writing and curation with transparent AI-assisted studio performance — with full-length novels, song lyrics, and 128 kbps MP3 Community Editions shared freely ($0.00, zero ads, and zero accounts) under Creative Commons (CC BY-SA 4.0), alongside optional lossless Collector Studio Masters and Story Cinema™ presentations.',
            'credoCtaAi' => 'AI Transparency Guide',
            'credoCtaRegistry' => 'Music Catalog & Rights Registry',
            'credoCtaPortfolio' => 'Michael Ragsdale Portfolio',
            'builderLabel' => 'Creator Portfolio, Software Suite & Licensing:',
            'builderPortfolio' => 'Michael Ragsdale (Portfolio & CV)',
            'builderRegistry' => 'Engine Room Catalog Registry',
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
            'shelfMusicEyebrow' => 'Engine Room Records • RaggieSoft Engine Room • Story Cinema',
            'shelfMusicTitle' => 'Stream Original Albums & Watch Story Cinema™ Presentations',
            'shelfMusicSub' => 'Watch full-screen Story Cinema™ presentations or stream original bands on Engine Room Records with synchronized sing-along lyrics.',
            'shelfMusicCta' => 'Open RaggieSoft Engine Room',
            'shelfMusicVideosCta' => 'Watch Story Cinema™',
            'cinemaSubheading' => 'Featured Story Cinema™ Presentations',
            'bandsSubheading' => 'Meet All 8 Engine Room Records Bands',
            'bandStardustGenre' => '1980s Arena Synth-Rock & Rock Opera',
            'bandPaperGenre' => 'Indie Heartland & Alternative Rock',
            'bandFirelightGenre' => 'Acoustic Folk-Rock & Fantasy',
            'bandCrimsonGenre' => 'Electronic & Synthwave Drama',
            'bandPrismsGenre' => 'Melodic Alternative & Atmospheric Rock',
            'bandManaGenre' => 'Fantasy Orchestral & Chiptune',
            'bandArcticGenre' => 'Cinematic Winter Symphony',
            'bandHoshizoraGenre' => '1970s Sunset Jazz & City Pop',
            'shelfWorldsEyebrow' => 'Interactive Companion Portals',
            'shelfWorldsTitle' => 'Step Inside the Living Worlds',
            'shelfWorldsSub' => 'Explore standalone civic portals, museum guides, constructed-language lexicons, wilderness launchpads, and planetary observatories built alongside the books.',
            'worldValdauraDesc' => 'Constitutional history since 1888, fare-free TPV valley trains, and the interactive Lexicòn Valdauràn language academy.',
            'worldPieraltaDesc' => 'Tour the step-free 13th-century ridge fortress, 75 cm Roman Treasury vitrines, and the 1988 vs. 2003 Checkpoint Delta Museum.',
            'worldCedarDesc' => 'Trail maps, ranger dispatches, and multi-route wilderness choices across the Pacific Northwest.',
            'worldCrossroadsDesc' => 'Coequal branching novels curated by Architects Rowan & Iris Hawthorne — every route is canon.',
            'worldNebulaeDesc' => 'Interactive planetary survey and cosmic atlas of Caelum-IV and the Twin Moons.',
            'worldBeyondDesc' => 'Grand Concourse Zero — quiet miniature stop-motion companion volumes curated by The Timekeeper.',
            'updatesEyebrow' => 'Cloudbrook Hollow Dispatch Desk • Hallie Sutton & Jonah Holbrook',
            'updatesTitle' => 'Latest Studio Updates',
            'updatesSub' => 'Fresh notes from Hallie and Jonah’s oak desk in Cloudbrook Hollow whenever new chapters, songs, Story Cinema films, or app updates go live.',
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
            'contentLabel' => 'Novels, Lyrics & 128k MP3',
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

    $compiled = [
        'en-us' => $enUs,
    ];
    return $compiled;
}

/**
 * Looks up a dot-notated `en-US` copy string (e.g., `'valdaura.title'` or `'nav.home'`).
 */
function rsHubT(string $dotKey, ?string $_localeOverride = null): string
{
    $all = rsHubTranslations();
    $node = $all['en-us'];
    foreach (explode('.', $dotKey) as $p) {
        if (is_array($node) && array_key_exists($p, $node)) {
            $node = $node[$p];
        } else {
            return $dotKey;
        }
    }
    return is_string($node) ? trim($node) : $dotKey;
}

/**
 * CLI Integrity Helper: Verifies that no `en-US` Hub copy key is empty.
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

    $flat = $flatten($all['en-us']);
    $errors = [];
    foreach ($flat as $k => $v) {
        if (trim($v) === '') {
            $errors[] = "Empty key [en-us]: {$k}";
        }
    }

    return [
        'locales' => 1,
        'keysPerLocale' => count($flat),
        'errors' => $errors,
    ];
}
