<?php

$id = \PCG\Pages::initEditPage($this, 'catalog', 'edit', $catalogModel, '?load=catalog&action=complex_list');

$blockForm = new formCreator($catalogModel, $template, 'cat_complex', [
  'num' => [
      'title' => 'Название комплекса',
  ],
  'date_end'=>[
      'title' => 'Дата окончания'
  ],
  'text' => [
    'title' => 'Описание',
  ],
  'link' => [
    'title' => 'Ссылка',
  ],

], $id);

$blockImageForm = new formCreator($catalogModel, $template, 'cat_complex', [
  'image' => [
    'title' => 'Изображение на главной',
  ],
  'image_tablet' => [
    'title' => 'Изображение на главной для планшета',
  ],
  'image_mobile' => [
    'title' => 'Изображение на главной для мобильного',
  ],

], $id);

$blockVisualForm = new formCreator($catalogModel, $template, 'cat_complex', [
  'visual_view_box' => [
    'title' => 'viewBox визуального выбора',
  ],
  'visual_image' => [
    'title' => 'Изображение визуального выбора',
  ],

], $id);

$blockSabVisualForm = new formCreator($catalogModel, $template, 'cat_complex', [
  'sub_view_box' => [
    'title' => 'viewBox схематичного визуального выбора',
  ],
  'sub_visual_image' => [
    'title' => 'Изображение схематичного визуального выбора',
  ],

], $id);

$blockPlanForm = new formCreator($catalogModel, $template, 'cat_complex', [
  'plan_view_box' => [
    'title' => 'viewBox плана',
  ],
  'plan_visual_image' => [
    'title' => 'Изображение плана',
  ],

], $id);

$shieldsFormImg = new formCreator($catalogModel, $template, 'cat_complex', [
  'cat_complex_shield' => [
    'field' => 'child',
    'title' => 'Шилды для главного экрана',
    'order' => 'ASC',
    'order_field' => 'order',
    'fields' => [
        'cat_complex_id' => [
            'field' => 'hidden',
        ],
        'title' => [
            'title' => 'Текст',
        ],
        'order' => [
            'field' => 'hidden',
            'class' => 'order',
        ],
    ],
  ],
], $id);

$presentationForm = new formCreator($catalogModel, $template, 'cat_complex', [
  'presentation' => [
    'title' => 'Презентация комплекса',
  ],

], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' комплекса',
    'blocks' => [
        'Общие параметры' => [
          'FORM'=>$blockForm->createForm(),
        ],
        'Шилды для очереди' => [
          'FORM'      => $shieldsFormImg->createForm(),
        ],
        'Изображение'=>[
          'FORM'=>$blockImageForm->createForm(),
        ],
        'Визуальный выбор'=>[
          'FORM'=>$blockVisualForm->createForm(),
        ],
        'Схематичный визуальный выбор'=>[
          'FORM'=>$blockSabVisualForm->createForm(),
        ],
        'План'=>[
          'FORM'=>$blockPlanForm->createForm(),
        ],
        'Местоположение на карте'=>[
          $blockForm->createFormMap('num', 'latitude', 'longitude', 'zoom', '56.9178', '60.6157'),
        ],
        'Презентация'=>[
          'FORM'=>$presentationForm->createForm(),
        ],
    ],
], $template);
