<?php

$this->testEngine();

$finishingModel->getList($template, [
    'title' => 'Блоки с видами отделки',
    'table' => 'finishing_image_block',
    'order' => 'ASC',
    'order_field' => 'order',
    'data' => ['id', 'title'],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('finishing', 'edit'), 'link' => "?load=finishing&amp;action=image_block_edit"]],
        'item' => [
            'edit' => ['access' => $this->getAccess('finishing', 'edit'), 'link' => "?load=finishing&amp;action=image_block_edit&id={ID}"],
            'delete' => ['access' => $this->getAccess('finishing', 'edit'), 'link' => '?load=finishing&amp;action=delete&image_block_id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать блок с отделкой',
    'DELETE_TOOLTIP'=>'Удалить блок с отделкой',
    'ADD_TITLE'=>'Добавить блок с отделкой',
    'ADD_DESC'=>'Вы можете добавлять любое количество блоков с отделкой',
    'REORDER'=>'finishing_image_block',
]);

$template->set_filenames(['module' => 'universal_list.tpl']);
