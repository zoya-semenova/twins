<?php

if (!defined('IN_ENGINE')) {
    die('<b>Error.</b> Script '.$_SERVER['PHP_SELF'].' cannot be runned directly');
}

header('Content-type: text/html; charset=utf-8');

if (file_exists($engine_path.'/vendor/autoload.php')) {
    include_once $engine_path.'/vendor/autoload.php';
}

include_once $engine_path.'/config.php';
include_once $engine_path.'/includes/components/traits/CallNoExistMethods.trait.php';
include_once $engine_path.'/includes/components/classes/User.class.php';
include_once $engine_path.'/includes/components/core/router.class.php';

$router = new Router($SITE_URL);
\PCG\User::sessionStart($router->SITE_DOMAIN, $router->SITE_FOLDER);

if (\PCG\User::canSeeErrors()) {
    ini_set("display_errors", 1);
    error_reporting(E_ALL);
} else {
    ini_set("display_errors", 0);
    error_reporting(0);
}

include $engine_path.'/includes/loadComponents.php';

$start = getmicrotime();
$memory = memory_get_peak_usage();

loadComponents('includes.components.traits.*');
loadComponents('includes.components.settings.*');
loadComponents('includes.components.db.*');
loadComponents('includes.components.core.*');
loadComponents('includes.components.functions.*');

$db_params = [
    'db_interface' => $db_interface,
    'db_host'      => $db_host,
    'db_database'  => $db_database,
    'db_username'  => $db_username,
    'db_password'  => $db_password,
    'db_port'      => $db_port,
];

$pcgCore = new pcgCore($router, $db_params);
$db = $pcgCore->db;

$_SESSION['access'] = getAccess();

$template = $pcgCore->template;
$template_path = $pcgCore->template_path;

$pcgCore->setDefault($SITE_TITLE, $SITE_KEYWORDS, $SITE_DESCRIPTION);
$pcgCore->setLang(LangSettings::getInstance()->getCurrentLangInfo());
$pcgCore->setUserMenu();

$pcgCore->createInstruct();