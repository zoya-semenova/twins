<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/**
 *
 * Имя группы роутов (as) именовать так же как и модуль в ЦМС
 *
 */


$router->group(['prefix' => 'seo', 'as' => 'seo'], function ($router) {
    $router->get('/seo-text/', [
        'uses' =>'SeoController@seoText'
    ]);
});
