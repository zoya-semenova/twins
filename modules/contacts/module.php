<?php

$this->testEngine();

$contactsModel = new dataModel($db, [
    'contacts' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'is_visible' => ['type' => 'yesno','default' => 'y'],
        'title'=>['type'=>'varchar'],
        'address' => ['type' => 'textarea'],
        'link_map' => ['type'=>'varchar'],
        'order'=>['type'=>'int'],
    ],
    'contacts_work_days'=>[
        'id' => ['type'=>'int', 'key' => 'primary'],
        'days'=>['type'=>'varchar'],
        'time'=>['type'=>'varchar'],
        'contact_id'=> ['type'=>'int', 'assoc' => ['table' => 'contacts',
            'field' => 'id',
            'title' => 'title',
            'foreign_key' => true,
        ]],
        'order'=>['type'=>'int'],
    ],
    'contacts_phones' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'contact_id' => ['type' => 'int',
            'assoc' => ['table' => 'contacts',
                'field' => 'id',
                'title' => 'address',
                'foreign_key' => true,
            ], ],
        'title' => ['type' => 'varchar'],
        'main' => ['type'=>'yesno', 'default'=>'n'],
        'order'=>['type'=>'int'],
    ],
    'contacts_email' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'contact_id' => ['type' => 'int',
            'assoc' => ['table' => 'contacts',
                'field' => 'id',
                'title' => 'address',
                'foreign_key' => true,
            ], ],
        'title' => ['type' => 'varchar'],
        'office'=> ['type' => 'varchar'],
        'order'=>['type'=>'int'],
    ],

    'social_networks' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'title' => ['type' => 'varchar'],
        'link' => ['type' => 'varchar'],
        'icon_dark' => ['type' => 'image'],
        'icon_light' => ['type' => 'image'],
        'order' => ['type' => 'int'],
    ],
]);

$contactsModel->checkStucture();

$mod_path = $engine_path.'/modules/contacts/';

if (!defined('ADMIN_PANEL')) {
    $this->getRouter()->addIncludeRule('', 'public/show');
}
$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
