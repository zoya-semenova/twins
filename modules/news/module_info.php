<?php

$module_info['title'] = 'Новости/Акции';
$module_info['order'] = 7;

$module_info['sections_available'] = true;

if ($pcgCore->getAccess('news', 'edit')) {
    $module_info['admin_menu_block_link'] = '/admin/module.php/?load=news&action=list';
    $module_info['admin_menu'] = [
        'list' => 'Список новостей/Акций',
    ];
}
