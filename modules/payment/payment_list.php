<?php

$this->testEngine();

$paymentModel->getList($template, [
    'title' => 'Способы оплаты',
    'table' => 'payment',
    'order' => 'ASC',
    'order_field' => 'order',
    'data' => ['id', 'title'],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('payment', 'edit'), 'link' => "?load=payment&amp;action=payment_edit"]],
        'item' => [
            'edit' => ['access' => $this->getAccess('payment', 'edit'), 'link' => "?load=payment&amp;action=payment_edit&id={ID}"],
            'delete' => ['access' => $this->getAccess('payment', 'edit'), 'link' => '?load=payment&amp;action=delete&payment_id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать способ оплаты',
    'DELETE_TOOLTIP'=>'Удалить способ оплаты',
    'ADD_TITLE'=>'Добавить способ оплаты',
    'ADD_DESC'=>'Вы можете добавлять любое количество программ',
    'REORDER'=>'payment',
]);

$template->set_filenames(['module' => 'universal_list.tpl']);
