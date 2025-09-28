<?php

include $engine_path.'/includes/pcg.php';
include $engine_path.'/includes/admin_link.php';

$section = $pcgCore->getCurrentSection();

$pcgCore->makeMenu();
$pcgCore->makeLanguageMenu();

$pcgCore->setMeta($SITE_TITLE, $TITLE_TEMPLATE);

$pcgCore->loadPlugins();
$pcgCore->setSectionText();
$module_content = $pcgCore->getModuleContent();

if (isset($_SESSION['access']['admin']['stat']) && $_SESSION['access']['admin']['stat']) {
    include $engine_path.'/includes/stat.php';
}
$pcgCore->setComponents($module_content);
