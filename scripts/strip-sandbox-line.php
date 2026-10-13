<?php

$path = 'C:\\Users\\Public\\CloudCare\\staging\\_backup_cloudcarehost_cloudcarehost_whmcs_mysql_2026-10-13_15-30-07.import.sql';
$raw = file_get_contents($path);
$raw = preg_replace('/^\/\*M!999999\\\\- enable the sandbox mode \*\/\s*/', '', $raw, 1, $count);
file_put_contents($path, $raw);
echo "stripped={$count} bytes=" . strlen($raw) . "\n";
