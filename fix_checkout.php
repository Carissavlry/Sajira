<?php
$f = base_path('resources/views/consumer/checkout.blade.php');
$c = file_get_contents($f);

// 1. Header Checkout - tambah SVG
$c = str_replace(
    '<h1 class="text-xl font-bold text-gray-800 mb-6">Checkout</h1>',
    '<h1 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2"><svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/></svg> Checkout</h1>',
    $c
);

// 2. Merchant name - tambah icon toko
$c = str_replace(
    '<h2 class="font-semibold text-gray-800 mb-3"> {{ $merchant->store_name }}</h2>',
    '<h2 class="font-semibold text-gray-800 mb-3 flex items-center gap-2"><svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016 2.993 2.993 0 0 0 2.25-1.016 3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72"/></svg> {{ $merchant->store_name }}</h2>',
    $c
);

// 3. Metode Pengambilan header - tambah SVG
$c = str_replace(
    '<h2 class="font-semibold text-gray-800 mb-3">Metode Pengambilan</h2>',
    '<h2 class="font-semibold text-gray-800 mb-3 flex items-center gap-2"><svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/></svg> Metode Pengambilan</h2>',
    $c
);

// 4. Take-away icon - ganti <p class="text-2xl mb-1"></p> dengan SVG
$c = str_replace(
    '<label id="label-takeaway" class="delivery-option border-2 border-gray-200 rounded-xl p-4 cursor-pointer hover:border-green-400 transition text-center {{ old(\'deliv_mtd\') === \'takeaway\' ? \'border-green-500 bg-green-50\' : \'\' }}">
                    <input type="radio" name="deliv_mtd" value="takeaway" class="hidden"
                           {{ old(\'deliv_mtd\') === \'takeaway\' ? \'checked\' : \'\' }}>
                    <p class="text-2xl mb-1"></p>
                    <p class="font-medium text-sm">Take-away</p>
                    <p class="text-xs text-gray-400">Ambil sendiri</p>
                </label>',
    '<label id="label-takeaway" class="delivery-option border-2 border-gray-200 rounded-xl p-4 cursor-pointer hover:border-green-400 transition text-center {{ old(\'deliv_mtd\') === \'takeaway\' ? \'border-green-500 bg-green-50\' : \'\' }}">
                    <input type="radio" name="deliv_mtd" value="takeaway" class="hidden"
                           {{ old(\'deliv_mtd\') === \'takeaway\' ? \'checked\' : \'\' }}>
                    <div class="flex justify-center mb-2"><svg class="w-7 h-7 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/></svg></div>
                    <p class="font-medium text-sm">Take-away</p>
                    <p class="text-xs text-gray-400">Ambil sendiri</p>
                </label>',
    $c
);

// 5. Delivery icon
$c = str_replace(
    '<label id="label-delivery" class="delivery-option border-2 border-gray-200 rounded-xl p-4 cursor-pointer hover:border-green-400 transition text-center {{ old(\'deliv_mtd\') === \'delivery\' ? \'border-green-500 bg-green-50\' : \'\' }}">
                    <input type="radio" name="deliv_mtd" value="delivery" class="hidden"
                           {{ old(\'deliv_mtd\') === \'delivery\' ? \'checked\' : \'\' }}>
                    <p class="text-2xl mb-1"></p>
                    <p class="font-medium text-sm">Delivery</p>
                    <p class="text-xs text-gray-400">Diantar ke alamat</p>
                </label>',
    '<label id="label-delivery" class="delivery-option border-2 border-gray-200 rounded-xl p-4 cursor-pointer hover:border-green-400 transition text-center {{ old(\'deliv_mtd\') === \'delivery\' ? \'border-green-500 bg-green-50\' : \'\' }}">
                    <input type="radio" name="deliv_mtd" value="delivery" class="hidden"
                           {{ old(\'deliv_mtd\') === \'delivery\' ? \'checked\' : \'\' }}>
                    <div class="flex justify-center mb-2"><svg class="w-7 h-7 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/></svg></div>
                    <p class="font-medium text-sm">Delivery</p>
                    <p class="text-xs text-gray-400">Diantar ke alamat</p>
                </label>',
    $c
);

// 6. Metode Pembayaran header
$c = str_replace(
    '<h2 class="font-semibold text-gray-800 mb-3">Metode Pembayaran</h2>',
    '<h2 class="font-semibold text-gray-800 mb-3 flex items-center gap-2"><svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/></svg> Metode Pembayaran</h2>',
    $c
);

// 7. Bayar di Tempat - tambah icon
$c = str_replace(
    '<p class="font-medium text-sm">Bayar di Tempat</p>',
    '<p class="font-medium text-sm flex items-center gap-1.5"><svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125H15"/></svg> Bayar di Tempat</p>',
    $c
);

// 8. COD - ganti emoji rusak
$c = preg_replace('/ðŸ\s*COD \(Cash on Delivery\)/', 'COD (Cash on Delivery)', $c);
$c = str_replace(
    '<p class="font-medium text-sm">COD (Cash on Delivery)</p>',
    '<p class="font-medium text-sm flex items-center gap-1.5"><svg class="w-4 h-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/></svg> COD (Cash on Delivery)</p>',
    $c
);

// 9. Transfer Bank - tambah icon
$c = str_replace(
    '<p class="font-medium text-sm">Transfer Bank</p>',
    '<p class="font-medium text-sm flex items-center gap-1.5"><svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/></svg> Transfer Bank</p>',
    $c
);

// 10. Catatan header
$c = str_replace(
    '<h2 class="font-semibold text-gray-800 mb-3">Catatan (Opsional)</h2>',
    '<h2 class="font-semibold text-gray-800 mb-3 flex items-center gap-2"><svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/></svg> Catatan (Opsional)</h2>',
    $c
);

// 11. Tombol Pesan Sekarang - ganti emoji rusak
$c = preg_replace('/[^\x00-\x7F]+\s*Pesan Sekarang/', 'Pesan Sekarang', $c);
$c = str_replace(
    '>Pesan Sekarang</button>',
    '><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg> Pesan Sekarang</button>',
    $c
);

file_put_contents($f, $c);
echo "DONE";
?>
