<?php

$this->testEngine();

$technologyModel = new dataModel($db, [
    'technology' => [
      'id' => ['type'=>'int', 'key' => 'primary'],
      'title' => ['type'=>'varchar'],
      'text' => ['type'=>'text'],
      'image' => ['type'=>'image'],
      'order' => ['type' => 'int'],
    ],

    'technology_image_block'=>[
      'id' => ['type'=>'int', 'key' => 'primary'],
      'title' => ['type'=>'varchar'],
      'text' => ['type'=>'text'],
      'icon' => ['type'=>'image'],
      'image' => ['type'=>'image'],
      'order' => ['type'=>'int'],
    ],

    'technology_text'=>[
      'id' => ['type'=>'int', 'key' => 'primary'],
      'title' => ['type'=>'varchar'],
      'text' => ['type'=>'text'],
      'order' => ['type'=>'int'],
    ],
    'technology_text_images'=>[
      'id' => ['type'=>'int', 'key' => 'primary'],
      'technology_text_id'=> ['type'=>'int',
          'assoc' => [
              'table' => 'technology_text',
              'field' => 'id',
              'title' => 'title',
      ], ],
      'title' => ['type'=>'varchar'],
      'image' => ['type'=>'image'],
      'order' => ['type'=>'int'],
    ],

    'technology_slider'=>[
      'id' => ['type'=>'int', 'key' => 'primary'],
      'title' => ['type'=>'varchar'],
      'image' => ['type'=>'image'],
      'order' => ['type'=>'int'],
    ],
]);
$technologyModel->checkStucture();

$mod_path = $engine_path.'/modules/technology/';

if (!defined('ADMIN_PANEL')) {
  $this->getRouter()->addIncludeRule("", "public/show");
}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
