<?php

$id = \PCG\Pages::initEditPage($this, 'payment', 'edit', $paymentModel, '?load=payment&action=payment_list');

$paymentForm = new formCreator($paymentModel, $template, 'payment', [
    'title' => [
        'title' => 'Заголовок',
    ],
    'text' => [
      'title' => 'Текст',
    ],
], $id);

$paymentImageForm = new formCreator($paymentModel, $template, 'payment', [
    'icon' => [
        'title' => 'Иконка',
    ],
    'image' => [
      'title' => 'Изображение',
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' программы',
    'blocks' => [
        'Общие параметры' => [
            'FORM1'      => $paymentForm->createForm(),
        ],
        'Изображения' => [
            'FORM1'      => $paymentImageForm->createForm(),
        ],
    ],
], $template);
