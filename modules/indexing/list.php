<?php

$this->testEngine();

$indexingModel->getList($template, [
    'title' => 'URL для индексации',
    'table' => 'indexing',
    'order' => 'DESC',
    'order_field' => 'id',
    'data' => ['id', 'title'=>'url'],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('indexing', 'edit'), 'link' => "?load=indexing&amp;action=edit"]],
        'item' => [
            'edit' => ['access' => $this->getAccess('indexing', 'edit'), 'link' => "?load=indexing&amp;action=edit&id={ID}"],
            'delete' => ['access' => $this->getAccess('indexing', 'edit'), 'link' => '?load=indexing&amp;action=delete&id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать URL для индексации',
    'DELETE_TOOLTIP'=>'Удалить URL для индексации',
    'ADD_TITLE'=>'Добавить URL для индексации',
    'ADD_DESC'=>'Вы можете добавлять любое количество URL-ов для индексации',
]);

$template->set_filenames(['module' => 'universal_list.tpl']);
