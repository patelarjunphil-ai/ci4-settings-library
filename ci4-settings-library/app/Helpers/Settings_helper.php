<?php

if (!function_exists('setting')) {
    /**
     * A convenient helper function to access the settings service.
     *
     * @param string      $key
     * @param null|mixed $default
     *
     * @return mixed
     */
    function setting(string $key, $default = null)
    {
        return service('settings')->get($key, $default);
    }
}
