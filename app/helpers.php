<?php

if (! function_exists('status_label')) {
    function status_label(string $status): string
    {
        static $map = [
            'Pending Confirmation' => 'Menunggu Konfirmasi',
            'Awaiting Payment' => 'Menunggu Pembayaran',
            'Payment Verification' => 'Verifikasi Pembayaran',
            'Confirmed' => 'Dikonfirmasi',
            'Ready for Pickup' => 'Siap Diambil',
            'Currently Rented' => 'Sedang Disewa',
            'Returned' => 'Dikembalikan',
            'Completed' => 'Selesai',
            'Cancelled' => 'Dibatalkan',
            'Unpaid' => 'Belum Dibayar',
            'Pending Verification' => 'Menunggu Verifikasi',
            'Partially Paid' => 'Dibayar Sebagian',
            'Paid' => 'Lunas',
            'Rejected' => 'Ditolak',
            'Refunded' => 'Dikembalikan Dana',
            'Excellent' => 'Sangat Baik',
            'Very Good' => 'Sangat Baik',
            'Good' => 'Baik',
            'Fair' => 'Cukup',
            'Minor Wear' => 'Rusak Ringan',
            'Damaged' => 'Rusak',
            'Missing' => 'Hilang',
        ];

        return $map[$status] ?? $status;
    }
}

if (! function_exists('payment_type_label')) {
    function payment_type_label(string $type): string
    {
        return match ($type) {
            'dp' => 'DP',
            'full' => 'Pelunasan',
            default => strtoupper($type),
        };
    }
}

if (! function_exists('payment_method_label')) {
    function payment_method_label(string $method): string
    {
        return match ($method) {
            'bank_bca' => 'Transfer Bank BCA',
            'bank_mandiri' => 'Transfer Bank Mandiri',
            'ewallet_gopay' => 'Dompet GoPay',
            default => str_replace('_', ' ', $method),
        };
    }
}
