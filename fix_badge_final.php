<?php
// ── Fix Browse badge ──
$f = base_path('resources/views/consumer/browse.blade.php');
$c = file_get_contents($f);

$pattern = '/\{\{--\s*Badge Metode\s*--\}\}.*?<\/div>\s*<\/div>/s';

$new = '{{-- Badge Metode --}}
                    <div class="absolute top-2 right-2">
                        @if($product->pickup_mtd === \'takeaway\')
                            <span style="background:rgba(0,0,0,0.6);color:#fff;font-size:10px;font-weight:700;padding:3px 8px;border-radius:999px;display:inline-flex;align-items:center;gap:4px;line-height:1.4;">
                                <svg style="width:11px;height:11px;stroke:#fff;fill:none;stroke-width:2;flex-shrink:0;" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/></svg>
                                Take-away
                            </span>
                        @elseif($product->pickup_mtd === \'delivery\')
                            <span style="background:rgba(0,0,0,0.6);color:#fff;font-size:10px;font-weight:700;padding:3px 8px;border-radius:999px;display:inline-flex;align-items:center;gap:4px;line-height:1.4;">
                                <svg style="width:11px;height:11px;stroke:#fff;fill:none;stroke-width:2;flex-shrink:0;" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/></svg>
                                Delivery
                            </span>
                        @else
                            <span style="background:rgba(0,0,0,0.6);color:#fff;font-size:10px;font-weight:700;padding:3px 8px;border-radius:999px;display:inline-flex;align-items:center;gap:4px;line-height:1.4;">
                                <svg style="width:11px;height:11px;stroke:#fff;fill:none;stroke-width:2;flex-shrink:0;" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/></svg>
                                <svg style="width:11px;height:11px;stroke:#fff;fill:none;stroke-width:2;flex-shrink:0;" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25"/></svg>
                                Delivery & Take-away
                            </span>
                        @endif
                    </div>
                </div>';

$result = preg_replace($pattern, $new, $c, 1, $count);
if ($count === 0) { echo "Browse NOT FOUND\n"; } else { file_put_contents($f, $result); echo "Browse DONE\n"; }

// ── Fix products/show badge pickup ──
$f2 = base_path('resources/views/consumer/products/show.blade.php');
$c2 = file_get_contents($f2);

// Ganti badge pickup_mtd di products/show
$old2 = "{{ \$product->pickup_mtd === 'takeaway' ? '🚶 Take-away' : (\$product->pickup_mtd === 'delivery' ? '🛵 Delivery' : '🚶🛵 Keduanya') }}";
$new2 = "@if(\$product->pickup_mtd === 'takeaway')
                <svg class=\"w-3.5 h-3.5 inline\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\" stroke-width=\"2\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z\"/></svg> Take-away
            @elseif(\$product->pickup_mtd === 'delivery')
                <svg class=\"w-3.5 h-3.5 inline\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\" stroke-width=\"2\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25\"/></svg> Delivery
            @else
                <svg class=\"w-3.5 h-3.5 inline\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\" stroke-width=\"2\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z\"/></svg>
                <svg class=\"w-3.5 h-3.5 inline\" fill=\"none\" viewBox=\"0 0 24 24\" stroke=\"currentColor\" stroke-width=\"2\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25\"/></svg> Delivery & Take-away
            @endif";

$result2 = str_replace($old2, $new2, $c2, $count2);

// Kalau tidak ketemu coba pakai regex
if ($count2 === 0) {
    $pattern2 = '/\$product->pickup_mtd\s*===\s*[\'"]takeaway[\'"]\s*\?\s*[\'"][^\'"]*(Take-away|takeaway)[^\'"]*(\'|")\s*:/';
    if (preg_match($pattern2, $c2)) {
        echo "products/show pattern found, use manual fix\n";
    } else {
        // Cek kondisi file sekarang
        preg_match('/pickup_mtd.{0,200}/s', $c2, $m);
        echo "products/show pickup context: " . substr($m[0] ?? 'NOT FOUND', 0, 100) . "\n";
    }
} else {
    file_put_contents($f2, $result2);
    echo "products/show DONE\n";
}
?>
