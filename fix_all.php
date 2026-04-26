<?php
// ── Fix 1: Browse badge - ganti teks jadi icon only ──
$f = base_path('resources/views/consumer/browse.blade.php');
$c = file_get_contents($f);

$c = str_replace('Ambil
                            </span>', '</span>', $c);
$c = str_replace('Antar
                             </span>', '</span>', $c);
$c = str_replace('Semua
                             </span>', '</span>', $c);

file_put_contents($f, $c);
echo "Browse DONE\n";

// ── Fix 2: Checkout - ganti emoji jadi SVG ──
$f2 = base_path('resources/views/consumer/checkout.blade.php');
$c2 = file_get_contents($f2);

// Ganti semua emoji di judul section
$replacements = [
    // Header Checkout
    '📋 Checkout' => 'Checkout',
    // Metode Pengambilan
    '🚚 Metode Pengambilan' => 'Metode Pengambilan',
    // Take-away icon
    '🏃' => '',
    // Delivery icon
    '🛵' => '',
    // Metode Pembayaran
    '💳 Metode Pembayaran' => 'Metode Pembayaran',
    // Bayar di tempat
    '💵 Bayar di Tempat' => 'Bayar di Tempat',
    // COD
    '🏦 COD' => 'COD',
    // Transfer
    '🏦 Transfer Bank' => 'Transfer Bank',
    // Catatan
    '📝 Catatan' => 'Catatan',
    // Merchant icon
    '🏪' => '',
];

foreach ($replacements as $old => $new) {
    $c2 = str_replace($old, $new, $c2);
}

file_put_contents($f2, $c2);
echo "Checkout DONE\n";
?>
