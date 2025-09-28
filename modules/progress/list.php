<?php

$this->testEngine();


$progressModel->getList($template, [
    'title' => 'Альбомы',
    'table' => 'progress',
    'order' => 'ASC',
    'order_field' => 'order',
    'data' => ['id', 'title'],
    'actions' => [
        'list' => ['add' => ['access' => $this->getAccess('progress', 'edit'), 'link' => '?load=progress&amp;action=edit']],
        'item' => [
            'edit' => ['access' => $this->getAccess('progress', 'edit'), 'link' => '?load=progress&amp;action=edit&id={ID}'],
            'delete' => ['access' => $this->getAccess('progress', 'edit'), 'link' => '?load=progress&amp;action=delete&progress_id={ID}'],
        ],
    ],
]);
$template->assign_vars([
    'EDIT_TOOLTIP'=>'Редактировать альбом',
    'DELETE_TOOLTIP'=>'Удалить альбом',
    'ADD_TITLE'=>'Добавить альбом',
    'ADD_DESC'=>'Вы можете добавлять любое количество альбомов',
    'REORDER'=>'progress',
]);

$template->set_filenames(['module' => 'universal_list.tpl']);
