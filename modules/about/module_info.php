<?php

$module_info['title'] = 'Застройщик';
$module_info['order'] = 5;

$module_info['sections_available'] = true;

if ($pcgCore->getAccess('about', 'edit')) {
    $module_info['admin_menu_block_link'] = '/admin/module.php?load=about&action=about_edit&id=1';
    $module_info['admin_menu'] = [];
}
