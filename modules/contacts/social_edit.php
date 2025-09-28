<?php

$id = \PCG\Pages::initEditPage($this, 'contacts', 'edit', $contactsModel, '?load=contacts&action=social_list');

$contactsForm = new formCreator($contactsModel, $template, 'social_networks', [
    'title' => [
        'title' => 'Название соц. сети',
    ],
    'link' => [
        'title' => 'Ссылка на соц. сеть',
    ],
    'icon_dark' => [
        'title' => 'Темная иконка сети',
    ],
    'icon_light' => [
        'title' => 'Светлая иконка сети',
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' соц. сети',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $contactsForm->createForm(),
        ],
    ],
], $template);
