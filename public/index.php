<?php
use classes\Core;

require_once __DIR__ . '/../app/bootstrap.php';

$core = Core::getInstance();
$core->init();
$core->run();
$core->done();
