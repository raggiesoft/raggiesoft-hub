<?php
/**
 * ============================================================================
 * READ-ALONG TEACHING GUIDE (100-LEVEL COURSE EDITION)
 * ============================================================================
 * File: /pages/about/ai-disclaimer/zero-budget-reality.php
 * Role: Part 3 of 4 — The Zero-Budget Solo Creator (`/about/ai-disclaimer/zero-budget-reality`)
 * Route Manifest: `/data/routes/about.json` -> `"/about/ai-disclaimer/zero-budget-reality"`
 *
 * WHAT THIS FILE DOES (PLAIN-ENGLISH OVERVIEW):
 * Explains the real-world economics of a working-class solo creator and why
 * the "just hire writers, illustrators, session musicians, and developers!"
 * demand rests on a false premise:
 *   1. A $0 budget hires zero contractors either way—the true alternative to
 *      modern tools wasn't paid freelance gigs, it was silence (citing empirical
 *      economic research on the early-2000s "1 download = 1 lost retail CD sale"
 *      substitution fallacy).
 *   2. Zero real-artist prompt triggers + 100% free open-culture distribution
 *      (CC BY-SA 4.0 & MIT License) with no paywalls or ads.
 *   3. One-click copyable Standard Reply + numbered "Sources & Open-License
 *      References" bibliography (`#sources`).
 *
 * INPUTS:
 * - `ROOT_PATH` from `amanda/elara.php`.
 *
 * OUTPUT PRODUCED:
 * - Semantic Light/Dark accessible article view, copyable standard reply, and
 *   cited economic & open-license references.
 * ============================================================================
 */

/* Copyable Standard Reply stored via PHP NOWDOC (`<<<'REPLY'`) so literal `$0`
 * never triggers variable interpolation or escape-character bleed: */
$zeroBudgetReply = <<<'REPLY'
Thanks for chiming in. To save us both time, here is the honest math behind my work.

I am one working-class solo creator with a $0 studio budget—not a media conglomerate laying off staff to pad quarterly margins. Telling me to "hire a writer, an illustrator, session musicians, and a dev team" assumes there was a pile of money sitting on my desk that I chose not to spend. A $0 budget hires zero people either way.

Without modern AI tools alongside my own writing and software engineering, nobody was getting a freelance check from me—these books, albums, and desktop apps simply never would have existed outside my head. Instead, they do exist, I never prompt real artist or band names, and I publish my stories, lyrics, and 128 kbps MP3 music editions completely free without ads under Creative Commons (CC BY-SA 4.0) and my code under the MIT License.

Creative worlds shouldn't be gated behind personal wealth, a record label, or a corporate budget. If AI-assisted projects aren't your thing, pass mine by—no hard feelings, and I wish you well.

