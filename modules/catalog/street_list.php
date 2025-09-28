<?php

$this->testEngine();

$catalogModel->getList($template, [
    'title' => 'Список улиц',
    'table' => 'cat_street',
    'order' => false,
    'order_field' => false,
    'data' => ['id', 'title'],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('catalog', 'edit'), 'link' => '?load=catalog&amp;action=street_edit']],
        'item' => [
            'edit' => ['access' => $this->getAccess('catalog', 'edit'), 'link' => '?load=catalog&amp;action=street_edit&id={ID}'],
            'delete' => ['access' => $this->getAccess('catalog', 'delete'), 'link' => '?load=catalog&amp;action=delete&street_id={ID}'],
        ],
    ],
]);

$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать',
    'DELETE_TOOLTIP'=>'Удалить',
    'ADD_TITLE'=>'Добавить',
    'ADD_DESC'=>'Вы можете добавлять любое количество улиц',
]);
$template->set_filenames(['module' => 'universal_list.tpl']);
