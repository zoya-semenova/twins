<?php

$this->testEngine();

$mopModel = new dataModel($db, [
    'mop' => [
      'id' => ['type'=>'int', 'key' => 'primary'],
      'title' => ['type'=>'varchar'],
      'text' => ['type'=>'text'],
      'image' => ['type'=>'image'],
      'order' => ['type' => 'int'],
    ],

    'mop_text'=>[
      'id' => ['type'=>'int', 'key' => 'primary'],
      'title' => ['type'=>'varchar'],
      'text' => ['type'=>'text'],
      'order' => ['type'=>'int'],
    ],
    'mop_text_images'=>[
      'id' => ['type'=>'int', 'key' => 'primary'],
      'mop_text_id'=> ['type'=>'int',
          'assoc' => [
              'table' => 'mop_text',
              'field' => 'id',
              'title' => 'title',
      ], ],
      'title' => ['type'=>'varchar'],
      'image' => ['type'=>'image'],
      'order' => ['type'=>'int'],
    ],

]);
$mopModel->checkStucture();

$mod_path = $engine_path.'/modules/mop/';

if (!defined('ADMIN_PANEL')) {
  $this->getRouter()->addIncludeRule("", "public/show");
}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
