<?php

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

add_hook('ClientAreaPage', 1, function () {
    $cch_site_url = '';
    include ROOTDIR . '/configuration.php';

    return [
        'cchSite' => rtrim((string) $cch_site_url, '/'),
    ];
});
