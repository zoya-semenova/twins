<?php
$this->testEngine();

$mod_path = $engine_path.'/modules/redirect/';
include_once $mod_path.'function/function.php';

$redirectModel = new dataModel($db, [
    'redirect' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'request' => ['type' => 'textarea'],
        'redirect' => ['type' => 'varchar'],
        'order' => ['type' => 'int'],
    ],
]);

$redirectModel->checkStucture();

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
