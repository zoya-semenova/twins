<?php

$id = \PCG\Pages::initEditPage($this, 'improvement', 'edit', $improvementModel, '?load=improvement&action=image_block_list');

$improvementForm = new formCreator($improvementModel, $template, 'improvement_image_block', [
    'title' => [
        'title' => 'Заголовок',
    ],
    'text' => [
      'title' => 'Текст',
    ],
], $id);

$improvementImageForm = new formCreator($improvementModel, $template, 'improvement_image_block', [
    'icon' => [
        'title' => 'Иконка',
    ],
    'image' => [
      'title' => 'Изображение',
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' блок с изображениями в благоустройстве',
    'blocks' => [
        'Общие параметры' => [
            'FORM1'      => $improvementForm->createForm(),
        ],
        'Изображения' => [
            'FORM1'      => $improvementImageForm->createForm(),
        ],
    ],
], $template);
