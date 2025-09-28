<?php

define('IN_ENGINE', true);
$engine_path = '..';

$section_path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$section_parts = explode('/', $section_path);
include_once $engine_path.'/config.php';

if ($section_parts[0] == ADMIN_PATH) {
    define('ADMIN_PANEL', true);
    include($engine_path.'/includes/protected.php');
} else {
    include $engine_path.'/includes/public.php';
}
