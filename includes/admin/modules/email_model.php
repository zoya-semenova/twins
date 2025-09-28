<?php

$pcgCore->testEngine();

$emailModel = new dataModel($db, [
    'feedback_applications' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'feedback_type_id' => ['type'=>'int', 'assoc' => [
            'table' => 'feedback_type',
            'field' => 'id',
            'title' => 'title',
        ]],
        'title' => ['type' => 'varchar'],
        'date' => ['type' => 'datetime'],
        'json_content' => ['type' => 'text'],
    ],
    'feedback_email' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'title' => ['type' => 'varchar'],
    ],
    'feedback_type' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'title' => ['type' => 'varchar'],
        'type' => ['type' => 'varchar'],
    ],
    'feedback_type_view' => [
        'id' => ['type'=>'int', 'key' => 'primary'],
        'feedback_email_id' => ['type'=>'int', 'assoc' => [
            'table' => 'feedback_email',
            'field' => 'id',
            'title' => 'title',
        ]],
        'feedback_type_id' => ['type'=>'int', 'assoc' => [
            'table' => 'feedback_type',
            'field' => 'id',
            'title' => 'title',
        ]],
        'order' => ['type'=>'int'],
    ],
]);

$emailModel->checkStucture('amd');
