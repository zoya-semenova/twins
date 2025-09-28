<?php

$module_info['title'] = 'Преимущества';
$module_info['order'] = 20;

$module_info['sections_available'] = true;

if ($pcgCore->getAccess('advantages', 'edit')) {
    $module_info['admin_menu_block_link'] = '/admin/module.php?load=advantages&action=list';
    $module_info['admin_menu'] = [
      'list'=>'Преимущества',
    ];
}
