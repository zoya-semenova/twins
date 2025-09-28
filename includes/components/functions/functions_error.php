<?php

function error404() {
    global $template, $SITE_URL,$pcgCore;

    pcg_header('HTTP/1.1 404 Not Found');

    if (!defined('MENU')) {
        $pcgCore->makeMenu();
        $pcgCore->makeLanguageMenu();
        $pcgCore->loadPlugins();
    }

    if (!defined('ADMIN_PANEL')) {
        $template->set_filenames([
            'error404' => 'errors/404.tpl',
            'head'     => 'head.tpl',
            '_tags' => '_tags.tpl',
            'footer'   => 'footer.tpl'
        ]);
        $pcgCore->getFaviconContent();
        $template->assign_vars(['AUTO_TAGS' => $template->parse('_tags')]);
        $template->assign_vars([
            'URI'    => isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '',
            'HEAD'   => $template->parse('head'),
            'FOOTER' => $template->parse('footer'),
        ]);
    } else {
        $template->set_filenames(['error404' => 'errors/404.tpl']);
    }

    $template->pparse('error404');
    exit();
}

function error403() {
    global $template, $SITE_URL,$pcgCore;

    pcg_header('HTTP/1.1 403 Forbidden');

    if (!defined('MENU')) {
        $pcgCore->makeMenu();
        $pcgCore->makeLanguageMenu();
        $pcgCore->loadPlugins();
    }
    $template->set_filenames([
        'error403' => 'errors/403.tpl',
        'head'     => 'head.tpl',
        '_tags' => '_tags.tpl',
        'footer'   => 'footer.tpl',
    ]);
    $pcgCore->getFaviconContent();
    $template->assign_vars(['AUTO_TAGS' => $template->parse('_tags')]);
    $template->assign_vars([
        'URI'      => isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '',
        'HEAD'     => $template->parse('head'),
        'FOOTER'   => $template->parse('footer'),
        'BACKLINK' => isset($_SERVER['HTTP_REFERER']) && !empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] :
                                                                                            $SITE_URL,
    ]);

    if (isset($_SERVER['HTTP_REFERER']) && !empty($_SERVER['HTTP_REFERER'])) {
        $template->assign_block_vars('backlink', []);
    }
    $template->pparse('error403');
    exit();
}

function error500() {
    global $template, $SITE_URL,$pcgCore;

    if (!defined('MENU')) {
        $pcgCore->makeMenu();
        $pcgCore->makeLanguageMenu();
        $pcgCore->loadPlugins();
    }

    pcg_header('HTTP/1.1 500 Internal Server Error');

    $template->set_filenames(['error500' => 'errors/500.tpl',
        'head'   => 'head.tpl',
        '_tags' => '_tags.tpl',
        'footer' => 'footer.tpl',
    ]);
    $pcgCore->getFaviconContent();
    $template->assign_vars(['AUTO_TAGS' => $template->parse('_tags')]);
    $template->assign_vars([
        'URI'    => isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '',
        'HEAD'   => $template->parse('head'),
        'FOOTER' => $template->parse('footer'),
    ]);
    $template->pparse('error500');
    exit();
}

function error400() {
    global $template, $SITE_URL,$pcgCore;

    if (!defined('MENU')) {
        $pcgCore->makeMenu();
        $pcgCore->makeLanguageMenu();
        $pcgCore->loadPlugins();
    }

    pcg_header('HTTP/1.1 400 Bad Request');

    $template->set_filenames([
        'error400' => 'errors/400.tpl',
        'head'     => 'head.tpl',
        '_tags' => '_tags.tpl',
        'footer'   => 'footer.tpl',
    ]);
    $pcgCore->getFaviconContent();
    $template->assign_vars(['AUTO_TAGS' => $template->parse('_tags')]);
    $template->assign_vars([
        'URI'    => isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '',
        'HEAD'   => $template->parse('head'),
        'FOOTER' => $template->parse('footer'),
    ]);
    $template->pparse('error400');
    exit();
}
