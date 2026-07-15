<?php

namespace Config;

use CodeIgniter\Config\Routing as BaseRouting;

class Routing extends BaseRouting
{
    public ?string $default_namespace = '\\App\\Controllers';
    public string  $default_controller = 'Home';
    public string  $default_method = 'index';
    public bool    $translate_uri_dashes = false;
    public bool    $override_404 = false;
}
