<?php

$this->testEngine();

$mediaModel->getList($template, [
    'title' => 'Статьи',
    'table' => 'media',
    'order' => 'DESC',
    'order_field' => 'date',
    'data' => ['id', 'title', 'media_platform'=>'title'],
    'join' => [
        ['media_platform', 'id', 'media_platform_id'],
    ],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('media', 'edit'), 'link' => "?load=media&amp;action=edit"],
        ],
        'item' => [
            'sub_title'=>['access' => $this->getAccess('media', 'edit'), 'title'=>'media_platform__title'],
            'edit' => ['access' => $this->getAccess('media', 'edit'), 'link' => "?load=media&amp;action=edit&id={ID}"],
            'delete' => ['access' => $this->getAccess('media', 'edit'), 'link' => '?load=media&amp;action=delete&id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать статью',
    'DELETE_TOOLTIP'=>'Удалить статью',
    'ADD_TITLE'=>'Добавить статью',
    'ADD_DESC'=>'Вы можете добавлять любое количество статей',
]);
$template->set_filenames(['module' => 'universal_list.tpl']);
