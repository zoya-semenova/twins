<?php

$this->testEngine();

$mediaModel->getList($template, [
    'title' => 'Платформы СМИ',
    'table' => 'media_platform',
    'order' => 'ASC',
    'order_field' => 'id',
    'data' => ['id', 'title'],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('media', 'edit'), 'link' => "?load=media&amp;action=platform_edit"],
        ],
        'item' => [
            'edit' => ['access' => $this->getAccess('media', 'edit'), 'link' => "?load=media&amp;action=platform_edit&id={ID}"],
            'delete' => ['access' => $this->getAccess('media', 'edit'), 'link' => '?load=media&amp;action=delete&platform_id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать платформу',
    'DELETE_TOOLTIP'=>'Удалить платформу',
    'ADD_TITLE'=>'Добавить платформу',
    'ADD_DESC'=>'Вы можете добавлять любое количество платформ',
]);
$template->set_filenames(['module' => 'universal_list.tpl']);
