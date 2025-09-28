<?php

$module_info['title'] = 'Ипотечные программы';
$module_info['order'] = 5;

$module_info['sections_available'] = true;

if ($pcgCore->getAccess('mortgage', 'edit')) {
    $module_info['admin_menu_block_link'] = '/admin/module.php?load=mortgage&action=bank_list';
    $module_info['admin_menu'] = [
        'bank_list' => 'Список банков',
        'conditions_list' => 'Список условий',
    ];
}
