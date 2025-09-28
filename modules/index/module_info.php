<?php

$module_info['title'] = 'Главная страница';
$module_info['order'] = 3;

$module_info['sections_available'] = true;

if ($pcgCore->getAccess('index', 'edit')) {
    $module_info['admin_menu_block_link'] = '/admin/module.php?load=index&action=image_block_list';
    $module_info['admin_menu'] = [
      'seo_edit' =>'SEO раздел',
      'image_block_list' =>'Блоки с изображениями'
    ];
}
