<?php

$pcgCore->testEngine();

if (!$pcgCore->getAccess('admin', 'email')) {
    error403();
}

$emailModel->getList($template, [
    'title' => 'Список типов форм',
    'table' => 'feedback_type',
    'order' => false,
    'order_field' => false,
    'data' => ['id', 'title'],
    'actions' => [
        'list' => ['add' => ['access' => $pcgCore->getAccess('admin', 'email'), 'link' => "/admin/email_type_edit.php"]],
        'item' => [
            'edit' => ['access' => $pcgCore->getAccess('admin', 'email'), 'link' => "/admin/email_type_edit.php/?id={ID}"],
            'delete' => ['access' => $pcgCore->getAccess('admin', 'email'), 'link' => '/admin/universal_delete.php/?id={ID}&table=feedback_type'],
        ],
    ],
]);

$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать тип формы',
    'DELETE_TOOLTIP'=>'Удалить тип формы',
    'ADD_TITLE'=>'Добавить тип формы',
    'ADD_DESC'=>'Вы можете добавлять любое количество типов форм',
]);

$template->set_filenames(['module' => 'universal_list.tpl']);
