<?php

$id = \PCG\Pages::initEditPage($this, 'meta', 'edit', $metaModel, '?load=meta&action=section_list');

$blockForm = new formCreator($metaModel, $template, 'cat_section_meta', [
    'title' => [
        'title' => 'Название раздела',
    ],
    'url' => [
        'title' => 'Url раздела',
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' разделов Каталога',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $blockForm->createForm(),
        ],
    ],
], $template);
