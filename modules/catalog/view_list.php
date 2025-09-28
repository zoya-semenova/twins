<?php

$this->testEngine();

$catalogModel->getList($template, [
    'title' => 'Виды помещений',
    'table' => 'cat_view',
    'order' => 'ASC',
    'order_field' => 'order',
    'data' => ['id', 'title'],
    'actions' => [
        'list' => [],
        'item' => [
            'edit' => ['access' => $this->getAccess('catalog', 'edit'), 'link' => '?load=catalog&amp;action=view_edit&id={ID}'],
        ],
    ],
]);

$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать',
    'REORDER'=>'view',
]);
$template->set_filenames(['module' => 'universal_list.tpl']);
