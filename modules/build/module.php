<?php
  $this->testEngine();

  $mod_path = $engine_path . '/modules/build/';

  if (!defined('ADMIN_PANEL')) {
    $this->getRouter()->addIncludeRule("api/front-build", "api/front_build");
  }

  $rule = $this->getRouter()->getRule($mod_path);
  include $rule['action'];
