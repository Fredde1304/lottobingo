<?php
// Lotto-Bingo – einfache Datenablage auf dem eigenen Webspace.
// Speichert alles in data/store.json (mit Sicherungskopie data/store.bak.json).

// ---- PayPal-Weiterleitung: öffnet die PayPal-Webseite (statt der App, die Betrag/Empfänger ignoriert) ----
if (isset($_GET['paypal'])) {
    $n = (string)$_GET['paypal'];
    $amt = isset($_GET['a']) ? (string)$_GET['a'] : '';
    if (!preg_match('/^[A-Za-z0-9._-]{2,40}$/', $n) || !preg_match('/^\d{1,6}(\.\d{1,2})?$/', $amt)) { http_response_code(400); header('Content-Type: text/plain; charset=utf-8'); echo 'Ungültiger PayPal-Link.'; exit; }
    $url = 'https://www.paypal.com/paypalme/' . rawurlencode($n) . '/' . number_format((float)$amt, 2, '.', '') . 'EUR';
    header('Cache-Control: no-store');
    header('Content-Type: text/html; charset=utf-8');
    // kurze Zwischenseite mit automatischer Weiterleitung (Server-Weiterleitungen öffnen auf dem iPhone sonst teils doch die App)
    echo '<!DOCTYPE html><html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Weiter zu PayPal …</title>'
       . '<meta http-equiv="refresh" content="0;url=' . htmlspecialchars($url, ENT_QUOTES) . '"></head>'
       . '<body style="font-family:system-ui,-apple-system,sans-serif;text-align:center;padding:40px 20px;color:#1b1f24">'
       . '<p style="font-size:1.1rem">Weiter zu PayPal …</p>'
       . '<p><a href="' . htmlspecialchars($url, ENT_QUOTES) . '" style="display:inline-block;background:#0070ba;color:#fff;padding:12px 20px;border-radius:999px;text-decoration:none;font-weight:700">Falls nichts passiert: hier tippen</a></p>'
       . '<p style="color:#667085;font-size:.9rem">Empfänger: ' . htmlspecialchars($n) . ' · Betrag: ' . number_format((float)$amt, 2, ',', '.') . ' €<br>In PayPal „Freunde und Familie“ wählen.</p>'
       . '<script>setTimeout(function(){location.replace(' . json_encode($url) . ')},150)</script></body></html>';
    exit;
}

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$dir  = __DIR__ . '/data';
$file = $dir . '/store.json';
$COLS = ['players', 'tips', 'draws', 'config'];
require_once __DIR__ . '/push.php';
function lb_finish() { if (function_exists('fastcgi_finish_request')) { @fastcgi_finish_request(); } else { @ob_end_flush(); @flush(); } ignore_user_abort(true); }

function fail($code, $msg) {
    http_response_code($code);
    echo json_encode(['ok' => false, 'error' => $msg]);
    exit;
}

if (!is_dir($dir) && !@mkdir($dir, 0755, true)) fail(500, 'Ordner "data" konnte nicht angelegt werden.');
if (!file_exists($dir . '/.htaccess')) {
    @file_put_contents($dir . '/.htaccess',
        "<IfModule mod_authz_core.c>\n  Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n  Order allow,deny\n  Deny from all\n</IfModule>\n");
}

$fp = @fopen($file, 'c+');
if (!$fp) fail(500, 'data/store.json ist nicht beschreibbar. Bitte Schreibrechte für den Ordner "data" prüfen.');

