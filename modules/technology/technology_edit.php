<?php

$id = \PCG\Pages::initEditPage( $this,'technology','edit',$technologyModel,"?load=technology&action=technology_edit&id=1");

$typesForm = new formCreator($technologyModel, $template, 'technology', [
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
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' верхней части страницы технология',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $typesForm->createForm(),
        ],
    ],
], $template);
