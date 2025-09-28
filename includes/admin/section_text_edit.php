<?php

$id = \PCG\Pages::initEditPage($pcgCore, 'admin', 'sections', $sections_textModel, "/admin/sections.php/");

$sections_textForm = new formCreator($sections_textModel, $template, 'sections_text', [
    'h1' => [
        'title' => 'H1 раздела',
    ],
    'sub_title' => [
        'title' => 'Дополнительный заголовок',
    ],
    'text' => [
        'title' => 'Текстовый блок раздела',
    ],
    'image' => [
        'title' => 'Изображение текстового раздела',
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' текста раздела',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $sections_textForm->createForm(),
        ],
        'Изображения' => [
            'FORM2'      => $sections_textForm->createImageBlock(
                'sections_images',
                'sections_text_id'
            ),
        ],
    ],
], $template);