// Weckruf für geplante Aufgaben (z. B. Plesk-Cronjob): api.php?cron=1 holt neue Ziehungen und trägt sie ein
$cron = isset($_GET['cron']);
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !$cron) {
    flock($fp, LOCK_SH);
    $raw = stream_get_contents($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    echo ($raw !== false && trim($raw) !== '') ? $raw : '{}';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && !$cron) fail(405, 'Nur GET und POST erlaubt.');

if ($cron) {
    // Nur abfragen, wenn in der laufenden Runde wirklich eine Samstagsziehung fehlt
    // (der heutige Samstag zählt erst ab 19:30 Uhr). Sonst sofort fertig – keine Anfragen an die Lotto-Seiten.
    flock($fp, LOCK_SH); $craw = stream_get_contents($fp); flock($fp, LOCK_UN); rewind($fp);
    $cdb = ($craw !== false && trim($craw) !== '') ? json_decode($craw) : null;
    $cr = (is_object($cdb) && isset($cdb->config->round) && is_object($cdb->config->round)) ? $cdb->config->round : null;
    $due = [];
    if ($cr && (!isset($cr->active) || $cr->active !== false) && empty($cr->ended)) {
        $tz = new DateTimeZone('Europe/Berlin');
        $have = [];
        if (isset($cr->draws) && is_array($cr->draws)) foreach ($cr->draws as $d) if (is_object($d) && isset($d->date)) $have[$d->date] = 1;
        if (!empty($cr->deadline)) { $s = new DateTime('@' . intdiv((int)$cr->deadline, 1000)); $s->setTimezone($tz); }
        else { $s = new DateTime('now', $tz); $s->modify('-84 days'); }
        $s->setTime(12, 0);
        while ((int)$s->format('N') !== 6) $s->modify('+1 day');
        $now = new DateTime('now', $tz);
        $today = $now->format('Y-m-d');
        $afterDraw = ((int)$now->format('H') * 60 + (int)$now->format('i')) >= 19 * 60 + 30;
        $lim = clone $now; $lim->setTime(12, 0);
        for ($d = clone $s; $d <= $lim; $d->modify('+7 days')) {
            $k = $d->format('Y-m-d');
            if (isset($have[$k])) continue;
            if ($k === $today && !$afterDraw) continue;
            $due[] = $k;
        }
    }
    if (!$due) { fclose($fp); echo json_encode(['ok' => true, 'skipped' => true, 'reason' => 'Keine Ziehung offen']); exit; }
    // force: Quellen neu laden, auch wenn die letzte Abfrage keine 10 Minuten her ist (5-Minuten-Takt)
    $in = (object)['op' => 'lotto', 'apply' => true, 'force' => true, 'due' => $due];
}
else { $body = file_get_contents('php://input', false, null, 0, 1048576); $in = json_decode($body); }
if (!is_object($in) || !isset($in->op)) fail(400, 'Ungültige Anfrage.');

// ---- Push-Mitteilungen ----
if ($in->op === 'pushkey') {
    fclose($fp);
    $v = lbp_vapid($dir);
    if (!$v) fail(500, 'Schlüssel für Mitteilungen konnte nicht erzeugt werden (OpenSSL fehlt?).');
    echo json_encode(['ok' => true, 'pub' => $v['pub']]);
    exit;
}
if ($in->op === 'pushcount') {
    fclose($fp);
    $subs = lbp_load($dir); $ios = 0; $other = 0; $last = 0;
    foreach ($subs as $x) { if (strpos($x['endpoint'], 'push.apple.com') !== false) $ios++; else $other++; $last = max($last, (int)$x['t']); }
    echo json_encode(['ok' => true, 'apple' => $ios, 'other' => $other, 'last' => $last]);
    exit;
}
if ($in->op === 'pushlist') {
    // nur für Admins: wer hat auf wie vielen Geräten Mitteilungen an
    fclose($fp);
    $auth = isset($in->auth) && is_object($in->auth) ? $in->auth : new stdClass();
    $toks = file_exists($dir . '/tokens.json') ? json_decode((string)@file_get_contents($dir . '/tokens.json'), true) : [];
    $atok = isset($auth->token) ? (string)$auth->token : '';
    $tid = ($atok !== '' && is_array($toks) && isset($toks[$atok]['id'])) ? (string)$toks[$atok]['id'] : '';
    $ok = false;
    if ($tid === 'admin' && isset($auth->role) && $auth->role === 'admin') $ok = true;
    elseif ($tid !== '' && isset($auth->id) && (string)$auth->id === $tid) {
        $sdb = json_decode((string)@file_get_contents($file));
        if (is_object($sdb) && isset($sdb->players->$tid->isAdmin) && $sdb->players->$tid->isAdmin === true) $ok = true;
    }
    if (!$ok && isset($auth->pw) && is_string($auth->pw) && $auth->pw !== '') {
        // Anmeldung per Passwort (ältere Sitzungen ohne Schlüssel)
        $sdb = isset($sdb) ? $sdb : json_decode((string)@file_get_contents($file));
        if (isset($auth->role) && $auth->role === 'admin') {
            $h = (is_object($sdb) && isset($sdb->config->admin->ph) && is_string($sdb->config->admin->ph)) ? $sdb->config->admin->ph : '9e94eecac93dbbd7dff7af2ccc539c4dfa6b4678d4387917e2be18aa52e6328c';
            $ok = hash_equals($h, hash('sha256', 'tg1:' . $auth->pw));
        } elseif (isset($auth->id)) {
            $pid = (string)$auth->id;
            if (is_object($sdb) && isset($sdb->players->$pid->ph) && isset($sdb->players->$pid->isAdmin) && $sdb->players->$pid->isAdmin === true) {
                $pp = $sdb->players->$pid; $hn = isset($pp->hn) ? $pp->hn : $pp->name;
                $low = function_exists('mb_strtolower') ? mb_strtolower(trim((string)$hn), 'UTF-8') : strtolower(trim((string)$hn));
                $ok = hash_equals((string)$pp->ph, hash('sha256', 'tg2:' . $low . ':' . $auth->pw));
            }
        }
    }
    if (!$ok) fail(403, 'Keine Admin-Berechtigung.');
    $res = [];
    foreach (lbp_load($dir) as $x) {
        $i = isset($x['id']) ? (string)$x['id'] : ''; if ($i === '') continue;
        if (!isset($res[$i])) $res[$i] = ['n' => 0, 'ios' => 0, 't' => 0];
        $res[$i]['n']++; if (strpos($x['endpoint'], 'push.apple.com') !== false) $res[$i]['ios']++;
        $res[$i]['t'] = max($res[$i]['t'], (int)$x['t']);
    }
    echo json_encode(['ok' => true, 'subs' => (object)$res]);
    exit;
}
if ($in->op === 'pushsub' || $in->op === 'pushunsub' || $in->op === 'pushtest') {
    fclose($fp);
    $sub = isset($in->sub) && is_object($in->sub) ? $in->sub : null;
    $ep = $sub && isset($sub->endpoint) ? (string)$sub->endpoint : (isset($in->endpoint) ? (string)$in->endpoint : '');
    if (!preg_match('~^https://[^\s]{10,800}$~', $ep)) fail(400, 'Ungültiges Abo.');
    $key = hash('sha256', $ep);
    $subs = lbp_load($dir);
    if ($in->op === 'pushunsub') { unset($subs[$key]); lbp_save($dir, $subs); echo json_encode(['ok' => true]); exit; }
    if ($in->op === 'pushtest') {
        if (!isset($subs[$key])) fail(404, 'Dieses Gerät ist nicht angemeldet.');
        $msg = ['title' => 'Mitteilungen funktionieren 🔔', 'body' => 'So erfährst du ab jetzt von neuen Ziehungen und Runden.', 'tag' => 'test', 'url' => './'];
        $kind = isset($in->kind) ? (string)$in->kind : '';
        if ($kind === 'draw' || $kind === 'end') {
            $sdb = json_decode((string)@file_get_contents($file));
            $uid = isset($subs[$key]['id']) ? (string)$subs[$key]['id'] : '';
            $cur = (is_object($sdb) && isset($sdb->config->round) && is_object($sdb->config->round)) ? $sdb->config->round : null;
            if ($kind === 'end') {
                $msg = lbp_endmsg($cur ? lbp_rname($sdb, $cur) : 'Die Runde');
            } else {
                // letzte echte Ziehung (laufende Runde, sonst letzte archivierte) – mit den eigenen Zahlen
                $last = null; $ctx = null;
                $pick = function ($list, $c) use (&$last, &$ctx) { if (is_array($list)) foreach ($list as $d) if (is_object($d) && isset($d->date, $d->numbers) && (!$last || strcmp($d->date, $last->date) > 0)) { $last = $d; $ctx = $c; } };
                if ($cur && isset($cur->draws)) $pick($cur->draws, ['cur', $cur]);
                if (!$last && is_object($sdb) && isset($sdb->draws) && is_object($sdb->draws)) foreach ($sdb->draws as $ar) if (is_object($ar) && isset($ar->draws)) $pick($ar->draws, ['arc', $ar]);
                $mine = null; $all = null;
                if ($last && $ctx[0] === 'cur') { $all = $cur->draws; if (isset($sdb->tips->$uid->numbers) && isset($sdb->tips->$uid->round) && (int)$sdb->tips->$uid->round === (int)$cur->n) $mine = $sdb->tips->$uid->numbers; }
                elseif ($last) { $all = $ctx[1]->draws; if (isset($ctx[1]->results) && is_array($ctx[1]->results)) foreach ($ctx[1]->results as $rr) if (is_object($rr) && isset($rr->id) && (string)$rr->id === $uid) $mine = $rr->numbers; }
                if (!$last) $last = (object)['date' => date('Y-m-d'), 'numbers' => [3, 11, 19, 27, 38, 45]];
                $msg = lbp_drawmsg($last, $mine, $all);
            }
            $msg['tag'] = 'test-' . $kind;
        }
        $r = lbp_send($dir, $msg, function ($s) use ($ep) { return $s['endpoint'] === $ep; });
        if (!$r['sent']) fail(502, 'Die Test-Mitteilung konnte nicht zugestellt werden.');
        echo json_encode(['ok' => true]); exit;
    }
    // pushsub: nur angemeldete Spieler/Admins
    $auth = isset($in->auth) && is_object($in->auth) ? $in->auth : new stdClass();
    $uid = (isset($auth->role) && $auth->role === 'admin') ? 'admin' : (isset($auth->id) ? (string)$auth->id : '');
    $toks = file_exists($dir . '/tokens.json') ? json_decode((string)@file_get_contents($dir . '/tokens.json'), true) : [];
    $atok = isset($auth->token) ? (string)$auth->token : '';
    if ($uid === '' || $atok === '' || !is_array($toks) || !isset($toks[$atok]['id']) || $toks[$atok]['id'] !== $uid) fail(403, 'Bitte einmal ab- und wieder anmelden und es dann erneut versuchen.');
    $k1 = isset($sub->keys->p256dh) ? (string)$sub->keys->p256dh : ''; $k2 = isset($sub->keys->auth) ? (string)$sub->keys->auth : '';
    if (!preg_match('/^[A-Za-z0-9_-]{40,200}$/', $k1) || !preg_match('/^[A-Za-z0-9_-]{8,60}$/', $k2)) fail(400, 'Ungültiges Abo.');
    // Abgleich beim Öffnen der App: wurde dieses Gerät inzwischen durch ein neueres ersetzt, nicht wieder anmelden
    if (!empty($in->refresh) && !isset($subs[$key])) { echo json_encode(['ok' => true, 'gone' => true]); exit; }
    // Beim Einschalten: nur ein Gerät pro Spieler – ältere Geräte desselben Spielers abmelden
    if (!empty($in->only)) foreach ($subs as $k => $x) if ($k !== $key && isset($x['id']) && (string)$x['id'] === $uid) unset($subs[$k]);
    $subs[$key] = ['id' => $uid, 'endpoint' => $ep, 'p256dh' => $k1, 'auth' => $k2, 't' => time()];
    if (count($subs) > 500) { uasort($subs, function ($a, $b) { return $b['t'] - $a['t']; }); $subs = array_slice($subs, 0, 500, true); }
    lbp_save($dir, $subs);
    echo json_encode(['ok' => true]);
    exit;
}

// ---- Lottozahlen aus mehreren Quellen; der Abgleich passiert in der Seite ----
if ($in->op === 'lotto') {
    fclose($fp);
    $GLOBALS['lastHttp'] = '';
    $get = function ($url, $extra = [], $alt = false) {
        $ua = 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Safari/605.1.15';
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 20, CURLOPT_USERAGENT => $ua, CURLOPT_ENCODING => '', CURLOPT_HTTPHEADER => array_merge(['Accept-Language: de-DE,de;q=0.9,en;q=0.8'], $extra)]);
            if ($alt) curl_setopt_array($ch, [CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4, CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1]);
            $r = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); $cerr = curl_error($ch); curl_close($ch);
            $GLOBALS['lastHttp'] = 'HTTP ' . $code . ($cerr ? ' (' . $cerr . ')' : '') . ($r !== false ? ' · ' . substr(preg_replace('/\s+/', ' ', (string)$r), 0, 300) : '');
            return ($r !== false && $code === 200) ? $r : false;
        }
        if (ini_get('allow_url_fopen')) return @file_get_contents($url, false, stream_context_create(['http' => ['timeout' => 20, 'header' => "User-Agent: $ua\r\n"]]));
        return false;
    };
    $okNums = function ($v) { $v = array_values(array_unique(array_map('intval', $v))); sort($v); if (count($v) !== 6) return null; foreach ($v as $n) if ($n < 1 || $n > 49) return null; return $v; };
    // Text aus HTML gewinnen – robust gegen ISO-8859-1-Seiten (sonst bleibt bei Umlauten leerer Text übrig)
    $utf8 = function ($s) {
        $s = (string)$s;
        if (function_exists('mb_check_encoding') && mb_check_encoding($s, 'UTF-8')) return $s;
        if (function_exists('mb_convert_encoding')) return mb_convert_encoding($s, 'UTF-8', 'ISO-8859-1');
        if (function_exists('iconv')) { $r = @iconv('ISO-8859-1', 'UTF-8//IGNORE', $s); if ($r !== false) return $r; }
        return preg_replace('/[\x80-\xFF]/', ' ', $s);
    };
    $text = function ($html, $keepScripts = false) use ($utf8) {
        $t = $utf8($html);
        if (!$keepScripts) { $x = preg_replace('/<(script|style)\b.*?<\/\1>/is', ' ', $t); if ($x !== null) $t = $x; }
        $t = html_entity_decode(strip_tags(str_replace('<', ' <', $t)), ENT_QUOTES, 'UTF-8');
        $x = preg_replace('/\s+/u', ' ', $t);
        if ($x === null) $x = preg_replace('/\s+/', ' ', $t);
        return trim((string)$x);
    };
    $force = !empty($in->force);
    // wer hat abgerufen? (Spieler-ID, "admin" oder "cron" für den geplanten Server-Abruf)
    $by = $cron ? 'cron' : ((isset($in->by) && is_string($in->by) && preg_match('/^[A-Za-z0-9_-]{1,64}$/', $in->by)) ? $in->by : '');

    $SOURCES = [
        // 1) LOTTO Bayern – offizielle Gewinnzahlen-Seite (Zahlen stehen direkt im Seiteninhalt)
        ['id' => 'lottobayern', 'name' => 'LOTTO Bayern (offiziell)', 'ttl' => 600, 'fn' => function () use ($get, $okNums, $text, $utf8) {
            $html = false; $tries = [];
            foreach ([false, true] as $alt) {
                $html = $get('https://www.lotto-bayern.de/lotto6aus49/gewinnzahlen', ['Accept: text/html,application/xhtml+xml'], $alt);
                $tries[] = $GLOBALS['lastHttp'] ? explode(' · ', $GLOBALS['lastHttp'])[0] : '?';
                if ($html !== false) break;
            }
            if ($html === false) { $GLOBALS['srcDbg'] = 'LOTTO Bayern nicht erreichbar: ' . implode(' | ', $tries); return null; }
            $rx = '/Ziehung vom \w+,? (?:den |dem )?(\d{1,2})\.(\d{1,2})\.(\d{4}).{0,150}?(?<!\d)((?:\s*[•·,\-]?\s*\b\d{1,2}\b){6})(?!\s*[\.\d]{2,})/u';
            $t = $text($html);
            if (!preg_match($rx, $t, $m)) {
                $t = $text($html, true);
                if (!preg_match($rx, $t, $m)) { $GLOBALS['srcDbg'] = 'Antwort nicht auswertbar (' . strlen($html) . ' Byte): ' . substr($t, 0, 300); return []; }
            }
            preg_match_all('/\d{1,2}/', $m[4], $nn);
            $v = $okNums($nn[0]);
            if (!$v) { $GLOBALS['srcDbg'] = 'Zahlen nicht auswertbar: ' . substr($t, 0, 300); return []; }
            return [sprintf('%04d-%02d-%02d', (int)$m[3], (int)$m[2], (int)$m[1]) => $v];
        }],
        // 2) LOTTO Hessen – offizielle Datenschnittstelle (JSON mit "Datum" und "Zahl")
        ['id' => 'lottohessen', 'name' => 'LOTTO Hessen (offiziell)', 'ttl' => 600, 'fn' => function () use ($get, $okNums) {
            $raw = $get('https://services.lotto-hessen.de/spielinformationen/gewinnzahlen/lotto', ['Accept: application/json']);
            $j = $raw !== false ? json_decode($raw, true) : null;
            if (!is_array($j)) { $GLOBALS['srcDbg'] = $GLOBALS['lastHttp']; return null; }
            $items = isset($j['Datum']) ? [$j] : array_values(array_filter($j, 'is_array'));
            $m = [];
            foreach ($items as $it) {
                if (!isset($it['Datum']) || !preg_match('/(\d{1,2})\.(\d{1,2})\.(\d{4})/', (string)$it['Datum'], $dm)) continue;
                $z = isset($it['Zahl']) ? $it['Zahl'] : (isset($it['Zahlen']) ? $it['Zahlen'] : null);
                if (!is_array($z)) continue;
                $nums = [];
                foreach ($z as $x) {
                    if (is_array($x)) { foreach ($x as $y) if (is_numeric($y)) { $nums[] = (int)$y; break; } }
                    elseif (is_numeric($x)) $nums[] = (int)$x;
                }
                $nums = array_values(array_filter($nums, function ($n) { return $n >= 1 && $n <= 49; }));
                $v = $okNums(array_slice($nums, 0, 6));
                if ($v) $m[sprintf('%04d-%02d-%02d', (int)$dm[3], (int)$dm[2], (int)$dm[1])] = $v;
            }
            if (!$m) { $GLOBALS['srcDbg'] = 'Antwort nicht auswertbar: ' . substr(preg_replace('/\s+/', ' ', (string)$raw), 0, 300); return []; }
            return $m;
        }],
        // 3) LOTTO.de – Schnittstelle (hängt oft hinterher) + eingebettete Daten der Webseite (sofort aktuell)
        ['id' => 'lottode', 'name' => 'LOTTO.de (offiziell)', 'ttl' => 600, 'fn' => function () use ($get, $okNums) {
            $tz = new DateTimeZone('Europe/Berlin');
            $toDate = function ($dd) use ($tz) {
                if (is_numeric($dd)) { $ts = (float)$dd; if ($ts > 1e11) $ts = $ts / 1000; $d = new DateTime('@' . (int)$ts); $d->setTimezone($tz); $d->modify('+2 hours'); return $d->format('Y-m-d'); }
                if (is_string($dd) && strtotime($dd)) { $d = new DateTime($dd, $tz); return $d->format('Y-m-d'); }
                return null;
            };
            $pick = function ($coll) use ($okNums) {
                if (!is_array($coll)) return null;
                usort($coll, function ($a, $b) { return (isset($a['index']) ? (int)$a['index'] : 0) - (isset($b['index']) ? (int)$b['index'] : 0); });
                $main = [];
                foreach ($coll as $x) if (isset($x['drawNumber']) && (!isset($x['drawNumberType']) || (int)$x['drawNumberType'] === 0)) $main[] = (int)$x['drawNumber'];
                return $okNums($main);
            };
            $m = []; $dbg = [];
            // a) Schnittstelle
            $raw = $get('https://www.lotto.de/api/stats/entities.lotto/last', ['Accept: application/json, text/plain, */*', 'Referer: https://www.lotto.de/lotto-6aus49/lottozahlen']);
            $j = $raw !== false ? json_decode($raw, true) : null;
            if (is_array($j)) { $v = $pick(isset($j['drawNumbersCollection']) ? $j['drawNumbersCollection'] : null); $d = isset($j['drawDate']) ? $toDate($j['drawDate']) : null; if ($v && $d) $m[$d] = $v; }
            else $dbg[] = 'Schnittstelle: ' . $GLOBALS['lastHttp'];
            // b) Webseite mit eingebetteten Daten
            $html = $get('https://www.lotto.de/lotto-6aus49/lottozahlen', ['Accept: text/html,application/xhtml+xml']);
            if ($html !== false) {
                if (preg_match_all('/"drawDate"\s*:\s*"?(\d{10,13})"?(.{0,4000}?)"drawNumbersCollection"\s*:\s*(\[[^\]]*\])/s', $html, $mm, PREG_SET_ORDER)) {
                    foreach ($mm as $x) { $v = $pick(json_decode($x[3], true)); $d = $toDate($x[1]); if ($v && $d && !isset($m[$d])) $m[$d] = $v; }
                }
                if (preg_match_all('/"drawNumbersCollection"\s*:\s*(\[[^\]]*\])(.{0,4000}?)"drawDate"\s*:\s*"?(\d{10,13})"?/s', $html, $mm, PREG_SET_ORDER)) {
                    foreach ($mm as $x) { $v = $pick(json_decode($x[1], true)); $d = $toDate($x[3]); if ($v && $d && !isset($m[$d])) $m[$d] = $v; }
                }
            } else $dbg[] = 'Webseite: ' . $GLOBALS['lastHttp'];
            if (!$m) { $GLOBALS['srcDbg'] = $dbg ? implode(' | ', $dbg) : 'keine passenden Daten gefunden'; return $raw === false && $html === false ? null : []; }
            return $m;
        }],
    ];

    $out = []; $any = false;
    foreach ($SOURCES as $src) {
        $cf = $dir . '/lotto_src_' . $src['id'] . '.json';
        $c = file_exists($cf) ? json_decode((string)@file_get_contents($cf), true) : null;
        $age = is_array($c) && isset($c['t']) ? time() - $c['t'] : 1e9;
        $err = null;
        if ($age > $src['ttl'] || ($force && $age > 60 && $src['ttl'] <= 900)) { // das große GitHub-Archiv nicht jede Minute neu laden
            $res = null; $GLOBALS['srcDbg'] = '';
            try { $res = $src['fn'](); } catch (Throwable $e) { $res = null; $GLOBALS['srcDbg'] = $e->getMessage(); }
            if (!is_array($res) && $GLOBALS['srcDbg'] === '') $GLOBALS['srcDbg'] = $GLOBALS['lastHttp'];
            if ($GLOBALS['srcDbg'] !== '') @file_put_contents($dir . '/lotto_dbg_' . $src['id'] . '.txt', date('c') . ' ' . $GLOBALS['srcDbg']);
            else @unlink($dir . '/lotto_dbg_' . $src['id'] . '.txt');
            if (is_array($res)) { $c = ['t' => time(), 'draws' => $res]; @file_put_contents($cf, json_encode($c), LOCK_EX); }
            else $err = 'nicht erreichbar';
        }
        if (is_array($c)) $any = true;
        $dbgf = $dir . '/lotto_dbg_' . $src['id'] . '.txt';
        $out[] = ['id' => $src['id'], 'name' => $src['name'], 'dbg' => file_exists($dbgf) ? (string)@file_get_contents($dbgf) : null, 't' => is_array($c) ? $c['t'] : null, 'err' => $err, 'draws' => (object)(is_array($c) ? $c['draws'] : [])];
    }
    if (!$any) fail(502, 'Keine Quelle erreichbar. Erlaubt dein Webspace Verbindungen nach außen (curl / allow_url_fopen)?');

    // ---- Automatisch eintragen: Samstage der laufenden Runde, wenn >= 2 Quellen übereinstimmen und keine widerspricht ----
    $added = []; $bingo = false;
    $h = @fopen($file, 'c+');
    if ($h) {
            flock($h, LOCK_EX);
            $raw = stream_get_contents($h);
            $db = ($raw !== false && trim($raw) !== '') ? json_decode($raw) : null;
            $changed = false;
            // ---- Bestätigung durch die Quellen dauerhaft bei jeder Ziehung speichern (laufende + abgeschlossene Runden) ----
            $srcMap = [];
            foreach ($out as $src) $srcMap[$src['id']] = (array)$src['draws'];
            $mark = function ($list) use ($srcMap, &$changed) {
                if (!is_array($list)) return;
                foreach ($list as $d) {
                    if (!is_object($d) || empty($d->date) || !isset($d->numbers)) continue;
                    $nums = array_map('intval', (array)$d->numbers); sort($nums); $key = implode(',', $nums);
                    foreach ($srcMap as $sid => $arr) {
                        if (!isset($arr[$d->date]) || !is_array($arr[$d->date])) continue;
                        $ok = implode(',', $arr[$d->date]) === $key;
                        if (!isset($d->src) || !is_object($d->src)) $d->src = new stdClass();
                        if (!isset($d->src->$sid) || $d->src->$sid !== $ok) { $d->src->$sid = $ok; $changed = true; }
                    }
                }
            };
            if (is_object($db)) {
                if (isset($db->config->round->draws)) $mark($db->config->round->draws);
                if (isset($db->draws) && is_object($db->draws)) foreach ($db->draws as $ar) if (is_object($ar) && isset($ar->draws)) $mark($ar->draws);
            }
            $r = (!empty($in->apply) && is_object($db) && isset($db->config->round) && is_object($db->config->round)) ? $db->config->round : null;
            $rOld = $r ? json_decode(json_encode($r)) : null;
            if ($r && (!isset($r->active) || $r->active !== false) && empty($r->ended)) {
                $tz = new DateTimeZone('Europe/Berlin');
                if (!isset($r->draws) || !is_array($r->draws)) $r->draws = [];
                $have = [];
                foreach ($r->draws as $d) if (is_object($d) && isset($d->date)) $have[$d->date] = 1;
                if (!empty($r->deadline)) { $start = new DateTime('@' . intdiv((int)$r->deadline, 1000)); $start->setTimezone($tz); }
                else { $start = new DateTime('now', $tz); $start->modify('-84 days'); }
                $start->setTime(12, 0);
                while ((int)$start->format('N') !== 6) $start->modify('+1 day');
                $today = new DateTime('now', $tz); $today->setTime(12, 0);
                for ($d = clone $start; $d <= $today; $d->modify('+7 days')) {
                    $k = $d->format('Y-m-d');
                    if (isset($have[$k])) continue;
                    $g = []; $off = [];
                    foreach ($out as $src) { $arr = (array)$src['draws']; if (isset($arr[$k]) && is_array($arr[$k])) { $key = implode(',', $arr[$k]); $g[$key] = (isset($g[$key]) ? $g[$key] : 0) + 1; if ($src['id'] === 'lottode') $off[$key] = 1; } }
                    if (count($g) !== 1) continue;            // Quellen widersprechen sich -> nichts automatisch eintragen
                    reset($g); $key = key($g);
                    // eine Quelle reicht – wie viele übereinstimmen, zeigt die Seite bei der Ziehung an
                    $nums = array_map('intval', explode(',', $key));
                    $sv = new stdClass();
                    foreach ($srcMap as $sid => $arr) if (isset($arr[$k]) && is_array($arr[$k])) $sv->$sid = (implode(',', $arr[$k]) === $key);
                    $nd = (object)['date' => $k, 'numbers' => $nums, 'src' => $sv, 'at' => time() * 1000];
                    if ($by !== '' && ($by === 'cron' || $by === 'admin' || isset($db->players->$by))) $nd->by = $by;
                    $r->draws[] = $nd;
                    $added[] = ['date' => $k, 'numbers' => $nums, 'count' => $g[$key], 'total' => count($out)];
                }
                if ($added) {
                    // Bingo prüfen: hat ein Spieler alle 10 Zahlen getroffen? -> Runde beenden
                    $u = [];
                    foreach ($r->draws as $d) if (is_object($d) && isset($d->numbers)) foreach ($d->numbers as $n) $u[(int)$n] = 1;
                    if (isset($db->tips) && is_object($db->tips)) foreach ($db->tips as $t) {
                        if (!is_object($t) || !isset($t->round, $t->numbers) || (int)$t->round !== (int)$r->n || count($t->numbers) !== 10) continue;
                        $all = true; foreach ($t->numbers as $n) if (!isset($u[(int)$n])) { $all = false; break; }
                        if ($all) { $bingo = true; break; }
                    }
                    if ($bingo) $r->ended = true;
                    $changed = true;
                }
            }
            if ($changed && is_object($db)) {
                @file_put_contents($dir . '/store.bak.json', $raw);
                ftruncate($h, 0); rewind($h); fwrite($h, json_encode($db, JSON_UNESCAPED_UNICODE)); fflush($h);
            }
            flock($h, LOCK_UN); fclose($h);
    }
    echo json_encode(['ok' => true, 'sources' => $out, 'added' => $added, 'bingo' => $bingo]);
    if ($added && !empty($rOld) && !empty($r)) { lb_finish(); lbp_round_event($dir, $db, $rOld, $r); }
    exit;
}

