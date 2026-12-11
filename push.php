<?php
// Lotto-Bingo – Push-Mitteilungen (Web Push, RFC 8030/8291/8292) ohne externe Bibliotheken.
// Schlüssel: data/vapid.json, Abos: data/push.json (beide im geschützten data-Ordner).

if (!defined('LB_PUSH')) {
define('LB_PUSH', 1);

function lbp_b64u($s) { return rtrim(strtr(base64_encode($s), '+/', '-_'), '='); }
function lbp_ub64($s) { $s = strtr((string)$s, '-_', '+/'); $p = strlen($s) % 4; if ($p) $s .= str_repeat('=', 4 - $p); return base64_decode($s, true); }

function lbp_pubpem($raw65) {
    $der = hex2bin('3059301306072a8648ce3d020106082a8648ce3d030107034200') . $raw65;
    return "-----BEGIN PUBLIC KEY-----\n" . chunk_split(base64_encode($der), 64, "\n") . "-----END PUBLIC KEY-----\n";
}

function lbp_newkey() {
    $k = openssl_pkey_new(['curve_name' => 'prime256v1', 'private_key_type' => OPENSSL_KEYTYPE_EC]);
    if (!$k) return null;
    $d = openssl_pkey_get_details($k);
    $pub = "\x04" . str_pad($d['ec']['x'], 32, "\0", STR_PAD_LEFT) . str_pad($d['ec']['y'], 32, "\0", STR_PAD_LEFT);
    openssl_pkey_export($k, $pem);
    return ['key' => $k, 'pub' => $pub, 'pem' => $pem];
}

// VAPID-Schlüssel laden oder einmalig erzeugen
function lbp_vapid($dir) {
    $f = $dir . '/vapid.json';
    $j = file_exists($f) ? json_decode((string)@file_get_contents($f), true) : null;
    if (is_array($j) && !empty($j['pub']) && !empty($j['pem'])) return $j;
    $k = lbp_newkey();
    if (!$k) return null;
    $j = ['pub' => lbp_b64u($k['pub']), 'pem' => $k['pem']];
    @file_put_contents($f, json_encode($j), LOCK_EX);
    return $j;
}

// DER-Signatur (ECDSA) -> 64 Byte r||s
function lbp_der2raw($der) {
    $o = 2; if (ord($der[1]) & 0x80) $o += ord($der[1]) & 0x7f;
    $out = '';
    for ($i = 0; $i < 2; $i++) {
        $o++; $len = ord($der[$o]); $o++;
        $v = substr($der, $o, $len); $o += $len;
        $v = ltrim($v, "\0");
        $out .= str_pad($v, 32, "\0", STR_PAD_LEFT);
    }
    return $out;
}

function lbp_jwt($aud, $vapid, $sub) {
    $h = lbp_b64u(json_encode(['typ' => 'JWT', 'alg' => 'ES256']));
    $c = lbp_b64u(json_encode(['aud' => $aud, 'exp' => time() + 12 * 3600, 'sub' => $sub]));
    $priv = openssl_pkey_get_private($vapid['pem']);
    if (!$priv || !openssl_sign($h . '.' . $c, $sig, $priv, OPENSSL_ALGO_SHA256)) return null;
    return $h . '.' . $c . '.' . lbp_b64u(lbp_der2raw($sig));
}

// Nutzlast nach RFC 8291 (aes128gcm) verschlüsseln
function lbp_encrypt($payload, $uaPubB64, $authB64) {
    $uaPub = lbp_ub64($uaPubB64); $auth = lbp_ub64($authB64);
    if (!$uaPub || strlen($uaPub) !== 65 || !$auth) return null;
    $as = lbp_newkey(); if (!$as) return null;
    $peer = openssl_pkey_get_public(lbp_pubpem($uaPub)); if (!$peer) return null;
    $ecdh = openssl_pkey_derive($peer, $as['key'], 32); if ($ecdh === false) return null;
    $ikm = hash_hkdf('sha256', $ecdh, 32, "WebPush: info\0" . $uaPub . $as['pub'], $auth);
    $salt = random_bytes(16);
    $cek = hash_hkdf('sha256', $ikm, 16, "Content-Encoding: aes128gcm\0", $salt);
    $nonce = hash_hkdf('sha256', $ikm, 12, "Content-Encoding: nonce\0", $salt);
    $ct = openssl_encrypt($payload . "\x02", 'aes-128-gcm', $cek, OPENSSL_RAW_DATA, $nonce, $tag);
    if ($ct === false) return null;
    return $salt . pack('N', 4096) . chr(65) . $as['pub'] . $ct . $tag;
}

function lbp_load($dir) {
    $j = file_exists($dir . '/push.json') ? json_decode((string)@file_get_contents($dir . '/push.json'), true) : null;
    return is_array($j) ? $j : [];
}
function lbp_save($dir, $subs) { @file_put_contents($dir . '/push.json', json_encode($subs), LOCK_EX); }

// An alle (oder ausgewählte) Abos senden; abgelaufene Abos werden entfernt
function lbp_send($dir, $msg, $filter = null) {
    if (!function_exists('curl_multi_init')) return ['sent' => 0, 'failed' => 0];
    $vapid = lbp_vapid($dir); if (!$vapid) return ['sent' => 0, 'failed' => 0];
    $subs = lbp_load($dir);
    $fixed = is_callable($msg) ? null : json_encode($msg, JSON_UNESCAPED_UNICODE);
    $mh = curl_multi_init(); $hs = [];
    foreach ($subs as $k => $s) {
        if ($filter && !$filter($s)) continue;
        $u = parse_url($s['endpoint']); if (empty($u['scheme']) || empty($u['host'])) continue;
        $jwt = lbp_jwt($u['scheme'] . '://' . $u['host'], $vapid, 'mailto:lotto-bingo@xkhlr.de'); if (!$jwt) continue;
        if ($fixed === null) { $m = $msg($s); if (!$m) continue; $body = json_encode($m, JSON_UNESCAPED_UNICODE); } else $body = $fixed;
        $enc = lbp_encrypt($body, $s['p256dh'], $s['auth']); if ($enc === null) continue;
        $ch = curl_init($s['endpoint']);
        curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $enc, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10,
            CURLOPT_HTTPHEADER => ['Content-Type: application/octet-stream', 'Content-Encoding: aes128gcm', 'TTL: 86400', 'Urgency: high',
                'Authorization: vapid t=' . $jwt . ', k=' . $vapid['pub']]]);
        curl_multi_add_handle($mh, $ch); $hs[$k] = $ch;
    }
    $run = null;
    do { $st = curl_multi_exec($mh, $run); if ($run) curl_multi_select($mh, 1.0); } while ($run && $st === CURLM_OK);
    $sent = 0; $failed = 0; $gone = false;
    foreach ($hs as $k => $ch) {
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($code >= 200 && $code < 300) $sent++;
        else { $failed++; if ($code === 404 || $code === 410) { unset($subs[$k]); $gone = true; } }
        curl_multi_remove_handle($mh, $ch); curl_close($ch);
    }
    curl_multi_close($mh);
    if ($gone) lbp_save($dir, $subs);
    return ['sent' => $sent, 'failed' => $failed];
}

