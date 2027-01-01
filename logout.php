<?php
require __DIR__ . '/app/start.php';
if (sent()) { $_SESSION = []; session_regenerate_id(true); }
go('index.php');
