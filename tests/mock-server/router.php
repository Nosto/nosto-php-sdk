<?php
/**
 * Minimal local Nosto API mock used by the SDK test suite.
 */

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

header('Content-Type: application/json');

if ($path === '/404') {
    http_response_code(404);
    echo '{}';
    return;
}

if ($path === '/accounts/create/en') {
    echo json_encode([
        'sso_token' => 'test-sso-token',
        'products_token' => 'test-products-token',
    ]);
    return;
}

if ($path === '/oauth/exchange') {
    echo json_encode([
        'api_sso' => 'test-sso-token',
        'api_products' => 'test-products-token',
    ]);
    return;
}

if (preg_match('#^/hub/[^/]+/load$#', $path) === 1) {
    echo json_encode([
        'login_url' => 'http://platform-00000000.dev.nos.to:9010/hub/magento/platform-00000000/sso%2Bplatform-00000000@nostosolutions.com/',
    ]);
    return;
}

echo '{}';
