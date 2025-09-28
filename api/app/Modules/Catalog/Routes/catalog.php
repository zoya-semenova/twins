<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/**
 *
 * Имя группы роутов (as) именовать так же как и модуль в ЦМС
 *
 */


$router->group(['prefix' => 'catalog', 'as' => 'catalog','middleware' => 'sections'], function ($router) {

    /**
     * Визуальный
     */
    $router->get('/complex/', [
        'uses' =>'CatalogController@complexList'
    ]);
    $router->get('/turn/', [
        'uses' =>'CatalogController@turnList'
    ]);
    $router->get('/section/', [
        'uses' =>'CatalogController@sectionList'
    ]);

    $router->get('/list/', [
        'uses' =>'CatalogController@flatList'
    ]);



    $router->get('/type/', [
        'uses' =>'CatalogController@viewList'
    ]);
    $router->get('/status/', [
        'uses' =>'CatalogController@statusList'
    ]);

    /**
     * Фильтры
     */
    $router->get('/flats-field/', [
        'uses' =>'CatalogController@flatsField'
    ]);
    $router->get('/sort-field/', [
        'uses' =>'CatalogController@sortField'
    ]);

});
