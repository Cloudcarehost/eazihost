<?php

$src = $argv[1] ?? null;
$dst = $argv[2] ?? null;
if (!$src || !$dst) {
    fwrite(STDERR, "Usage: php fix-whmcs-dump-collation.php <dump.sql.gz> <out.sql>\n");
    exit(1);
}

$in = gzopen($src, 'rb');
if (!$in) {
    fwrite(STDERR, "Cannot open {$src}\n");
    exit(1);
}

$out = fopen($dst, 'wb');
if (!$out) {
    fwrite(STDERR, "Cannot write {$dst}\n");
    exit(1);
}

$replaced = 0;
$lines = 0;
$seen = [];

while (!gzeof($in)) {
    $line = gzgets($in);
    if ($line === false) {
        break;
    }
    $lines++;
    if (str_contains($line, 'enable the sandbox mode')) {
        $replaced++;
        continue;
    }
    if (preg_match_all('/[A-Za-z0-9_]*uca1400[A-Za-z0-9_]*/', $line, $m)) {
        foreach ($m[0] as $name) {
            $seen[$name] = ($seen[$name] ?? 0) + 1;
        }
        $count = 0;
        $line = preg_replace('/[A-Za-z0-9_]*uca1400[A-Za-z0-9_]*/', 'utf8mb4_unicode_ci', $line, -1, $count);
        $replaced += $count;
    }
    fwrite($out, $line);
}

gzclose($in);
fclose($out);

echo "lines={$lines}\n";
echo "replacements={$replaced}\n";
foreach ($seen as $name => $count) {
    echo "{$count} {$name}\n";
}
