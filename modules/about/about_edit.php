<?php

$id = \PCG\Pages::initEditPage($this, 'about', 'edit', $aboutModel, '?load=about&action=about_edit&id=1');

$aboutForm = new formCreator($aboutModel, $template, 'about', [
    'title' => [
        'title' => 'Заголовок',
    ],
    'text' => [
      'title' => 'Текст',
    ],
    'image' => [
      'title' => 'Изображение',
    ],
], $id);


\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' о застройщике',
    'blocks' => [
        'Общие параметры' => [
            'FORM1'      => $aboutForm->createForm(),
        ],
    ],
], $template);
