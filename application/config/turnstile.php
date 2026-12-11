<?php
defined('BASEPATH') or exit('No direct script access allowed');

$siteKey = getenv('CLOUDFLARE_TURNSTILE_SITE_KEY');
if ((!is_string($siteKey) || trim($siteKey) === '') && isset($_SERVER['CLOUDFLARE_TURNSTILE_SITE_KEY'])) {
    $siteKey = $_SERVER['CLOUDFLARE_TURNSTILE_SITE_KEY'];
}
$config['site_key'] = is_string($siteKey) ? trim($siteKey) : '';

$secretKey = getenv('CLOUDFLARE_TURNSTILE_SECRET_KEY');
if ((!is_string($secretKey) || trim($secretKey) === '') && isset($_SERVER['CLOUDFLARE_TURNSTILE_SECRET_KEY'])) {
    $secretKey = $_SERVER['CLOUDFLARE_TURNSTILE_SECRET_KEY'];
}
$config['secret_key'] = is_string($secretKey) ? trim($secretKey) : '';
