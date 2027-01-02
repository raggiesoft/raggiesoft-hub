<?php
/**
 * @license MIT
 * ============================================================================
 * READ-ALONG TEACHING GUIDE (100-LEVEL COURSE EDITION)
 * ============================================================================
 * File: /pages/about/terms.php
 * Role: Master Terms of Service & Hybrid Licensing Agreement (`/about/terms`)
 * Route Manifest: `/data/routes/about.json` -> `"/about/terms"` (`showSidebar: true`)
 *
 * WHAT THIS FILE DOES (PLAIN-ENGLISH OVERVIEW):
 * Renders the binding Terms of Service across `raggiesoft.com`, all
 * `*.raggiesoft.com` subdomains, and `michaelpragsdale.com`. It codifies:
 *   1. Real-World Operator vs. Fictional Lore Entities: Distinguishes Michael P.
 *      Ragsdale's unincorporated real-world creative imprints (`RaggieSoft`,
 *      `RaggieSoft Media`, `Engine Room Records`, `Ocean View Archives`) from
 *      100% fictional in-universe `LLC` / `Trust` / `Corp` worldbuilding names.
 *   2. Dual Open-Culture Licensing + Anti-Hijacking Rules: MIT License for code
 *      and CC BY-SA 4.0 for creative works/128kbps web audio, strictly barring
 *      third-party Content ID claims or `QTAHP` ISRC hijacking.
 *   3. Zero Consumer Billing & Fourthwall Merchant-of-Record Separation.
 *   4. Closed Submission Policy, Fictitious Persons Disclaimer, `$0.00` Liability
 *      Cap, and Exclusive Norfolk, Virginia Venue.
 *
 * ACCESSIBILITY & AUDIT DESIGN:
 * Uses hardcoded Git-verifiable timestamps (`March 29, 2026` / `October 26, 2026`),
 * semantic `<section aria-labelledby="...">` landmarks for screen-reader rotor
 * navigation, and `rel="noopener noreferrer"` on external reference links.
 * ============================================================================
 *
 * RaggieSoft Global Terms of Service & Hybrid Licensing Agreement
 * File: pages/about/terms.php (https://raggiesoft.com/about/terms)
 * ============================================================================
 * ARCHITECTURE & LEGAL CONTEXT:
 * This page serves as the master Terms of Service and Hybrid Licensing
 * Agreement governing RaggieSoft.com and all associated subdomains and
 * properties operated by Michael P. Ragsdale:
 *   - raggiesoft.com (RaggieSoft Hub)
 *   - music.raggiesoft.com (RaggieSoft Engine Room)
 *   - books.raggiesoft.com (RaggieSoft Book Reader)
 *   - engineroom.raggiesoft.com / engineroom-records.com (Engine Room Records)
 *   - stardust.raggiesoft.com / thestardustengine.com (The Stardust Engine)
 *   - corporate.raggiesoft.com / raggiesoftmedia.com (RaggieSoft Media)
 *   - lore.raggiesoft.com, nebulae.raggiesoft.com, storetrainer.raggiesoft.com,
 *     backstage.raggiesoft.com, and michaelpragsdale.com.
 *
 * KEY PROTECTIONS FOR AN INDIVIDUAL CREATOR (NO LLC CORPORATE VEIL):
 * 1. Natural-Person Operator Disclosure: Explicitly identifies Michael P.
 *    Ragsdale (an individual residing in the Commonwealth of Virginia) as the
 *    sole real-world owner and operator, clarifies that "RaggieSoft",
 *    "RaggieSoft Media", "Engine Room Records", and "Ocean View Archives"
 *    (without "LLC") are unincorporated creative imprints/trade names, and
 *    establishes that all "LLC", "Trust", "Holdings", and "Corp" names on the
 *    network are 100% fictitious in-universe worldbuilding.
 * 2. Hardcoded Git-Verifiable Dates: Uses explicit, static Effective and Last
 *    Updated dates plus a public changelog rather than dynamic date("F Y").
 * 3. Anti-Hijacking & Content ID Prohibition: Prohibits third parties from
 *    registering CC BY-SA 4.0 audio/content in YouTube Content ID, Meta Rights
 *    Manager, DistroKid/DSP audio fingerprinting systems, or royalty societies,
 *    or misappropriating US ISRC Agency prefix QTAHP (Registrant #185611).
 * 4. Zero Direct Consumer Billing & Merchant-of-Record Separation: Clarifies
 *    that all web properties are free ($0.00) with no subscriptions, delegates
 *    all store.raggiesoft.com e-commerce liability to Fourthwall Inc. as
 *    Merchant of Record, and requires written B2B invoices for sync licenses.
 * 5. Explicit $0.00 Limitation of Liability Cap, Indemnification, Severability,
 *    and Exclusive Venue in the State and Federal Courts in Norfolk, Virginia.
 * ============================================================================
 */
