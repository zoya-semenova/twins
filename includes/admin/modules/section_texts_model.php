<?php

$pcgCore->testEngine();

$sections_textModel = new dataModel($db, [
    'sections_text' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'sections_id' => ['type' => 'int', 'assoc' => [
            'table' => 'sections',
            'field' => 'section_id',
            'title' => 'section_title',
        ]],
        'h1' => ['type' => 'varchar'],
        'sub_title' => ['type' => 'textarea'],
        'text' =>['type'=>'text'],
        'image' => ['type' => 'image'],
    ],
    'sections_images' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'order' => ['type' => 'int'],
        'sections_text_id' => [
            'type' => 'int',
            'assoc' => [
                'table' => 'sections_text',
                'field' => 'id',
                'title' => 'h1',
            ],
        ],
    ],
]);

$sections_textModel->checkStucture('amd');

$selectSections = $db->getAll(' SELECT  `section_id` AS `id`,
                                        `section_title` AS `title`
                                FROM `sections` 
                                WHERE section_active = "1"');

$selectViewSections = $db->getInd('sections_id', 'SELECT `id`, sections_id FROM `sections_text`');

foreach ($selectSections as $section) {
    if (!isset($selectViewSections[$section['id']])) {
        $db->query('INSERT INTO `sections_text` (`id`,`sections_id`) VALUES (?i, ?i)', $section['id'], $section['id']);
        $idText = $db->insertId();
    }
}
