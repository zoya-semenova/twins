<?php

$this->testEngine();

$finishingModel = new dataModel($db, [
    'finishing' => [
      'id' => ['type'=>'int', 'key' => 'primary'],
      'title' => ['type'=>'varchar'],
      'text' => ['type'=>'text'],
      'image' => ['type'=>'image'],
      'order' => ['type' => 'int'],
    ],

    'finishing_image_block'=>[
      'id' => ['type'=>'int', 'key' => 'primary'],
      'title' => ['type'=>'varchar'],
      'text' => ['type'=>'text'],
      'icon' => ['type'=>'image'],
      'image' => ['type'=>'image'],
      'order' => ['type'=>'int'],
    ],

    'finishing_default'=>[
      'id' => ['type'=>'int', 'key' => 'primary'],
      'title' => ['type'=>'varchar'],
      'text' => ['type'=>'text'],
      'order' => ['type'=>'int'],
    ],
    'finishing_default_images'=>[
      'id' => ['type'=>'int', 'key' => 'primary'],
      'finishing_default_id'=> ['type'=>'int',
          'assoc' => [
              'table' => 'finishing_default',
              'field' => 'id',
              'title' => 'title',
      ], ],
      'title' => ['type'=>'varchar'],
      'image' => ['type'=>'image'],
      'order' => ['type'=>'int'],
    ],
]);
$finishingModel->checkStucture();

$mod_path = $engine_path.'/modules/finishing/';

if (!defined('ADMIN_PANEL')) {
  $this->getRouter()->addIncludeRule("", "public/show");
}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
