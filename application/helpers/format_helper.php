<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * numberFormat
 *
 * Converte formato numérico internacional para formato numérico nacional
 *
 * @access    public
 * @param string    number
 * @param bool    fixedDecimalDigits
 * @return    string|null|false
 */
if (!function_exists('numberFormat')) {

    function numberFormat($number, $fixedDecimalDigits = true)
    {
        if (strlen($number) == 0) {
            return null;
        }
        if (filter_var($number, FILTER_VALIDATE_FLOAT) == false) {
            return false;
        }
        if ($fixedDecimalDigits == false) {
            $number += 0;
        }
        return str_replace('.', ',', $number);
    }

}
/**
 * priceFormat
 *
 * Converte formato numérico internacional para formato moeda nacional
 *
 * @access    public
 * @param string    number
 * @return    string|null|false
 */
if (!function_exists('priceFormat')) {

    function priceFormat($number, $decimals = 2)
    {
        if (strlen($number) == 0) {
            return null;
        }
        if (filter_var($number, FILTER_VALIDATE_FLOAT) == false) {
            return false;
        }
        return number_format((float)$number, $decimals, ',', '.');
    }

}

/**
 * strToFloat
 *
 * Converte formato numérico nacional para internacional
 *
 * @access    public
 * @param string    str
 * @return    float|null|false
 */
if (!function_exists('strToFloat')) {

    function strToFloat(string $str)
    {
        if (strlen($str) == 0) {
            return null;
        }
        $str = str_replace(['.', ','], ['', '.'], $str);
        return (float)$str;
    }

}

/**
 * dateFormat
 *
 * Converte YYYY-MM-DD para DD/MM/YYYY
 *
 * @access    public
 * @param string    datestr
 * @return    string|null|false
 */
if (!function_exists('dateFormat')) {

    function dateFormat(?string $datestr = null)
    {
        if (strlen($datestr) == 0) {
            return null;
        }
        $date = date_create_from_format('Y-m-d', $datestr);
        if ($date === false or date_get_last_errors()['warning_count'] or date_get_last_errors()['error_count']) {
            return false;
        }
        return $date->format('d/m/Y');;
    }

}

/**
 * datetimeFormat
 *
 * Converte YYYY-MM-DD HH:II:SS para DD/MM/YYYY HH:II:SS
 *
 * @access    public
 * @param string    datetimestr
 * @param string    returnTime
 * @param string    returnSeconds
 * @return    string|null|false
 */
if (!function_exists('datetimeFormat')) {

    function datetimeFormat(?string $datetimestr = null, bool $returnTime = false, $returnSeconds = false)
    {
        if (strlen($datetimestr) == 0) {
            return null;
        }
        $datetime = date_create_from_format('Y-m-d H:i:s', $datetimestr);
        if ($datetime === false or date_get_last_errors()['warning_count'] or date_get_last_errors()['error_count']) {
            return false;
        }
        if ($returnTime) {
            if ($returnSeconds) {
                return $datetime->format('d/m/Y H:i:s');
            }
            return $datetime->format('d/m/Y H:i');
        }

        return $datetime->format('d/m/Y');;
    }

}

/**
 * strToDate
 *
 * Converte DD/MM/YYYY para YYYY-MM-DD
 *
 * @access    public
 * @param string    datestr
 * @param string    timestr
 * @return    string|null|false
 */
if (!function_exists('strToDate')) {

    function strToDate(?string $datestr = null, ?string $timestr = null)
    {
        if (strlen($datestr) == 0) {
            return null;
        }
        if (is_null($timestr)) {
            $datetime = date_create_from_format('d/m/Y', $datestr);
        } else {
            $time = strrev(str_pad(strrev($timestr), 8, '00:00:00', STR_PAD_LEFT));
//            $time = str_pad($timestr, 8, '00:00:00', STR_PAD_LEFT);
//            print_r($time);exit;
            $datetime = date_create_from_format('d/m/Y H:i:s', $datestr . ' ' . $time);
        }
        if ($datetime === false or date_get_last_errors()['warning_count'] or date_get_last_errors()['error_count']) {
            return false;
        }
        if (is_null($timestr)) {
            return $datetime->format('Y-m-d');
        }
        return $datetime->format('Y-m-d H:i:s');
    }

}

/**
 * strToDatetime
 *
 * Converte DD/MM/YYYY HH:II:SS para YYYY-MM-DD HH:II:SS
 *
 * @access    public
 * @param string    datetimestr
 * @return    string|null|false
 */
if (!function_exists('strToDatetime')) {

    function strToDatetime(?string $datetimestr = null)
    {
        $datetime = explode(' ', $datetimestr);
        return strToDate($datetime[0] ?? '', $datetime[1] ?? null);
    }

}
