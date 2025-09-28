<?php

$module_info['title'] = 'Мопы';
$module_info['order'] = 8;

$module_info['sections_available'] = true;


if ($pcgCore->getAccess('mop', 'edit')) {
    $module_info['admin_menu_block_link'] = '/admin/module.php?load=mop&action=mop_edit&id=1';
    $module_info['admin_menu'] = [
      'mop_edit&id=1'=>'Мопы',
      'mop_text_edit&id=1'=>'Холлы',
    ];
}
