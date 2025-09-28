<?php

$module_info['title'] = 'indexing';
$module_info['order'] = 13;

$module_info['sections_available'] = true;


if ($pcgCore->getAccess('indexing', 'edit')) {
    $module_info['admin_menu_block_link'] = '/admin/module.php?load=indexing&action=list';
    $module_info['admin_menu'] = [];
}
