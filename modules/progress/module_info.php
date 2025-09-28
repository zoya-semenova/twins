<?php

$module_info['title'] = 'Ход строительства';
$module_info['order'] = 5;

$module_info['sections_available'] = true;

if ($pcgCore->getAccess('progress', 'edit')) {
    $module_info['admin_menu_block_link'] = '/admin/module.php/?load=progress&action=list';
    $module_info['admin_menu'] = [
      'list'=>'Список альбомов'
    ];
}
