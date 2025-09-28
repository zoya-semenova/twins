<?php

define('IN_ENGINE', true);
$engine_path = '../..';

$section_path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$section_parts = explode('/', $section_path);
include_once $engine_path.'/config.php';
include $engine_path.'/includes/pcg.php';

$pcgCore->makeMenu();
$pcgCore->makeLanguageMenu();
$pcgCore->loadPlugins();

error403();
