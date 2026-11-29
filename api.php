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
if (!is_object($in) || !isset($in->op, $in->path)) fail(400, 'Ungültige Anfrage.');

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
$data = isset($in->data) ? $in->data : null;

if ($op === 'add') {
    if (!is_object($data)) fail(400, 'Daten fehlen.');
    $id = bin2hex(random_bytes(10));
    $db->$col->$id = $data;
} elseif ($id === null) {
    fail(400, 'ID fehlt.');
} elseif ($op === 'set') {
    if (!is_object($data)) fail(400, 'Daten fehlen.');
    $db->$col->$id = $data;
} elseif ($op === 'update') {
    if (!is_object($data)) fail(400, 'Daten fehlen.');
    $cur = (isset($db->$col->$id) && is_object($db->$col->$id)) ? $db->$col->$id : new stdClass();
    foreach ($data as $k => $v) $cur->$k = $v;
    $db->$col->$id = $cur;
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
