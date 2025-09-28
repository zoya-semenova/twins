<?php

$this->testEngine();

$mortgageModel->getList($template, [
    'title' => 'Условия',
    'table' => 'conditions',
    'order' => 'ASC',
    'order_field' => 'order',
    'data' => ['id', 'title'],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('mortgage', 'edit'), 'link' => "?load=mortgage&amp;action=conditions_edit"]],
        'item' => [
            'edit' => ['access' => $this->getAccess('mortgage', 'edit'), 'link' => "?load=mortgage&amp;action=conditions_edit&id={ID}"],
            'delete' => ['access' => $this->getAccess('mortgage', 'edit'), 'link' => '?load=mortgage&amp;action=delete&conditions_id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать условия',
    'DELETE_TOOLTIP'=>'Удалить условие',
    'ADD_TITLE'=>'Добавить условие',
    'ADD_DESC'=>'Вы можете добавлять любое количество условий',
    'REORDER'=>'conditions',
]);


$template->set_filenames(['module' => 'universal_list.tpl']);
