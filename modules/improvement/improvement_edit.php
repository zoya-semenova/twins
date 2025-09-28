<?php

$id = \PCG\Pages::initEditPage( $this,'improvement','edit',$improvementModel,"?load=improvement&action=improvement_edit&id=1");

$typesForm = new formCreator($improvementModel, $template, 'improvement', [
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
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' верхней части страницы благоустройство',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $typesForm->createForm(),
        ],
    ],
], $template);
