<?php

namespace App\Helpers;

class LocaleUrl
{
    public static function route(string $name, array $parameters = [], ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return route($name, array_merge(['locale' => $locale], $parameters));
    }

    public static function switch(string $locale): string
    {
        $route = request()->route();

        if (! $route) {
            return url('/'.$locale);
        }

        $parameters = $route->parameters();
        $parameters['locale'] = $locale;

        return route($route->getName() ?: 'home', $parameters);
    }
}
