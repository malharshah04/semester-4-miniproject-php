<?php
require __DIR__ . '/app/start.php';
$m = need_login();
$q = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET; $s = fn($k) => is_string($q[$k] ?? null) ? $q[$k] : '';
$car = row('SELECT * FROM cars WHERE id = ? AND active = 1', [(int) $s('car')]); $from = $s('from'); $to = $s('to'); $n = days($from, $to);
if (!$car || !$n) { say('Pick a car and your days first.'); go('index.php'); }
$wrong = '';
if (sent()) {
    $pickup = field('pickup', 120); $dest = field('destination', 120);
    if (mb_strlen($pickup) < 3 || mb_strlen($dest) < 3) $wrong = 'Write where you pick it up and where you are going.';
    else {
        // The car's row is locked while the dates are checked, so two people can't book the same day.
        db()->begin_transaction();
        row('SELECT id FROM cars WHERE id = ? FOR UPDATE', [$car['id']]);
        if (is_free($car['id'], $from, $to)) {
            run('INSERT INTO bookings (car_id, user_id, start_date, end_date, pickup, destination, total) VALUES (?, ?, ?, ?, ?, ?, ?)', [$car['id'], $m['id'], $from, $to, $pickup, $dest, $n * $car['price']]);
            $id = db()->insert_id; db()->commit(); go("pay.php?id=$id");
        }
        db()->rollback(); say('Someone just booked one of those days. Pick others.'); go('index.php');
    }
}
top('Your trip', 'desk'); ?>
<main class="ticket"><div class="left"><svg data-car="<?= e($car['body']) ?>" data-colour="<?= e($car['colour']) ?>"></svg></div>
<form method="post"><?= hidden() ?><input type="hidden" name="car" value="<?= (int) $car['id'] ?>"><input type="hidden" name="from" value="<?= e($from) ?>"><input type="hidden" name="to" value="<?= e($to) ?>">
<h1><?= e($car['name']) ?></h1><p class="big"><?= e(nice($from)) ?><?= $n > 1 ? ' to ' . e(nice($to)) : '' ?>, <?= $n ?> <?= $n > 1 ? 'days' : 'day' ?>. <b><?= money($n * $car['price']) ?></b></p>
<label>Pick up from<input name="pickup" required minlength="3" maxlength="120" value="<?= e(field('pickup')) ?>"></label><label>Driving to<input name="destination" required minlength="3" maxlength="120" value="<?= e(field('destination')) ?>"></label>
<p class="err" role="alert"><?= e($wrong) ?></p><button class="go">Hold this car</button></form></main>
<?php bottom();
