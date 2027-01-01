<?php if (!defined('IN_ADMIN')) { http_response_code(404); exit; } $here = basename($_SERVER['SCRIPT_NAME']); ?>
<nav class="tabs" aria-label="Desk"><?php foreach (['index.php' => 'Bookings', 'cars.php' => 'Cars', 'people.php' => 'People'] as $f => $t): ?><a href="<?= $f ?>"<?= $f === $here ? ' aria-current="page"' : '' ?>><?= $t ?></a><?php endforeach ?></nav>
