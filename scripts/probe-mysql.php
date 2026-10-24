<?php

$candidates = [
    ['127.0.0.1', 'root', ''],
    ['127.0.0.1', 'root', 'YOUR_PASSWORD'],
    ['localhost', 'root', ''],
];

foreach ($candidates as [$host, $user, $pass]) {
    try {
        $pdo = new PDO("mysql:host={$host};port=3306", $user, $pass, [
            PDO::ATTR_TIMEOUT => 3,
        ]);
        $version = $pdo->query('SELECT VERSION()')->fetchColumn();
        echo "OK {$host} {$user} version={$version}\n";
        $dbs = $pdo->query('SHOW DATABASES')->fetchAll(PDO::FETCH_COLUMN);
        echo 'databases=' . implode(',', $dbs) . "\n";
        exit(0);
    } catch (Throwable $e) {
        $label = $pass === '' ? '(empty)' : '(set)';
        echo "FAIL {$host} {$user} {$label}: " . $e->getMessage() . "\n";
    }
}
