<?php
$id = \PCG\Pages::initEditPage($this, 'docs', 'edit', $docsModel, '?load=docs&action=edit&id=1');


  $dataTextForm = new formCreator($docsModel, $template, 'docs', [
    'text' => [
        'title' => 'Текст раздела',
    ],
    'link_image' => [
        'title' => 'Ссылка для картинки',
    ],
    'image' => [
        'title' => 'Изображение',
    ],
    'title_file' => [
        'title' => 'Именование файла',
    ],
    'file_docs' => [
        'title' => 'Файл'
    ],
  ], $id);


\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' документов',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $dataTextForm->createForm(),
        ],
    ],
], $template);
