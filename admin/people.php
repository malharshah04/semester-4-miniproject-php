<?php
const IN_ADMIN = true;
require __DIR__ . '/../app/start.php';
need_admin();
if (sent()) { $s = run('DELETE FROM users WHERE id = ? AND is_admin = 0', [(int) field('id')]); say($s->affected_rows ? 'Account removed, with its bookings.' : 'Nothing was removed.'); go('admin/people.php'); }
$people = rows('SELECT u.*, COUNT(b.id) AS trips FROM users u LEFT JOIN bookings b ON b.user_id = u.id WHERE u.is_admin = 0 GROUP BY u.id ORDER BY u.id DESC');
$words = rows('SELECT f.comment, f.created_at, u.name FROM feedback f JOIN users u ON u.id = f.user_id ORDER BY f.id DESC LIMIT 50');
top('People', 'desk admin'); require __DIR__ . '/menu.php'; ?>
<main class="board"><h1>Customers</h1><?php if (!$people): ?><p class="big">Nobody has signed up yet.</p><?php else: ?><div class="scroll"><table><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Licence</th><th>Trips</th><th></th></tr></thead><tbody><?php foreach ($people as $p): ?><tr><td><?= e($p['name']) ?></td><td><?= e($p['email']) ?></td><td><?= e($p['phone']) ?></td><td><?= e($p['licence']) ?></td><td><?= (int) $p['trips'] ?></td><td><button class="plain" data-open="p<?= (int) $p['id'] ?>">Remove</button><dialog id="p<?= (int) $p['id'] ?>"><h2>Remove <?= e($p['name']) ?>?</h2><p>Their bookings and feedback go too. This can't be undone.</p><form method="post"><?= hidden() ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>"><button class="go">Remove</button><button class="plain" type="button" data-close>Keep</button></form></dialog></td></tr><?php endforeach ?></tbody></table></div><?php endif ?>
<h2>What they said</h2><?php if (!$words): ?><p class="big">No feedback yet.</p><?php endif; foreach ($words as $w): ?><blockquote><p><?= nl2br(e($w['comment'])) ?></p><footer><?= e($w['name']) ?>, <?= e(nice($w['created_at'])) ?></footer></blockquote><?php endforeach ?></main>
<?php bottom();
