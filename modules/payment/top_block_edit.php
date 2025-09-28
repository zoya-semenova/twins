<?php

$id = \PCG\Pages::initEditPage( $this,'payment','edit',$paymentModel,"?load=payment&action=top_block_edit&id=1");

$typesForm = new formCreator($paymentModel, $template, 'payment_top_block', [
    'title' => [
        'title' => 'Заголовок',
    ],
    'text' => [
        'title' => 'Описание',
    ],
    'image' => [
      'title' => 'Изображение',
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' верхней части страницы способы оплаты',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $typesForm->createForm(),
        ],
    ],
], $template);
