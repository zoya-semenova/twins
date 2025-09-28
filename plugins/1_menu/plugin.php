<?php

$this->testEngine();

if (!empty($_POST['name']) && ($_POST['name'] === 'menu')) {
    $menus = $db->getAll('SELECT `section_id` AS id, `section_parent_id`,
                                `section_title` AS title, `section_link` AS link,
                                `section_module`, `section_order`, `appointment`,
                                `section_static_link` AS `external`
                            FROM `sections`
                            WHERE `lang` = ?s
                            AND `section_visible` = ?i
                            ORDER BY `section_order`+`section_parent_id`', 'ru', 1);

    $contact = $db->getRow('SELECT
                            `cp`.`title` AS `phone`
                        FROM `contacts` AS c
                        LEFT JOIN `contacts_phones` AS `cp`
                            ON `cp`.`contact_id` = `c`.`id`
                        WHERE `cp`.`main` = "y"');


    $section['section_id'] = !empty($section['section_id']) ? $section['section_id'] : 1;

    $jsonMenu = [];
    $rezParent = [];
    $rezSub = [];
    foreach ($menus as $menu) {
        if(empty($this->section['section_parent_id'])){
          $this->section['section_parent_id'] = 0;
        }
        $menu['active'] = ($this->section['section_id'] == $menu['id'] ||
            $this->section['section_parent_id'] == $menu['id']);
        $menu['external'] = $menu['external'] ? true : false;
        if ($menu['section_parent_id'] == 0) {
            if (!isset($rezParent[$menu['section_order']][$menu['id']])) {
                $rezParent[$menu['id']] = $menu;
            } else {
                $rezParent[$menu['id']] += $menu;
            }
        } else {
            $rezSub[$menu['section_parent_id']][$menu['id']] = $menu;
        }
    }

    foreach ($rezParent as $parent) {
        $subItems = [];

        if (isset($rezSub[$parent['id']])) {
            $subItems = array_merge($subItems, array_values($rezSub[$parent['id']]));
        }
        if (!empty($subItems)) {
            $parent['subItems'] = $subItems;
            $parent['link'] = array_shift($subItems)['link'];
        }

        $jsonMenu['list'][] = $parent;
    }

    $jsonMenu['list'] = array_values($jsonMenu['list']);

    $jsonMenu['phone'] = !empty($contact['phone']) ? $contact['phone'] : '';

    json($jsonMenu);
}
