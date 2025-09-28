<?php

$this->testEngine();

$catalogModel->getList($template, [
    'title' => 'Особенности',
    'table' => 'flat_features',
    'order' => 'ASC',
    'order_field' => 'order',
    'data' => ['id', 'title'],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('catalog', 'edit'), 'link' => "?load=catalog&amp;action=feature_edit"]],
        'item' => [
            'edit' => ['access' => $this->getAccess('catalog', 'edit'), 'link' => "?load=catalog&amp;action=feature_edit&id={ID}"],
            'delete' => ['access' => $this->getAccess('catalog', 'edit'), 'link' => '?load=catalog&amp;action=delete&features_id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать особенность',
    'DELETE_TOOLTIP'=>'Удалить особенность',
    'ADD_TITLE'=>'Добавить особенность',
    'ADD_DESC'=>'Вы можете добавлять любое количество особенностей',
    'REORDER'=>'feature',
]);
$template->set_filenames(['module' => 'universal_list.tpl']);
