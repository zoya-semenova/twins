<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request as FacadesRequest;
use phpDocumentor\Reflection\DocBlock\Tags\Var_;

class SectionsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        /**
         * Получение информации а секции
         * Аналогично $this->section['section_link']
         */
        if(!empty($request->route()[1]['as'])){
            $results = app('db')
            ->select('SELECT * FROM `sections` WHERE `section_module` = :section_module',
            ['section_module'=>$request->route()[1]['as']]);

            $request->merge(["sectionsInfo" => !empty($results) ? $results[0] : $results]);
        }
        return $next($request);
    }
}
