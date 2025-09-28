<?php

$id = \PCG\Pages::initEditPage( $this,'technology','edit',$technologyModel,"?load=technology&action=technology_text_edit&id=1");

$typesForm = new formCreator($technologyModel, $template, 'technology_text', [
    'title' => [
        'title' => 'Заголовок',
    ],
    'text' => [
        'title' => 'Описание',
    ],
], $id);

$typesImagesForm = new formCreator($technologyModel, $template, 'technology_text', [
  'technology_text_images' => [
      'field' => 'child',
      'title' => 'Изображения:',
      'order' => 'ASC',
      'order_field' => 'order',
      'fields' => [
          'technology_text_id' => [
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
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' качества',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $typesForm->createForm(),
        ],
        'Изображения' => [
          'FORM'      => $typesImagesForm->createForm(),
      ],
    ],
], $template);
