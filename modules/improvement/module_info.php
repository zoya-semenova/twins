<?php

$module_info['title'] = 'Благоустройство';
$module_info['order'] = 7;

$module_info['sections_available'] = true;


if ($pcgCore->getAccess('improvement', 'edit')) {
    $module_info['admin_menu_block_link'] = '/admin/module.php?load=improvement&action=improvement_edit&id=1';
    $module_info['admin_menu'] = [
      'improvement_edit&id=1'=>'Благоустройство',
      'zoning_edit&id=1'=>'Зонирование',
      'slider_list'=>'Особенности двора',
      'image_block_list'=> 'Блоки с изображениями',

    ];
}
