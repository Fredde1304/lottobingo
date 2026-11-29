<?php
// Lotto-Bingo – einfache Datenablage auf dem eigenen Webspace.
// Speichert alles in data/store.json (mit Sicherungskopie data/store.bak.json).

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$dir  = __DIR__ . '/data';
$file = $dir . '/store.json';
$COLS = ['players', 'tips', 'draws', 'config'];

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

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    flock($fp, LOCK_SH);
    $raw = stream_get_contents($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    echo ($raw !== false && trim($raw) !== '') ? $raw : '{}';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail(405, 'Nur GET und POST erlaubt.');

$body = file_get_contents('php://input', false, null, 0, 1048576);
$in = json_decode($body);
if (!is_object($in) || !isset($in->op)) fail(400, 'Ungültige Anfrage.');

// ---- Lottozahlen: Quelle 1 = LottoNumberArchive (GitHub, zuverlässig, ca. 1-2 Tage Verzug),
//      Quelle 2 = LotteryExtreme Monatsarchiv (schnell, wird aus der Webseite ausgelesen) ----
if ($in->op === 'lotto') {
    fclose($fp);
    $get = function ($url) {
        $ua = 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Safari/605.1.15';
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 25, CURLOPT_USERAGENT => $ua, CURLOPT_HTTPHEADER => ['Accept-Language: de-DE,de;q=0.9']]);
            $r = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            return ($r !== false && $code === 200) ? $r : false;
        }
        if (ini_get('allow_url_fopen')) return @file_get_contents($url, false, stream_context_create(['http' => ['timeout' => 25, 'header' => "User-Agent: $ua\r\n"]]));
        return false;
    };
    $okNums = function ($v) { $v = array_values(array_unique(array_map('intval', $v))); sort($v); if (count($v) !== 6) return null; foreach ($v as $n) if ($n < 1 || $n > 49) return null; return $v; };
    $force = !empty($in->force);

    // Quelle 1: Archiv
    $cf = $dir . '/lotto_cache.json';
    $cache = file_exists($cf) ? json_decode((string)@file_get_contents($cf), true) : null;
    $age = is_array($cache) && isset($cache['t']) ? time() - $cache['t'] : 1e9;
    if ($age > 3600 || ($force && $age > 120)) {
        $raw = $get('https://johannesfriedrich.github.io/LottoNumberArchive/Lottonumbers_tidy_complete.json');
        $list = $raw !== false ? json_decode($raw, true) : null;
        if (is_array($list)) {
            $limit = time() - 400 * 86400; $m = [];
            foreach ($list as $r) {
                if (!isset($r['variable'], $r['date'], $r['value']) || $r['variable'] !== 'Lottozahl') continue;
                $q = explode('.', $r['date']); if (count($q) !== 3) continue;
                if (mktime(12, 0, 0, (int)$q[1], (int)$q[0], (int)$q[2]) < $limit) continue;
                $m[sprintf('%04d-%02d-%02d', (int)$q[2], (int)$q[1], (int)$q[0])][] = (int)$r['value'];
            }
            foreach ($m as $k => $v) { $v = $okNums($v); if ($v) $m[$k] = $v; else unset($m[$k]); }
            $cache = ['t' => time(), 'draws' => $m];
            @file_put_contents($cf, json_encode($cache), LOCK_EX);
        }
    }

    // Quelle 2: LotteryExtreme (aktueller + vorheriger Monat)
    $ff = $dir . '/lotto_fast.json';
    $fast = file_exists($ff) ? json_decode((string)@file_get_contents($ff), true) : null;
    $fage = is_array($fast) && isset($fast['t']) ? time() - $fast['t'] : 1e9;
    $ferr = null;
    if ($fage > 900 || ($force && $fage > 60)) {
        $m = []; $got = false;
        foreach ([0, -1] as $off) {
            $ts = strtotime(date('Y-m-01') . " $off month");
            $url = 'https://www.lotteryextreme.com/lotto_de/lotto-results_history(' . date('Y', $ts) . '-' . (int)date('n', $ts) . ')';
            $html = $get($url);
            if ($html === false) continue;
            $got = true;
            $t = preg_replace('/<(script|style)\b.*?<\/\1>/is', ' ', $html);
            $t = html_entity_decode(strip_tags(preg_replace('/</', ' <', $t)), ENT_QUOTES, 'UTF-8');
            $t = preg_replace('/\s+/u', ' ', $t);
            if (preg_match_all('/(\d{2})\.(\d{2})\.(\d{4}) ?(Mittwoch|Samstag)((?: [•·*\-]?\s?\d{1,2}){6})/u', $t, $mm, PREG_SET_ORDER)) {
                foreach ($mm as $x) {
                    preg_match_all('/\d{1,2}/', $x[5], $nn);
                    $v = $okNums($nn[0]);
                    if ($v) $m[sprintf('%04d-%02d-%02d', (int)$x[3], (int)$x[2], (int)$x[1])] = $v;
                }
            }
        }
        if ($got) { $fast = ['t' => time(), 'draws' => $m]; @file_put_contents($ff, json_encode($fast), LOCK_EX); }
        else $ferr = 'Schnelle Quelle nicht erreichbar';
    }

    if (!is_array($cache) && !is_array($fast)) fail(502, 'Die Lottozahlen konnten nicht abgerufen werden. Erlaubt dein Webspace Verbindungen nach außen (curl / allow_url_fopen)?');
    echo json_encode([
        'ok' => true,
        'fetched' => is_array($cache) ? $cache['t'] : null,
        'draws' => (object)(is_array($cache) ? $cache['draws'] : []),
        'fastFetched' => is_array($fast) ? $fast['t'] : null,
        'fast' => (object)(is_array($fast) ? $fast['draws'] : []),
        'fastError' => $ferr,
    ]);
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
