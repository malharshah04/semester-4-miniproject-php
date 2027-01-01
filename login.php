<?php
require __DIR__ . '/app/start.php';
if (me()) go('index.php');
$wrong = ''; $email = '';
if (sent()) {
    $email = strtolower(field('email')); $who = hash('sha256', $email . '|' . ($_SERVER['REMOTE_ADDR'] ?? '')); $now = time();
    run('DELETE FROM login_attempts WHERE at < ?', [$now - 900]);
    if (row('SELECT COUNT(*) AS n FROM login_attempts WHERE who = ?', [$who])['n'] >= 6) $wrong = 'Too many tries. Wait 15 minutes, then try again.';
    else {
        $u = row('SELECT id, password_hash FROM users WHERE email = ?', [$email]);
        // A check always runs, so the time taken doesn't reveal whether the email exists.
        $ok = password_verify(is_string($_POST['password'] ?? null) ? $_POST['password'] : '', $u['password_hash'] ?? '$2y$10$Ar1biz6dk.WbuajMNE/ZVOCbZbk4NlRiNp30SdYciVAiTJ2xfsBe6');
        if ($u && $ok) { run('DELETE FROM login_attempts WHERE who = ?', [$who]); sign_in($u['id']); }
        run('INSERT INTO login_attempts (who, at) VALUES (?, ?)', [$who, $now]); $wrong = 'That email and password don\'t match.';
    }
}
top('Log in', 'desk'); ?>
<main class="gate"><div class="barrier" aria-hidden="true"><i></i></div>
<form method="post"><?= hidden() ?><h1>Log in</h1>
<label>Email<input name="email" type="email" autocomplete="email" required value="<?= e($email) ?>"></label>
<label>Password<input name="password" type="password" autocomplete="current-password" required></label>
<p class="err" role="alert"><?= e($wrong) ?></p><button class="go">Lift the barrier</button><p>New here? <a href="register.php">Sign up</a></p></form></main>
<?php bottom();
