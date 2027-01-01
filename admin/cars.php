<?php
const IN_ADMIN = true;
require __DIR__ . '/../app/start.php';
need_admin(); $wrong = '';
if (sent()) {
    if (field('do') === 'remove') { run('UPDATE cars SET active = 1 - active WHERE id = ?', [(int) field('id')]); go('admin/cars.php'); }
    $v = ['name' => field('name', 40), 'body' => field('body'), 'colour' => strtolower(field('colour', 7)), 'fuel' => field('fuel'), 'gears' => field('gears'), 'seats' => (int) field('seats'), 'price' => (int) field('price')];
    if (mb_strlen($v['name']) < 2 || !isset(BODIES[$v['body']]) || !preg_match('/^#[0-9a-f]{6}$/', $v['colour']) || !in_array($v['fuel'], FUELS, true) || !in_array($v['gears'], GEARS, true) || $v['seats'] < 2 || $v['seats'] > 9 || $v['price'] < 100 || $v['price'] > 100000) $wrong = 'Check the name, 2 to 9 seats, and a price from ₹100 to ₹1,00,000.';
    else { run('INSERT INTO cars (name, body, colour, fuel, gears, seats, price) VALUES (?, ?, ?, ?, ?, ?, ?)', array_values($v)); say($v['name'] . ' is parked in the tower.'); go('admin/cars.php'); }
}
$cars = rows('SELECT * FROM cars ORDER BY active DESC, price, id'); $v ??= [];
$opts = fn($list, $now) => implode('', array_map(fn($k, $t) => '<option value="' . e($k) . '"' . ($k === $now ? ' selected' : '') . '>' . e($t) . '</option>', array_keys($list), $list));
top('Cars', 'desk admin'); require __DIR__ . '/menu.php'; ?>
<main class="cars"><form method="post" id="paint"><?= hidden() ?><h1>Add a car</h1><svg id="preview" data-car="<?= e($v['body'] ?? 'hatch') ?>" data-colour="<?= e($v['colour'] ?? '#ffc928') ?>"></svg>
<label>Name<input name="name" required maxlength="40" value="<?= e($v['name'] ?? '') ?>"></label><label>Shape<select name="body"><?= $opts(BODIES, $v['body'] ?? 'hatch') ?></select></label><label>Paint<input type="color" name="colour" value="<?= e($v['colour'] ?? '#ffc928') ?>"></label>
<label>Fuel<select name="fuel"><?= $opts(array_combine(FUELS, FUELS), $v['fuel'] ?? '') ?></select></label><label>Gears<select name="gears"><?= $opts(array_combine(GEARS, GEARS), $v['gears'] ?? '') ?></select></label><label>Seats<input type="number" name="seats" min="2" max="9" value="<?= e($v['seats'] ?? 5) ?>" required></label><label>Rupees a day<input type="number" name="price" min="100" max="100000" value="<?= e($v['price'] ?? 1500) ?>" required></label>
<p class="err" role="alert"><?= e($wrong) ?></p><button class="go">Park it in the tower</button></form>
<ul><?php foreach ($cars as $c): ?><li class="<?= $c['active'] ? '' : 'off' ?>"><svg data-car="<?= e($c['body']) ?>" data-colour="<?= e($c['colour']) ?>"></svg><div><h2><?= e($c['name']) ?></h2><p><?= e($c['fuel']) ?>, <?= e(strtolower($c['gears'])) ?>, <?= (int) $c['seats'] ?> seats, <?= money($c['price']) ?> a day</p></div><form method="post"><?= hidden() ?><input type="hidden" name="id" value="<?= (int) $c['id'] ?>"><button class="plain" name="do" value="remove"><?= $c['active'] ? 'Take out' : 'Put back' ?></button></form></li><?php endforeach ?></ul></main>
<?php bottom();
