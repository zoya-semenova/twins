<?php

$module_info['title'] = 'Технологии';
$module_info['order'] = 7;

$module_info['sections_available'] = true;


if ($pcgCore->getAccess('technology', 'edit')) {
    $module_info['admin_menu_block_link'] = '/admin/module.php?load=technology&action=technology_edit&id=1';
    $module_info['admin_menu'] = [
      'technology_edit&id=1'=>'Технологии',
      'technology_text_edit&id=1'=>'Качество превыше всего',
      'slider_list'=>'Особенности строительства',
      'image_block_list'=> 'Блоки с изображениями',
    ];
}
