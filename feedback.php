<?php
require __DIR__ . '/app/start.php';
$m = need_login(); $wrong = '';
if (sent()) { $t = field('comment', 1000); if (mb_strlen($t) < 5) $wrong = 'Write a few words first.'; else { run('INSERT INTO feedback (user_id, comment) VALUES (?, ?)', [$m['id'], $t]); say('Thank you. The desk will read it.'); go('feedback.php'); } }
top('Feedback', 'desk'); ?>
<main class="gate"><form method="post" class="wide"><?= hidden() ?><h1>How was the drive?</h1><label>Tell the desk<textarea name="comment" rows="5" required minlength="5" maxlength="1000"></textarea></label><p class="err" role="alert"><?= e($wrong) ?></p><button class="go">Send</button></form></main>
<?php bottom();
