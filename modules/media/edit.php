<?php

$id = \PCG\Pages::initEditPage($this, 'media', 'edit', $mediaModel, '?load=media&action=list');


$dataTextForm = new formCreator($mediaModel, $template, 'media', [
  'media_platform_id' => [
      'title' => 'Платформа новостей',
  ],
  'date' => [
    'title' => 'Дата публикации',
  ],
  'title' => [
      'title' => 'Заголовок новости',
  ],
  'link' => [
    'title' => 'Ссылка на статью',
],

], $id);

$mediaImagesForm = new formCreator($mediaModel, $template, 'media', [
    'preview_image' => [
      'title' => 'Изображение превью',
    ],
], $id);


\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' статьи',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $dataTextForm->createForm(),
        ],
        'Изображения' => [
          'FORM2'      => $mediaImagesForm->createForm(),
        ],
    ],
], $template);
