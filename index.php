<?php
require __DIR__ . '/app/start.php';
$cars = rows('SELECT id, name, body, colour, fuel, gears, seats, price FROM cars WHERE active = 1 ORDER BY price, id');
$busy = rows("SELECT car_id AS car, start_date AS a, end_date AS b FROM bookings WHERE status IN ('unpaid','waiting','approved') AND end_date >= CURDATE()");
top('Car Tower: rent a car', 'home'); ?>
<main class="lot" id="lot">
  <section class="panel" aria-live="polite">
    <div id="hello"><h1>Pick a car. It comes down to you.</h1><p><?= count($cars) ?> cars live in this tower. Tap one and the lift brings it out.</p></div>
    <form id="choose" action="book.php" method="get" hidden>
      <h1 id="name"></h1><p id="facts"></p>
      <input type="hidden" name="car"><input type="hidden" name="from"><input type="hidden" name="to">
      <div class="days" id="days" role="group" aria-label="Choose your first and last day"></div>
      <button class="go" disabled>Choose your days</button>
    </form>
  </section>
  <svg id="tower" role="group" aria-label="Car tower"></svg>
</main>
<script type="application/json" id="data"><?= json_encode(['cars' => $cars, 'busy' => $busy, 'today' => date('Y-m-d'), 'shown' => DAYS_SHOWN, 'longest' => LONGEST], JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<?php bottom();
