<?php
require __DIR__ . '/app/start.php';
$m = need_login();
if (sent()) { $s = run("UPDATE bookings SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status IN ('unpaid','waiting')", [(int) field('id'), $m['id']]); say($s->affected_rows ? 'Cancelled. The car is back in the tower.' : 'That trip can\'t be cancelled any more.'); go('trips.php'); }
$all = rows('SELECT b.*, c.name, c.body, c.colour FROM bookings b JOIN cars c ON c.id = b.car_id WHERE b.user_id = ? ORDER BY b.id DESC', [$m['id']]);
$at = ['unpaid' => 0, 'waiting' => 1, 'approved' => 2, 'returned' => 3];
top('Your trips', 'desk'); ?>
<main class="trips"><h1>Your trips</h1>
<?php if (!$all): ?><p class="big">No trips yet. <a href="index.php">Go to the tower</a> and pick a car.</p><?php endif ?>
<?php foreach ($all as $b): $off = $b['status'] === 'cancelled'; ?>
<article class="<?= $off ? 'off' : '' ?>"><div class="what"><h2><?= e($b['name']) ?></h2><p><?= e(nice($b['start_date'])) ?> to <?= e(nice($b['end_date'])) ?>, <?= e($b['pickup']) ?> to <?= e($b['destination']) ?>. <?= money($b['total']) ?></p></div>
<?php if ($off): ?><p class="big">Cancelled</p><?php else: ?>
<div class="lane" style="--at:<?= $at[$b['status']] ?>"><svg data-car="<?= e($b['body']) ?>" data-colour="<?= e($b['colour']) ?>" role="img" aria-label="<?= e(STAGES[$b['status']]) ?>"></svg><ol><?php foreach (array_keys($at) as $i => $k): ?><li<?= $i === $at[$b['status']] ? ' class="now"' : '' ?>><?= ['Held', 'Paid', 'Ready', 'Returned'][$i] ?></li><?php endforeach ?></ol></div>
<div class="acts"><?php if ($b['status'] === 'unpaid'): ?><a class="go" href="pay.php?id=<?= (int) $b['id'] ?>">Pay</a><?php endif ?><?php if ($at[$b['status']] < 2): ?><form method="post"><?= hidden() ?><input type="hidden" name="id" value="<?= (int) $b['id'] ?>"><button class="plain">Cancel</button></form><?php endif ?></div><?php endif ?></article>
<?php endforeach ?></main>
<?php bottom();
