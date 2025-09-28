<?php

$blockGet = !empty($_GET['bank_id']) ? $_GET['bank_id'] : '';
$redirectCat = !empty($_POST['mortgage__bank_id']) ? $_POST['mortgage__bank_id'] : '';
$id = \PCG\Pages::initEditPage($this, 'mortgage', 'edit', $mortgageModel, "?load=mortgage&action=mortgage_list&bank_id={$redirectCat}");

$mortgageForm = new formCreator($mortgageModel, $template, 'mortgage', [
    'bank_id' => [
        'title' => 'Банки',
        'value' => $blockGet,
    ],
    'title' => [
        'title' => 'Заголовок',
    ],
    'rate' => [
        'title' => 'Минимальная ставка в % (Годовая)',
    ],
    'contribution' => [
        'title' => 'Первоначальный взнос в %',
    ],
    'end_date' => [
        'title' => 'Периода кредита',
    ],
    'max_credit' => [
        'title' => 'Максимальная сумма кредита',
    ],
    'desc' => [
        'title' => 'Описание',
    ],
], $id);

$mortgageConditionsForm = new formCreator($mortgageModel, $template, 'mortgage', [
    'conditions_view' => [
        'field' => 'multiselect',
        'title' => 'Условия',
        'order' => 'ASC',
        'order_field' => 'order',
        'fields' => [
            'mortgage_id' => [
                'field' => 'hidden',
                'multiselect' => 'item',
            ],
            'conditions_id' => [
                'title' => 'Тэги',
                'multiselect' => 'list',
            ],
        ],
    ],
], $id);



\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' программы',
    'blocks' => [
        'Общие параметры' => [
            'FORM1'      => $mortgageForm->createForm(),
        ],
        'Условия' => [
            'FORM2'      => $mortgageConditionsForm->createForm(),
        ],
    ],
], $template);


