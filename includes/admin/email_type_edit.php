<?php

$id = \PCG\Pages::initEditPage($pcgCore, 'admin', 'email', $emailModel, '/admin/email_type.php');

$emailForm = new formCreator($emailModel, $template, 'feedback_type', [
    'title' => [
        'title' => 'Название типа формы',
    ],
    'type' => [
        'title' => 'Латинское именование типа на публичной части',
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' типа формы',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $emailForm->createForm(),
        ],
    ],
], $template);
