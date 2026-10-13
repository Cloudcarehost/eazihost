<?php

$mysql = 'C:\\xampp1\\mysql\\bin\\mysql.exe';
$sql = 'C:\\Users\\Public\\CloudCare\\staging\\_backup_cloudcarehost_cloudcarehost_whmcs_mysql_2026-10-13_15-30-07.import.sql';
$cnf = sys_get_temp_dir() . '\\cch-client-area-mysql.cnf';

$env = file_get_contents('C:\\Users\\Public\\CloudCare\\staging\\.env');
if (!preg_match('/^DB_PASSWORD=(.*)$/m', $env, $m)) {
    fwrite(STDERR, "DB_PASSWORD missing\n");
    exit(1);
}
$password = trim($m[1], " \t\"'");

file_put_contents($cnf, "[client]\nuser=root\npassword={$password}\nhost=127.0.0.1\nport=3306\n");

$cmd = '"' . $mysql . '" --defaults-extra-file="' . $cnf . '" --default-character-set=utf8mb4 client_area';
$descriptors = [
    0 => ['file', $sql, 'r'],
    1 => ['pipe', 'w'],
    2 => ['pipe', 'w'],
];
$process = proc_open($cmd, $descriptors, $pipes);
if (!is_resource($process)) {
    fwrite(STDERR, "Could not start mysql\n");
    @unlink($cnf);
    exit(1);
}
$stdout = stream_get_contents($pipes[1]);
$stderr = stream_get_contents($pipes[2]);
fclose($pipes[1]);
fclose($pipes[2]);
$code = proc_close($process);
@unlink($cnf);

echo $stdout;
echo $stderr;
echo "exit={$code}\n";
exit($code === 0 ? 0 : 1);
