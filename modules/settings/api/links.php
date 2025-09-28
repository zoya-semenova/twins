<?php
$this->testEngine();

$presentation = $db->getRow('SELECT
                              `f`.`id`,
                              `f`.`name`
                            FROM `cat_complex` AS `cc`
                            LEFT JOIN `files` AS `f`
                              ON `f`.`id` = `cc`.`presentation`');

$file = \PCG\Files::getPath('/data/images/files/', 'upload', $presentation['id'], $presentation['name']);

$links = [
  'politics' => $GLOBALS['POLITICS_LINK'],
  'complexPresentation' => !empty($file) ? $file : ''
];

json($links);
