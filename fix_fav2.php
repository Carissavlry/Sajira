<?php
$f = base_path('resources/views/consumer/merchants/show.blade.php');
$c = file_get_contents($f);
$c = str_replace("9-12Z\"/></svg>' }}", "9-12Z\"/></svg>' !!}", $c);
file_put_contents($f, $c);
echo 'DONE';
