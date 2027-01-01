<?php
// Loaded first by every page: security headers, session, database and small helpers.
declare(strict_types=1);

ini_set('display_errors', '0');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; object-src 'none'; base-uri 'none'; form-action 'self'; frame-ancestors 'none'");
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

session_name('tower');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']), 'path' => '/']);
ini_set('session.use_strict_mode', '1');
session_start();

const STAGES = ['unpaid' => 'Not paid yet', 'waiting' => 'Waiting for the desk', 'approved' => 'Ready to drive', 'returned' => 'Returned', 'cancelled' => 'Cancelled'];
const BODIES = ['hatch' => 'Hatchback', 'sedan' => 'Sedan', 'suv' => 'SUV', 'jeep' => 'Jeep', 'van' => 'Van', 'sport' => 'Sports car'];
const FUELS = ['Petrol', 'Diesel', 'CNG', 'Electric'];
const GEARS = ['Manual', 'Automatic'];
const DAYS_SHOWN = 35;   // how far ahead a car can be booked
const LONGEST = 14;      // longest rental in days

define('ROOT', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . (defined('IN_ADMIN') ? '/..' : '') . '/');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
function db(): mysqli {
    static $db = null;
    if ($db) return $db;
    $file = __DIR__ . '/config.php';
    $c = require is_file($file) ? $file : __DIR__ . '/config.example.php';
    try {
        $db = new mysqli($c['host'], $c['user'], $c['password'], $c['database']);
    } catch (mysqli_sql_exception) {
        http_response_code(503);
        exit('<!doctype html><title>Database not found</title><p style="font:20px/1.5 sans-serif;max-width:34em;margin:4em auto">The database is not connected. Start MySQL, create a database called <b>carproject</b>, import <b>database/carproject.sql</b>, and check the values in <b>app/config.php</b>.</p>');
    }
    $db->set_charset('utf8mb4');
    return $db;
}
// Every query goes through here, with values sent separately from the SQL.
function run(string $sql, array $values = []): mysqli_stmt { $s = db()->prepare($sql); $s->execute($values); return $s; }
function rows(string $sql, array $values = []): array { return run($sql, $values)->get_result()->fetch_all(MYSQLI_ASSOC); }
function row(string $sql, array $values = []): ?array { return run($sql, $values)->get_result()->fetch_assoc() ?: null; }

function e(mixed $v): string { return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function money(int|string $n): string { return '₹' . preg_replace('/(?<=\d)(?=(\d\d)+\d$)/', ',', (string) (int) $n); }
function nice(string $date): string { return date('j M', strtotime($date)); }
function field(string $key, int $max = 190): string { $v = $_POST[$key] ?? ''; return is_string($v) ? mb_substr(trim($v), 0, $max) : ''; }
function go(string $to): never { header('Location: ' . ROOT . $to); exit; }
function say(string $text): void { $_SESSION['note'] = $text; }

function token(): string { return $_SESSION['token'] ??= bin2hex(random_bytes(32)); }
function hidden(): string { return '<input type="hidden" name="token" value="' . token() . '">'; }
// True only for a form that was sent from this site.
function sent(): bool {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return false;
    if (!hash_equals(token(), is_string($_POST['token'] ?? null) ? $_POST['token'] : '')) { http_response_code(419); exit('This page was open too long. Go back, reload and try again.'); }
    return true;
}

function me(): ?array { static $me = false; if ($me === false) $me = isset($_SESSION['uid']) ? row('SELECT id, name, email, is_admin FROM users WHERE id = ?', [$_SESSION['uid']]) : null; return $me; }
function need_login(): array { if ($m = me()) return $m; if ($_SERVER['REQUEST_METHOD'] === 'GET') $_SESSION['next'] = basename($_SERVER['SCRIPT_NAME']) . (empty($_SERVER['QUERY_STRING']) ? '' : '?' . $_SERVER['QUERY_STRING']); go('login.php'); }
function need_admin(): array { $m = me(); if (!$m) { $_SESSION['next'] = 'admin/index.php'; go('login.php'); } if (!$m['is_admin']) { http_response_code(403); exit('Only the desk can open this page.'); } return $m; }
function sign_in(int $id): never {
    session_regenerate_id(true); $next = $_SESSION['next'] ?? null; $_SESSION = ['uid' => $id]; token();
    $admin = row('SELECT is_admin FROM users WHERE id = ?', [$id])['is_admin'];
    go($next ?? ($admin ? 'admin/index.php' : 'index.php'));
}

function good_date(string $d): ?DateTimeImmutable { $x = DateTimeImmutable::createFromFormat('!Y-m-d', $d); return $x && $x->format('Y-m-d') === $d ? $x : null; }
// Checks a pair of dates. Returns the number of days, or 0 if they can't be booked.
function days(string $from, string $to): int {
    $a = good_date($from); $b = good_date($to); $today = new DateTimeImmutable('today');
    if (!$a || !$b || $a < $today || $b < $a || $b > $today->modify('+' . (DAYS_SHOWN - 1) . ' days')) return 0;
    $n = $a->diff($b)->days + 1; return $n <= LONGEST ? $n : 0;
}
function is_free(int $car, string $from, string $to): bool { return !row("SELECT id FROM bookings WHERE car_id = ? AND status IN ('unpaid','waiting','approved') AND start_date <= ? AND end_date >= ? LIMIT 1", [$car, $to, $from]); }

function top(string $title, string $class = ''): void {
    $m = me(); $note = $_SESSION['note'] ?? ''; unset($_SESSION['note']); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title) ?></title>
<link rel="icon" href="<?= ROOT ?>assets/icon.svg"><link rel="stylesheet" href="<?= ROOT ?>assets/style.css">
<script type="module" src="<?= ROOT ?>assets/app.js"></script>
</head>
<body class="<?= e($class) ?>">
<header class="bar"><a class="brand" href="<?= ROOT ?>index.php">Car Tower</a><nav>
<?php if (!$m): ?><a href="<?= ROOT ?>login.php">Log in</a><a href="<?= ROOT ?>register.php">Sign up</a>
<?php else: ?><?php if ($m['is_admin']): ?><a href="<?= ROOT ?>admin/index.php">Desk</a><?php endif ?><a href="<?= ROOT ?>trips.php">Trips</a><a href="<?= ROOT ?>feedback.php">Feedback</a><form method="post" action="<?= ROOT ?>logout.php"><?= hidden() ?><button>Log out</button></form><?php endif ?>
</nav></header>
<?php if ($note): ?><p class="note" role="status"><?= e($note) ?></p><?php endif;
}
function bottom(): void { echo "</body>\n</html>\n"; }
