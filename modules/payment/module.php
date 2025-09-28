<?php

$this->testEngine();

$mod_path = $engine_path.'/modules/payment/';

$paymentModel = new dataModel($db, [
    'payment_top_block' => [
        'id' => ['type'=>'int', 'key' => 'primary'],
        'title' => ['type'=>'varchar'],
        'text' => ['type'=>'text'],
        'image' => ['type'=>'image'],
        'order' => ['type' => 'int'],
    ],
    'payment' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'title' =>['type'=>'varchar'],
        'text' =>['type'=>'text'],
        'icon' => ['type' => 'image'],
        'image' => ['type' => 'image'],
        'order' => ['type'=>'int'],
    ],
]);

$paymentModel->checkStucture();

if (!defined('ADMIN_PANEL')) {
    $this->getRouter()->addIncludeRule('', 'public/show');
}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
