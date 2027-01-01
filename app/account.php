<?php
// The sign-up form, used by register.php (customers) and setup.php (the first admin).
declare(strict_types=1);
function create_account(bool $admin): array {
    $v = ['name' => field('name', 80), 'email' => strtolower(field('email')), 'phone' => field('phone', 16), 'licence' => strtoupper(field('licence', 20))];
    $p = is_string($_POST['password'] ?? null) ? $_POST['password'] : ''; $bad = [];
    if (mb_strlen($v['name']) < 2) $bad[] = 'Write your name.';
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $bad[] = 'That email doesn\'t look right.';
    if (!preg_match('/^[0-9+ \-]{8,16}$/', $v['phone'])) $bad[] = 'Write a phone number of 8 to 16 digits.';
    if (!$admin && !preg_match('/^[A-Z0-9 \-]{6,20}$/', $v['licence'])) $bad[] = 'Write your driving licence number.';
    if (strlen($p) < 8 || strlen($p) > 72) $bad[] = 'Use a password of 8 to 72 characters.';
    if (!$bad && row('SELECT id FROM users WHERE email = ?', [$v['email']])) $bad[] = 'That email already has an account.';
    if ($bad) return [$v, implode(' ', $bad)];
    run('INSERT INTO users (name, email, phone, licence, password_hash, is_admin) VALUES (?, ?, ?, ?, ?, ?)', [$v['name'], $v['email'], $v['phone'], $admin ? '' : $v['licence'], password_hash($p, PASSWORD_DEFAULT), (int) $admin]);
    sign_in(db()->insert_id);
}
function account_form(string $title, string $button, bool $admin, array $v, string $wrong): void { ?>
<main class="gate"><div class="barrier" aria-hidden="true"><i></i></div>
<form method="post"><?= hidden() ?><h1><?= e($title) ?></h1>
<label>Name<input name="name" autocomplete="name" required maxlength="80" value="<?= e($v['name'] ?? '') ?>"></label>
<label>Email<input name="email" type="email" autocomplete="email" required value="<?= e($v['email'] ?? '') ?>"></label>
<label>Phone<input name="phone" type="tel" autocomplete="tel" required maxlength="16" value="<?= e($v['phone'] ?? '') ?>"></label>
<?php if (!$admin): ?><label>Driving licence<input name="licence" required maxlength="20" value="<?= e($v['licence'] ?? '') ?>"></label><?php endif ?>
<label>Password<input name="password" type="password" autocomplete="new-password" required minlength="8" maxlength="72"></label>
<p class="err" role="alert"><?= e($wrong) ?></p><button class="go"><?= e($button) ?></button></form></main>
<?php }
