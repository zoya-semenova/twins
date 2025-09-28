<?php

$id = \PCG\Pages::initEditPage($this, 'media', 'edit', $mediaModel, '?load=media&action=platform_list');


$dataTextForm = new formCreator($mediaModel, $template, 'media_platform', [
  'title' => [
      'title' => 'СМИ',
  ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' платформу СМИ',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $dataTextForm->createForm(),
        ],
    ],
], $template);
