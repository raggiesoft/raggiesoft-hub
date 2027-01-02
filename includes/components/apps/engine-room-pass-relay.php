<?php
declare(strict_types=1);

/**
 * ============================================================================
 * FILE: includes/components/apps/engine-room-pass-relay.php
 * ENDPOINT: https://raggiesoft.com/includes/components/apps/engine-room-pass-relay.php
 * LICENSE: MIT License — Copyright (c) 2026-2027 Michael P. Ragsdale (RaggieSoft)
 * ============================================================================
 * PLAIN-ENGLISH OVERVIEW FOR 100-LEVEL READERS:
 *   What is this file, and why does it exist?
 *     When a listener buys an album or subscribes to Engine Room Studio Pass
 *     inside RaggieSoft Engine Room on iPhone, iPad, Mac, or Apple TV, Apple's
 *     StoreKit 2 framework signs each transaction cryptographically (`JWS`, a
 *     JSON Web Signature backed by Apple Root CA - G3).
 *
 *     Because each Apple X.509 certificate chain is ~3 KB (and a listener who
 *     owns several albums may have 15–30 KB of signed receipts), embedding all
 *     of those raw bytes directly inside a single QR code would make the QR
 *     dots too dense for phone cameras to scan comfortably.
 *
 *     This tiny, 100% zero-database, zero-account PHP 8.5 relay solves that
 *     cleanly like a "Smart TV" pairing screen:
 *       1. `POST` (from Engine Room on iPhone / iPad / Mac / Apple TV):
 *          Accepts the Apple-signed `raggiesoft-engine-room-apple-pass` JSON
 *          bundle (`<= 64 KB`), stores it strictly in the server's ephemeral
 *          OS temporary directory (`/tmp/raggiesoft-er-pass-relay/`) with a
 *          hard **5-minute (300-second) Time-To-Live (TTL)**, and returns a
 *          short 6-character human-friendly code (such as `K7P-9M2`) plus a
 *          crisp, scannable QR URL (`https://music.raggiesoft.com/settings?pass=K7P9M2`).
 *       2. `GET ?code=K7P-9M2` (from Windows `ListeningRoom.exe` or the Web PWA
 *          at `https://music.raggiesoft.com`):
 *          Fetches the matching Apple-signed pass if it is still within its
 *          5-minute window, **immediately deletes the temporary file on first
 *          pickup** (one-time use!), and hands the raw Apple JWS tokens to the
 *          client so the browser / Windows app verifies Apple's cryptographic
 *          signature locally via Web Crypto!
 *
 *   Privacy & Zero-Database Architecture Guarantees (`GEMINI.md`):
 *     - Zero SQL databases, zero user accounts, zero cookies, zero tracking.
 *     - Every unclaimed temporary file older than 300 seconds is swept and
 *       deleted automatically on every request.
 *     - Even our anti-abuse burst counter hashes the client IP with a daily
 *       rotating salt so raw IP addresses are never written to disk.
 * ============================================================================
 */

// ----------------------------------------------------------------------------
// 1. CORS (CROSS-ORIGIN RESOURCE SHARING) & SECURITY HEADERS
// ----------------------------------------------------------------------------
// Teaching note: When JavaScript running on `https://music.raggiesoft.com` or
// inside our Windows WebView2 desktop host (`https://music.raggiesoft.app`)
// calls `fetch('https://raggiesoft.com/includes/components/apps/engine-room-pass-relay.php')`,
// the browser enforces the "Same-Origin Policy": because `music.raggiesoft.com`
// and `raggiesoft.com` are different hostnames, the browser checks the server's
// `Access-Control-Allow-Origin` response header before letting JS read the reply.
$allowedOrigins = [
    'https://music.raggiesoft.com',
    'https://music.raggiesoft.app',
    'http://localhost:5173',
    'http://localhost:4173',
];

