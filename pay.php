<?php
require __DIR__ . '/app/start.php';
$m = need_login();
$b = row("SELECT b.*, c.name, c.body, c.colour FROM bookings b JOIN cars c ON c.id = b.car_id WHERE b.id = ? AND b.user_id = ? AND b.status = 'unpaid'", [(int) (is_string($_GET['id'] ?? null) ? $_GET['id'] : 0), $m['id']]);
if (!$b) go('trips.php');
if (sent()) {
    db()->begin_transaction();
    $s = run("UPDATE bookings SET status = 'waiting' WHERE id = ? AND status = 'unpaid'", [$b['id']]);
    if ($s->affected_rows) run('INSERT INTO payments (booking_id, amount) VALUES (?, ?)', [$b['id'], $b['total']]);
    db()->commit(); say('Paid. The desk will get your car ready.'); go('trips.php');
}
top('Turn the key to pay', 'desk night'); ?>
<main class="ignite"><svg class="scene" data-car="<?= e($b['body']) ?>" data-colour="<?= e($b['colour']) ?>" data-lights></svg>
<form method="post" id="pay"><?= hidden() ?><h1>Turn the key to pay <?= money($b['total']) ?></h1><p>A demo. No card is asked for and no money moves.</p>
<div class="lock"><button type="button" id="key" role="slider" aria-label="Key" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-valuetext="Off"><svg viewBox="-100 -100 200 200" aria-hidden="true"><circle r="70" fill="#9a8f9e"/><circle r="56" fill="#d9d2dc"/><path d="M-15 -62Q-34 -50 -34 0T-15 62H15Q34 50 34 0T15 -62Z" fill="#1c0a1a"/><circle cy="36" r="10" fill="#d9d2dc"/><rect x="-5" y="-40" width="10" height="44" rx="5" fill="#5d4a5b"/></svg></button><span>Off</span><span>Paid</span></div></form></main>
<?php bottom();
