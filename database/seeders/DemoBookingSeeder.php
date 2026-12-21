<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ReturnRecord;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoBookingSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('email', 'customer@rentaloutdoor.test')->firstOrFail();
        $admin = User::where('email', 'admin@rentaloutdoor.test')->firstOrFail();

        $tent = Product::where('slug', 'tenda-dome-geodesik-4-orang')->firstOrFail();
        $pack = Product::where('slug', 'ransel-ekspedisi-65l')->firstOrFail();
        $stove = Product::where('slug', 'set-kompor-camping-titanium')->firstOrFail();
        $lamp = Product::where('slug', 'headlamp-led-500lm')->firstOrFail();

        $proofPending = $this->storeProof('proof-pending.png', 'Menunggu Verifikasi', '#b45309');
        $proofPaid = $this->storeProof('proof-paid.png', 'Lunas', '#14532d');

        $base = [
            'user_id' => $customer->id,
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'customer_phone' => $customer->phone,
            'customer_address' => $customer->address,
        ];

        // 1. Completed booking with full payment and return record.
        $completed = Booking::updateOrCreate(
            ['reference' => 'RNT-20261201-DEMO'],
            $base + [
                'status' => 'Completed',
                'payment_status' => 'Paid',
                'pickup_date' => now()->subDays(12),
                'return_date' => now()->subDays(9),
                'rental_days' => 3,
                'subtotal' => 615000,
                'total_amount' => 615000,
                'dp_amount' => 307500,
                'paid_amount' => 615000,
                'picked_up_at' => now()->subDays(12),
                'returned_at' => now()->subDays(9),
                'pickup_notes' => 'Ambil di loket Basecamp.',
            ]
        );

        if ($completed->items()->count() === 0) {
            BookingItem::create([
                'booking_id' => $completed->id,
                'product_id' => $tent->id,
                'product_name' => $tent->name,
                'quantity' => 1,
                'daily_price' => $tent->daily_price,
                'subtotal' => $tent->daily_price * 3,
            ]);
            BookingItem::create([
                'booking_id' => $completed->id,
                'product_id' => $pack->id,
                'product_name' => $pack->name,
                'quantity' => 2,
                'daily_price' => $pack->daily_price,
                'subtotal' => $pack->daily_price * 2 * 3,
            ]);
        }

        if ($completed->payments()->count() === 0) {
            Payment::create([
                'booking_id' => $completed->id,
                'user_id' => $customer->id,
                'amount' => 615000,
                'payment_type' => 'full',
                'method' => 'bank_bca',
                'proof_path' => $proofPaid,
                'status' => 'Paid',
                'verified_at' => now()->subDays(12),
                'paid_at' => now()->subDays(12),
            ]);
        }

        if ($completed->returnRecords()->count() === 0) {
            ReturnRecord::create([
                'booking_id' => $completed->id,
                'inspector_id' => $admin->id,
                'returned_at' => now()->subDays(9),
                'late_charge' => 0,
                'damage_charge' => 0,
                'notes' => 'Semua unit dikembalikan dalam kondisi baik.',
                'items' => [
                    ['product_name' => $tent->name, 'condition' => 'Good', 'quantity' => 1, 'notes' => ''],
                    ['product_name' => $pack->name, 'condition' => 'Minor Wear', 'quantity' => 2, 'notes' => 'Goresan ringan pada tutup.'],
                ],
            ]);
        }

        // 2. Payment verification: proof waiting for admin review.
        $verifying = Booking::updateOrCreate(
            ['reference' => 'RNT-' . now()->format('Ymd') . '-VRFY'],
            $base + [
                'status' => 'Payment Verification',
                'payment_status' => 'Pending Verification',
                'pickup_date' => now()->addDays(4),
                'return_date' => now()->addDays(7),
                'rental_days' => 3,
                'subtotal' => 405000,
                'total_amount' => 405000,
                'dp_amount' => 202500,
                'paid_amount' => 0,
                'pickup_notes' => 'Mohon hubungi kami sebelum tiba.',
            ]
        );

        if ($verifying->items()->count() === 0) {
            BookingItem::create([
                'booking_id' => $verifying->id,
                'product_id' => $stove->id,
                'product_name' => $stove->name,
                'quantity' => 1,
                'daily_price' => $stove->daily_price,
                'subtotal' => $stove->daily_price * 3,
            ]);
            BookingItem::create([
                'booking_id' => $verifying->id,
                'product_id' => $lamp->id,
                'product_name' => $lamp->name,
                'quantity' => 3,
                'daily_price' => $lamp->daily_price,
                'subtotal' => $lamp->daily_price * 3 * 3,
            ]);
        }

        if ($verifying->payments()->count() === 0) {
            Payment::create([
                'booking_id' => $verifying->id,
                'user_id' => $customer->id,
                'amount' => 202500,
                'payment_type' => 'dp',
                'method' => 'bank_mandiri',
                'proof_path' => $proofPending,
                'status' => 'Pending Verification',
            ]);
        }

        // 3. Currently rented, due back today (shows in returns queue).
        $rented = Booking::updateOrCreate(
            ['reference' => 'RNT-' . now()->format('Ymd') . '-RENT'],
            $base + [
                'status' => 'Currently Rented',
                'payment_status' => 'Paid',
                'pickup_date' => now()->subDays(2),
                'return_date' => now(),
                'rental_days' => 2,
                'subtotal' => 400000,
                'total_amount' => 400000,
                'dp_amount' => 200000,
                'paid_amount' => 400000,
                'picked_up_at' => now()->subDays(2),
            ]
        );

        if ($rented->items()->count() === 0) {
            BookingItem::create([
                'booking_id' => $rented->id,
                'product_id' => $tent->id,
                'product_name' => $tent->name,
                'quantity' => 2,
                'daily_price' => $tent->daily_price,
                'subtotal' => $tent->daily_price * 2 * 2,
            ]);
            BookingItem::create([
                'booking_id' => $rented->id,
                'product_id' => $lamp->id,
                'product_name' => $lamp->name,
                'quantity' => 1,
                'daily_price' => $lamp->daily_price,
                'subtotal' => $lamp->daily_price * 2,
            ]);
        }

        if ($rented->payments()->count() === 0) {
            Payment::create([
                'booking_id' => $rented->id,
                'user_id' => $customer->id,
                'amount' => 400000,
                'payment_type' => 'full',
                'method' => 'ewallet_gopay',
                'proof_path' => $proofPaid,
                'status' => 'Paid',
                'verified_at' => now()->subDays(2),
                'paid_at' => now()->subDays(2),
            ]);
        }

        // 4. Awaiting payment, upcoming rental.
        $awaiting = Booking::updateOrCreate(
            ['reference' => 'RNT-' . now()->format('Ymd') . '-AWAIT'],
            $base + [
                'status' => 'Awaiting Payment',
                'payment_status' => 'Unpaid',
                'pickup_date' => now()->addDays(10),
                'return_date' => now()->addDays(12),
                'rental_days' => 2,
                'subtotal' => 280000,
                'total_amount' => 280000,
                'dp_amount' => 140000,
                'paid_amount' => 0,
            ]
        );

        if ($awaiting->items()->count() === 0) {
            BookingItem::create([
                'booking_id' => $awaiting->id,
                'product_id' => $stove->id,
                'product_name' => $stove->name,
                'quantity' => 2,
                'daily_price' => $stove->daily_price,
                'subtotal' => $stove->daily_price * 2 * 2,
            ]);
        }

        // 5. Ready for pickup, confirmed but not yet collected.
        $ready = Booking::updateOrCreate(
            ['reference' => 'RNT-' . now()->format('Ymd') . '-READY'],
            $base + [
                'status' => 'Ready for Pickup',
                'payment_status' => 'Paid',
                'pickup_date' => now()->addDays(1),
                'return_date' => now()->addDays(3),
                'rental_days' => 2,
                'subtotal' => 320000,
                'total_amount' => 320000,
                'dp_amount' => 160000,
                'paid_amount' => 320000,
            ]
        );

        if ($ready->items()->count() === 0) {
            BookingItem::create([
                'booking_id' => $ready->id,
                'product_id' => $pack->id,
                'product_name' => $pack->name,
                'quantity' => 1,
                'daily_price' => $pack->daily_price,
                'subtotal' => $pack->daily_price * 2,
            ]);
            BookingItem::create([
                'booking_id' => $ready->id,
                'product_id' => $lamp->id,
                'product_name' => $lamp->name,
                'quantity' => 2,
                'daily_price' => $lamp->daily_price,
                'subtotal' => $lamp->daily_price * 2 * 2,
            ]);
        }

        if ($ready->payments()->count() === 0) {
            Payment::create([
                'booking_id' => $ready->id,
                'user_id' => $customer->id,
                'amount' => 320000,
                'payment_type' => 'full',
                'method' => 'bank_bca',
                'proof_path' => $proofPaid,
                'status' => 'Paid',
                'verified_at' => now()->subDays(1),
                'paid_at' => now()->subDays(1),
            ]);
        }

        // 6. Cancelled booking for history filters.
        Booking::updateOrCreate(
            ['reference' => 'RNT-' . now()->format('Ymd') . '-CANCEL'],
            $base + [
                'status' => 'Cancelled',
                'payment_status' => 'Unpaid',
                'pickup_date' => now()->addDays(20),
                'return_date' => now()->addDays(22),
                'rental_days' => 2,
                'subtotal' => 150000,
                'total_amount' => 150000,
                'dp_amount' => 75000,
                'paid_amount' => 0,
                'cancelled_at' => now()->subDays(2),
                'admin_notes' => 'Pelanggan membatalkan sebelum pembayaran.',
            ]
        );
    }

    private function storeProof(string $filename, string $label, string $color): string
    {
        $path = 'payment-proofs/' . $filename;
        $absolute = storage_path('app/public/' . $path);

        if (is_file($absolute)) {
            return $path;
        }

        if (! is_dir(dirname($absolute))) {
            mkdir(dirname($absolute), 0755, true);
        }

        $image = imagecreatetruecolor(720, 420);
        $background = imagecolorallocate($image, 245, 247, 245);
        $accent = imagecolorallocate($image, hexdec(substr($color, 1, 2)), hexdec(substr($color, 3, 2)), hexdec(substr($color, 5, 2)));
        $text = imagecolorallocate($image, 23, 32, 24);

        imagefill($image, 0, 0, $background);
        imagefilledrectangle($image, 0, 0, 720, 90, $accent);
        imagestring($image, 5, 24, 34, 'Rental Outdoor - Bukti Pembayaran', imagecolorallocate($image, 255, 255, 255));
        imagestring($image, 5, 24, 140, 'Status: ' . $label, $text);
        imagestring($image, 5, 24, 170, 'Jumlah: lihat detail pemesanan', $text);
        imagestring($image, 5, 24, 200, 'Bukti demo dibuat oleh seeder', $text);
        imagestring($image, 5, 24, 360, 'PT Highland Gear Nusantara', $text);

        imagepng($image, $absolute);
        imagedestroy($image);

        return $path;
    }
}
