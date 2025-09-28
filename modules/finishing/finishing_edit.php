<?php

$id = \PCG\Pages::initEditPage( $this,'finishing','edit',$finishingModel,"?load=finishing&action=finishing_edit&id=1");

$typesForm = new formCreator($finishingModel, $template, 'finishing', [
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
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' Верхней части страницы отделка',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $typesForm->createForm(),
        ],
    ],
], $template);
