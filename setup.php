<?php
// Creates the first admin. It closes itself as soon as one admin exists.
require __DIR__ . '/app/start.php'; require __DIR__ . '/app/account.php';
if (row('SELECT id FROM users WHERE is_admin = 1 LIMIT 1')) { http_response_code(404); exit('Setup is finished.'); }
[$v, $wrong] = sent() ? create_account(true) : [[], ''];
top('Set up the desk', 'desk'); account_form('Set up the desk', 'Open the desk', true, $v, $wrong); bottom();
