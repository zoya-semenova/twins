<?php

$id = \PCG\Pages::initEditPage( $this,'infrastructure','edit',$infrastructureModel,"?load=infrastructure&action=walking_distance_edit&id=1");

$typesForm = new formCreator($infrastructureModel, $template, 'infrastructure_walking_distance', [
    'title' => [
        'title' => 'Заголовок',
    ],
    'text' => [
        'title' => 'Описание',
    ],
], $id);

$typesImagesForm = new formCreator($infrastructureModel, $template, 'infrastructure_walking_distance', [
  'infrastructure_walking_distance_images' => [
      'field' => 'child',
      'title' => 'Изображения:',
      'order' => 'ASC',
      'order_field' => 'order',
      'fields' => [
          'infrastructure_walking_distance_id' => [
              'field' => 'hidden',
          ],
          'title' => [
              'title' => 'Описание',
          ],
          'image' => [
              'title' => 'Изображение',
          ],
          'order' => [
              'field' => 'hidden',
              'class' => 'order',
          ],
      ],
  ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' категории инфраструктуры',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $typesForm->createForm(),
        ],
        'Изображения' => [
          'FORM'      => $typesImagesForm->createForm(),
      ],
    ],
], $template);
