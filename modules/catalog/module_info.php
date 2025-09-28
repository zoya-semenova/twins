<?php

$module_info['title'] = 'Каталог';
$module_info['order'] = 1;

$module_info['admin_dashboard'] = true;
$module_info['admin_dashboard_title'] = 'Данные из MacroCRM';

$module_info['sections_available'] = true;

if ($pcgCore->getAccess('catalog', 'edit')) {
    $module_info['title_group'] = 'Каталог';
    $module_info['group_link'] = '/admin/module.php?load=catalog&action=complex_list';

    $module_info['admin_menu_block_link'] = '/admin/module.php?load=catalog&action=complex_list';
    $module_info['admin_menu'] = [
        'complex_list' => 'Список комплексов',
        'street_list' => 'Список улиц',
        'feature_list' => 'Особенности',
        'view_list' => 'Виды помещений',
    ];
}
