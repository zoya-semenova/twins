<?php

$this->testEngine();

$infrastructureModel = new dataModel($db, [
    'infrastructure' => [
      'id' => ['type'=>'int', 'key' => 'primary'],
      'title' => ['type'=>'varchar'],
      'text' => ['type'=>'text'],
      'image' => ['type'=>'image'],
      'order' => ['type' => 'int'],
    ],
    'cat_infrastructure' => [
        'id' => ['type'=>'int', 'key' => 'primary'],
        'title' => ['type'=>'varchar'],
        'image' => ['type'=>'image'],
        'order' => ['type' => 'int'],
    ],
    'infrastructure_object'=>[
        'id' => ['type'=>'int', 'key' => 'primary'],
        'cat_infrastructure_id'=> ['type'=>'int',
            'assoc' => [
                'table' => 'cat_infrastructure',
                'field' => 'id',
                'title' => 'title',
            ], ],
        'map' => ['type'=>'yesno'],
        'title' => ['type'=>'varchar'],
        'address' => ['type'=>'varchar'],
        'longitude' => ['type'=>'varchar'],
        'latitude' => ['type'=>'varchar'],
    ],

    'infrastructure_image_block'=>[
      'id' => ['type'=>'int', 'key' => 'primary'],
      'title' => ['type'=>'varchar'],
      'text' => ['type'=>'text'],
      'icon' => ['type'=>'image'],
      'image' => ['type'=>'image'],
      'order' => ['type'=>'int'],
    ],

    'infrastructure_walking_distance'=>[
      'id' => ['type'=>'int', 'key' => 'primary'],
      'title' => ['type'=>'varchar'],
      'text' => ['type'=>'text'],
      'order' => ['type'=>'int'],
    ],
    'infrastructure_walking_distance_images'=>[
      'id' => ['type'=>'int', 'key' => 'primary'],
      'infrastructure_walking_distance_id'=> ['type'=>'int',
          'assoc' => [
              'table' => 'infrastructure_walking_distance',
              'field' => 'id',
              'title' => 'title',
      ], ],
      'title' => ['type'=>'varchar'],
      'image' => ['type'=>'image'],
      'order' => ['type'=>'int'],
    ],

    'infrastructure_slider'=>[
      'id' => ['type'=>'int', 'key' => 'primary'],
      'title' => ['type'=>'varchar'],
      'image' => ['type'=>'image'],
      'order' => ['type'=>'int'],
    ],
]);
$infrastructureModel->checkStucture();

$mod_path = $engine_path.'/modules/infrastructure/';

if (!defined('ADMIN_PANEL')) {
  $this->getRouter()->addIncludeRule("", "public/show");
}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