https://raggiesoft.com/about/ai-disclaimer/zero-budget-reality
REPLY;
?>
<div class="container py-4 ai-suite-shell">
    <div class="row justify-content-center">
        <div class="col-lg-11">

            <?php /* 1. Header */ ?>
            <div class="text-center mb-4">
                <p class="small text-uppercase fw-bold text-primary mb-1" style="letter-spacing: 0.08em;">
                    AI &amp; The Creative Process &bull; Part 3 of 4
                </p>
                <h1 class="fw-bold display-5 mb-3 text-body-emphasis">The Zero-Budget Solo Creator</h1>
                <p class="lead text-body-secondary mx-auto" style="max-width: 760px;">
                    Why &ldquo;just hire a band, illustrators, editors, and developers&rdquo; mistakes a working-class solo studio for a corporation&mdash;and why a $0 budget displaces nobody.
                </p>
            </div>

            <?php /* 2. Shared 4-Tab AI Suite Navigation Bar */ ?>
            <?php include ROOT_PATH . '/includes/components/navigation/ai-disclaimer-subnav.php'; ?>

            <?php /* 3. The False Counterfactual (with inline citation to empirical music-economics research) */ ?>
            <div class="row g-4 mb-5">
                <div class="col-md-6 d-flex">
                    <div class="card bg-base-200 border border-base-300 shadow-sm h-100 w-100">
                        <div class="card-body p-4">
                            <div class="text-uppercase small fw-bold text-warning mb-2">
                                <i class="ph-duotone ph-calculator me-1" aria-hidden="true"></i>The &ldquo;Lost Hire&rdquo; Myth
                            </div>
                            <h2 class="h4 fw-bold text-body-emphasis mb-3">A $0 Budget Hires Zero People Either Way</h2>
                            <p class="text-body-secondary mb-3">
                                In the early 2000s, major record labels famously claimed that every free song download equaled a lost $18 retail CD sale&mdash;assuming the listener had unlimited cash and would have bought every album at full price otherwise, an assumption empirical economists repeatedly debunked.<sup class="ai-cite-sup"><a href="#source-1" id="cite-ref-1" class="ai-cite-ref" aria-label="Jump to source 1">[1]</a></sup>
                            </p>
                            <p class="text-body-secondary mb-0">
                                Telling an independent creator with no outside budget to <em>&ldquo;hire studio musicians, vocalists, audio engineers, cover artists, editors, and programmers&rdquo;</em> makes the exact same substitution error. Commissioning dozens of albums, full-length novels, and multi-platform apps commercially would cost hundreds of thousands of dollars that simply do not exist here.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 d-flex">
                    <div class="card bg-base-200 border border-base-300 shadow-sm h-100 w-100">
                        <div class="card-body p-4">
                            <div class="text-uppercase small fw-bold text-success mb-2">
                                <i class="ph-duotone ph-books me-1" aria-hidden="true"></i>The Real Alternative
                            </div>
                            <h2 class="h4 fw-bold text-body-emphasis mb-3">Existence vs. Silence</h2>
                            <p class="text-body-secondary mb-3">
                                Without modern tools acting as a force multiplier alongside one person&rsquo;s writing, editing, and programming, the alternative was never <em>&ldquo;fifteen freelancers get paid.&rdquo;</em> The real alternative was that <strong>none of these stories, songs, or tools ever got to exist outside one person&rsquo;s head.</strong>
                            </p>
                            <p class="text-body-secondary mb-0">
                                Building an ambitious world shouldn&rsquo;t require independent wealth, a major-label advance, or venture funding. Lowering barriers so working-class and neurodivergent solo builders can bring whole worlds to life adds to culture rather than subtracting from anyone.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <?php /* 4. Open Culture & Ethical Boundaries */ ?>
            <div class="card bg-base-200 border border-base-300 shadow-sm mb-5">
                <div class="card-body p-4 p-lg-5">
                    <h2 class="h4 fw-bold text-body-emphasis mb-3">
                        <i class="ph-duotone ph-scales text-primary me-2" aria-hidden="true"></i>Shared Freely Without Paywalls (CC BY-SA 4.0 &amp; MIT)
                    </h2>
                    <p class="text-body-secondary mb-3">
                        Critics often lump solo hobbyists and open-source creators together with corporations replacing paid departments or impersonating living artists. At RaggieSoft, two lines are absolute:
                    </p>
                    <ul class="text-body-secondary mb-0">
                        <li class="mb-2"><strong>Zero Impersonation:</strong> We never prompt real artist names, real band names, or copyrighted song titles, and every character and band across RaggieSoft is an original work of fiction.</li>
                        <li>
                            <strong>Free Community Access:</strong> Every novel on <a href="https://books.raggiesoft.com" class="ai-suite-inline-link">RaggieSoft Book Reader</a>, every interactive story on <a href="https://crossroads.raggiesoft.com" class="ai-suite-inline-link">Story Crossroads</a>, every 128 kbps MP3 Community Edition album in <a href="https://music.raggiesoft.com" class="ai-suite-inline-link">RaggieSoft Engine Room</a>, and every desktop app on <a href="https://launcher.raggiesoft.com" class="ai-suite-inline-link">RaggieSoft Launcher</a> is free to read, stream, and share under <a href="https://corporate.raggiesoft.com/licensing" class="ai-suite-inline-link">Creative Commons (CC BY-SA 4.0) and MIT open licenses</a>.<sup class="ai-cite-sup"><a href="#source-2" id="cite-ref-2" class="ai-cite-ref" aria-label="Jump to source 2">[2]</a></sup><sup class="ai-cite-sup"><a href="#source-3" id="cite-ref-3" class="ai-cite-ref" aria-label="Jump to source 3">[3]</a></sup>
                        </li>
                    </ul>
                </div>
            </div>

            <?php /* 5. Copyable Standard Reply */ ?>
            <section id="standard-reply" aria-labelledby="budget-reply-heading" class="mb-5">
                <div class="card bg-base-200 border border-primary shadow-sm">
                    <div class="card-body p-4 p-lg-5">
                        <p class="small text-uppercase fw-bold text-primary mb-1" style="letter-spacing: 0.08em;">
                            Standing Studio Reply &bull; Copy &amp; Share
                        </p>
                        <h2 id="budget-reply-heading" class="h4 fw-bold text-body-emphasis mb-3">
                            Standard Reply to &ldquo;Hire Real Artists / Musicians / Writers&rdquo; Comments
                        </h2>
                        <blockquote id="reply-zero-budget" class="ai-reply-quote p-3 p-md-4 rounded-3 mb-3"><?php echo htmlspecialchars($zeroBudgetReply, ENT_QUOTES, 'UTF-8'); ?></blockquote>
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <button type="button" class="btn btn-primary btn-sm rounded-full fw-bold px-3" data-copy-target="reply-zero-budget" data-copy-status="status-zero-budget">
                                <i class="ph-duotone ph-copy me-1" aria-hidden="true"></i>Copy Standard Reply
                            </button>
                            <span id="status-zero-budget" class="small ai-copy-status" role="status" aria-live="polite"></span>
                        </div>
                    </div>
                </div>
            </section>

            <?php /* 6. Sources & Open-License References (`#sources`) */ ?>
            <section id="sources" aria-labelledby="budget-sources-heading" class="mb-4">
                <div class="card bg-base-200 border border-base-300 shadow-sm">
                    <div class="card-body p-4 p-lg-5">
                        <p class="small text-uppercase fw-bold text-primary mb-1" style="letter-spacing: 0.08em;">
                            Economic &amp; Open-License Citations
                        </p>
                        <h2 id="budget-sources-heading" class="h4 fw-bold text-body-emphasis mb-3">
                            <i class="ph-duotone ph-books text-primary me-2" aria-hidden="true"></i>Sources &amp; Open-License References
                        </h2>
                        <ol class="ai-sources-list small text-body-secondary">
                            <li id="source-1">
                                <strong class="text-body-emphasis">Oberholzer-Gee, Felix, &amp; Koleman Strumpf (2007).</strong>
                                <em>&ldquo;The Effect of File Sharing on Record Sales: An Empirical Analysis,&rdquo;</em>
                                Journal of Political Economy, Vol. 115, No. 1 (February 2007), pp. 1&ndash;42 (University of Chicago Press).
                                <span class="d-block mt-1">
                                    Landmark empirical study showing that unpaid digital downloads did not substitute 1-for-1 for full-price retail CD sales because listeners without the budget for $18 retail albums were not displaced retail buyers.
                                    <a href="https://doi.org/10.1086/511995" class="ai-suite-inline-link ms-1" target="_blank" rel="noopener noreferrer">University of Chicago Press (DOI: 10.1086/511995) &#8599;</a>
                                    <a href="#cite-ref-1" class="ai-cite-backlink" aria-label="Back to text for source 1">&#8617; Back to text</a>
                                </span>
                            </li>
                            <li id="source-2">
                                <strong class="text-body-emphasis">Creative Commons Corporation (2013).</strong>
                                <em>Attribution-ShareAlike 4.0 International Public License (CC BY-SA 4.0).</em>
                                <span class="d-block mt-1">
                                    Open-culture public license permitting free reading, sharing, and adaptation with attribution under identical share-alike terms across RaggieSoft narratives and music.
                                    <a href="https://creativecommons.org/licenses/by-sa/4.0/" class="ai-suite-inline-link ms-1" target="_blank" rel="noopener noreferrer">Creative Commons License Deed &#8599;</a>
                                    <a href="#cite-ref-2" class="ai-cite-backlink" aria-label="Back to text for source 2">&#8617; Back to text</a>
                                </span>
                            </li>
                            <li id="source-3">
                                <strong class="text-body-emphasis">Open Source Initiative.</strong>
                                <em>The MIT License (MIT).</em>
                                <span class="d-block mt-1">
                                    Permissive open-source software license governing RaggieSoft source code repositories.
                                    <a href="https://opensource.org/license/mit" class="ai-suite-inline-link ms-1" target="_blank" rel="noopener noreferrer">Open Source Initiative &#8599;</a>
                                    <a href="#cite-ref-3" class="ai-cite-backlink" aria-label="Back to text for source 3">&#8617; Back to text</a>
                                </span>
                            </li>
                        </ol>
                    </div>
                </div>
            </section>

            <?php
            /* 7. Bottom Sequential Stepper Navigation */
            $nav = [
                'prev'     => ['url' => '/about/ai-disclaimer/craft-vs-slop', 'label' => 'Craft vs. “AI Slop”'],
                'overview' => ['url' => '/about/ai-disclaimer', 'label' => 'AI Process Hub'],
                'next'     => ['url' => '/about/ai-disclaimer/history-of-tools', 'label' => '2,400 Years of Tools'],
            ];
            include ROOT_PATH . '/includes/components/navigation/narrative-stepper.php';
            ?>

        </div>
    </div>
</div>
