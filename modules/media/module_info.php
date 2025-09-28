<?php

$module_info['title'] = 'СМИ о нас';
$module_info['order'] = 7;

$module_info['sections_available'] = true;

if ($pcgCore->getAccess('media', 'edit')) {
    $module_info['admin_menu_block_link'] = '/admin/module.php/?load=media&action=list';
    $module_info['admin_menu'] = [
        'platform_list' => 'Список СМИ',
        'list' => 'Список статей',
    ];
}
