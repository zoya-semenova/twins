<?php

$this->testEngine();

$filterAlliesModel->getList($template, [
    'title' => 'Выборки по фильтрам',
    'table' => 'filterAllies',
    'order' => false,
    'order_field' => false,
    'data' => ['id', 'title'],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('filterAllies', 'edit'), 'link' => "?load=filterAllies&amp;action=filter_edit"]],
        'item' => [
            'edit' => ['access' => $this->getAccess('filterAllies', 'edit'), 'link' => "?load=filterAllies&amp;action=filter_edit&id={ID}"],
            'delete' => ['access' => $this->getAccess('filterAllies', 'edit'), 'link' => '?load=filterAllies&amp;action=delete&id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать выборку',
    'DELETE_TOOLTIP'=>'Удалить выборку',
    'ADD_TITLE'=>'Добавить выборку',
    'ADD_DESC'=>'Вы можете добавлять любое количество выборок',
]);
$template->set_filenames(['module' => 'universal_list.tpl']);
