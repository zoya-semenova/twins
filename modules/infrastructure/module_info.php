<?php

$module_info['title'] = 'Инфраструктура';
$module_info['order'] = 7;

$module_info['sections_available'] = true;


if ($pcgCore->getAccess('infrastructure', 'edit')) {
    $module_info['admin_menu_block_link'] = '/admin/module.php?load=infrastructure&action=cat_list';
    $module_info['admin_menu'] = [
      'infrastructure_edit&id=1'=>'Инфраструктура',
      'cat_list' => 'Категории инфраструктуры',
      'walking_distance_edit&id=1'=>'Шаговая доступность',
      'slider_list'=>'Ещё рядом',
      'image_block_list'=> 'Блоки с изображениями',
    ];
}
