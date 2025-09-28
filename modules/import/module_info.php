<?php

$module_info['title'] = 'Импорт Excel';
$module_info['order'] = 11;

$module_info['sections_available'] = true;

if ($pcgCore->getAccess('import', 'edit')) {
    $module_info['title_group'] = 'Каталог';
    $module_info['group_link'] = '/admin/module.php?load=catalog&action=complex_list';

    $module_info['admin_menu_block_link'] = '';
    $module_info['admin_menu'] = [
        'import' => 'Импорт',
        'export' => 'Экспорт',
    ];
}
