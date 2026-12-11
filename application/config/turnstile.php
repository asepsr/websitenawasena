<?php
defined('BASEPATH') or exit('No direct script access allowed');

$productionSecrets = array();
$productionSecretsFile = APPPATH . 'config/production-secrets.php';
if (is_file($productionSecretsFile)) {
    $loadedSecrets = include $productionSecretsFile;
    if (is_array($loadedSecrets)) {
        $productionSecrets = $loadedSecrets;
    }
}
$turnstileSecrets = isset($productionSecrets['turnstile']) && is_array($productionSecrets['turnstile'])
    ? $productionSecrets['turnstile']
    : array();

$siteKey = isset($turnstileSecrets['site_key']) && is_scalar($turnstileSecrets['site_key'])
    ? (string) $turnstileSecrets['site_key']
    : getenv('CLOUDFLARE_TURNSTILE_SITE_KEY');
if ((!is_string($siteKey) || trim($siteKey) === '') && isset($_SERVER['CLOUDFLARE_TURNSTILE_SITE_KEY'])) {
    $siteKey = $_SERVER['CLOUDFLARE_TURNSTILE_SITE_KEY'];
}
$config['site_key'] = is_string($siteKey) ? trim($siteKey) : '';

$secretKey = isset($turnstileSecrets['secret_key']) && is_scalar($turnstileSecrets['secret_key'])
    ? (string) $turnstileSecrets['secret_key']
    : getenv('CLOUDFLARE_TURNSTILE_SECRET_KEY');
if ((!is_string($secretKey) || trim($secretKey) === '') && isset($_SERVER['CLOUDFLARE_TURNSTILE_SECRET_KEY'])) {
    $secretKey = $_SERVER['CLOUDFLARE_TURNSTILE_SECRET_KEY'];
}
$config['secret_key'] = is_string($secretKey) ? trim($secretKey) : '';
