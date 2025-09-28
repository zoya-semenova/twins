<?php

$id = \PCG\Pages::initEditPage($this, 'infrastructure', 'edit', $infrastructureModel, '?load=infrastructure&action=image_block_list');

$infrastructureForm = new formCreator($infrastructureModel, $template, 'infrastructure_image_block', [
    'title' => [
        'title' => 'Заголовок',
    ],
    'text' => [
      'title' => 'Текст',
    ],
], $id);

$infrastructureImageForm = new formCreator($infrastructureModel, $template, 'infrastructure_image_block', [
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
            'FORM1'      => $infrastructureForm->createForm(),
        ],
        'Изображения' => [
            'FORM1'      => $infrastructureImageForm->createForm(),
        ],
    ],
], $template);
