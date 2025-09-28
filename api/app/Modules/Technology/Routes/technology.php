<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/**
 *
 * Имя группы роутов (as) именовать так же как и модуль в ЦМС
 *
 */


$router->group(['prefix' => 'technology', 'as' => 'technology'], function ($router) {

    $router->get('/top-block/', [
        'uses' =>'TechnologyController@topBlock'
    ]);

    $router->get('/text-block/', [
        'uses' =>'TechnologyController@textBlock'
    ]);

    $router->get('/slider/', [
        'uses' =>'TechnologyController@slider'
    ]);

    $router->get('/images-block/', [
        'uses' =>'TechnologyController@imagesBlock'
    ]);
});
