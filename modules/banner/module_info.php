<?php

$module_info['title'] = 'Банер';
$module_info['order'] = 4;

$module_info['sections_available'] = true;

if ($pcgCore->getAccess('banner', 'edit')) {
    $module_info['admin_menu_block_link'] = '/admin/module.php?load=banner&action=banner_edit&id=1';
    $module_info['admin_menu'] = [];
}
