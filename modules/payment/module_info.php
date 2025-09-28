<?php

$module_info['title'] = 'Способы оплаты';
$module_info['order'] = 5;

$module_info['sections_available'] = true;

if ($pcgCore->getAccess('payment', 'edit')) {
    $module_info['admin_menu_block_link'] = '/admin/module.php?load=payment&action=payment_list';
    $module_info['admin_menu'] = [
      'top_block_edit&id=1'=> 'Верхний блок страницы',
      'payment_list' => 'Способы оплаты'
    ];
}
