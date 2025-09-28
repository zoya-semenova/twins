<?php

$module_info['title'] = 'Отделка';
$module_info['order'] = 7;

$module_info['sections_available'] = true;


if ($pcgCore->getAccess('finishing', 'edit')) {
    $module_info['admin_menu_block_link'] = '/admin/module.php?load=finishing&action=finishing_edit&id=1';
    $module_info['admin_menu'] = [
      'finishing_edit&id=1'=>'Отделка',
      'finishing_default_edit&id=1'=>'Отделка по умолчанию',
      'image_block_list'=> 'Блоки с изображениями',
    ];
}
