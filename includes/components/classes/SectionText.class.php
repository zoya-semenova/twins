<?php

namespace PCG;

class SectionText {
    protected $db;

    protected $engine_path;

    protected $tpl;

    protected $sectionId;

    protected $sectionText;

    protected $crumbs = [];

    protected $indexInfo = [
        'section_id'=>'0',
        'section_title'=>'Главная',
        'section_link'=>'/',
        'section_parent_id'=>'0',
    ];

    public function __construct($sectionId) {
        global $db, $engine_path, $template;
        $this->db = $db;
        $this->engine_path = $engine_path;
        $this->tpl = clone $template;
        $this->sectionId = $sectionId;
        $this->sectionText = $this->sectionTextData();
    }

    protected function sectionTextData() {
        return $this->db->getRow('SELECT `s`.*,
                                        `f`.`name` AS `file_name`
                                    FROM `sections_text` AS `s`
                                    LEFT JOIN `files` AS `f`
                                        ON `f`.id = `s`.`image`
                                    WHERE `s`.`sections_id` = ?i', $this->sectionId);
    }

    protected function getAllSection() {
        return $this->db->getInd('section_id', 'SELECT `section_id`, `section_title`, 
                                        `section_link`, `section_parent_id` 
                                    FROM `sections`');
    }

    protected function getImages() {
        return $this->db->getAll('SELECT *
                                    FROM `sections_images`
                                    WHERE `sections_text_id` = ?i
                                    ORDER BY `order`, `id`', $this->sectionId);
    }

    protected function getRecursSection($sectionId) {
        $allSection = $this->getAllSection();

        if ($allSection[$sectionId]['section_parent_id'] != 0) {
            $this->crumbs[] = $allSection[$sectionId];
            $this->getRecursSection($allSection[$sectionId]['section_parent_id']);
        } else {
            $this->crumbs[] =  $allSection[$sectionId];
        }
    }

    protected function getStructure($otherLink=[]) {
        $this->getRecursSection($this->sectionId);
        $crumbs = array_reverse(array_merge($this->crumbs, [$this->indexInfo]));

        if (!empty($otherLink)) {
            $crumbs = array_merge($crumbs, $otherLink);
        }
        $this->tpl->set_filenames(['crumbs' => 'sections_text/bread_crumbs.tpl']);
        foreach ($crumbs as $block) {
            $this->tpl->assign_block_vars('item', ['TITLE'=>$block['section_title'],
                'LINK'=>$block['section_link'],
            ]);

            if (empty($otherLink) && $this->sectionId != $block['section_id']) {
                $this->tpl->assign_block_vars('item.link', []);
            } elseif (!empty($otherLink) && is_array($otherLink) && !empty($block['section_link'])) {
                $this->tpl->assign_block_vars('item.link', []);
            } else {
                $this->tpl->assign_block_vars('item.no_link', []);
            }
        }
        return $this->tpl->parse('crumbs');
    }

    public function breadCrumbs($otherLink=[]) {
        return  $this->getStructure($otherLink);
    }

    public function getSectionText() {
        return $this->sectionText;
    }

    public static function getLink($path, $id, $url='') {
        return !empty($url) ? "$path$url/" : "$path$id/";
    }

    public function getSliderImg() {
        $imgs = $this->getImages();
        if (!empty($imgs) && is_array($imgs)) {
            foreach ($imgs as &$img) {
                $imgPath = \PCG\Files::getPath('/data/images/sections_images/', 'upload', $img['id'], $img['id'], 'unknown');
                if ($imgPath) {
                    $img['img'] = $imgPath;
                }
            }
        }
        return $imgs;
    }
}
