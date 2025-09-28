<?php

$this->testEngine();

$improvementModel = new dataModel($db, [
    'improvement' => [
      'id' => ['type'=>'int', 'key' => 'primary'],
      'title' => ['type'=>'varchar'],
      'text' => ['type'=>'text'],
      'image' => ['type'=>'image'],
      'order' => ['type' => 'int'],
    ],

    'improvement_image_block'=>[
      'id' => ['type'=>'int', 'key' => 'primary'],
      'title' => ['type'=>'varchar'],
      'text' => ['type'=>'text'],
      'icon' => ['type'=>'image'],
      'image' => ['type'=>'image'],
      'order' => ['type'=>'int'],
    ],

    'improvement_zoning'=>[
      'id' => ['type'=>'int', 'key' => 'primary'],
      'title' => ['type'=>'varchar'],
      'image' => ['type'=>'image'],
      'order' => ['type'=>'int'],
    ],

    'improvement_zoning_images'=>[
      'id' => ['type'=>'int', 'key' => 'primary'],
      'improvement_zoning_id'=> ['type'=>'int',
          'assoc' => [
              'table' => 'improvement_zoning',
              'field' => 'id',
              'title' => 'title',
      ], ],
      'title' => ['type'=>'varchar'],
      'order' => ['type'=>'int'],
    ],

    'improvement_slider'=>[
      'id' => ['type'=>'int', 'key' => 'primary'],
      'title' => ['type'=>'varchar'],
      'image' => ['type'=>'image'],
      'order' => ['type'=>'int'],
    ],


]);
$improvementModel->checkStucture();

$mod_path = $engine_path.'/modules/improvement/';

if (!defined('ADMIN_PANEL')) {
  $this->getRouter()->addIncludeRule("", "public/show");
}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