?>
<?php /* Main Terms of Service Container rendered inside `<main id="main-content">` alongside `sidebar-about.php` */ ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            <!-- HEADER & HARDCODED GIT-VERIFIABLE TIMESTAMPS -->
            <div class="mb-5 text-center">
                <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle px-3 py-2 rounded-pill mb-3 fw-bold text-uppercase">
                    Master Legal Agreement &bull; Individual Creator &amp; Hybrid Licensing Terms
                </span>
                <h1 class="fw-bold mb-2">Terms of Service &amp; Licensing Agreement</h1>
                <p class="text-body-secondary mb-1">
                    <strong>Effective Date:</strong> March 29, 2026 &bull; <strong>Last Updated:</strong> January 2, 2027
                </p>
                <p class="small text-body-secondary mb-0">
                    Governing <code>raggiesoft.com</code>, all <code>*.raggiesoft.com</code> subdomains (including <code>assets.raggiesoft.com</code>), <code>raggiesoftstudio.com</code>, <code>raggiesoft.dev</code>, <code>michaelpragsdale.com</code>, and official vanity domains
                </p>
            </div>

            <div class="card bg-base-200 border border-base-300 shadow-sm mb-4 w-100">
                <div class="card-body p-4 p-lg-5">

                    <!-- 1. OPERATOR IDENTITY & ACCEPTANCE OF TERMS -->
                    <section class="mb-5" aria-labelledby="tos-operator-heading">
                        <h2 id="tos-operator-heading" class="h4 fw-bold mb-3">1. Operator Identity, Legal Capacity &amp; Acceptance of Terms</h2>
                        <p>
                            Welcome to the <strong>RaggieSoft</strong> network. By accessing, browsing, streaming audio from, downloading software or creative archives from, or otherwise using <strong>RaggieSoft.com</strong>, any <code>*.raggiesoft.com</code> subdomain (including <code>assets.raggiesoft.com</code>, <code>launcher.raggiesoft.com</code>, <code>a11y.raggiesoft.com</code>, <code>music.raggiesoft.com</code>, <code>books.raggiesoft.com</code>, <code>greatbeyond.raggiesoft.com</code>, <code>crossroads.raggiesoft.com</code>, <code>cedarrun.raggiesoft.com</code>, <code>waystation.raggiesoft.com</code>, <code>jessica.raggiesoft.com</code>, <code>updates.raggiesoft.com</code>, <code>engineroom.raggiesoft.com</code>, <code>stardust.raggiesoft.com</code>, <code>corporate.raggiesoft.com</code>, <code>lore.raggiesoft.com</code>, <code>nebulae.raggiesoft.com</code>, <code>storetrainer.raggiesoft.com</code>, and <code>backstage.raggiesoft.com</code>), <code>raggiesoftstudio.com</code>, <code>raggiesoft.dev</code>, <code>michaelpragsdale.com</code>, or any associated vanity domain (collectively, the <strong>&ldquo;Network&rdquo;</strong>), you agree to be bound by these Terms of Service (<strong>&ldquo;Terms&rdquo;</strong>). If you do not agree to every provision of these Terms, do not access or use the Network.
                        </p>
                        <div class="p-4 rounded bg-body-tertiary border border-start border-5 border-info mt-3">
                            <h3 class="h6 fw-bold text-uppercase mb-2">
                                <i class="ph-duotone ph-identification-badge me-2 text-info" aria-hidden="true"></i>Real-World Operator vs. Creative Imprints &amp; Fictional Entities
                            </h3>
                            <ul class="small text-body mb-0 d-grid gap-2">
                                <li>
                                    <strong>Sole Real-World Operator (Natural Person):</strong> The Network and all original intellectual property hosted thereon are owned, authored, produced, and operated solely by <strong>Michael P. Ragsdale</strong>, an individual residing in the Commonwealth of Virginia (<strong>&ldquo;Operator,&rdquo; &ldquo;I,&rdquo; &ldquo;me,&rdquo;</strong> or <strong>&ldquo;my&rdquo;</strong>).
                                </li>
                                <li>
                                    <strong>Unincorporated Creative Imprints:</strong> The names <strong>&ldquo;RaggieSoft,&rdquo;</strong> <strong>&ldquo;RaggieSoft Media,&rdquo;</strong> <strong>&ldquo;Engine Room Records,&rdquo;</strong> (music imprint) and <strong>&ldquo;Ocean View Archives&rdquo;</strong> (literary/book publishing imprint)—each strictly without &ldquo;LLC,&rdquo; &ldquo;Inc.,&rdquo; or &ldquo;Corp.&rdquo;—are unincorporated real-world creative brands and publishing imprints used by Michael P. Ragsdale in his individual capacity. They are not separate state-chartered corporations or limited liability companies.
                                </li>
                                <li>
                                    <strong>In-Universe &ldquo;LLC / Trust / Corp&rdquo; Names Are 100% Fiction:</strong> Any entity name across the Network containing <strong>&ldquo;LLC,&rdquo; &ldquo;Trust,&rdquo; &ldquo;Holdings,&rdquo; &ldquo;Corp,&rdquo;</strong> or <strong>&ldquo;Inc.&rdquo;</strong> (including, without limitation, <em>Engine Room Records, LLC</em>, <em>The O&rsquo;Connell Family Revocable Trust</em>, <em>The O&rsquo;Connell Family, LLC</em>, <em>Artists First Management, LLC</em>, <em>Stardust Properties, LLC</em>, <em>Stardust Blacksburg, LLC</em>, <em>Stardust Strategic Assets, LLC</em>, <em>Pacific Rim Properties, LLC</em>, <em>Jessica Miller Center, LLC</em>, <em>Aethelgard Holdings, LLC</em>, <em>OmniCorp</em>, and <em>Apex Records</em>) exists strictly as fictional worldbuilding inside our novels and rock-opera lore.
                                </li>
                            </ul>
                        </div>
                    </section>

                    <hr class="my-4 opacity-25">

                    <!-- 2. INTELLECTUAL PROPERTY, HYBRID LICENSING & ANTI-HIJACKING -->
                    <section class="mb-5" aria-labelledby="tos-ip-heading">
                        <h2 id="tos-ip-heading" class="h4 fw-bold mb-3">2. Intellectual Property, Hybrid Licensing &amp; Anti-Hijacking Rules</h2>
                        <p class="text-body-secondary">
                            Unless otherwise noted, 100% of the source code, sound recordings, musical compositions, lyrics, novels, lore dossiers, and visual artwork on the Network are owned by <strong>Michael P. Ragsdale</strong> and made available under the following dual-licensing framework:
                        </p>

                        <!-- A. MIT Code License -->
                        <div class="d-flex gap-3 mb-4 p-3 rounded bg-body-tertiary border">
                            <div class="fs-2 text-primary"><i class="ph-duotone ph-github-logo" aria-hidden="true"></i></div>
                            <div>
                                <h3 class="h5 fw-bold mb-1">A. Source Code &amp; Software Applications: MIT License</h3>
                                <p class="small text-body-secondary mb-0">
                                    All software and web applications published by Michael P. Ragsdale on this Network are licensed under the <a href="https://opensource.org/licenses/MIT" target="_blank" rel="noopener noreferrer"><strong>MIT License</strong></a>. You are free to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the software, provided that the original copyright notice (<code>Copyright &copy; 2008&ndash;<?php echo date("Y"); ?> Michael P. Ragsdale / RaggieSoft Media</code>) and permission notice are included in all copies or substantial portions of the software.
                                </p>
                            </div>
                        </div>

                        <!-- B. Two-Tier Creative & Audio Licensing (CC BY-SA 4.0 Community vs. Collector Studio Masters) -->
                        <div class="d-flex gap-3 mb-4 p-3 rounded bg-body-tertiary border">
                            <div class="fs-2 text-success"><i class="ph-duotone ph-copyright" aria-hidden="true"></i></div>
                            <div>
                                <h3 class="h5 fw-bold mb-1">B. Two-Tier Creative &amp; Audio Licensing (CC BY-SA 4.0 Community Edition vs. Collector Studio Masters)</h3>
                                <p class="small text-body-secondary mb-2">
                                    Inspired by Nine Inch Nails&rsquo; <em>Ghosts I&ndash;IV</em> open-sharing model, creative works and audio releases across the Network are governed by four distinct licensing tiers:
                                </p>
                                <ol class="small text-body-secondary mb-0">
                                    <li class="mb-1"><strong>Tier A &mdash; CC BY-SA 4.0 Open Community Tier (Novels, Lyrics, Prompts &amp; 128 kbps MP3s):</strong> Literary novels, lore dossiers, human-authored song lyrics, liner notes, <code>/suno-prompts/</code> recreation sheets, and <strong>128 kbps MP3</strong> Community Edition streams and <code>*-free-archive.zip</code> downloads (<code>web-mp3/</code>) are licensed under the <a href="https://creativecommons.org/licenses/by-sa/4.0/" target="_blank" rel="noopener noreferrer"><strong>Creative Commons Attribution-ShareAlike 4.0 International License (CC BY-SA 4.0)</strong></a>. You may share, copy, redistribute, remix, and adapt Tier A works freely, provided you credit <strong>Michael P. Ragsdale / Engine Room Records / Ocean View Archives</strong>, link to the license, indicate if changes were made, and distribute derivative works under <strong>CC BY-SA 4.0</strong> without technological or legal restrictions.</li>
                                    <li class="mb-1"><strong>Tier B &mdash; All Rights Reserved Collector Studio Masters &amp; Story Cinema&trade; (Personal Use Only):</strong> All higher-bitrate and lossless studio audio encodings (<strong>320 kbps MP3, LAME V0 MP3, Vorbis Q9 OGG, Apple Lossless ALAC .m4a, Lossless FLAC, and Broadcast Wave Studio Master WAV</strong>), all paid Collector Vault archives, and all <strong>Story Cinema&trade;</strong> presentations, VHS/35mm editions, and visual scene plates are <strong>Copyright &copy; Michael P. Ragsdale (Engine Room Records) &mdash; All Rights Reserved</strong>. Purchasing a Collector unlock on <code>store.raggiesoft.com</code> or via Apple App Store In-App Purchases grants a permanent personal-use collector license; public redistribution, mirroring, torrenting, or file-sharing of Tier B audio masters or Story Cinema&trade; visuals is strictly prohibited.</li>
                                    <li class="mb-1"><strong>External DSP Consumer Streaming Tier:</strong> When streaming Engine Room Records releases on external Digital Service Providers (Spotify, Apple Music, Amazon Music, YouTube Music, Pandora, or Qobuz), playback is governed by that platform&rsquo;s standard consumer streaming terms.</li>
                                    <li><strong>Direct B2B Commercial Synchronization Waiver:</strong> Enterprises, filmmakers, game studios, podcasters, or broadcasters requiring high-resolution studio masters or an exemption from CC BY-SA 4.0&rsquo;s ShareAlike condition must obtain a signed, non-exclusive commercial synchronization license directly from Michael P. Ragsdale via <a href="https://corporate.raggiesoft.com/licensing/commercial">RaggieSoft Media Commercial Licensing</a>.</li>
                                </ol>
                            </div>
                        </div>

                        <!-- C. Anti-Hijacking, Content ID & ISRC Protection -->
                        <div class="p-4 rounded bg-body-tertiary border border-start border-5 border-danger">
                            <h3 class="h6 fw-bold text-uppercase text-danger mb-2">
                                <i class="ph-duotone ph-shield-warning me-2" aria-hidden="true"></i>C. Strict Prohibition on Content ID Registration, Audio Fingerprinting &amp; ISRC Hijacking
                            </h3>
                            <p class="small text-body mb-2">
                                Section 3(a)(4) of the <strong>CC BY-SA 4.0</strong> license strictly forbids any licensee from applying legal terms or effective technological measures that restrict others from exercising the rights granted by the license. Accordingly, <strong>you are strictly prohibited from</strong>:
                            </p>
                            <ul class="small text-body mb-0 d-grid gap-1">
                                <li><strong>No Automated Content ID / Fingerprinting Claims:</strong> Uploading, submitting, or registering any RaggieSoft or Engine Room Records sound recording, melody, stem, or derivative work into <strong>YouTube Content ID</strong>, <strong>Meta Rights Manager</strong>, <strong>TikTok Commercial Music Library / Audible Magic</strong>, <strong>DistroKid / TuneCore / CD Baby audio fingerprinting</strong>, or any automated copyright enforcement system that flags, mutes, blocks, or diverts monetization from Michael P. Ragsdale or other lawful CC BY-SA 4.0 users.</li>
                                <li><strong>No Unauthorized DSP Distribution or PRO Registration:</strong> Re-uploading Engine Room Records tracks to commercial streaming services (Spotify, Apple Music, Amazon Music, Tidal, Deezer, etc.) or registering them with Performing Rights Organizations (ASCAP, BMI, SESAC), The Mechanical Licensing Collective (MLC), or SoundExchange. <strong>DistroKid</strong> is the sole authorized distributor permitted to deliver Engine Room Records catalogs to commercial DSPs on behalf of Michael P. Ragsdale.</li>
                                <li><strong>Protection of Official US ISRC Agency Prefix (<code>QTAHP</code>):</strong> The International Standard Recording Code prefix <strong><code>QTAHP</code></strong> (allocated by the US ISRC Agency to Registrant <strong>Michael Ragsdale, ID #185611</strong>) and all legacy distributor ISRCs (<code>QZW...</code>, <code>QZR...</code>, <code>QTA7V...</code>, <code>QTAEZ...</code>) listed at <a href="https://engineroom.raggiesoft.com/isrc">engineroom.raggiesoft.com/isrc</a> identify Michael P. Ragsdale&rsquo;s master recordings exclusively. Minting a conflicting ISRC for an unmodified Engine Room Records recording or falsifying <code>QTAHP</code> metadata is a material breach of these Terms and federal law.</li>
                                <li><strong>No Impersonation or Trademark Passing-Off:</strong> CC BY-SA 4.0 does not grant you any trademark rights or permission to impersonate Michael P. Ragsdale, RaggieSoft, RaggieSoft Media, Engine Room Records, Ocean View Archives, or any roster artist persona (including <em>The Stardust Engine</em>, <em>Fractured Prisms</em>, <em>The Paper Wall</em>, <em>Crimson Node</em>, <em>Firelight</em>, <em>The Arctic Symphony Project</em>, <em>Mana Canvas</em>, or <em>The Hoshizora Ensemble</em>), nor to imply that Michael P. Ragsdale endorses your derivative use.</li>
                            </ul>
                        </div>
                    </section>

                    <hr class="my-4 opacity-25">

                    <!-- 3. BILLING, FOURTHWALL MERCHANT OF RECORD & B2B SYNC -->
                    <section class="mb-5" aria-labelledby="tos-billing-heading">
                        <h2 id="tos-billing-heading" class="h4 fw-bold mb-3">3. Zero Consumer Billing, E-Commerce (Fourthwall Merchant of Record) &amp; B2B Sync</h2>

                        <div class="p-4 rounded bg-body-tertiary border border-start border-5 border-primary mb-3">
                            <h3 class="h6 fw-bold mb-2">
                                <i class="ph-duotone ph-check-circle me-2 text-primary" aria-hidden="true"></i>A. 100% Free Public Web Properties (Zero Subscriptions or Direct Consumer Billing)
                            </h3>
                            <p class="small text-body mb-0">
                                Accessing <code>raggiesoft.com</code>, streaming or downloading 128kbps MP3 archives on <code>music.raggiesoft.com</code>, reading novels on <code>books.raggiesoft.com</code>, and downloading software on <code>storetrainer.raggiesoft.com</code> are provided <strong>free of charge ($0.00)</strong>. Michael P. Ragsdale does not offer paid consumer memberships, recurring subscriptions, or user billing accounts on these websites, and never collects credit card or banking credentials on RaggieSoft servers.
                            </p>
                        </div>

                        <div class="d-flex gap-3 mb-3 p-4 rounded bg-body-tertiary border border-start border-5 border-primary">
                            <div class="fs-2 text-primary"><i class="ph-duotone ph-shopping-cart" aria-hidden="true"></i></div>
                            <div>
                                <h3 class="h6 fw-bold mb-2">B. Third-Party Merchants of Record (Fourthwall Inc. &amp; Apple Inc.)</h3>
                                <p class="small text-body mb-2">
                                    All physical merchandise and Collector Studio Master digital album vaults purchased through <code>store.raggiesoft.com</code> are processed, fulfilled, and supported exclusively by <strong>Fourthwall Inc.</strong>, acting as the legal <strong>Merchant of Record</strong>. Optional native In-App Purchases and Subscriptions inside Apple App Store releases are processed directly by <strong>Apple Inc.</strong> under Apple Media Services Terms.
                                </p>
                                <p class="small text-body mb-3">
                                    Payment processing, tax/VAT collection, shipping, order cancellations, returns, and refunds are governed solely by the respective Merchant of Record&rsquo;s Terms of Service and Return Policy. <strong>Michael P. Ragsdale never collects consumer payment card details on RaggieSoft servers and assumes no personal financial or legal liability for Fourthwall payment processing, shipping delays, lost packages, or manufacturing defects.</strong>
                                </p>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="https://store.raggiesoft.com/pages/terms-of-service" class="btn btn-primary btn-outline btn-sm" target="_blank" rel="noopener noreferrer">Fourthwall Terms of Service ↗</a>
                                    <a href="https://store.raggiesoft.com/pages/returns-faq" class="btn btn-primary btn-outline btn-sm" target="_blank" rel="noopener noreferrer">Returns &amp; Refund Policy ↗</a>
                                    <a href="https://store.raggiesoft.com/contact" class="btn btn-primary btn-outline btn-sm" target="_blank" rel="noopener noreferrer">Fourthwall Store Support ↗</a>
                                </div>
                            </div>
                        </div>

                        <div class="p-3 rounded bg-body-tertiary border">
                            <h3 class="h6 fw-bold mb-1">C. Direct B2B Commercial Synchronization Invoices</h3>
                            <p class="small text-body-secondary mb-0">
                                Any custom B2B commercial synchronization license cleared directly with Michael P. Ragsdale via <a href="https://corporate.raggiesoft.com/licensing/commercial">corporate.raggiesoft.com/licensing/commercial</a> is governed by a separate, mutually executed written license agreement and flat-fee invoice. No commercial synchronization waiver is valid unless signed in writing by Michael P. Ragsdale.
                            </p>
                        </div>
                    </section>

                    <hr class="my-4 opacity-25">

                    <!-- 4. CLOSED SUBMISSION POLICY & SCAM WARNING -->
                    <section class="mb-5" aria-labelledby="tos-closed-heading">
                        <h2 id="tos-closed-heading" class="h4 fw-bold mb-3">4. Closed Submission Policy &amp; Single-Person Employment Notice</h2>
                        <ul class="small text-body d-grid gap-2 mb-0">
                            <li>
                                <strong>No Unsolicited Demos or Creative Submissions:</strong> Engine Room Records, Ocean View Archives, and RaggieSoft Media operate as a closed, single-creator studio. I do not sign external recording artists, accept manuscripts, or review unsolicited demos, lyrics, or pitches. Any unsolicited material sent to any RaggieSoft or Engine Room Records email address is automatically deleted unread at the mail transport layer. Transmitting unsolicited material creates no confidential, fiduciary, or implied-in-fact contractual relationship and does not restrict Michael P. Ragsdale from creating or publishing similar works independently.
                            </li>
                            <li>
                                <strong>Single-Person Operation (Not Hiring):</strong> RaggieSoft Media is operated solely by Michael P. Ragsdale and does not employ third-party recruiters, issue employment contracts via messaging apps, or request money/equipment deposits from job applicants. See our <a href="https://corporate.raggiesoft.com/careers">Official Careers &amp; Scam Warning Notice</a>.
                            </li>
                        </ul>
                    </section>

                    <hr class="my-4 opacity-25">

                    <!-- 5. WORK OF FICTION & FICTITIOUS ENTITIES DISCLAIMER -->
                    <section class="mb-5" aria-labelledby="tos-fiction-heading">
                        <h2 id="tos-fiction-heading" class="h4 fw-bold mb-3">5. Work of Fiction, Dual Timelines &amp; Fictitious Entities Disclaimer</h2>
                        <div class="d-flex gap-3 p-4 rounded bg-body-tertiary border border-start border-5 border-warning">
                            <div class="fs-2 text-warning"><i class="ph-duotone ph-mask-happy" aria-hidden="true"></i></div>
                            <div>
                                <h3 class="h6 fw-bold mb-2">All Narrative Characters, Bands, Universities, Corporations &amp; Events Are Fictitious</h3>
                                <p class="small text-body mb-2">
                                    Unless explicitly identified as part of Michael P. Ragsdale&rsquo;s real-world engineering resume and professional portfolio on <code>michaelpragsdale.com</code>, all narrative characters (including Ryan, Cassidy, and Holly O&rsquo;Connell, Evan and Tyler Wright, Jordan Fuller, Aubrie Jean Sinclair, and all novel casts), bands, biographies, universities (including <strong>Commonwealth Polytechnic Institute / CPI</strong>, <strong>The Forgers</strong>, <strong>The Ironheads</strong>, <strong>The Crucible</strong>, <strong>Virginia Dominion University / VDU</strong>, <strong>Piedmont Virginia University / PVU</strong>, and <strong>Monongahela State University / MSU</strong>), corporations (including <strong>OmniCorp</strong>, <strong>Apex Records</strong>, <strong>Prairie Coachworks</strong>, <strong>Sainte-Claire</strong>, and all in-universe <code>LLC</code> / <code>Trust</code> entities), transit agencies (<strong>Blue Ridge Transit</strong>), in-universe legal filings, and historical timelines depicted across the Network are works of creative fiction. Any resemblance to actual persons (living or dead), real-world businesses, academic institutions, or events is purely coincidental.
                                </p>
                                <p class="small text-body mb-0">
                                    <strong>Dual Timelines Disclosure:</strong> Historical release dates cited in album lore (such as <em>1978</em>, <em>1986</em>, <em>1987</em>, or <em>2016</em>) represent fictional in-universe narrative eras. All sound recordings in the Engine Room Records catalog were produced in the real world in <strong>2026</strong> by Michael P. Ragsdale combining 100% human-authored lyrics, vocal arrangements, and studio mastering with commercial generative audio synthesis under paid commercial license.
                                </p>
                            </div>
                        </div>
                    </section>

                    <hr class="my-4 opacity-25">

                    <!-- 6. DISCLAIMER OF WARRANTIES, LIMITATION OF LIABILITY & INDEMNIFICATION -->
                    <section class="mb-5" aria-labelledby="tos-liability-heading">
                        <h2 id="tos-liability-heading" class="h4 fw-bold mb-3">6. Disclaimer of Warranties, Limitation of Personal Liability &amp; Indemnification</h2>

                        <div class="p-4 rounded bg-body-tertiary border mb-3">
                            <p class="text-uppercase small fw-bold text-danger mb-2">A. &ldquo;AS IS&rdquo; &amp; &ldquo;AS AVAILABLE&rdquo; Warranty Disclaimer</p>
                            <p class="small text-body mb-0">
                                THE NETWORK, ALL WEBSITES, AUDIO STREAMS, DOWNLOADABLE ARCHIVES, NARRATIVE CONTENT, SOURCE CODE, AND LEGACY DESKTOP UTILITIES (INCLUDING <em>RAGGIESOFT STORETRAINER</em>) ARE PROVIDED STRICTLY <strong>&ldquo;AS IS&rdquo;</strong> AND <strong>&ldquo;AS AVAILABLE,&rdquo;</strong> WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED. TO THE FULLEST EXTENT PERMITTED BY APPLICABLE LAW, MICHAEL P. RAGSDALE EXPRESSLY DISCLAIMS ALL WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE, TITLE, NON-INFRINGEMENT, UPTIME, AND FREEDOM FROM COMPUTER VIRUSES OR ERRORS. YOU ASSUME ALL RISK FOR YOUR USE OF ANY CODE, SOFTWARE, OR CONTENT OBTAINED FROM THE NETWORK.
                            </p>
                        </div>

                        <div class="p-4 rounded bg-body-tertiary border mb-3">
                            <p class="text-uppercase small fw-bold text-danger mb-2">B. Explicit Cap on Individual Liability ($0.00 / Direct Amount Paid)</p>
                            <p class="small text-body mb-0">
                                TO THE MAXIMUM EXTENT PERMITTED BY THE LAWS OF THE COMMONWEALTH OF VIRGINIA AND THE UNITED STATES, IN NO EVENT SHALL <strong>MICHAEL P. RAGSDALE</strong> (OR HIS UNINCORPORATED CREATIVE IMPRINTS RAGGIESOFT, RAGGIESOFT MEDIA, ENGINE ROOM RECORDS, AND OCEAN VIEW ARCHIVES) BE LIABLE FOR ANY INDIRECT, INCIDENTAL, SPECIAL, CONSEQUENTIAL, EXEMPLARY, OR PUNITIVE DAMAGES, OR ANY LOSS OF PROFITS, REVENUE, DATA, OR GOODWILL, ARISING OUT OF OR RELATED TO YOUR ACCESS TO OR USE OF (OR INABILITY TO ACCESS OR USE) THE NETWORK OR ANY CONTENT OR SOFTWARE THEREON, REGARDLESS OF THE THEORY OF LIABILITY (CONTRACT, TORT, NEGLIGENCE, STRICT LIABILITY, OR OTHERWISE), EVEN IF ADVISED OF THE POSSIBILITY OF SUCH DAMAGES. <strong>IN ALL EVENTS, MICHAEL P. RAGSDALE&rsquo;S TOTAL CUMULATIVE PERSONAL LIABILITY FOR ALL CLAIMS ARISING OUT OF OR RELATING TO THESE TERMS OR THE NETWORK SHALL NOT EXCEED THE GREATER OF: (1) THE TOTAL AMOUNT OF FEES YOU PAID DIRECTLY TO MICHAEL P. RAGSDALE IN THE TWELVE (12) MONTHS IMMEDIATELY PRECEDING THE EVENT GIVING RISE TO LIABILITY (EXCLUDING ANY SUMS PAID TO THIRD-PARTY MERCHANTS OF RECORD SUCH AS FOURTHWALL OR EXTERNAL STREAMING PLATFORMS), OR (2) ZERO U.S. DOLLARS ($0.00).</strong>
                            </p>
                        </div>

                        <div class="p-3 rounded bg-body-tertiary border">
                            <h3 class="h6 fw-bold mb-1">C. Indemnification</h3>
                            <p class="small text-body-secondary mb-0">
                                You agree to defend, indemnify, and hold harmless <strong>Michael P. Ragsdale</strong> from and against any and all third-party claims, demands, actions, damages, losses, liabilities, judgments, settlements, costs, and expenses (including reasonable attorneys&rsquo; fees) arising out of or relating to: (i) your breach of these Terms; (ii) your violation of the attribution, ShareAlike, or non-restriction requirements of the CC BY-SA 4.0 or MIT licenses; or (iii) your unauthorized registration or claiming of any Network audio, composition, or content in any automated Content ID, audio fingerprinting, or royalty collection system.
                            </p>
                        </div>
                    </section>

                    <hr class="my-4 opacity-25">

                    <!-- 7. GOVERNING LAW, VENUE, SEVERABILITY & REVISION HISTORY -->
                    <section aria-labelledby="tos-law-heading">
                        <h2 id="tos-law-heading" class="h4 fw-bold mb-3">7. Governing Law, Exclusive Norfolk Venue, Severability &amp; Revision Ledger</h2>
                        <ul class="small text-body d-grid gap-2 mb-4">
                            <li>
                                <strong>Governing Law &amp; Exclusive Venue:</strong> These Terms and any dispute or claim arising out of or related to them or the Network shall be governed by and construed in accordance with the internal laws of the <strong>Commonwealth of Virginia</strong> and applicable federal laws of the United States of America, without giving effect to any choice-of-law or conflict-of-law rule. Any legal suit, action, or proceeding arising out of or related to these Terms or the Network shall be instituted exclusively in the <strong>state courts of the Commonwealth of Virginia located in the City of Norfolk, Virginia, or the United States District Court for the Eastern District of Virginia (Norfolk Division)</strong>, and you irrevocably submit to the personal jurisdiction and venue of such courts.
                            </li>
                            <li>
                                <strong>Severability &amp; Waiver:</strong> If any provision of these Terms is held by a court of competent jurisdiction to be invalid, illegal, or unenforceable, that provision shall be modified to the minimum extent necessary to make it enforceable, and the remaining provisions of these Terms shall continue in full force and effect. No waiver of any term shall be deemed a further or continuing waiver of such term or any other term.
                            </li>
                            <li>
                                <strong>Updates to These Terms:</strong> When material updates are made to these Terms, the hardcoded <strong>Last Updated</strong> date at the top of this page and the public revision ledger below are updated in our public Git repository. Continued use of the Network following a posted update constitutes acceptance of the revised Terms.
                            </li>
                        </ul>

                        <div class="p-3 rounded bg-body-tertiary border small">
                            <strong class="d-block mb-1 text-uppercase font-monospace">Public Revision &amp; Audit Ledger</strong>
                            <ul class="mb-0 text-body-secondary">
                                <li><strong>January 2, 2027:</strong> Formalized the Two-Tier <em>Ghosts</em>-style Creative &amp; Audio Licensing boundary: <strong>128 kbps MP3 Community Editions</strong> (<code>web-mp3/</code>), novels, human-authored lyrics, and <code>/suno-prompts/</code> sheets remain open under <strong>CC BY-SA 4.0</strong>, while higher-bitrate and lossless Collector Studio Masters (<strong>320 kbps MP3, V0 MP3, Q9 OGG, Apple Lossless ALAC, Lossless FLAC, and BWF Studio Master WAV</strong>) and <strong>Story Cinema&trade;</strong> presentations are governed by an <strong>All Rights Reserved Personal-Use Collector License</strong> via Fourthwall Inc. and Apple Inc. StoreKit 2.</li>
                                <li><strong>November 25, 2026:</strong> Added explicit Network domain coverage for <code>raggiesoftstudio.com</code>, <code>raggiesoft.dev</code>, <code>assets.raggiesoft.com</code>, <code>launcher.raggiesoft.com</code>, <code>a11y.raggiesoft.com</code>, <code>crossroads.raggiesoft.com</code>, <code>cedarrun.raggiesoft.com</code>, <code>waystation.raggiesoft.com</code>, and <code>jessica.raggiesoft.com</code>.</li>
                                <li><strong>October 26, 2026:</strong> Standardized hardcoded effective/update dates; added explicit Natural-Person Operator disclosure (Michael P. Ragsdale vs. unincorporated imprints vs. fictional in-universe LLCs); added strict prohibition on third-party Content ID / audio fingerprinting / <code>QTAHP</code> ISRC hijacking; added explicit $0.00 / direct-payment personal liability cap, indemnification, and Eastern District of Virginia (Norfolk Division) venue clarity.</li>
                                <li><strong>March 29, 2026:</strong> Initial publication of RaggieSoft network dual-licensing Terms of Service (MIT Code License, CC BY-SA 4.0 Creative Content License, and Fourthwall Merchant of Record disclosure).</li>
                            </ul>
                        </div>
                    </section>

                </div>
            </div>

        </div>
    </div>
</div>
