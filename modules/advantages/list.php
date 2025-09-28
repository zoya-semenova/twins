<?php

$this->testEngine();


$advantagesModel->getList($template, [
    'title' => 'Преимущества',
    'table' => 'advantages',
    'order' => 'ASC',
    'order_field' => 'order',
    'data' => ['id', 'title'],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('advantages', 'edit'), 'link' => '?load=advantages&amp;action=edit']],
        'item' => [
            'edit' => ['access' => $this->getAccess('advantages', 'edit'), 'link' => '?load=advantages&amp;action=edit&id={ID}'],
            'delete' => ['access' => $this->getAccess('advantages', 'edit'), 'link' => '?load=advantages&amp;action=delete&advantages_id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать блок с преимуществами',
    'DELETE_TOOLTIP'=>'Удалить блок с преимуществами',
    'ADD_TITLE'=>'Добавить блок с преимуществами',
    'ADD_DESC'=>'Вы можете добавлять любое количество блоков с преимуществами',
    'REORDER'=>'advantages',
]);

$template->set_filenames(['module' => 'universal_list.tpl']);
