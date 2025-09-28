<?php

$this->testEngine();


$infrastructureModel->getList($template, [
    'title' => 'Категории инфраструктуры',
    'table' => 'cat_infrastructure',
    'order' => 'ASC',
    'order_field' => 'order',
    'data' => ['id', 'title'],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('infrastructure', 'edit'), 'link' => '?load=infrastructure&amp;action=cat_edit']],
        'item' => [
            'edit' => ['access' => $this->getAccess('infrastructure', 'edit'), 'link' => '?load=infrastructure&amp;action=cat_edit&id={ID}'],
            'delete' => ['access' => $this->getAccess('infrastructure', 'edit'), 'link' => '?load=infrastructure&amp;action=delete&cat_id={ID}'],
            'child' => ['access' => $this->getAccess('infrastructure', 'edit'), 'link' => '?load=infrastructure&amp;action=item_list&cat_id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать категорию',
    'DELETE_TOOLTIP'=>'Удалить категорию',
    'ADD_TITLE'=>'Добавить категорию',
    'ADD_DESC'=>'Вы можете добавлять любое количество категорий',
    'CHILD_TOOLTIP'=>'Объекты',
    'REORDER'=>'cat_infrastructure',
]);

$template->set_filenames(['module' => 'universal_list.tpl']);
