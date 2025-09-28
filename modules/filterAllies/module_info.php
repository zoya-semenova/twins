<?php

$module_info['title'] = 'Выборка в фильтрах';
$module_info['order'] = 7;

$module_info['sections_available'] = true;

if ($pcgCore->getAccess('filterAllies', 'edit')) {
    $module_info['title_group'] = 'Каталог';
    $module_info['group_link'] = '/admin/module.php?load=catalog&action=complex_list';

    $module_info['admin_menu_block_link'] = '/admin/module.php/?load=filterAllies&action=filter_list';
    $module_info['admin_menu'] = [
        'filter_list'=>'Выборка для фильтров',
    ];
}
