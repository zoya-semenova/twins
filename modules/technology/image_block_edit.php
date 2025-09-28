<?php

$id = \PCG\Pages::initEditPage($this, 'technology', 'edit', $technologyModel, '?load=technology&action=image_block_list');

$technologyForm = new formCreator($technologyModel, $template, 'technology_image_block', [
    'title' => [
        'title' => 'Заголовок',
    ],
    'text' => [
      'title' => 'Текст',
    ],
], $id);

$technologyImageForm = new formCreator($technologyModel, $template, 'technology_image_block', [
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
            'FORM1'      => $technologyForm->createForm(),
        ],
        'Изображения' => [
            'FORM1'      => $technologyImageForm->createForm(),
        ],
    ],
], $template);
