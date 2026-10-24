<?php

$env = file_get_contents('C:\\Users\\Public\\CloudCare\\staging\\.env');
preg_match('/^DB_PASSWORD=(.*)$/m', $env, $m);
$password = trim($m[1], " \t\"'");
$pdo = new PDO('mysql:host=127.0.0.1;dbname=client_area;port=3306', 'root', $password);
$url = 'http://127.0.0.1:8080/';
$stmt = $pdo->prepare('UPDATE tblconfiguration SET value = ? WHERE setting IN (\'SystemURL\', \'SystemSSLURL\', \'Domain\')');
$stmt->execute([$url]);
echo "updated_rows=" . $stmt->rowCount() . "\n";
$rows = $pdo->query("SELECT setting, value FROM tblconfiguration WHERE setting IN ('SystemURL','SystemSSLURL','Domain')")->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $row) {
    echo $row['setting'] . '=' . $row['value'] . "\n";
}
