<?php

$this->testEngine();

$catalogModel->getList($template, [
    'title' => 'Комплекс',
    'table' => 'cat_complex',
    'order' => 'ASC',
    'order_field' => 'order',
    'data' => ['id', 'num'],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('catalog', 'edit'), 'link' => '?load=catalog&amp;action=complex_edit']],
        'item' => [
            'edit' => ['access' => $this->getAccess('catalog', 'edit'), 'link' => '?load=catalog&amp;action=complex_edit&id={ID}'],
            'delete' => ['access' => $this->getAccess('catalog', 'delete'), 'link' => '?load=catalog&amp;action=delete&complex_id={ID}'],
            'child' => ['access' => $this->getAccess('catalog', 'edit'), 'link' => '?load=catalog&amp;action=turn_list&complex_id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать комплекс',
    'DELETE_TOOLTIP'=>'Удалить комплекс',
    'ADD_TITLE'=>'Добавить комплекс',
    'ADD_DESC'=>'Вы можете добавлять любое количество комплексов',
    'CHILD_TOOLTIP'=>'Секции',
    'REORDER'=>'cat_complex',
]);

$template->set_filenames(['module' => 'universal_list.tpl']);
