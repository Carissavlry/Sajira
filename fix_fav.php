<?php
$f = base_path('resources/views/consumer/merchants/show.blade.php');
$c = file_get_contents($f);

// Fix 1: tombol favorit - ganti {{ }} jadi {!! !!} untuk SVG heart
$c = str_replace(
    '{{ $isFav ? \'<svg class="w-5 h-5 fill-red-500"',
    '{!! $isFav ? \'<svg class="w-5 h-5 fill-red-500"',
    $c
);
$c = str_replace(
    ': \'<svg class="w-5 h-5 text-gray-300"',
    ': \'<svg class="w-5 h-5 text-gray-300"',
    $c
);

// Fix 2: cari pola {{ $isFav ? ... }} dan ganti jadi {!! ... !!}
$c = preg_replace(
    '/\{\{ \$isFav \? (.*?) \}\}/s',
    '{!! $isFav ? $1 !!}',
    $c
);

file_put_contents($f, $c);
echo 'DONE';
