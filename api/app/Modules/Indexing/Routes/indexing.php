<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/**
 *
 * Имя группы роутов (as) именовать так же как и модуль в ЦМС
 *
 */


$router->group(['prefix' => 'indexing', 'as' => 'indexing'], function ($router) {
    $router->get('/place/', [
        'uses' =>'IndexingController@place'
    ]);

});
