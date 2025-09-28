<?php

$this->testEngine();

$infrastructureModel->getList($template, [
    'title' => 'Ещё рядом',
    'table' => 'infrastructure_slider',
    'order' => 'ASC',
    'order_field' => 'order',
    'data' => ['id', 'title'],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('infrastructure', 'edit'), 'link' => "?load=infrastructure&amp;action=slider_edit"]],
        'item' => [
            'edit' => ['access' => $this->getAccess('infrastructure', 'edit'), 'link' => "?load=infrastructure&amp;action=slider_edit&id={ID}"],
            'delete' => ['access' => $this->getAccess('infrastructure', 'edit'), 'link' => '?load=infrastructure&amp;action=delete&slider_id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать слайд',
    'DELETE_TOOLTIP'=>'Удалить блок слайд',
    'ADD_TITLE'=>'Добавить блок слайд',
    'ADD_DESC'=>'Вы можете добавлять любое количество слайдов',
    'REORDER'=>'slide',
]);

$template->set_filenames(['module' => 'universal_list.tpl']);
