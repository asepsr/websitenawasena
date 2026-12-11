<?php
defined('BASEPATH') or exit('No direct script access allowed');

return array(
    'database' => array(
        'hostname' => '127.0.0.1',
        'username' => 'REPLACE_WITH_DATABASE_USER',
        'password' => 'REPLACE_WITH_DATABASE_PASSWORD',
        'database' => 'db_koperasi',
    ),
    'turnstile' => array(
        'site_key' => 'REPLACE_WITH_TURNSTILE_SITE_KEY',
        'secret_key' => 'REPLACE_WITH_TURNSTILE_SECRET_KEY',
    ),
);
