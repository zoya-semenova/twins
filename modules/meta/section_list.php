<?php

$this->testEngine();

$metaModel->getList($template, [
    'title' => 'Разделы Каталога',
    'table' => 'cat_section_meta',
    'order' => false,
    'order_field' => false,
    'data' => ['id', 'title'],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('meta', 'edit'), 'link' => '?load=meta&amp;action=section_edit']],
        'item' => [
            'edit' => ['access' => $this->getAccess('meta', 'edit'), 'link' => '?load=meta&amp;action=section_edit&id={ID}'],
            'child' => ['access' => $this->getAccess('meta', 'edit'), 'link' => '?load=meta&amp;action=list&section_id={ID}'],
        ],
    ],
]);

$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать раздел',
    'DELETE_TOOLTIP'=>'Удалить раздел',
    'ADD_TITLE'=>'Добавить раздел',
    'ADD_DESC'=>'Вы можете добавлять любое количество разделов',
]);

$template->set_filenames(['module' => 'universal_list.tpl']);
