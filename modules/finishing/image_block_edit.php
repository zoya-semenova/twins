<?php

$id = \PCG\Pages::initEditPage($this, 'finishing', 'edit', $finishingModel, '?load=finishing&action=image_block_list');

$finishingForm = new formCreator($finishingModel, $template, 'finishing_image_block', [
    'title' => [
        'title' => 'Заголовок',
    ],
    'text' => [
      'title' => 'Текст',
    ],
], $id);

$finishingImageForm = new formCreator($finishingModel, $template, 'finishing_image_block', [
    'icon' => [
        'title' => 'Иконка',
    ],
    'image' => [
      'title' => 'Изображение',
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' блок с видами отделки',
    'blocks' => [
        'Общие параметры' => [
            'FORM1'      => $finishingForm->createForm(),
        ],
        'Изображения' => [
            'FORM1'      => $finishingImageForm->createForm(),
        ],
    ],
], $template);
