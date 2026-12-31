<?php
/**
 * ============================================================================
 * READ-ALONG TEACHING GUIDE (100-LEVEL COURSE EDITION)
 * ============================================================================
 * File: /pages/about/overview.php
 * Role: Mission Profile Landing Page (`https://raggiesoft.com/about`)
 * Route Manifest: `/data/routes/about.json` -> `"/about"` (`showSidebar: false`)
 *
 * WHAT THIS FILE DOES (PLAIN-ENGLISH OVERVIEW):
 * Notice that in RaggieSoft's Elara CMS, directory landing pages are named
 * `overview.php` instead of `index.php`—and links ALWAYS point to the clean
 * parent path (`/about`, NEVER `/about/overview`).
 * This page presents the 3-layer Mission Profile of RaggieSoft over a cross-fading
 * hero background (`hero-images.json` + `hero-image.js`):
 *   - Layer 1 ("The Origin"): Milestones from 1997 websites through 2026's
 *     Listening Room & RaggieSoft Book Reader.
 *   - Layer 2 ("Creative Imprints"): Ocean View Archives, Engine Room Records,
 *     RaggieSoft Engine Room, RaggieSoft Book Reader, and CC BY-SA 4.0 open culture.
 *   - Layer 3 ("Network Entities"): 4 glassmorphism cards linking to `/about/family`,
 *     `/about/stardust-engine`, `/about/aethel`, and `/about/engine-room`, plus
 *     a Governance bar (`Licenses`, `Privacy`, `Terms`, `Cosmic Dedication`).
 *
 * INPUTS:
 * - `includes/utils/json-reader.php` -> `fetch_asset_json('common/json/hero-images.json')`.
 * - `$cdnBaseUrl` from `amanda/elara.php`.
 *
 * OUTPUT PRODUCED:
 * - Full-width (`showSidebar: false`) immersive Mission Profile HTML partial.
 * ============================================================================
 *
 * ARCHITECTURE & MISSION PROFILE OVERVIEW:
 * This file is the central "Mission Profile" hub, merging the user's hero rotator
 * with the site's primary directory structure. It visually bridges the gap
 * between Systems Architecture and Creative Narrative.
 * 
 * Future Maintenance:
 * - The background rotator relies on a JSON manifest ($heroImages) and custom
 *   JS (hero-image.js) for smooth transitions.
 * - The UI relies heavily on 'glass-card' CSS to maintain readability over
 *   dynamic backgrounds.
 * - Ensure 'logo-invert' filter remains for the Engine Room logo to maintain visibility.
 * ============================================================================
 */
// pages/about/overview.php
// "Mission Profile" - The Central Hub & Narrative Overview
// Merged: User's Hero Rotator + Directory Structure

$pageTitle = "Mission Profile - RaggieSoft";

// ARCHITECTURE: Fetching thematic background manifest for the immersive UI
// 1. Fetch Hero Images for the rotator via `fetch_asset_json()` (2-second fail-fast timeout)
require_once ROOT_PATH . '/includes/utils/json-reader.php';
$heroImages = fetch_asset_json('common/json/hero-images.json');

// 2. Pick Random Start Image (`array_rand` returns a random array index)
$startImage = !empty($heroImages) 
    ? $cdnBaseUrl . $heroImages[array_rand($heroImages)] 
    : $cdnBaseUrl . "/common/patterns/stars-transparent.png";

// 3. Prepare JSON for JS (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` safely escapes JSON quotes inside `data-images="..."`)
$imagesJson = htmlspecialchars(json_encode($heroImages), ENT_QUOTES, 'UTF-8');
?>
<style>
/* LOGO FIX: Force the black logo to become white */
    .logo-invert {
        filter: invert(1) grayscale(100%) brightness(200%);
    }
