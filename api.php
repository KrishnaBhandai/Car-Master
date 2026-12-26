<?php
/* MindBot Turbo Race — online rooms and shared leaderboard.
   Upload next to index.html. Needs PHP 7.0+ and a writable folder. No database.
   To clear the online leaderboards, delete data/results.php and data/arcade.php in your file manager. */

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

define('DATA_DIR', __DIR__ . '/data');
define('GUARD', "<?php exit; ?>\n");   // stored files cannot be read through the web
define('MAX_PLAYERS', 40);
define('MAX_QUESTIONS', 15);
define('RACE_LIMIT', 480);             // seconds
define('STALE', 45);                   // seconds without contact = player has gone

function out($data) { echo json_encode($data); exit; }
function fail($msg) { out(array('ok' => false, 'error' => $msg)); }

/* Open a data file with an exclusive lock, let $fn change it, save it. */
function with_file($path, $create, $fn) {
    if (!$create && !is_file($path)) fail('Room not found / कोठा भेटिएन');
    $h = @fopen($path, 'c+');
    if (!$h) fail('Server cannot write. Check the permission of the data folder.');
    flock($h, LOCK_EX);
    $raw = stream_get_contents($h);
    $data = json_decode((string)substr($raw, strlen(GUARD)), true);
    if (!is_array($data)) $data = array();
    $result = $fn($data);
    rewind($h);
    ftruncate($h, 0);
    fwrite($h, GUARD . json_encode($data));
    fflush($h);
    flock($h, LOCK_UN);
    fclose($h);
    return $result;
}
function room_path($code) {
    if (!preg_match('/^\d{6}$/', $code)) fail('Enter the 6-digit room code.');
    return DATA_DIR . "/room_$code.php";
}
function str_in($in, $key) { return isset($in[$key]) && is_string($in[$key]) ? $in[$key] : ''; }
function clean_name($s) {
    $s = trim(preg_replace('/[\x00-\x1F\x7F\s]+/u', ' ', $s));
    preg_match('/^.{0,14}/u', $s, $m);
    return isset($m[0]) && $m[0] !== '' ? $m[0] : 'Student';
}
function new_player($name, $car) {
    return array('token' => bin2hex(random_bytes(12)), 'name' => $name, 'car' => $car,
        'score' => 0, 'correct' => 0, 'total' => 0, 'time' => 0, 'finish' => null,
        'done' => false, 'left' => false, 'seen' => time());
}
function ranked($players) {
    $list = array();
    foreach ($players as $pid => $p) { unset($p['token'], $p['seen']); $p['id'] = (string)$pid; $list[] = $p; }
    usort($list, function ($a, $b) {
        $fa = $a['finish'] !== null; $fb = $b['finish'] !== null;
        if ($fa !== $fb) return $fa ? -1 : 1;                       // finishers first
        if ($fa && $a['finish'] != $b['finish']) return $a['finish'] < $b['finish'] ? -1 : 1;
        if ($a['score'] != $b['score']) return $b['score'] - $a['score'];
        if ($a['time'] != $b['time']) return $a['time'] < $b['time'] ? -1 : 1;
        return 0;
    });
    foreach ($list as $i => &$p) $p['rank'] = $i + 1;
    return $list;
}
function view($room) {
    return array('ok' => true, 'code' => $room['code'], 'cls' => $room['cls'], 'subject' => $room['subject'],
        'deck' => $room['deck'], 'status' => $room['status'], 'host' => $room['host'],
        'startIn' => $room['startAt'] ? round($room['startAt'] - microtime(true), 2) : null,
        'players' => ranked($room['players']));
}
function finish_if_over(&$room) {
    if ($room['status'] !== 'racing') return;
    $over = microtime(true) - $room['startAt'] > RACE_LIMIT;
    if (!$over) {
        $over = true;
        foreach ($room['players'] as $p) {
            if (!$p['done'] && !$p['left'] && time() - $p['seen'] <= STALE) { $over = false; break; }
        }
    }
    if ($over) end_room($room);
}
function end_room(&$room) {
    $room['status'] = 'done';
    $match = array('date' => time() * 1000, 'code' => $room['code'], 'cls' => $room['cls'],
        'subject' => $room['subject'], 'players' => array());
    foreach (ranked($room['players']) as $p) {
        if ($p['total'] < 1) continue;
        $match['players'][] = array('name' => $p['name'], 'rank' => $p['rank'], 'correct' => $p['correct'],
            'total' => $p['total'], 'finish' => $p['finish'], 'score' => $p['score']);
    }
    if (!$match['players']) return;
    with_file(DATA_DIR . '/results.php', true, function (&$all) use ($match) {
        array_unshift($all, $match);
        $all = array_slice($all, 0, 300);
    });
}

/* ---------- request ---------- */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('POST only');
$body = file_get_contents('php://input', false, null, 0, 8192);
$in = json_decode($body, true);
if (!is_array($in)) fail('Bad request');
if (!is_dir(DATA_DIR) && !@mkdir(DATA_DIR, 0755, true)) fail('Server cannot create the data folder.');
if (!is_file(DATA_DIR . '/index.html')) @file_put_contents(DATA_DIR . '/index.html', '');
$action = str_in($in, 'action');

if ($action === 'leaderboard') {
    $read = function ($name) {
        if (!is_file(DATA_DIR . "/$name.php")) return array();
        return with_file(DATA_DIR . "/$name.php", true, function (&$all) { return $all; });
    };
    out(array('ok' => true, 'matches' => $read('results'), 'arcade' => $read('arcade')));
}

