<?php

$id = \PCG\Pages::initEditPage( $this,'infrastructure','edit',$infrastructureModel,"?load=infrastructure&action=infrastructure_edit&id=1");

$typesForm = new formCreator($infrastructureModel, $template, 'infrastructure', [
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
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' Верхней части страницы инфраструктура',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $typesForm->createForm(),
        ],
    ],
], $template);
