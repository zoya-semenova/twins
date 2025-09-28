<?php

$id = \PCG\Pages::initEditPage($this, 'advantages', 'edit', $advantagesModel, '?load=advantages&action=list');

$advantagesForm = new formCreator($advantagesModel, $template, 'advantages', [
    'title' => [
      'title' => 'Заголовок',
    ],
    'text' => [
      'title' => 'Текст',
    ],
    'image' => [
      'title' => 'Иконка',
    ],
], $id);


\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' преимуществ',
    'blocks' => [
        'Общие параметры' => [
            'FORM1'      => $advantagesForm->createForm(),
        ],
    ],
], $template);
