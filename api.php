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
// Antworten komprimieren (spart Datenverkehr), sofern der Server das nicht schon selbst macht
if (!ini_get('zlib.output_compression') && function_exists('ob_gzhandler')) ob_start('ob_gzhandler');

$dir  = __DIR__ . '/data';
$file = $dir . '/store.json';
$COLS = ['players', 'tips', 'draws', 'config'];
require_once __DIR__ . '/push.php';
function lb_finish() { while (ob_get_level() > 0) @ob_end_flush(); if (function_exists('fastcgi_finish_request')) { @fastcgi_finish_request(); } else { @flush(); } ignore_user_abort(true); }

function fail($code, $msg) {
    http_response_code($code);
    echo json_encode(['ok' => false, 'error' => $msg]);
    exit;
}

// ---- Anmeldung, Schlüssel (Tokens) und Passwörter ----
define('LB_ADMIN_DEFAULT', '9e94eecac93dbbd7dff7af2ccc539c4dfa6b4678d4387917e2be18aa52e6328c');
define('LB_TOKEN_TOUCH', 86400);      // letzte Nutzung höchstens einmal am Tag speichern
// Anmeldung läuft ab, wenn die Seite 14 Tage nicht geöffnet wurde. Weil die letzte Nutzung nur einmal am Tag
// gespeichert wird, kommt dieser eine Tag dazu – so wird niemand vor Ablauf der 14 Tage abgemeldet.
define('LB_TOKEN_IDLE', 14 * 86400 + LB_TOKEN_TOUCH);
function lb_low($t) { $t = trim((string)$t); return function_exists('mb_strtolower') ? mb_strtolower($t, 'UTF-8') : strtolower($t); }
function lb_tokens_load($dir) { $f = $dir . '/tokens.json'; $t = file_exists($f) ? json_decode((string)@file_get_contents($f), true) : null; return is_array($t) ? $t : []; }
function lb_tokens_save($dir, $toks) {   // erst fertig schreiben, dann austauschen: so liest niemand eine halb geschriebene Datei
    $f = $dir . '/tokens.json'; $tmp = $f . '.' . bin2hex(random_bytes(4)) . '.tmp';
    if (@file_put_contents($tmp, json_encode($toks)) === false || !@rename($tmp, $f)) @unlink($tmp);
}
// Passwort prüfen. Neu: sicherer Hash (ph2, password_hash). Der alte Hash (ph) bleibt erhalten,
// damit ein Zurücksetzen auf die alte Version weiter funktioniert. ph2 gilt nur, solange ph unverändert ist.
function lb_pw_ok($db, $id, $pw) {
    if (!is_string($pw) || $pw === '' || !is_object($db)) return false;
    if ($id === 'admin') {
        $a = (isset($db->config->admin) && is_object($db->config->admin)) ? $db->config->admin : new stdClass();
        $ph = (isset($a->ph) && is_string($a->ph)) ? $a->ph : LB_ADMIN_DEFAULT;
        if (isset($a->ph2, $a->ph2src) && $a->ph2src === $ph) return password_verify($pw, $a->ph2);
        return hash_equals($ph, hash('sha256', 'tg1:' . $pw));
    }
    if (!is_string($id) || !isset($db->players->$id) || !is_object($db->players->$id)) return false;
    $p = $db->players->$id;
    if (!isset($p->ph) || !is_string($p->ph)) return false;
    if (isset($p->ph2, $p->ph2src) && $p->ph2src === $p->ph) return password_verify($pw, $p->ph2);
    $hn = isset($p->hn) ? $p->hn : $p->name;
    return hash_equals($p->ph, hash('sha256', 'tg2:' . lb_low($hn) . ':' . $pw));
}
// nach erfolgreicher Anmeldung: sicheren Hash ergänzen, falls er fehlt oder veraltet ist
function lb_pw_upgrade($db, $id, $pw) {
    if ($id === 'admin') {
        if (!isset($db->config) || !is_object($db->config)) $db->config = new stdClass();
        if (!isset($db->config->admin) || !is_object($db->config->admin)) $db->config->admin = (object)['name' => 'Fredde'];
        $o = $db->config->admin; $ph = (isset($o->ph) && is_string($o->ph)) ? $o->ph : LB_ADMIN_DEFAULT;
        if (!isset($o->ph)) $o->ph = $ph;
    } else { $o = $db->players->$id; $ph = $o->ph; }
    if (isset($o->ph2, $o->ph2src) && $o->ph2src === $ph) return false;
    $o->ph2 = password_hash($pw, PASSWORD_DEFAULT); $o->ph2src = $ph;
    return true;
}
// neues Passwort setzen (alter und neuer Hash, damit beide Versionen der Seite damit klarkommen)
function lb_pw_set($db, $id, $new) {
    if ($id === 'admin') {
        if (!isset($db->config) || !is_object($db->config)) $db->config = new stdClass();
        if (!isset($db->config->admin) || !is_object($db->config->admin)) $db->config->admin = (object)['name' => 'Fredde'];
        $o = $db->config->admin; $o->ph = hash('sha256', 'tg1:' . $new);
    } else {
        $o = $db->players->$id; $o->ph = hash('sha256', 'tg2:' . lb_low($o->name) . ':' . $new); $o->hn = $o->name;
    }
    $o->ph2 = password_hash($new, PASSWORD_DEFAULT); $o->ph2src = $o->ph;
}
// Wer fragt an? Liefert ['id' => 'admin' | Spieler-ID, 'admin' => bool] oder null.
// Erkennt den Schlüssel (Token); ältere Sitzungen dürfen sich noch per Passwort ausweisen.
function lb_whoami($dir, $db, $auth) {
    if (!is_object($auth)) return null;
    $id = null;
    $tok = isset($auth->token) ? (string)$auth->token : '';
    if ($tok !== '') {
        $toks = lb_tokens_load($dir);
        if (isset($toks[$tok]['id'])) {
            $u = isset($toks[$tok]['u']) ? (int)$toks[$tok]['u'] : time();   // ältere Schlüssel: Zählung beginnt jetzt
            if (time() - $u > LB_TOKEN_IDLE) { unset($toks[$tok]); lb_tokens_save($dir, $toks); }
            else {
                $tid = (string)$toks[$tok]['id'];
                $claim = (isset($auth->role) && $auth->role === 'admin') ? 'admin' : (isset($auth->id) ? (string)$auth->id : $tid);
                if ($claim === $tid) {
                    $id = $tid;
                    if (!isset($toks[$tok]['u']) || time() - $u > LB_TOKEN_TOUCH) { $toks[$tok]['u'] = time(); lb_tokens_save($dir, $toks); }
                }
            }
        }
    }
    if ($id === null && isset($auth->pw) && is_string($auth->pw) && $auth->pw !== '') {
        $cid = (isset($auth->role) && $auth->role === 'admin') ? 'admin' : (isset($auth->id) ? (string)$auth->id : '');
        if ($cid !== '' && lb_pw_ok($db, $cid, $auth->pw)) $id = $cid;
    }
    if ($id === null) return null;
    if ($id === 'admin') return ['id' => 'admin', 'admin' => true];
    if (!is_object($db) || !isset($db->players->$id) || !is_object($db->players->$id)) return null;
    return ['id' => $id, 'admin' => isset($db->players->$id->isAdmin) && $db->players->$id->isAdmin === true];
}
// Daten für die Seite: ohne Passwort-Hashes
function lb_public($db) {
    if (!is_object($db)) return new stdClass();
    if (isset($db->players) && is_object($db->players)) foreach ($db->players as $p) if (is_object($p)) unset($p->ph, $p->ph2, $p->ph2src, $p->hn);
    if (isset($db->config->admin) && is_object($db->config->admin)) unset($db->config->admin->ph, $db->config->admin->ph2, $db->config->admin->ph2src);
    return $db;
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
    $db = ($raw !== false && trim($raw) !== '') ? json_decode($raw) : null;
    // Daten nur für angemeldete Spieler (Schlüssel im Kopf "X-LB-Token"); sonst leer -> Anmeldeseite
    $gtok = isset($_SERVER['HTTP_X_LB_TOKEN']) ? (string)$_SERVER['HTTP_X_LB_TOKEN'] : '';
    if ($gtok === '' || !lb_whoami($dir, $db, (object)['token' => $gtok])) { header('X-LB-Login: 0'); echo '{}'; exit; }
    $outj = json_encode(lb_public($db), JSON_UNESCAPED_UNICODE);
    // unverändert seit dem letzten Abruf? Dann nur "304" statt aller Daten schicken
    $etag = '"' . md5($outj) . '"';
    header('ETag: ' . $etag);
    // Vergleich tolerant: manche Server hängen beim Komprimieren "-gzip" o. Ä. an oder machen ein schwaches W/-ETag daraus
    $inm = isset($_SERVER['HTTP_IF_NONE_MATCH']) ? (string)$_SERVER['HTTP_IF_NONE_MATCH'] : '';
    if ($inm !== '' && strpos($inm, md5($outj)) !== false) { while (ob_get_level() > 0) @ob_end_clean(); http_response_code(304); exit; }
    echo $outj;
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && !$cron) fail(405, 'Nur GET und POST erlaubt.');

