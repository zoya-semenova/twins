<?php

$id = \PCG\Pages::initEditPage($pcgCore, 'admin', 'email', $emailModel, '/admin/email.php');

$emailForm = new formCreator($emailModel, $template, 'feedback_email', [
    'title' => [
        'title' => 'Email',
    ],
], $id);

$typeForm = new formCreator($emailModel, $template, 'feedback_email', [
    'feedback_type_view' => [
        'field' => 'multiselect',
        'title' => 'Типы форм',
        'order' => 'ASC',
        'order_field' => 'order',
        'fields' => [
            'feedback_email_id' => [
                'field' => 'hidden',
                'multiselect' => 'item',
            ],
            'feedback_type_id' => [
                'title' => 'Типы',
                'multiselect' => 'list',
            ],
        ],
    ],
], $id);
\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' email',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $emailForm->createForm(),
        ],
        'Типы форм' => [
            'FORM2'      => $typeForm->createForm(),
        ],
    ],
], $template);