$requestOrigin = isset($_SERVER['HTTP_ORIGIN']) ? trim((string) $_SERVER['HTTP_ORIGIN']) : '';
if (in_array($requestOrigin, $allowedOrigins, true)) {
    header('Access-Control-Allow-Origin: ' . $requestOrigin);
    header('Vary: Origin');
}
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Accept');
header('Access-Control-Max-Age: 600');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// Browsers send an HTTP `OPTIONS` "preflight" check before a cross-origin `POST`
// with `Content-Type: application/json`. Returning `204 No Content` tells the
// browser it is safe to proceed with the real `POST`.
$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
if ($method === 'OPTIONS') {
    http_response_code(204);
    exit;
}

/**
 * Helper that emits a clean JSON response with an HTTP status code and exits.
 *
 * @param int                  $statusCode HTTP status (`200`, `400`, `404`, `429`, etc.)
 * @param array<string, mixed> $payload    Associative array serialized to JSON
 */
function respondJson(int $statusCode, array $payload): never
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

// ----------------------------------------------------------------------------
// 2. EPHEMERAL `/tmp` DIRECTORY SETUP & 5-MINUTE GARBAGE COLLECTION
// ----------------------------------------------------------------------------
// `sys_get_temp_dir()` returns the operating system's temporary folder (`/tmp`
// on Ubuntu Linux). Setting directory mode `0700` restricts read/write access
// strictly to the `www-data` PHP-FPM process user.
const RELAY_TTL_SECONDS = 300;       // 5 minutes maximum lifetime
const MAX_PASS_BYTES    = 65536;     // 64 KB hard ceiling per pass bundle
const MAX_MINTS_PER_5M  = 15;        // Per-client burst cap preventing `/tmp` spam
// 32-character human-friendly alphabet omitting `0`, `O`, `1`, and `I` so codes
// typed off an iPhone or Apple TV screen onto a Windows keyboard never misread!
const PAIRING_ALPHABET  = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

$relayDir = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'raggiesoft-er-pass-relay';
if (!is_dir($relayDir)) {
    @mkdir($relayDir, 0700, true);
}
if (!is_dir($relayDir) || !is_writable($relayDir)) {
    respondJson(500, [
        'ok'    => false,
        'error' => 'Temporary pairing relay storage is unavailable right now. Please use the Engine Room Pass file instead.',
    ]);
}

// Sweep any expired pairing slots (`slot-*.json`) or rate-limit counters (`rl-*.json`)
// older than `RELAY_TTL_SECONDS` (300s) so `/tmp` stays completely clean automatically.
$now = time();
$existingFiles = @scandir($relayDir);
if (is_array($existingFiles)) {
    foreach ($existingFiles as $entry) {
        if ($entry === '.' || $entry === '..') {
            continue;
        }
        $fullPath = $relayDir . DIRECTORY_SEPARATOR . $entry;
        $mtime = @filemtime($fullPath);
        if ($mtime !== false && ($now - $mtime) > RELAY_TTL_SECONDS) {
            @unlink($fullPath);
        }
    }
}