// $mine: Zahlen des Spielers (oder null), $draws: alle Ziehungen der Runde (für den Gesamtstand)
function lbp_drawmsg($d, $mine = null, $draws = null) {
    $q = explode('-', (string)$d->date); $dd = count($q) === 3 ? $q[2] . '.' . $q[1] . '.' : (string)$d->date;
    $nums = array_map('intval', (array)$d->numbers); sort($nums);
    $body = 'Gezogen: ' . implode(', ', $nums) . '.';
    if (is_array($mine) && count($mine)) {
        $mine = array_map('intval', $mine);
        $hit = array_values(array_intersect($nums, $mine)); sort($hit);
        $u = [];
        if (is_array($draws)) foreach ($draws as $x) if (is_object($x) && isset($x->date, $x->numbers) && strcmp((string)$x->date, (string)$d->date) <= 0) foreach ($x->numbers as $n) $u[(int)$n] = 1;
        foreach ($nums as $n) $u[$n] = 1;
        $tot = 0; foreach ($mine as $n) if (isset($u[$n])) $tot++;
        $cnt = count($mine);
        if ($tot >= $cnt) $body .= ' 🎉 BINGO! Du hast alle ' . $cnt . ' Zahlen!';
        elseif ($hit) $body .= ' Deine Treffer: ' . implode(', ', $hit) . ' – du hast jetzt ' . $tot . ' von ' . $cnt . '.';
        else $body .= ' Diesmal kein Treffer – du hast weiter ' . $tot . ' von ' . $cnt . '.';
    } else $body .= ' Schau nach, wie viele Treffer du hast!';
    return ['title' => 'Neue Ziehung vom ' . $dd . ' 🎱', 'body' => $body, 'tag' => 'draw-' . $d->date, 'url' => './'];
}
function lbp_endmsg($name) {
    return ['title' => 'Wir haben einen Gewinner! 🎉', 'body' => $name . ' ist beendet – schau rein, wer gewonnen hat und wer an wen zahlt. Jetzt startet eine neue Runde: Wer ausgesetzt hat, kann wieder einsteigen.', 'tag' => 'round-end', 'url' => './'];
}

