<?php

if (!function_exists('settings')) {
    function settings(string $path, ?string $default = null)
    {
        $ci = &get_instance();
        $ci->load->library('settings');

        return $ci->settings->get($path, $default);
    }
}
