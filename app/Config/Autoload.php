<?php

namespace Config;

use CodeIgniter\Config\AutoloadConfig;

/**
 * Autoload Configuration
 *
 * Kelas, helper, dan namespace yang di-load otomatis oleh CodeIgniter 4.
 */
class Autoload extends AutoloadConfig
{
    /**
     * PSR-4 namespace → direktori
     */
    public $psr4 = [
        APP_NAMESPACE => APPPATH,
        'Config'      => APPPATH . 'Config',
    ];

    /**
     * Classmap untuk class yang tidak mengikuti PSR-4
     */
    public $classmap = [];

    /**
     * Helper yang di-load secara global (tersedia di semua Controller & View)
     */
    public $helpers = [
        'upapp',   // app/Helpers/upapp_helper.php
        'url',     // bawaan CI4: base_url(), site_url(), dll.
        'form',    // bawaan CI4: form_open(), form_close(), dll.
    ];

    /**
     * Files di-load tanpa autoloading khusus
     */
    public $files = [];
}
