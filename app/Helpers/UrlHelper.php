<?php

namespace App\Helpers;

class UrlHelper
{
    private static $base_href;

    public static function baseHref(string $base_href): void
    {
        self::$base_href = $base_href;
    }

    public static function query(string $parameter, $value, string $order = 'asc'): string
    {
        $arDirection = $order === 'asc'
            ? ['asc', 'desc']
            : ['desc', 'asc'];

        $parameters = array_merge(request()->all(), [
            $parameter => $value,
        ]);

        if (self::is_exists($parameter, $value) && request()->order === null) {
            unset($parameters[$parameter]);
        }

        // !!!refactoring
        if (array_key_exists('sort', $parameters)) {
            $parameters['order'] = request()->order === $arDirection[0]
                ? $arDirection[1]
                : $arDirection[0];
        } else {
            unset($parameters['order']);
        }

        // unset page parameter
        unset($parameters['page']);

        $arUrl = [];
        foreach ($parameters as $key => $val) {
            if (isset($val) && $val) {
                $arUrl[] = $key.'='.$val;
            }
        }

        $pattern = '%s';
        if ($arUrl) {
            $pattern .= '?%s';
        }

        return sprintf($pattern, self::$base_href, implode('&', $arUrl));
    }

    private static function is_exists(string $parameter, $value): bool
    {
        return array_key_exists($parameter, request()->all()) && in_array($value, request()->all(), true);
    }
}
