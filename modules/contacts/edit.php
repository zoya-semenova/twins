<?php

$id = \PCG\Pages::initEditPage($this, 'contacts', 'edit', $contactsModel, '?load=contacts&action=list');

$contactsForm = new formCreator($contactsModel, $template, 'contacts', [
    'is_visible' => [
        'title' => 'Отображать офисы на странице контактов',
    ],
    'title' => [
        'title' => 'Именование офиса',
    ],
    'address' => [
        'title' => 'Адрес отдела продаж',
    ],
    'link_map' => [
      'title' => 'Ссылка на iframe карты',
    ],
], $id);

$contactsMapForm = new formCreator($contactsModel, $template, 'contacts', [], $id);

$contactsPhonesForm = new formCreator($contactsModel, $template, 'contacts', [
    'contacts_phones' => [
        'field' => 'child',
        'title' => 'Телефоны:',
        'order' => 'ASC',
        'order_field' => 'order',
        'fields' => [
            'contact_id' => [
                'field' => 'hidden',
            ],
            'title' => [
                'title' => 'Телефон',
            ],
            'main' => [
                'title' => 'Основной номер',
                'hint' => 'Данный номер будет выводиться в шапке и подвале сайта',
            ],
            'order' => [
                'field' => 'hidden',
                'class' => 'order',
            ],
        ],
    ],
], $id);

$contactsEmailForm = new formCreator($contactsModel, $template, 'contacts', [
    'contacts_email' => [
        'field' => 'child',
        'title' => 'Email:',
        'order' => 'ASC',
        'order_field' => 'order',
        'fields' => [
            'contact_id' => [
                'field' => 'hidden',
            ],
            'office' =>[
                'title' => 'Подпись к почте',
            ],
            'title' => [
                'title' => 'Email',
            ],
            'order' => [
                'field' => 'hidden',
                'class' => 'order',
            ],
        ],
    ],
], $id);

$contactsWorkDaysForm = new formCreator($contactsModel, $template, 'contacts', [
    'contacts_work_days' => [
        'field' => 'child',
        'title' => 'Дни работы:',
        'order' => 'ASC',
        'order_field' => 'order',
        'fields' => [
            'contact_id' => [
                'field' => 'hidden',
            ],
            'days' => [
                'title' => 'Дни',
            ],
            'time' => [
                'title' => 'Часы работы',
            ],
            'order' => [
                'field' => 'hidden',
                'class' => 'order',
            ],
        ],
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' контактов',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $contactsForm->createForm(),
        ],
        'Рабочее время' => [
            'FORM_WORK' => $contactsWorkDaysForm->createForm(),
        ],
        'Телефоны' => [
            'FORM_PHONE'  => $contactsPhonesForm->createForm(),
        ],
        'Email' => [
            'FORM_PHONE'  => $contactsEmailForm->createForm(),
        ],
    ],
], $template);
