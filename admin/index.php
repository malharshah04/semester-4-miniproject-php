<?php
const IN_ADMIN = true;
require __DIR__ . '/../app/start.php';
need_admin();
if (sent()) {
    $id = (int) field('id'); $do = field('do');
    [$to, $when] = ['approve' => ['approved', "'waiting'"], 'return' => ['returned', "'approved'"], 'cancel' => ['cancelled', "'unpaid','waiting','approved'"]][$do] ?? [null, null];
    if ($to) { $s = run("UPDATE bookings SET status = ? WHERE id = ? AND status IN ($when)", [$to, $id]); say($s->affected_rows ? ['approve' => 'Approved. The car is ready.', 'return' => 'Returned. The car is back in the tower.', 'cancel' => 'Cancelled.'][$do] : 'That booking has already changed.'); }
    go('admin/index.php');
}
$cars = rows('SELECT id, name, body, colour FROM cars WHERE active = 1 ORDER BY price, id');
$list = rows("SELECT b.*, u.name AS person, u.phone, u.email, u.licence, c.name AS car FROM bookings b JOIN users u ON u.id = b.user_id JOIN cars c ON c.id = b.car_id ORDER BY b.start_date, b.id");
$today = new DateTimeImmutable('today'); $n = 21; $day = fn($d) => (int) $today->diff(new DateTimeImmutable($d))->format('%r%a');
$wait = count(array_filter($list, fn($b) => $b['status'] === 'waiting'));
$by = []; foreach ($list as $b) if (in_array($b['status'], ['unpaid', 'waiting', 'approved']) && $day($b['end_date']) >= 0 && $day($b['start_date']) < $n) $by[$b['car_id']][] = $b;
top('Desk', 'desk admin'); require __DIR__ . '/menu.php'; ?>
<main class="board"><h1><?= $wait ? ($wait === 1 ? 'One booking is' : "$wait bookings are") . ' waiting for you' : 'Nobody is waiting' ?></h1>
<div class="scroll" tabindex="0" role="region" aria-label="Next three weeks"><div class="grid" style="--n:<?= $n ?>"><span class="corner"></span><?php for ($i = 0; $i < $n; $i++): $d = $today->modify("+$i days"); ?><span class="d<?= $d->format('N') > 5 ? ' we' : '' ?>"><?= $d->format('D')[0] ?><b><?= $d->format('j') ?></b></span><?php endfor ?>
<?php foreach ($cars as $r => $c): ?><div class="car" style="grid-row:<?= $r + 2 ?>"><svg data-car="<?= e($c['body']) ?>" data-colour="<?= e($c['colour']) ?>"></svg><?= e($c['name']) ?></div><div class="line" style="grid-row:<?= $r + 2 ?>"></div>
<?php foreach ($by[$c['id']] ?? [] as $b): $a = max(0, $day($b['start_date'])); $z = min($n - 1, $day($b['end_date'])); ?><button class="bk <?= e($b['status']) ?>" data-open="b<?= (int) $b['id'] ?>" style="grid-row:<?= $r + 2 ?>;grid-column:<?= $a + 2 ?>/<?= $z + 3 ?>"><?= e($b['person']) ?></button><?php endforeach; endforeach ?></div></div>
<p class="key"><span class="bk unpaid">Not paid</span><span class="bk waiting">Waiting</span><span class="bk approved">Ready</span></p>
<h2>Every booking</h2><div class="scroll"><table><thead><tr><th>Car</th><th>Customer</th><th>Days</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach (array_reverse($list) as $b): ?><tr><td><?= e($b['car']) ?></td><td><?= e($b['person']) ?></td><td><?= e(nice($b['start_date'])) ?> to <?= e(nice($b['end_date'])) ?></td><td><?= money($b['total']) ?></td><td><?= e(STAGES[$b['status']]) ?></td><td><button class="plain" data-open="b<?= (int) $b['id'] ?>">Open</button></td></tr><?php endforeach ?></tbody></table></div></main>
<?php foreach ($list as $b): ?><dialog id="b<?= (int) $b['id'] ?>" aria-labelledby="h<?= (int) $b['id'] ?>"><h2 id="h<?= (int) $b['id'] ?>"><?= e($b['car']) ?> for <?= e($b['person']) ?></h2>
<p><?= e(nice($b['start_date'])) ?> to <?= e(nice($b['end_date'])) ?>, <?= money($b['total']) ?>. <?= e(STAGES[$b['status']]) ?>.</p><p><?= e($b['pickup']) ?> to <?= e($b['destination']) ?></p><p><?= e($b['phone']) ?>, <?= e($b['email']) ?>, licence <?= e($b['licence'] ?: 'not given') ?></p>
<form method="post"><?= hidden() ?><input type="hidden" name="id" value="<?= (int) $b['id'] ?>"><?php if ($b['status'] === 'waiting'): ?><button class="go" name="do" value="approve">Approve</button><?php endif ?><?php if ($b['status'] === 'approved'): ?><button class="go" name="do" value="return">Car is back</button><?php endif ?><?php if (in_array($b['status'], ['unpaid', 'waiting', 'approved'])): ?><button class="plain" name="do" value="cancel">Cancel booking</button><?php endif ?><button class="plain" type="button" data-close>Close</button></form></dialog><?php endforeach ?>
<?php bottom();
