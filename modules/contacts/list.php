<?php

$this->testEngine();

$contactsModel->getList($template, [
    'title' => 'Контакты',
    'table' => 'contacts',
    'order' => 'ASC',
    'order_field' => 'order',
    'data' => ['id', 'title'],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('contacts', 'edit'), 'link' => "?load=contacts&amp;action=edit"]],
        'item' => [
            'edit' => ['access' => $this->getAccess('contacts', 'edit'), 'link' => "?load=contacts&amp;action=edit&id={ID}"],
            'delete' => ['access' => $this->getAccess('contacts', 'edit'), 'link' => '?load=contacts&amp;action=delete&id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать контакты',
    'DELETE_TOOLTIP'=>'Удалить контакт',
    'ADD_TITLE'=>'Добавить контакт',
    'ADD_DESC'=>'Вы можете добавлять любое количество контактов',
    'REORDER'=>'contacts',
]);
$template->set_filenames(['module' => 'universal_list.tpl']);
