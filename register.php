<?php
require __DIR__ . '/app/start.php'; require __DIR__ . '/app/account.php';
if (me()) go('index.php');
[$v, $wrong] = sent() ? create_account(false) : [[], ''];
top('Sign up', 'desk'); account_form('Sign up', 'Lift the barrier', false, $v, $wrong); bottom();
