<?php
$f = base_path('resources/views/consumer/merchants/show.blade.php');
$c = file_get_contents($f);

// Pindahkan JS yang bocor ke dalam @push('scripts')
$jsBlock = "// ── AJAX Add to Cart ──────────────────────────────────────────\nfunction addToCart";

// Cari dari "// ── AJAX" sampai sebelum "@endsection"
preg_match('/(\/\/ ── AJAX Add to Cart.*?)(@endsection)/s', $c, $matches);
$bocoranJs = $matches[1] ?? '';

if ($bocoranJs) {
    // Hapus JS bocoran dari section content
    $c = str_replace($bocoranJs, '', $c);
    
    // Masukkan ke dalam @push('scripts') yang sudah ada
    $c = str_replace('@push(\'scripts\')', "@push('scripts')\n<script>\n" . trim($bocoranJs), $c);
    $c = str_replace('@endpush', "</script>\n@endpush", $c);
}

file_put_contents($f, $c);
echo 'DONE';
