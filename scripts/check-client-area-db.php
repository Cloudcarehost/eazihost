<?php

$env = file_get_contents('C:\\Users\\Public\\CloudCare\\staging\\.env');
preg_match('/^DB_PASSWORD=(.*)$/m', $env, $m);
$password = trim($m[1], " \t\"'");
$pdo = new PDO('mysql:host=127.0.0.1;dbname=client_area;port=3306', 'root', $password);
$count = $pdo->query('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = \'client_area\'')->fetchColumn();
$hestia = $pdo->query('SHOW TABLES LIKE \'hestia_tokens\'')->fetchColumn();
$clients = $pdo->query('SELECT COUNT(*) FROM tblclients')->fetchColumn();
echo "tables={$count}\nhestia=" . ($hestia ?: 'missing') . "\nclients={$clients}\n";
