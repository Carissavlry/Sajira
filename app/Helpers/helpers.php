<?php
if (!function_exists('asset_url')) {
    function asset_url($path) {
        if (empty($path)) return null;
        if (str_starts_with($path, 'http')) return $path;
        return \Illuminate\Support\Facades\Storage::url($path);
    }
}
