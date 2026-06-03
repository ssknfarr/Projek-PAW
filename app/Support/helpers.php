<?php

use Illuminate\Support\Facades\DB;

// Biaya tetap (dipakai di checkout)
const EVERWEAR_SHIPPING_FEE = 15000;
const EVERWEAR_SERVICE_FEE  = 2000;

if (!function_exists('rupiah')) {
    // Format angka jadi "Rp 85.000"
    function rupiah($n): string
    {
        return 'Rp ' . number_format((float) $n, 0, ',', '.');
    }
}

if (!function_exists('item_image_url')) {
    // Ubah path gambar dari database jadi URL yang bisa dibuka browser
    function item_image_url(?string $url): string
    {
        if (!$url) {
            return asset('assets/img/placeholder.svg');
        }
        if (preg_match('#^https?://#', $url)) {
            return $url;
        }
        return asset(ltrim($url, '/'));
    }
}

if (!function_exists('notify_user')) {
    // Buat notifikasi baru untuk seorang user
    function notify_user(int $userId, string $title, string $message, string $type = 'info'): void
    {
        DB::table('notifications')->insert([
            'user_id' => $userId, 'title' => $title, 'message' => $message,
            'type' => $type, 'is_read' => 0, 'created_at' => now(),
        ]);
    }
}

if (!function_exists('payment_channels')) {
    function payment_channels(string $method): array
    {
        return [
            'transfer' => ['BCA', 'BNI', 'BRI', 'Mandiri', 'CIMB Niaga', 'Permata'],
            'ewallet'  => ['DANA', 'OVO', 'ShopeePay', 'GoPay'],
        ][$method] ?? [];
    }
}

if (!function_exists('make_payment_code')) {
    function make_payment_code(string $method, ?string $channel): string
    {
        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $channel ?: $method), 0, 4));
        return $prefix . str_pad((string) random_int(0, 99999999), 8, '0', STR_PAD_LEFT);
    }
}