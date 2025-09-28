<?php

$this->testEngine();

$technologyModel->getList($template, [
    'title' => 'Блоки изображение с текстом',
    'table' => 'technology_image_block',
    'order' => 'ASC',
    'order_field' => 'order',
    'data' => ['id', 'title'],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('technology', 'edit'), 'link' => "?load=technology&amp;action=image_block_edit"]],
        'item' => [
            'edit' => ['access' => $this->getAccess('technology', 'edit'), 'link' => "?load=technology&amp;action=image_block_edit&id={ID}"],
            'delete' => ['access' => $this->getAccess('technology', 'edit'), 'link' => '?load=technology&amp;action=delete&image_block_id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать блок с изображением',
    'DELETE_TOOLTIP'=>'Удалить блок с изображением',
    'ADD_TITLE'=>'Добавить блок с изображением',
    'ADD_DESC'=>'Вы можете добавлять любое количество блоков с изображением',
    'REORDER'=>'technology_image_block',
]);

$template->set_filenames(['module' => 'universal_list.tpl']);
