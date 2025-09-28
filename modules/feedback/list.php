<?php

$this->testEngine();

if (!$_POST) {
    error404();
}

use PCG\feedback\Feedback;

$feedbackClass = new Feedback($_POST, $_FILES);

$send = $feedbackClass->sendMail();

if ($send) {
    json(['ok'=>'1']);
} else {
    json();
}