// Automatischer Abruf ist abgeschaltet: Zahlen werden nur noch abgerufen, wenn jemand in der App auf
// „Zahlen abrufen“ tippt. Zum Wieder-Einschalten LB_AUTO_FETCH auf true setzen.
define('LB_AUTO_FETCH', false);
if ($cron && !LB_AUTO_FETCH) { fclose($fp); echo json_encode(['ok' => true, 'skipped' => 'automatischer Abruf ist abgeschaltet']); exit; }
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
    $sdb = json_decode((string)@file_get_contents($file));
    $pme = lb_whoami($dir, $sdb, isset($in->auth) ? $in->auth : null);
    $ok = $pme && $pme['admin'];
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
    $peek = !empty($in->peek) && !$cron;   // nur Zwischenspeicher lesen, keine Lotto-Seite abfragen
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
        if (!$peek && ($age > $src['ttl'] || ($force && $age > 60 && $src['ttl'] <= 900))) { // das große GitHub-Archiv nicht jede Minute neu laden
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
    if (!$any && $peek) { echo json_encode(['ok' => true, 'sources' => $out, 'added' => []], JSON_UNESCAPED_UNICODE); exit; }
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
        // nur den eigenen Status melden: Schlüssel muss zur ID passen
        $ptoks = lb_tokens_load($dir); $ptok = isset($in->token) ? (string)$in->token : '';
        if ($ptok === '' || !isset($ptoks[$ptok]['id']) || (string)$ptoks[$ptok]['id'] !== $id) { flock($h, LOCK_UN); fclose($h); fail(403, 'Nicht angemeldet.'); }
        $on[$id] = ['t' => time(), 'off' => !empty($in->off)];
        ftruncate($h, 0); rewind($h); fwrite($h, json_encode($on)); fflush($h);
    }
    flock($h, LOCK_UN); fclose($h);
    if ($in->op === 'ping') { echo json_encode(['ok' => true]); exit; }
    echo json_encode(['ok' => true, 'now' => time(), 'online' => (object)$on]);
    exit;
}

