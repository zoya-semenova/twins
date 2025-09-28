<?php

$id = \PCG\Pages::initEditPage( $this,'finishing','edit',$finishingModel,"?load=finishing&action=finishing_default_edit&id=1");

$typesForm = new formCreator($finishingModel, $template, 'finishing_default', [
    'title' => [
        'title' => 'Заголовок',
    ],
    'text' => [
        'title' => 'Описание',
    ],
], $id);

$typesImagesForm = new formCreator($finishingModel, $template, 'finishing_default', [
  'finishing_default_images' => [
      'field' => 'child',
      'title' => 'Изображения:',
      'order' => 'ASC',
      'order_field' => 'order',
      'fields' => [
          'finishing_default_id' => [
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
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' отделка по умолчанию',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $typesForm->createForm(),
        ],
        'Изображения' => [
          'FORM'      => $typesImagesForm->createForm(),
      ],
    ],
], $template);
