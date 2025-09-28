<?php

$id = \PCG\Pages::initEditPage( $this,'improvement','edit',$improvementModel,"?load=improvement&action=zoning_edit&id=1");

$typesForm = new formCreator($improvementModel, $template, 'improvement_zoning', [
    'title' => [
        'title' => 'Заголовок',
    ],
    'image' => [
      'title' => 'Изображение',
    ],
], $id);

$typesImagesForm = new formCreator($improvementModel, $template, 'improvement_zoning', [
    'improvement_zoning_images' => [
        'field' => 'child',
        'title' => 'Изображения:',
        'order' => 'ASC',
        'order_field' => 'order',
        'fields' => [
            'improvement_zoning_id' => [
                'field' => 'hidden',
            ],
            'title' => [
                'title' => 'Описание',
            ],
            'order' => [
                'field' => 'hidden',
                'class' => 'order',
            ],
        ],
    ],
  ], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' Зонирование игрового пространства',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $typesForm->createForm(),
        ],
        'Пункты' => [
            'FORM'      => $typesImagesForm->createForm(),
        ],
    ],
], $template);
