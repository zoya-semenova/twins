<?php

$pcgCore->testEngine();

session_destroy();
redirect($SITE_URL);
