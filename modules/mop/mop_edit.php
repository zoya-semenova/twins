<?php

$id = \PCG\Pages::initEditPage( $this,'mop','edit',$mopModel,"?load=mop&action=mop_edit&id=1");

$typesForm = new formCreator($mopModel, $template, 'mop', [
    'title' => [
        'title' => 'Заголовок',
    ],
    'text' => [
        'title' => 'Описание',
    ],
    'image' => [
      'title' => 'Изображение',
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' верхней части страницы мопов',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $typesForm->createForm(),
        ],
    ],
], $template);