// ---- Online-Anzeige: wer ist gerade angemeldet ----
if ($in->op === 'ping' || $in->op === 'online') {
    fclose($fp);
    $of = $dir . '/online.json';
    $h = @fopen($of, 'c+');
    if (!$h) fail(500, 'online.json ist nicht beschreibbar.');
    flock($h, $in->op === 'ping' ? LOCK_EX : LOCK_SH);
    $raw = stream_get_contents($h);
    $on = ($raw !== false && trim($raw) !== '') ? json_decode($raw, true) : [];
    if (!is_array($on)) $on = [];
    if ($in->op === 'ping') {
        $id = isset($in->id) ? (string)$in->id : '';
        if (!preg_match('/^[A-Za-z0-9_-]{1,64}$/', $id)) { flock($h, LOCK_UN); fail(400, 'Ungültige ID.'); }
        $on[$id] = ['t' => time(), 'off' => !empty($in->off)];
        ftruncate($h, 0); rewind($h); fwrite($h, json_encode($on)); fflush($h);
    }
    flock($h, LOCK_UN); fclose($h);
    echo json_encode(['ok' => true, 'now' => time(), 'online' => (object)$on]);
    exit;
}

// ---- Passwörter: werden getrennt in data/passwords.json gespeichert und nur an den Admin herausgegeben ----
if ($in->op === 'setpw' || $in->op === 'pwlist' || $in->op === 'login' || $in->op === 'setadmin') {
    $tokfile = $dir . '/tokens.json';
    $pwfile = $dir . '/passwords.json';
    $ADMIN_DEFAULT = '9e94eecac93dbbd7dff7af2ccc539c4dfa6b4678d4387917e2be18aa52e6328c';
    $low = function ($t) { $t = trim((string)$t); return function_exists('mb_strtolower') ? mb_strtolower($t, 'UTF-8') : strtolower($t); };
    $adminOk = function ($db, $pw) use ($ADMIN_DEFAULT) {
        $h = (isset($db->config->admin->ph) && is_string($db->config->admin->ph)) ? $db->config->admin->ph : $ADMIN_DEFAULT;
        return is_string($pw) && $pw !== '' && hash_equals($h, hash('sha256', 'tg1:' . $pw));
    };
    $playerOk = function ($db, $id, $pw) use ($low) {
        if (!is_string($id) || !isset($db->players->$id) || !is_string($pw)) return false;
        $p = $db->players->$id;
        if (!isset($p->ph)) return false;
        $hn = isset($p->hn) ? $p->hn : $p->name;
        return hash_equals((string)$p->ph, hash('sha256', 'tg2:' . $low($hn) . ':' . $pw));
    };
    $auth = isset($in->auth) && is_object($in->auth) ? $in->auth : new stdClass();
    $arole = isset($auth->role) ? $auth->role : '';
    $apw = isset($auth->pw) ? (string)$auth->pw : '';

    flock($fp, LOCK_EX);
    $raw = stream_get_contents($fp);
    $db = ($raw !== false && trim($raw) !== '') ? json_decode($raw) : new stdClass();
    if (!is_object($db)) $db = new stdClass();
    $pws = file_exists($pwfile) ? json_decode((string)@file_get_contents($pwfile)) : null;
    if (!is_object($pws)) $pws = new stdClass();
    $isAdmin = ($arole === 'admin' && $adminOk($db, $apw));
    $toks = file_exists($tokfile) ? json_decode((string)@file_get_contents($tokfile), true) : null;
    if (!is_array($toks)) $toks = [];

    if ($in->op === 'login') {
        $id = isset($in->id) ? (string)$in->id : '';
        $lpw = isset($in->pw) ? (string)$in->pw : '';
        $ok = ($id === 'admin') ? $adminOk($db, $lpw) : $playerOk($db, $id, $lpw);
        if (!$ok) { flock($fp, LOCK_UN); fail(403, 'Name oder Passwort ist falsch.'); }
        $tok = bin2hex(random_bytes(24));
        $toks[$tok] = ['id' => $id, 't' => time()];
        if (count($toks) > 300) { uasort($toks, function ($a, $b) { return $b['t'] - $a['t']; }); $toks = array_slice($toks, 0, 300, true); }
        @file_put_contents($tokfile, json_encode($toks), LOCK_EX);
        flock($fp, LOCK_UN); fclose($fp);
        echo json_encode(['ok' => true, 'token' => $tok]);
        exit;
    }
    $atok = isset($auth->token) ? (string)$auth->token : '';
    $tokOk = function ($id) use ($toks, $atok) { return $atok !== '' && isset($toks[$atok]['id']) && $toks[$atok]['id'] === $id; };
    if (!$isAdmin && $arole === 'admin' && $tokOk('admin')) $isAdmin = true;
    // Spieler mit Admin-Rechten (angemeldet per Schlüssel oder eigenem Passwort)
    if (!$isAdmin && $arole === 'player' && isset($auth->id)) {
        $aid = (string)$auth->id;
        if (isset($db->players->$aid->isAdmin) && $db->players->$aid->isAdmin === true && ($tokOk($aid) || $playerOk($db, $aid, $apw))) $isAdmin = true;
    }

    if ($in->op === 'setadmin') {
        $id = isset($in->id) ? (string)$in->id : '';
        if (!$isAdmin) { flock($fp, LOCK_UN); fail(403, 'Keine Admin-Berechtigung.'); }
        if (!preg_match('/^[A-Za-z0-9_-]{1,64}$/', $id) || !isset($db->players->$id)) { flock($fp, LOCK_UN); fail(404, 'Spieler nicht gefunden.'); }
        $db->players->$id->isAdmin = !empty($in->val);
        $out = json_encode($db, JSON_UNESCAPED_UNICODE);
        @file_put_contents($dir . '/store.bak.json', $raw);
        ftruncate($fp, 0); rewind($fp); fwrite($fp, $out); fflush($fp);
        flock($fp, LOCK_UN); fclose($fp);
        echo json_encode(['ok' => true]);
        exit;
    }

    if ($in->op === 'pwlist') {
        flock($fp, LOCK_UN); fclose($fp);
        if (!$isAdmin) fail(403, 'Keine Admin-Berechtigung (Passwort falsch?).');
        echo json_encode(['ok' => true, 'pw' => $pws], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // setpw
    $id = isset($in->id) ? (string)$in->id : '';
    $new = isset($in->newpw) ? (string)$in->newpw : '';
    if ($new === '' || strlen($new) > 100) { flock($fp, LOCK_UN); fail(400, 'Bitte ein neues Passwort eingeben.'); }
    if ($id === 'admin') {
        if (!$isAdmin) { flock($fp, LOCK_UN); fail(403, 'Das bisherige Admin-Passwort ist falsch.'); }
        if (!isset($db->config) || !is_object($db->config)) $db->config = new stdClass();
        if (!isset($db->config->admin) || !is_object($db->config->admin)) $db->config->admin = (object)['name' => 'Fredde'];
        $db->config->admin->ph = hash('sha256', 'tg1:' . $new);
    } else {
        if (!preg_match('/^[A-Za-z0-9_-]{1,64}$/', $id) || !isset($db->players->$id)) { flock($fp, LOCK_UN); fail(404, 'Spieler nicht gefunden.'); }
        $self = ($arole === 'player' && isset($auth->id) && (string)$auth->id === $id && ($tokOk($id) || $playerOk($db, $id, $apw)));
        if (!$isAdmin && !$self) { flock($fp, LOCK_UN); fail(403, $arole === 'player' ? 'Bitte einmal ab- und wieder anmelden und es dann erneut versuchen.' : 'Admin-Passwort ist falsch.'); }
        $p = $db->players->$id;
        $p->ph = hash('sha256', 'tg2:' . $low($p->name) . ':' . $new);
        $p->hn = $p->name;
    }
    $pws->$id = $new;
    $out = json_encode($db, JSON_UNESCAPED_UNICODE);
    if ($raw !== false && trim($raw) !== '') @file_put_contents($dir . '/store.bak.json', $raw);
    ftruncate($fp, 0); rewind($fp); fwrite($fp, $out); fflush($fp);
    if (@file_put_contents($pwfile, json_encode($pws, JSON_UNESCAPED_UNICODE), LOCK_EX) === false) { flock($fp, LOCK_UN); fail(500, 'Passwortdatei konnte nicht gespeichert werden.'); }
    flock($fp, LOCK_UN); fclose($fp);
    echo json_encode(['ok' => true]);
    exit;
}

if (!isset($in->path)) fail(400, 'Ungültige Anfrage.');

$parts = explode('/', (string)$in->path);
$col = $parts[0];
$id  = isset($parts[1]) ? $parts[1] : null;
if (!in_array($col, $COLS, true)) fail(400, 'Unbekannte Sammlung.');
if ($id !== null && !preg_match('/^[A-Za-z0-9_-]{1,64}$/', $id)) fail(400, 'Ungültige ID.');
if (count($parts) > 2) fail(400, 'Ungültiger Pfad.');

flock($fp, LOCK_EX);
$raw = stream_get_contents($fp);
$db = ($raw !== false && trim($raw) !== '') ? json_decode($raw) : new stdClass();
if (!is_object($db)) $db = new stdClass();
if (!isset($db->$col) || !is_object($db->$col)) $db->$col = new stdClass();

$op = $in->op;
// Geschützte Felder: Passwort-Hashes und Admin-Rechte lassen sich nur über setpw/setadmin ändern
$protect = function ($old, $new) use ($col, $id) {
    if (!is_object($new)) return $new;
    if ($col === 'players') {
        unset($new->isAdmin);
        if (is_object($old)) {
            unset($new->ph, $new->hn);
            if (isset($old->ph)) $new->ph = $old->ph;
            $new->hn = isset($old->hn) ? $old->hn : (isset($old->name) ? $old->name : null);
            if (isset($old->isAdmin)) $new->isAdmin = $old->isAdmin;
        }
    } elseif ($col === 'config' && $id === 'admin') {
        unset($new->ph);
        if (is_object($old) && isset($old->ph)) $new->ph = $old->ph;
    }
    return $new;
};
$data = isset($in->data) ? $in->data : null;
$roundOld = ($col === 'config' && $id === 'round' && isset($db->config->round)) ? json_decode(json_encode($db->config->round)) : null;

if ($op === 'add') {
    if (!is_object($data)) fail(400, 'Daten fehlen.');
    $id = bin2hex(random_bytes(10));
    $db->$col->$id = $protect(null, $data);
} elseif ($id === null) {
    fail(400, 'ID fehlt.');
} elseif ($op === 'set') {
    if (!is_object($data)) fail(400, 'Daten fehlen.');
    $old = (isset($db->$col->$id) && is_object($db->$col->$id)) ? $db->$col->$id : null;
    $db->$col->$id = $protect($old, $data);
} elseif ($op === 'update') {
    if (!is_object($data)) fail(400, 'Daten fehlen.');
    $old = (isset($db->$col->$id) && is_object($db->$col->$id)) ? $db->$col->$id : null;
    $cur = $old ? clone $old : new stdClass();
    foreach ($data as $k => $v) $cur->$k = $v;
    $db->$col->$id = $protect($old, $cur);
} elseif ($op === 'delete') {
    unset($db->$col->$id);
} else {
    fail(400, 'Unbekannte Aktion.');
}

$out = json_encode($db, JSON_UNESCAPED_UNICODE);
if ($raw !== false && trim($raw) !== '') @file_put_contents($dir . '/store.bak.json', $raw);
ftruncate($fp, 0);
rewind($fp);
fwrite($fp, $out);
fflush($fp);
flock($fp, LOCK_UN);
fclose($fp);

echo json_encode(['ok' => true, 'id' => $id]);
if ($col === 'config' && $id === 'round' && ($op === 'set' || $op === 'update') && isset($db->config->round)) { lb_finish(); lbp_round_event($dir, $db, $roundOld, $db->config->round); }