</style>
<!-- ARCHITECTURE: Wrapper for the dynamic background crossfade logic -->
<div class="immersive-container hero-rotator-container" data-images="<?php echo $imagesJson; ?>">
    
    <div class="hero-bg-layer hero-bg-layer-1" style="background-image: url('<?php echo $startImage; ?>');"></div>
    <div class="hero-bg-layer hero-bg-layer-2" style="background-image: url(''); opacity: 0;"></div>
    
    <div class="hero-overlay" style="background: rgba(0,0,0,0.7);"></div>

    <div class="content-wrapper container py-5">
        
        <div class="text-center mb-5">
            <img src="<?php echo $cdnBaseUrl; ?>/raggiesoft-corporate/images/logo/raggiesoft-logo.png" 
                alt="RaggieSoft" 
                class="mb-3 opacity-75 logo-white-glow"
                style="width: 80px; height: 80px; object-fit: contain;">
            <h1 class="display-3 fw-bold text-uppercase text-white text-shadow mb-3" style="font-family: 'Audiowide', cursive;">
                Mission Profile
            </h1>
            <p class="lead text-white-50 mx-auto text-shadow" style="max-width: 800px;">
                The central hub where <strong class="text-info">Original Music</strong> meets <strong class="text-warning">Creative Storytelling</strong>.
            </p>
            <div class="small text-uppercase fw-bold text-white-50 opacity-75 letter-spacing-2 mt-2">
                Norfolk, VA &bull; Est. 2008 &bull; Status: Online
            </div>
        </div>

        <div class="row g-5 justify-content-center mb-5">
            
            <div class="col-lg-5">
                <div class="card glass-card h-100 border-secondary w-100" style="--body-padding: 0; --header-padding: 0; --wa-panel-bg: transparent;">

                    <div class="card-header bg-transparent border-secondary text-warning fw-bold text-uppercase py-3">
                        <i class="ph-duotone ph-clock-counter-clockwise me-2"></i> Layer 1: The Origin
                    </div>
                    <div class="card-body p-4">
                        <div class="small text-white-50">
                            <div class="d-flex mb-2">
                                <span class="fw-bold text-warning me-3" style="min-width: 40px;">1997</span>
                                <span>Built my first websites and digital spaces.</span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="fw-bold text-warning me-3" style="min-width: 40px;">1998</span>
                                <span>Started creating desktop apps and interactive tools.</span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="fw-bold text-warning me-3" style="min-width: 40px;">2007</span>
                                <span>Started writing narrative fiction and worldbuilding.</span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="fw-bold text-warning me-3" style="min-width: 40px;">2008</span>
                                <span><strong class="text-white">RaggieSoft.com</strong> is born.</span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="fw-bold text-warning me-3" style="min-width: 40px;">2022</span>
                                <span>Expanded RaggieSoft into an interconnected creative network.</span>
                            </div>
                            <div class="d-flex">
                                <span class="fw-bold text-warning me-3" style="min-width: 40px;">2026</span>
                                <span>Launched RaggieSoft Engine Room and RaggieSoft Book Reader.</span>
                            </div>
                        </div>
                    </div>
                
</div>
            </div>

            <div class="col-lg-5">
                <div class="card glass-card h-100 border-primary w-100" style="--body-padding: 0; --header-padding: 0; --wa-panel-bg: transparent;">

                    <div class="card-header bg-transparent border-primary text-primary fw-bold text-uppercase py-3">
                        <i class="ph-duotone ph-books me-2"></i> Layer 2: Creative Imprints
                    </div>
                    <div class="card-body p-4">
                        <p class="small text-white-50">
                            An independent creative studio bringing together novels, rock operas, interactive lore, and accessible apps.
                        </p>
                        <hr class="border-primary opacity-50">
                        <ul class="list-unstyled small text-white-50 mb-0">
                            <li class="mb-1"><i class="ph-duotone ph-check text-primary me-2"></i>Ocean View Archives (Novels &amp; Stories)</li>
                            <li class="mb-1"><i class="ph-duotone ph-check text-primary me-2"></i>RaggieSoft Story Crossroads (Interactive Novels)</li>
                            <li class="mb-1"><i class="ph-duotone ph-check text-primary me-2"></i>Engine Room Records (Original Music)</li>
                            <li class="mb-1"><i class="ph-duotone ph-check text-primary me-2"></i>RaggieSoft Engine Room (Streaming &amp; Lyrics)</li>
                            <li class="mb-1"><i class="ph-duotone ph-check text-primary me-2"></i>RaggieSoft Book Reader &amp; Backstage</li>
                            <li class="mb-1"><i class="ph-duotone ph-check text-primary me-2"></i>The Uncharted Waystation (Universe Compass)</li>
                            <li><i class="ph-duotone ph-check text-primary me-2"></i>Creative Commons (CC BY-SA 4.0)</li>
                        </ul>
                    </div>
                
</div>
            </div>

        </div>

        <div class="row mb-4">
            <div class="col-12 text-center">
                <h6 class="text-uppercase text-white-50 fw-bold letter-spacing-2 border-bottom border-secondary pb-2 mb-4 d-inline-block">
                    <i class="ph-duotone ph-graph me-2"></i>Layer 3: Network Entities
                </h6>
            </div>
        </div>

        <div class="row g-4 justify-content-center mb-5">
            
            <div class="col-lg-3 col-md-6">
                <!-- ARCHITECTURE: Portal to the Studio Family -->
                <a href="/about/family" class="text-decoration-none d-block h-100">
                    <div class="card glass-card h-100 w-100 hover-lift border-info transition-all" style="--body-padding: 0; --header-padding: 0; --wa-panel-bg: transparent;">

                        <div class="card-body text-center p-4">
                            <img src="<?php echo $cdnBaseUrl; ?>/raggiesoft-lore/family/images/logos/logo-family.png" 
                                 class="rounded-circle mb-3 border border-info shadow-sm" width="60" height="60" alt="Family">
                            <h5 class="fw-bold text-white mb-2">The Family</h5>
                            <p class="small text-white-50 mb-0">Creative Studio Companions &amp; Safe People.</p>
                        </div>
                    
