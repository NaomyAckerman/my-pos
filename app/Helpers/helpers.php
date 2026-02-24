<?php

if (!function_exists('sys_config')) {
    function sys_config($key, $default = null)
    {
        return \App\Models\SysConfig::getValue($key, $default);
    }
}

if (!function_exists('currency')) {
    function currency($amount, $currency = 'IDR', $locale = 'id_ID')
    {
        $formatter = new \NumberFormatter($locale, \NumberFormatter::CURRENCY);
        $formatter->setAttribute(\NumberFormatter::FRACTION_DIGITS, 0);
        return $formatter->formatCurrency($amount, $currency);
    }
}