// ----------------------------------------------------------------------------
// 3. ROUTE A: `POST` — MINT A 5-MINUTE 6-CHARACTER PAIRING CODE FOR AN APPLE PASS
// ----------------------------------------------------------------------------
if ($method === 'POST') {
    // 3A. Privacy-preserving burst rate limit (hashes IP + UTC date so raw IPs are never stored)
    $clientIp = (string) ($_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? 'local');
    $rateHash = substr(hash('sha256', 'rs-er-pair:' . gmdate('Y-m-d') . ':' . $clientIp), 0, 20);
    $rateFile = $relayDir . DIRECTORY_SEPARATOR . 'rl-' . $rateHash . '.json';
    $recentTimestamps = [];
    if (is_file($rateFile)) {
        $rawRate = @file_get_contents($rateFile);
        $decodedRate = is_string($rawRate) ? json_decode($rawRate, true) : null;
        if (is_array($decodedRate)) {
            foreach ($decodedRate as $ts) {
                if (is_int($ts) && ($now - $ts) < RELAY_TTL_SECONDS) {
                    $recentTimestamps[] = $ts;
                }
            }
        }
    }
    if (count($recentTimestamps) >= MAX_MINTS_PER_5M) {
        respondJson(429, [
            'ok'    => false,
            'error' => 'Too many pairing codes requested in a short window. Please wait five minutes or export an Engine Room Pass file.',
        ]);
    }

    // 3B. Read & size-cap the incoming JSON request body (`php://input`)
    $rawBody = (string) file_get_contents('php://input', false, null, 0, MAX_PASS_BYTES + 1);
    if ($rawBody === '' || strlen($rawBody) > MAX_PASS_BYTES) {
        respondJson(400, [
            'ok'    => false,
            'error' => 'Pass bundle must be non-empty JSON under 64 KB.',
        ]);
    }

    $decoded = json_decode($rawBody, true);
    if (!is_array($decoded)) {
        respondJson(400, [
            'ok'    => false,
            'error' => 'Malformed JSON payload.',
        ]);
    }

    // Allow either `{ "pass": { ... } }` or the direct pass document at root
    $passDoc = (isset($decoded['pass']) && is_array($decoded['pass'])) ? $decoded['pass'] : $decoded;
    $kind = (string) ($passDoc['kind'] ?? '');
    $schemaVersion = (int) ($passDoc['schemaVersion'] ?? 0);
    $jwsList = $passDoc['signedTransactions'] ?? null;

    if ($kind !== 'raggiesoft-engine-room-apple-pass' || $schemaVersion < 1 || !is_array($jwsList) || count($jwsList) === 0 || count($jwsList) > 200) {
        respondJson(400, [
            'ok'    => false,
            'error' => 'Payload must be a valid RaggieSoft Engine Room Apple StoreKit 2 Pass containing signedTransactions.',
        ]);
    }

    // Verify every entry in `signedTransactions` has the 3-segment RFC 7515 JWS shape (`header.payload.signature`)
    $validatedJws = [];
    foreach ($jwsList as $item) {
        if (!is_string($item) || strlen($item) < 64 || strlen($item) > 16384) {
            respondJson(400, [
                'ok'    => false,
                'error' => 'Invalid StoreKit 2 JWS entry in signedTransactions.',
            ]);
        }
        if (preg_match('/^[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+$/', $item) !== 1) {
            respondJson(400, [
                'ok'    => false,
                'error' => 'Each signedTransactions item must be a valid compact RFC 7515 JWS token.',
            ]);
        }
        $validatedJws[] = $item;
    }

    // Sanitize optional `productAlbumHints` (`productId -> ["artist/album", ...]`)
    $cleanHints = [];
    if (isset($passDoc['productAlbumHints']) && is_array($passDoc['productAlbumHints'])) {
        foreach ($passDoc['productAlbumHints'] as $prodId => $slugs) {
            if (!is_string($prodId) || strlen($prodId) > 160 || !is_array($slugs)) {
                continue;
            }
            $validSlugs = [];
            foreach ($slugs as $sl) {
                if (is_string($sl) && preg_match('/^[a-z0-9-]+\/[a-z0-9-]+$/', strtolower($sl)) === 1) {
                    $validSlugs[] = strtolower($sl);
                }
            }
            if (count($validSlugs) > 0) {
                $cleanHints[$prodId] = array_values(array_unique($validSlugs));
            }
        }
    }

    // 3C. Mint an unused 6-character pairing code using PHP's CSPRNG (`random_int`)
    $alphaLen = strlen(PAIRING_ALPHABET);
    $rawCode = '';
    $slotFile = '';
    for ($attempt = 0; $attempt < 12; $attempt++) {
        $candidate = '';
        for ($i = 0; $i < 6; $i++) {
            $candidate .= PAIRING_ALPHABET[random_int(0, $alphaLen - 1)];
        }
        $candidatePath = $relayDir . DIRECTORY_SEPARATOR . 'slot-' . $candidate . '.json';
        if (!file_exists($candidatePath)) {
            $rawCode = $candidate;
            $slotFile = $candidatePath;
            break;
        }
    }
    if ($rawCode === '' || $slotFile === '') {
        respondJson(503, [
            'ok'    => false,
            'error' => 'Could not allocate a unique pairing code. Please try again.',
        ]);
    }

    $expiresAt = $now + RELAY_TTL_SECONDS;
    $storedRecord = [
        'expiresAt' => $expiresAt,
        'pass'      => [
            'schemaVersion'      => 1,
            'kind'               => 'raggiesoft-engine-room-apple-pass',
            'app'                => 'RaggieSoft Engine Room',
            'bundleId'           => 'com.raggiesoft.EngineRoom',
            'exportedAt'         => gmdate('Y-m-d\TH:i:s\Z', $now),
            'signedTransactions' => $validatedJws,
            'productAlbumHints'  => $cleanHints,
        ],
    ];

    $tmpWrite = $slotFile . '.tmp.' . bin2hex(random_bytes(4));
    if (@file_put_contents($tmpWrite, json_encode($storedRecord, JSON_UNESCAPED_SLASHES)) === false) {
        @unlink($tmpWrite);
        respondJson(500, [
            'ok'    => false,
            'error' => 'Could not persist temporary pairing slot.',
        ]);
    }
    @chmod($tmpWrite, 0600);
    @rename($tmpWrite, $slotFile);

    // Record rate-limit timestamp
    $recentTimestamps[] = $now;
    @file_put_contents($rateFile, json_encode($recentTimestamps));
    @chmod($rateFile, 0600);

    $formattedCode = substr($rawCode, 0, 3) . '-' . substr($rawCode, 3, 3);
    respondJson(200, [
        'ok'               => true,
        'code'             => $formattedCode,
        'rawCode'          => $rawCode,
        'pairUrl'          => 'https://music.raggiesoft.com/settings?pass=' . $rawCode,
        'expiresAt'        => gmdate('Y-m-d\TH:i:s\Z', $expiresAt),
        'expiresInSeconds' => RELAY_TTL_SECONDS,
    ]);
}

