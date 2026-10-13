<?php
$path = getenv('TEMP') . '\\ioncube_loaders_win.zip';
$fh = fopen($path, 'rb');
$bytes = fread($fh, 400);
fclose($fh);
echo $bytes;
