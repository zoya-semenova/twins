<?php

$id = \PCG\Pages::initEditPage($this, 'catalog', 'edit', $catalogModel, '?load=catalog&action=street_list');

$blockForm = new formCreator($catalogModel, $template, 'cat_street', [
    'title' => [
        'title' => 'Название улицы',
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' улицы',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $blockForm->createForm(),
        ],
    ],
], $template);
