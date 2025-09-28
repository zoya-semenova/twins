<?php

$this->testEngine();

$mortgageModel->getList($template, [
    'title' => 'Банки',
    'table' => 'bank',
    'order' => 'ASC',
    'order_field' => 'order',
    'data' => ['id', 'title'],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('mortgage', 'edit'), 'link' => "?load=mortgage&amp;action=bank_edit"]],
        'item' => [
            'edit' => ['access' => $this->getAccess('mortgage', 'edit'), 'link' => "?load=mortgage&amp;action=bank_edit&id={ID}"],
            'delete' => ['access' => $this->getAccess('mortgage', 'edit'), 'link' => '?load=mortgage&amp;action=delete&bank_id={ID}'],
            'child' => ['access' => $this->getAccess('catalog', 'edit'), 'link' => '?load=mortgage&amp;action=mortgage_list&bank_id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать',
    'DELETE_TOOLTIP'=>'Удалить',
    'ADD_TITLE'=>'Добавить',
    'ADD_DESC'=>'Вы можете добавлять любое количество банков',
    'REORDER'=>'bank',
]);
$template->set_filenames(['module' => 'universal_list.tpl']);
