<?php
$f = base_path('resources/views/consumer/merchants/show.blade.php');
$c = file_get_contents($f);

// Pindahkan @push('scripts') ke setelah @endsection
// Ambil semua konten dalam @push('scripts')...@endpush
preg_match('/@push\(\'scripts\'\)(.*?)@endpush/s', $c, $matches);
$pushBlock = $matches[0] ?? '';

// Hapus @push block dari posisi asal
$c = preg_replace('/@push\(\'scripts\'\).*?@endpush/s', '', $c);

// Pastikan @endsection ada di akhir, lalu tambahkan @push setelahnya
$c = preg_replace('/@endsection\s*$/', "@endsection\n\n" . $pushBlock, trim($c));

file_put_contents($f, $c);
echo 'DONE';
