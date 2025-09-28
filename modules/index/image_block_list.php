<?php

$this->testEngine();

$indexModel->getList($template, [
    'title' => 'Блоки с изображениями',
    'table' => 'index_image_block',
    'order' => 'ASC',
    'order_field' => 'order',
    'data' => ['id', 'title'],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('index', 'edit'), 'link' => "?load=index&amp;action=image_block_edit"]],
        'item' => [
            'edit' => ['access' => $this->getAccess('index', 'edit'), 'link' => "?load=index&amp;action=image_block_edit&id={ID}"],
            'delete' => ['access' => $this->getAccess('index', 'edit'), 'link' => '?load=index&amp;action=delete&image_block_id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать блок с изображением',
    'DELETE_TOOLTIP'=>'Удалить блок с изображением',
    'ADD_TITLE'=>'Добавить блок с изображением',
    'ADD_DESC'=>'Вы можете добавлять любое количество блоков',
    'REORDER'=>'index_image_block',
]);

$template->set_filenames(['module' => 'universal_list.tpl']);
