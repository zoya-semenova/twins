<?php

function prepareUrl($url) {
    $url_array = parse_url(trim($url));

    return ($url_array['path'].(!empty($url_array['query']) ? '?'.$url_array['query'] : ''));
}

