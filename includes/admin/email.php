<?php

$pcgCore->testEngine();

if (!$pcgCore->getAccess('admin', 'email')) {
    error403();
}

$emailModel->getList($template, [
    'title' => 'Список электронных почт',
    'table' => 'feedback_email',
    'order' => false,
    'order_field' => false,
    'data' => ['id', 'title'],
    'actions' => [
        'list' => ['add' => ['access' => $pcgCore->getAccess('admin', 'email'), 'link' => "/admin/email_edit.php"]],
        'item' => [
            'edit' => ['access' => $pcgCore->getAccess('admin', 'email'), 'link' => "/admin/email_edit.php/?id={ID}"],
            'delete' => ['access' => $pcgCore->getAccess('admin', 'email'), 'link' => '/admin/universal_delete.php/?id={ID}&table=feedback_email'],
        ],
    ],
]);

$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать email',
    'DELETE_TOOLTIP'=>'Удалить email',
    'ADD_TITLE'=>'Добавить email',
    'ADD_DESC'=>'Вы можете добавлять любое количество электронных почт',
]);

$template->set_filenames(['module' => 'universal_list.tpl']);
