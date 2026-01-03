<?php


class Session
{

    public static function flash($key, $value)
    {
        $_SESSION['_flash'][$key] = $value;
    }

    public static function unflash()
    {

        unset($_SESSION['_flash']);
    }

    public static function put($key, $value)
    {
        $_SESSION[$key] = $value;
    }

    public static function get($key)
    {
        if (!isset($_SESSION[$key])) {
            return null;
        }

        return $_SESSION[$key];
    }

    public static function flashIsSet($key)
    {
        if (isset($_SESSION['_flash'])) {

            return isset($_SESSION['_flash'][$key]);
        }
        return false;
    }

    public static function getFlashedMessage($key)
    {
        return $_SESSION['_flash'][$key];
    }
}
