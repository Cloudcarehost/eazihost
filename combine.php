<?php
$f1 = file_get_contents('c:/xampp/htdocs/website/shared1.txt');
$f2 = file_get_contents('c:/xampp/htdocs/website/shared2.txt');
$f3 = file_get_contents('c:/xampp/htdocs/website/shared3.txt');
$f4 = file_get_contents('c:/xampp/htdocs/website/shared4.txt');
$f5 = file_get_contents('c:/xampp/htdocs/website/shared5.txt');

$content = $f1 . $f2 . $f3 . $f4 . $f5;
file_put_contents('c:/xampp/htdocs/website/resources/views/hosting/shared.blade.php', $content);
echo "Done";
