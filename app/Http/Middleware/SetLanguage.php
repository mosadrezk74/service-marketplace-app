<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;


class SetLanguage
{

    public function handle(Request $request, Closure $next): Response
    {
        $local = $request->header('Accept-Language');

         $availableLocales = ['en', 'ar'];


         if ($local && in_array($local, $availableLocales)) {
             App::setLocale($local);
            } else {
                App::setLocale('en');
            }


        return $next($request);
    }
}
