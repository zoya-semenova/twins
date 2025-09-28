<?php

$module_info['title'] = 'Meta-data';
$module_info['order'] = 17;

$module_info['sections_available'] = true;

if (isset($_SESSION['access']['meta']['edit']) && $_SESSION['access']['meta']['edit']) {
    $module_info['title_group'] = 'Каталог';
    $module_info['group_link'] = '/admin/module.php?load=catalog&action=complex_list';
    
    $module_info['admin_menu_block_link'] = '/admin/module.php?load=meta&action=section_list';
    $module_info['admin_menu'] = [];
}
