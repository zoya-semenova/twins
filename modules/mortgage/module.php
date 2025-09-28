<?php

$this->testEngine();

$mod_path = $engine_path.'/modules/mortgage/';

if (defined('ADMIN_PANEL') || DEVELOPER_MODE) {
    $mortgageModel = new dataModel($db, [
        'bank'=>[
            'id' => ['type' => 'int', 'key' => 'primary'],
            'title' => ['type' => 'varchar'],
            'image' => ['type' => 'image'],
            'order' => ['type' => 'int'],
        ],
        'mortgage' => [
            'id' => ['type' => 'int', 'key' => 'primary'],
            'title' => ['type' => 'varchar'],
            'rate' => ['type' => 'float'],
            'contribution' => ['type' => 'float'],
            'end_date' => ['type' => 'int'],
            'max_credit' => ['type' => 'int'],
            'desc' => ['type' => 'text'],
            'order' => ['type' => 'int'],
            'bank_id' => [
                'type' => 'int',
                'assoc' => [
                    'table' => 'bank',
                    'field' => 'id',
                    'title' => 'title',
                ]
            ],
        ],
        'conditions_view' => [
            'id' => ['type' => 'int', 'key' => 'primary'],
            'mortgage_id' => [
                'type' => 'int',
                'assoc' => [
                    'table' => 'mortgage',
                    'field' => 'id',
                    'title' => 'title',
                ]
            ],
            'conditions_id' => [
                'type' => 'int',
                'assoc' => [
                    'table' => 'conditions',
                    'field' => 'id',
                    'title' => 'title',
                ]
            ],
            'order' => ['type' => 'int'],
        ],
        'conditions' => [
            'id' => ['type' => 'int', 'key' => 'primary'],
            'title' => ['type' => 'varchar'],
            'desc' => ['type' => 'text'],
            'order' => ['type' => 'int'],
        ],
    ]);

    $mortgageModel->checkStucture();
}

if (!defined('ADMIN_PANEL')) {}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
