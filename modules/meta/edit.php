<?php

$blockGet = !empty($_GET['section_id']) ? $_GET['section_id'] : '';
$redirectCat = !empty($_POST['cat_filter_meta__cat_section_id']) ? $_POST['cat_filter_meta__cat_section_id'] : '';

$id = \PCG\Pages::initEditPage($this, 'meta', 'edit', $metaModel, "?load=meta&action=list&section_id={$redirectCat}");

$blockForm = new formCreator($metaModel, $template, 'cat_filter_meta', [
    'title' => [
        'title' => 'Название для удобного поиска в админке',
    ],
    'cat_section_id' => [
        'title' => 'Раздел',
        'value' => $blockGet,
    ],
    'link' => [
        'title' => 'Ссылка в виде гет параметра',
        'hint'=> 'choose=chess&floor[0]=1&floor[1]=25&price[0]=5418&price[1]=12123858&turn=1'
    ],
    'meta_title' => [
        'title' => 'Мета заголовок',
    ],
    'meta_description' => [
        'title' => 'Мета описание',
    ],
], $id);


\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' мета данных',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $blockForm->createForm(),
        ],
    ],
], $template);
