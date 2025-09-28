<?php

$id = \PCG\Pages::initEditPage($this, 'index', 'edit', $indexModel, '?load=index&action=image_block_list');

$indexForm = new formCreator($indexModel, $template, 'index_image_block', [
    'title' => [
        'title' => 'Заголовок',
    ],
    'text' => [
      'title' => 'Текст',
    ],
], $id);

$indexImageForm = new formCreator($indexModel, $template, 'index_image_block', [
    'icon' => [
        'title' => 'Иконка',
    ],
    'image' => [
      'title' => 'Изображение',
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' блок с изображением',
    'blocks' => [
        'Общие параметры' => [
            'FORM1'      => $indexForm->createForm(),
        ],
        'Изображения' => [
            'FORM1'      => $indexImageForm->createForm(),
        ],
    ],
], $template);
