<?php

$this->testEngine();

$contactsModel->getList($template, [
    'title' => 'Соц. сети',
    'table' => 'social_networks',
    'order' => 'ASC',
    'order_field' => 'order',
    'data' => ['id', 'title'],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('contacts', 'edit'), 'link' => "?load=contacts&amp;action=social_edit"]],
        'item' => [
            'edit' => ['access' => $this->getAccess('contacts', 'edit'), 'link' => "?load=contacts&amp;action=social_edit&id={ID}"],
            'delete' => ['access' => $this->getAccess('contacts', 'edit'), 'link' => '?load=contacts&amp;action=delete&social_id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать соц. сеть',
    'DELETE_TOOLTIP'=>'Удалить соц. сеть',
    'ADD_TITLE'=>'Добавить соц. сеть',
    'ADD_DESC'=>'Вы можете добавлять любое количество соц. сетей',
    'REORDER'=>'social',
]);
$template->set_filenames(['module' => 'universal_list.tpl']);
