<?php

$module_info['title'] = 'Seo';
$module_info['order'] = 21;

$module_info['sections_available'] = true;

if ($pcgCore->getAccess('seo', 'edit')) {
    $module_info['admin_menu_block_link'] = '/admin/module.php?load=seo&action=seo_block_list';
    $module_info['admin_menu'] = [
      'seo_block_list' =>'SEO блоки в фильтрах'
    ];
}