// ---- Anmeldung und Passwörter ----
// Passwörter werden nicht mehr im Klartext gespeichert. Eine vorhandene data/passwords.json bleibt
// unangetastet liegen (für ein Zurücksetzen auf die alte Version) und wird nicht mehr ausgeliefert.
if ($in->op === 'setpw' || $in->op === 'pwlist' || $in->op === 'login' || $in->op === 'setadmin') {
    flock($fp, LOCK_EX);
    $raw = stream_get_contents($fp);
    $db = ($raw !== false && trim($raw) !== '') ? json_decode($raw) : new stdClass();
    if (!is_object($db)) $db = new stdClass();
    $save = function () use ($fp, $db, $raw, $dir) {
        if ($raw !== false && trim($raw) !== '') @file_put_contents($dir . '/store.bak.json', $raw);
        ftruncate($fp, 0); rewind($fp); fwrite($fp, json_encode($db, JSON_UNESCAPED_UNICODE)); fflush($fp);
    };
    $done = function ($res) use ($fp) { flock($fp, LOCK_UN); fclose($fp); echo json_encode($res, JSON_UNESCAPED_UNICODE); exit; };
    $deny = function ($code, $msg) use ($fp) { flock($fp, LOCK_UN); fclose($fp); fail($code, $msg); };

    if ($in->op === 'login') {
        // Anmeldung per Name (neu) oder per ID (ältere Seite / Passwortabfrage)
        $lpw = isset($in->pw) ? (string)$in->pw : '';
        $id = isset($in->id) ? (string)$in->id : '';
        if ($id === '' && isset($in->name)) {
            $nm = lb_low($in->name);
            $an = (isset($db->config->admin->name) && is_string($db->config->admin->name)) ? $db->config->admin->name : 'Fredde';
            if ($nm !== '' && $nm === lb_low($an)) $id = 'admin';
            elseif ($nm !== '' && isset($db->players) && is_object($db->players)) foreach ($db->players as $pid => $p) if (is_object($p) && isset($p->name) && lb_low($p->name) === $nm) { $id = (string)$pid; break; }
        }
        if ($id === '' || !lb_pw_ok($db, $id, $lpw)) { usleep(700000); $deny(403, 'Name oder Passwort ist falsch.'); }
        if (lb_pw_upgrade($db, $id, $lpw)) $save();
        $toks = lb_tokens_load($dir);
        // abgelaufene Schlüssel aufräumen
        foreach ($toks as $k => $x) { $u = isset($x['u']) ? (int)$x['u'] : (isset($x['t']) ? (int)$x['t'] : 0); if (isset($x['u']) && time() - $u > LB_TOKEN_IDLE) unset($toks[$k]); }
        $tok = bin2hex(random_bytes(24));
        $toks[$tok] = ['id' => $id, 't' => time(), 'u' => time()];
        if (count($toks) > 300) { uasort($toks, function ($a, $b) { return $b['t'] - $a['t']; }); $toks = array_slice($toks, 0, 300, true); }
        lb_tokens_save($dir, $toks);
        $done(['ok' => true, 'token' => $tok, 'id' => $id, 'role' => $id === 'admin' ? 'admin' : 'player']);
    }

    $me = lb_whoami($dir, $db, isset($in->auth) ? $in->auth : null);
    $isAdmin = $me && $me['admin'];

    if ($in->op === 'setadmin') {
        $id = isset($in->id) ? (string)$in->id : '';
        if (!$isAdmin) $deny(403, 'Keine Admin-Berechtigung.');
        if (!preg_match('/^[A-Za-z0-9_-]{1,64}$/', $id) || !isset($db->players->$id)) $deny(404, 'Spieler nicht gefunden.');
        $db->players->$id->isAdmin = !empty($in->val);
        $save();
        $done(['ok' => true]);
    }

    if ($in->op === 'pwlist') {
        if (!$isAdmin) $deny(403, 'Keine Admin-Berechtigung (Passwort falsch?).');
        // Passwörter werden nicht mehr angezeigt – nur neu vergeben
        $done(['ok' => true, 'pw' => new stdClass(), 'hidden' => true]);
    }

    // setpw
    $id = isset($in->id) ? (string)$in->id : '';
    $new = isset($in->newpw) ? (string)$in->newpw : '';
    if ($new === '' || strlen($new) > 100) $deny(400, 'Bitte ein neues Passwort eingeben.');
    if ($id === 'admin') {
        if (!$me || $me['id'] !== 'admin') $deny(403, 'Das bisherige Admin-Passwort ist falsch.');
    } else {
        if (!preg_match('/^[A-Za-z0-9_-]{1,64}$/', $id) || !isset($db->players->$id) || !is_object($db->players->$id)) $deny(404, 'Spieler nicht gefunden.');
        if (!$isAdmin && !($me && $me['id'] === $id)) $deny(403, 'Bitte einmal ab- und wieder anmelden und es dann erneut versuchen.');
    }
    lb_pw_set($db, $id, $new);
    $save();
    $done(['ok' => true]);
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
// Wer darf was? Ohne gültige Anmeldung darf niemand etwas ändern.
$me = lb_whoami($dir, $db, isset($in->auth) ? $in->auth : null);
if (!$me) fail(403, 'Bitte einmal ab- und wieder anmelden und es dann erneut versuchen.');
$isAdmin = $me['admin'];
// Geschützte Felder: Passwort-Hashes und Admin-Rechte lassen sich nur über setpw/setadmin ändern
$protect = function ($old, $new) use ($col, $id) {
    if (!is_object($new)) return $new;
    if ($col === 'players') {
        unset($new->isAdmin, $new->ph2, $new->ph2src);
        if (is_object($old)) {
            unset($new->ph, $new->hn);
            foreach (['ph', 'ph2', 'ph2src', 'isAdmin'] as $f) if (isset($old->$f)) $new->$f = $old->$f;
            $new->hn = isset($old->hn) ? $old->hn : (isset($old->name) ? $old->name : null);
        }
    } elseif ($col === 'config' && $id === 'admin') {
        unset($new->ph, $new->ph2, $new->ph2src);
        if (is_object($old)) foreach (['ph', 'ph2', 'ph2src'] as $f) if (isset($old->$f)) $new->$f = $old->$f;
    }
    return $new;
};
$data = isset($in->data) ? $in->data : null;
$roundOld = ($col === 'config' && $id === 'round' && isset($db->config->round)) ? json_decode(json_encode($db->config->round)) : null;
$renameFrom = null;

if (!$isAdmin) {
    // Normale Spieler: nur der eigene Tipp, das eigene Profil und das Abhaken von Zahlungen an sich selbst
    $no = function () { fail(403, 'Das darf nur der Admin.'); };
    $old = ($id !== null && isset($db->$col->$id) && is_object($db->$col->$id)) ? $db->$col->$id : null;
    if ($col === 'tips' && $id === $me['id'] && in_array($op, ['set', 'update', 'delete'], true)) {
        if ($op !== 'delete' && !is_object($data)) fail(400, 'Daten fehlen.');
        $new = null;
        if ($op === 'set') $new = $data;
        elseif ($op === 'update') { $new = $old ? clone $old : new stdClass(); foreach ($data as $k => $v) $new->$k = $v; }
        $okList = function ($v, $max) { if (!is_array($v) || count($v) > $max) return false; $s = []; foreach ($v as $n) { if (is_string($n) && ctype_digit($n)) $n = (int)$n; if (!is_int($n) || $n < 1 || $n > 49 || isset($s[$n])) return false; $s[$n] = 1; } return true; };
        if ($new && ((isset($new->numbers) && !$okList($new->numbers, 10)) || (isset($new->prev) && !$okList($new->prev, 10)))) fail(400, 'Ungültige Zahlen.');
        // Nach Spielbeginn bleiben die Zahlen der laufenden Runde fest
        $rc = (isset($db->config->round) && is_object($db->config->round)) ? $db->config->round : null;
        if ($rc && (!isset($rc->active) || $rc->active !== false)) {
            $rn = isset($rc->n) ? (int)$rc->n : 1;
            $lock = !empty($rc->ended) || (!empty($rc->deadline) && time() * 1000 > (float)$rc->deadline);
            $inOld = $old && isset($old->round) && (int)$old->round === $rn;
            $inNew = $new && isset($new->round) && (int)$new->round === $rn;
            $same = $old && $new && isset($old->numbers, $new->numbers) && json_encode($old->numbers) === json_encode($new->numbers);
            if ($lock && (($inOld && !$inNew) || ($inNew && (!$inOld || !$same)))) fail(403, 'Die Runde hat schon begonnen – deine Zahlen können jetzt nicht mehr geändert werden.');
        }
    } elseif ($col === 'players' && $id === $me['id'] && $op === 'update' && $old) {
        if (!is_object($data)) fail(400, 'Daten fehlen.');
        // nur diese Angaben darf ein Spieler selbst ändern
        $f = new stdClass();
        foreach (['name', 'paypal', 'ppmail', 'notify', 'nmail', 'pushhint'] as $k) if (property_exists($data, $k)) $f->$k = $data->$k;
        $data = $f;
        if (isset($data->name)) {
            $nn = trim((string)$data->name);
            if ($nn === '' || strlen($nn) > 120) fail(400, 'Bitte einen gültigen Namen eingeben.');
            $an = (isset($db->config->admin->name) && is_string($db->config->admin->name)) ? $db->config->admin->name : 'Fredde';
            if (lb_low($nn) === lb_low($an)) fail(409, 'Diesen Namen gibt es schon.');
            foreach ($db->players as $pid => $p) if ((string)$pid !== $id && is_object($p) && isset($p->name) && lb_low($p->name) === lb_low($nn)) fail(409, 'Diesen Namen gibt es schon.');
            $data->name = $nn;
            if (isset($old->name) && $old->name !== $nn) $renameFrom = (string)$old->name;
        }
    } elseif ($col === 'config' && $id === 'paid' && $op === 'set') {
        if (!is_object($data) || !isset($data->m) || !is_object($data->m)) fail(400, 'Daten fehlen.');
        // Spieler dürfen nur Zahlungen abhaken, an denen sie selbst beteiligt sind – als Zahler oder Empfänger (Schlüssel "von>an:Betrag")
        $a = ($old && isset($old->m)) ? json_decode(json_encode($old->m), true) : [];
        $b = json_decode(json_encode($data->m), true);
        if (!is_array($a)) $a = [];
        if (!is_array($b)) $b = [];
        foreach (array_unique(array_merge(array_keys($a), array_keys($b))) as $rk) {
            $x = isset($a[$rk]) && is_array($a[$rk]) ? $a[$rk] : []; $y = isset($b[$rk]) && is_array($b[$rk]) ? $b[$rk] : [];
            foreach (array_unique(array_merge(array_keys($x), array_keys($y))) as $k) {
                $vx = isset($x[$k]) ? $x[$k] : null; $vy = isset($y[$k]) ? $y[$k] : null;
                if ($vx === $vy) continue;
                if (!preg_match('/^([A-Za-z0-9_-]*)>([A-Za-z0-9_-]+):\d+(\|f)?$/', (string)$k, $km) || ($km[1] !== $me['id'] && $km[2] !== $me['id'])) $no();
            }
        }
    } else $no();
}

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

// Spieler hat sich selbst umbenannt: Namen auch in den abgeschlossenen Runden nachziehen
if ($renameFrom !== null && isset($db->draws) && is_object($db->draws)) {
    $ol = lb_low($renameFrom); $nn = $db->players->$id->name;
    foreach ($db->draws as $d) {
        if (!is_object($d) || !isset($d->results) || !is_array($d->results)) continue;
        foreach ($d->results as $x) if (is_object($x) && ((isset($x->id) && (string)$x->id === $id) || (empty($x->id) && isset($x->name) && lb_low($x->name) === $ol))) { $x->id = $id; $x->name = $nn; }
    }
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
