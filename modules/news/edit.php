<?php

if (!empty($_GET['id'])) {
    $selectType = $db->getOne('SELECT `news_type_id` FROM `news` WHERE `id`=?i', $_GET['id']);
} else {
    $selectType = 1;
}
$valueType = !empty($_GET['type']) ? $_GET['type'] : $selectType;
$id = \PCG\Pages::initEditPage($this, 'news', 'edit', $newsModel, '?load=news&action=list');

if ($valueType == 1) {
  $dataTextForm = new formCreator($newsModel, $template, 'news', [
    'news_type_id' => [
        'field' => 'hidden',
        'value' => $valueType,
    ],
    'title' => [
        'title' => 'Заголовок новости',
    ],
    'public_date' => [
        'title' => 'Дата публикации',
        'hint' => 'Дата публикации новости/акции',
    ],
    'text' => [
        'title' => 'Tекст новости',
    ],
  ], $id);

}else{

  $dataTextForm = new formCreator($newsModel, $template, 'news', [
    'news_type_id' => [
        'field' => 'hidden',
        'value' => $valueType,
    ],
    'title' => [
        'title' => 'Заголовок акции',
    ],
    'public_date' => [
        'title' => 'Дата публикации',
        'hint' => 'Дата публикации новости/акции',
    ],
    'end_date' => [
      'title' => 'Дата окончания акции',
    ],
    'text' => [
        'title' => 'Текст акции',
    ],
  ], $id);

}


$newsImagesForm = new formCreator($newsModel, $template, 'news', [
    'preview_image' => [
      'title' => 'Изображение превью',
    ],
    'image' => [
        'title' => 'Изображение для детального просмотра',
        'hint' => 'Изображение в формате JPG',
    ],
], $id);

$newsSeoForm = new formCreator($newsModel, $template, 'news', [
    'url' => [
        'title' => 'ЧПУ',
    ],
    'meta_title' => [
        'title' => 'Meta-title',
    ],
    'meta_description' => [
        'title' => 'Meta-description',
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').($valueType == 1 ? ' новости' : ' акции'),
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $dataTextForm->createForm(),
        ],
        'Изображения' => [
          'FORM2'      => $newsImagesForm->createForm(),
        ],
        'SEO' => [
            'FORM_EMAILS' => $newsSeoForm->createForm(),
        ],
    ],
], $template);
