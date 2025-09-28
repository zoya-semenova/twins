<?php
$this->testEngine();

$template->set_filenames(['module' => 'catalog/complex.tpl']);

$template->assign_block_vars('show', []);