// ----------------------------------------------------------------------------
// 4. ROUTE B: `GET ?code=...` — ONE-TIME CLAIM & IMMEDIATE AUTO-DELETE
// ----------------------------------------------------------------------------
if ($method === 'GET') {
    $inputCode = isset($_GET['code']) ? strtoupper((string) $_GET['code']) : '';
    // Strip hyphens and spaces so `K7P-9M2`, `k7p 9m2`, and `K7P9M2` all match cleanly
    $normalized = preg_replace('/[^A-Z0-9]/', '', $inputCode) ?? '';

    if (strlen($normalized) !== 6 || strspn($normalized, PAIRING_ALPHABET) !== 6) {
        respondJson(400, [
            'ok'    => false,
            'error' => 'Enter a valid 6-character Engine Room pairing code (such as K7P-9M2).',
        ]);
    }

    $slotFile = $relayDir . DIRECTORY_SEPARATOR . 'slot-' . $normalized . '.json';
    if (!is_file($slotFile)) {
        respondJson(404, [
            'ok'    => false,
            'error' => 'That pairing code has expired or was already claimed. Tap Generate New Code in Engine Room on your Apple device.',
        ]);
    }

    // Atomically rename before reading & deleting so two simultaneous requests can never both claim the same one-time code!
    $claimedFile = $slotFile . '.claimed.' . bin2hex(random_bytes(4));
    if (!@rename($slotFile, $claimedFile)) {
        respondJson(404, [
            'ok'    => false,
            'error' => 'That pairing code was just claimed on another screen.',
        ]);
    }

    $rawJson = @file_get_contents($claimedFile);
    @unlink($claimedFile);

    $record = is_string($rawJson) ? json_decode($rawJson, true) : null;
    if (!is_array($record) || !isset($record['pass']) || !is_array($record['pass'])) {
        respondJson(404, [
            'ok'    => false,
            'error' => 'Pairing slot data was unreadable. Please generate a fresh code.',
        ]);
    }

    $expiresAt = (int) ($record['expiresAt'] ?? 0);
    if ($expiresAt < $now) {
        respondJson(410, [
            'ok'    => false,
            'error' => 'That 5-minute pairing code expired. Tap Generate New Code in Engine Room on your Apple device.',
        ]);
    }

    respondJson(200, [
        'ok'   => true,
        'pass' => $record['pass'],
    ]);
}

respondJson(405, [
    'ok'    => false,
    'error' => 'Method not allowed.',
]);
