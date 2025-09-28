<?php

$this->testEngine();
use PCG\SectionText;

$template->set_filenames(['module' => 'contacts/show.tpl']);

$selectSectionClass = new SectionText($this->section['section_id']);

$selectSection = $selectSectionClass->getSectionText();

$template->assign_block_vars('show', [
    'TITLE' => $selectSection['h1'],
]);