function lbp_rname($db, $r) {
    $n = isset($r->n) ? (string)$r->n : '';
    if ($n !== '' && isset($db->config->names->m->$n) && is_string($db->config->names->m->$n) && trim($db->config->names->m->$n) !== '') return trim($db->config->names->m->$n);
    if (!empty($r->deadline)) { $d = new DateTime('@' . intdiv((int)$r->deadline, 1000)); $d->setTimezone(new DateTimeZone('Europe/Berlin')); return 'Runde ab ' . $d->format('d.m.Y'); }
    return 'Runde ' . $n;
}

// Rundenwechsel erkennen und passende Mitteilung schicken
function lbp_round_event($dir, $db, $old, $new) {
    if (!is_object($new)) return;
    $on = is_object($old) && isset($old->n) ? (int)$old->n : null;
    $nn = isset($new->n) ? (int)$new->n : null;
    $newActive = !isset($new->active) || $new->active !== false;
    if ($nn !== null && $on !== null && $nn > $on && $newActive && empty($old->ended) && (!isset($old->active) || $old->active !== false)) {
        // neue Runde gestartet, während die alte noch lief -> alte gilt als beendet
        $m = lbp_endmsg(lbp_rname($db, $old)); $m['tag'] = 'round-' . $on;
        lbp_send($dir, $m);
    }
    if ($nn !== null && $nn === $on && $newActive) {
        // neue Ziehungen in derselben Runde
        $had = [];
        if (isset($old->draws) && is_array($old->draws)) foreach ($old->draws as $d) if (is_object($d) && isset($d->date)) $had[$d->date] = 1;
        $neu = [];
        if (isset($new->draws) && is_array($new->draws)) foreach ($new->draws as $d) if (is_object($d) && isset($d->date, $d->numbers) && !isset($had[$d->date])) $neu[] = $d;
        if ($neu) {
            // Zahlen-Meldungen nur an Spieler, die in dieser Runde mitspielen
            $in = [];
            if (isset($db->tips) && is_object($db->tips)) foreach ($db->tips as $tid => $t) if (is_object($t) && isset($t->round, $t->numbers) && (int)$t->round === $nn && is_array($t->numbers) && count($t->numbers) > 0) $in[(string)$tid] = $t->numbers;
            $all = isset($new->draws) && is_array($new->draws) ? $new->draws : [];
            foreach ($neu as $d) lbp_send($dir, function ($s) use ($in, $d, $all) { $id = isset($s['id']) ? (string)$s['id'] : ''; return isset($in[$id]) ? lbp_drawmsg($d, $in[$id], $all) : null; });
        }
    }
    if ($nn !== null && $nn === $on && !empty($new->ended) && empty($old->ended)) {
        $m = lbp_endmsg(lbp_rname($db, $new)); $m['tag'] = 'round-' . $nn;
        lbp_send($dir, $m);
    }
}

// Ruhmeshalle: geänderte Abzeichen an alle melden ($old/$new: {m: {"👑 Bingo-König": "Elli", ...}})
function lbp_fame_event($dir, $old, $new) {
    $o = (is_object($old) && isset($old->m) && is_object($old->m)) ? (array)$old->m : [];
    $n = (is_object($new) && isset($new->m) && is_object($new->m)) ? (array)$new->m : [];
    if (!$o || !$n) return;
    $lines = [];
    foreach ($n as $k => $v) {
        $v = (string)$v; $was = isset($o[$k]) ? (string)$o[$k] : '';
        if ($v === $was || $v === '') continue;
        $lines[] = $k . ': ' . $v . ($was !== '' ? ' (vorher ' . $was . ')' : ' (neu)');
    }
    if (!$lines) return;
    $body = count($lines) > 4 ? implode("\n", array_slice($lines, 0, 4)) . "\n… und " . (count($lines) - 4) . ' weitere' : implode("\n", $lines);
    lbp_send($dir, ['title' => 'Neues in der Ruhmeshalle 🏆', 'body' => $body, 'tag' => 'fame', 'url' => './#ruhm']);
}
}
