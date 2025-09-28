<?php

$module_info['title'] = 'Контакты';
$module_info['order'] = 15;

$module_info['sections_available'] = true;

if ($pcgCore->getAccess('contacts', 'edit')) {
    $module_info['admin_menu_block_link'] = '/admin/module.php?load=contacts&action=list';
    $module_info['admin_menu'] = [
        'list' => 'Список контактов',
        'social_list' => 'Список соц. сетей',
    ];
}
