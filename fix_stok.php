<?php
$f = base_path('resources/views/consumer/merchants/show.blade.php');
$c = file_get_contents($f);

// Fix stok: ganti {{ }} jadi {!! !!} untuk baris stok saja
$c = str_replace(
    '{{ $product->stock > 0 ? \'<svg class="w-3 h-3 inline"',
    '{!! $product->stock > 0 ? \'<svg class="w-3 h-3 inline"',
    $c
);
$c = str_replace(
    ': \'Habis\' }}',
    ': \'Habis\' !!}',
    $c
);

file_put_contents($f, $c);
echo 'DONE';
