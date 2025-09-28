<?php

$module_info['title'] = 'Редиректы';
$module_info['order'] = 111;

$module_info['sections_available'] = true;

if (isset($_SESSION['access']['redirect']['edit']) && $_SESSION['access']['redirect']['edit']) {
    $module_info['admin_menu_block_link'] = $pcgCore->getRouter()->SITE_URL.'/'.ADMIN_PATH.'/module.php?load=redirect&action=list';
    $module_info['admin_menu'] = [
        'list' => 'Список редиректов',
        'import' => 'Импорт редиректов'
    ];
}