</div>
                </a>
            </div>

            <div class="col-lg-3 col-md-6">
                <a href="/about/stardust-engine" class="text-decoration-none d-block h-100">
                    <div class="card glass-card h-100 w-100 hover-lift border-primary transition-all" style="--body-padding: 0; --header-padding: 0; --wa-panel-bg: transparent;">

                        <div class="card-body text-center p-4">
                            <img src="<?php echo $cdnBaseUrl; ?>/engine-room-records/artists/the-stardust-engine/band-logo.png" 
                                 class="mb-3" width="60" height="60" style="object-fit: contain;" alt="Stardust">
                            <h5 class="fw-bold text-white mb-2">Stardust Engine</h5>
                            <p class="small text-white-50 mb-0">80s Synth-Rock Narrative Universe.</p>
                        </div>
                    
</div>
                </a>
            </div>

            <div class="col-lg-3 col-md-6">
                <a href="/about/aethel" class="text-decoration-none d-block h-100">
                    <div class="card glass-card h-100 w-100 hover-lift border-warning transition-all" style="--body-padding: 0; --header-padding: 0; --wa-panel-bg: transparent;">

                        <div class="card-body text-center p-4">
                            <img src="<?php echo $cdnBaseUrl; ?>/raggiesoft-books/aethel/images/logos/silver-gauntlet-of-aethel-logo.png" 
                                 class="mb-3" width="60" height="60" style="object-fit: contain;" alt="Aethel">
                            <h5 class="fw-bold text-warning mb-2">Aethel Saga</h5>
                            <p class="small text-white-50 mb-0">High Fantasy Adventure Series.</p>
                        </div>
                    
</div>
                </a>
            </div>

            <div class="col-lg-3 col-md-6">
                <a href="/about/engine-room" class="text-decoration-none d-block h-100">
                    <div class="card glass-card h-100 w-100 hover-lift border-danger transition-all" style="--body-padding: 0; --header-padding: 0; --wa-panel-bg: transparent;">

                        <div class="card-body text-center p-4">
                            <img src="<?php echo $cdnBaseUrl; ?>/engine-room-records/images/logos/engine-room-records-logo-white.png" 
                                 class="rounded-circle mb-3 border border-danger shadow-sm p-1" width="60" height="60" style="object-fit: contain;" alt="Engine Room">
                            <h5 class="fw-bold text-danger mb-2">Engine Room</h5>
                            <p class="small text-white-50 mb-0">Fictional Industrial Record Label.</p>
                        </div>
                    
</div>
                </a>
            </div>

        </div>

        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card glass-card border-secondary w-100" style="--body-padding: 0; --header-padding: 0; --wa-panel-bg: transparent;">

                    <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-around align-items-center text-center">
                        
                        <div class="mb-3 mb-md-0">
                            <h6 class="text-white fw-bold mb-1"><i class="ph-duotone ph-scales me-2"></i>Governance</h6>
                            <span class="small text-white-50">Compliance & Legal</span>
                        </div>

                        <div class="d-flex flex-wrap justify-content-center gap-3 gap-md-4">
                            <a href="https://corporate.raggiesoft.com/licensing" class="text-white-50 text-decoration-none hover-text-white transition-all">
                                <i class="ph-duotone ph-certificate me-1"></i> Licenses
                            </a>
                            <a href="/about/privacy" class="text-white-50 text-decoration-none hover-text-white transition-all">
                                <i class="ph-duotone ph-shield-check me-1"></i> Privacy
                            </a>
                            <a href="/about/terms" class="text-white-50 text-decoration-none hover-text-white transition-all">
                                <i class="ph-duotone ph-gavel me-1"></i> Terms
                            </a>
                            <a href="/in-memoriam" class="text-warning text-decoration-none hover-text-white transition-all fw-bold">
                                <i class="ph-duotone ph-shooting-star me-1"></i> Cosmic Dedication (Ad Astra)
                            </a>
                        </div>

                    </div>
                
</div>
            </div>
        </div>

    </div>
</div>

<script src="<?php echo $cdnBaseUrl; ?>/common/js/hero-image.js"></script>

<style>
    /* CRITICAL: Immersive Container Logic 
       This positions the background images absolutely behind the content.
    */
    .immersive-container {
        position: relative;
        overflow: hidden;
        width: 100%;
        background-color: #000; /* Fallback */
    }

    .hero-bg-layer {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        /* Smooth fade transition handled here */
        transition: opacity 2s ease-in-out; 
        z-index: 0;
    }

    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
        /* Gradient fade for readability */
        background: linear-gradient(to bottom, rgba(0,0,0,0.5), rgba(0,0,0,0.8));
    }

    .content-wrapper {
        position: relative;
        z-index: 2; /* Ensures content sits above the image */
    }

    /* Glass Cards */
    .glass-card {
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
    }
    
    .hover-lift:hover { 
        transform: translateY(-5px); 
        background: rgba(0, 0, 0, 0.8);
    }
    
    .hover-text-white:hover { color: #fff !important; }
    .transition-all { transition: all 0.3s ease; }
    
    .text-shadow { text-shadow: 2px 2px 4px rgba(0,0,0,0.8); }
</style>