/* Car Master score */
if ($action === 'arcade') {
    $score = isset($in['score']) && is_int($in['score']) ? $in['score'] : 0;
    if ($score < 1 || $score > 100000) fail('Bad score');
    $row = array('name' => clean_name(str_in($in, 'name')), 'score' => $score,
        'mode' => str_in($in, 'mode') === 'dual' ? 'dual' : 'single', 'date' => time() * 1000);
    with_file(DATA_DIR . '/arcade.php', true, function (&$all) use ($row) {
        $all[] = $row;
        usort($all, function ($a, $b) { return $b['score'] - $a['score']; });
        $all = array_slice($all, 0, 200);
    });
    out(array('ok' => true));
}

if ($action === 'create') {
    $files = glob(DATA_DIR . '/room_*.php') ?: array();
    foreach ($files as $i => $f) if (time() - filemtime($f) > 6 * 3600) { @unlink($f); unset($files[$i]); }
    if (count($files) >= 200) fail('Too many rooms are open. Try again later.');

    $cls = str_in($in, 'cls'); $subject = str_in($in, 'subject');
    if (!in_array($cls, array('67', '8', '910'), true)) fail('Bad class');
    if (!in_array($subject, array('all', 'math', 'science', 'computer', 'gk'), true)) fail('Bad subject');
    $deck = array();
    foreach (array_slice(isset($in['deck']) && is_array($in['deck']) ? $in['deck'] : array(), 0, 40) as $d) {
        if (is_array($d) && count($d) === 2 && in_array($d[0], array('math', 'science', 'computer', 'gk'), true)
            && is_int($d[1]) && $d[1] >= 0 && $d[1] < 500) $deck[] = array($d[0], $d[1]);
    }
    if (count($deck) < 5) fail('Bad question list');

    do { $code = (string)random_int(100000, 999999); } while (is_file(room_path($code)));
    $me = new_player(clean_name(str_in($in, 'name')), 0);
    $out = with_file(room_path($code), true, function (&$room) use ($code, $cls, $subject, $deck, $me) {
        $room = array('code' => $code, 'cls' => $cls, 'subject' => $subject, 'deck' => $deck,
            'status' => 'lobby', 'startAt' => null, 'host' => '1', 'next' => 2,
            'players' => array('1' => $me));
        return view($room) + array('pid' => '1', 'token' => $me['token']);
    });
    out($out);
}

$path = room_path(str_in($in, 'code'));

if ($action === 'join') {
    $name = clean_name(str_in($in, 'name'));
    out(with_file($path, false, function (&$room) use ($name) {
        if (!$room) return array('ok' => false, 'error' => 'Room not found');
        if ($room['status'] !== 'lobby') return array('ok' => false, 'error' => 'This race has already started.');
        if (count($room['players']) >= MAX_PLAYERS) return array('ok' => false, 'error' => 'Room is full.');
        $taken = array();
        foreach ($room['players'] as $p) $taken[] = $p['name'];
        $unique = $name; $n = 2;
        while (in_array($unique, $taken, true)) $unique = $name . ' ' . $n++;
        $pid = (string)$room['next']++;
        $me = new_player($unique, ((int)$pid - 1) % 4);
        $room['players'][$pid] = $me;
        return view($room) + array('pid' => $pid, 'token' => $me['token']);
    }));
}

/* Everything below needs the player's own token. */
$pid = str_in($in, 'pid'); $token = str_in($in, 'token');
out(with_file($path, false, function (&$room) use ($in, $action, $pid, $token) {
    if (!$room || !isset($room['players'][$pid]) || !hash_equals($room['players'][$pid]['token'], $token))
        return array('ok' => false, 'error' => 'Room not found or session ended.');
    $p = &$room['players'][$pid];
    $p['seen'] = time();

    // the host's job passes to someone else if the host goes away before the start
    $h = isset($room['players'][$room['host']]) ? $room['players'][$room['host']] : null;
    if ($room['status'] === 'lobby' && (!$h || time() - $h['seen'] > STALE)) $room['host'] = $pid;

    if ($action === 'leave') {
        if ($room['status'] === 'lobby') { unset($p); unset($room['players'][$pid]); if ($room['host'] === $pid) $room['host'] = (string)key($room['players']); }
        else $p['left'] = true;
        finish_if_over($room);
        return array('ok' => true);
    }
    if ($action === 'start') {
        if ($room['host'] !== $pid) return array('ok' => false, 'error' => 'Only the host can start.');
        if ($room['status'] === 'lobby') { $room['status'] = 'racing'; $room['startAt'] = microtime(true) + 4; }
    } elseif ($action === 'sync') {
        $p['left'] = false;
        $g = isset($in['progress']) && is_array($in['progress']) ? $in['progress'] : null;
        if ($g && $room['status'] === 'racing' && !$p['done'] && microtime(true) >= $room['startAt'] - 1) {
            $limit = min(MAX_QUESTIONS, count($room['deck']));
            $total = (int)(isset($g['total']) ? $g['total'] : 0);
            if ($total >= $p['total'] && $total <= $limit) {
                $p['total'] = $total;
                $p['correct'] = max(0, min($total, (int)(isset($g['correct']) ? $g['correct'] : 0)));
                $p['score'] = max(0, min($p['correct'] * 25, (int)(isset($g['score']) ? $g['score'] : 0)));
                $p['time'] = max(0, min($total * 25, round((float)(isset($g['time']) ? $g['time'] : 0), 1)));
                if ($p['score'] >= 100) $p['finish'] = round(max(0, microtime(true) - $room['startAt']), 1);
                $p['done'] = $p['score'] >= 100 || $total >= $limit;
            }
        }
    } elseif ($action === 'end') {
        if ($room['host'] !== $pid) return array('ok' => false, 'error' => 'Only the host can end the race.');
        if ($room['status'] === 'racing') end_room($room);
    } else {
        return array('ok' => false, 'error' => 'Unknown action');
    }
    finish_if_over($room);
    return view($room);
}));
