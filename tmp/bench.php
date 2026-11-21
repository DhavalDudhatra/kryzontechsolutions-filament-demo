<?php

$entries = scandir('/var/www/html/vendor');
foreach ($entries as $e) {
    if ($e === '.' || $e === '..') {
        continue;
    }
    $p = '/var/www/html/vendor/'.$e;
    $ok = @opendir($p);
    if ($ok === false) {
        echo "FAIL open: {$e}\n";
    } else {
        closedir($ok);
    }
}
echo "done vendor probe\n";
$s = microtime(true);
clearstatcache(true);
$stat = @stat('/var/www/html/artisan');
echo 'stat artisan: '.($stat ? 'ok' : 'FAIL').' in '.round(microtime(true) - $s, 3)."s\n";
$s = microtime(true);
$c = file_get_contents('/var/www/html/composer.json');
echo 'read composer.json: '.strlen((string) $c).' bytes in '.round(microtime(true) - $s, 3)."s\n";
