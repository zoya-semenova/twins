<?php
use PCG\SectionText;

$this->testEngine();

$template->set_filenames(['module' => 'progress/list.tpl']);

$selectSectionClass =  new SectionText($this->section['section_id']);

$selectSection = $selectSectionClass->getSectionText();

$template->assign_block_vars('show', [
    'TITLE' => $selectSection['h1'],
]);
