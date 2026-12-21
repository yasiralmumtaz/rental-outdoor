<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Package;
use App\Models\PackageItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@rentaloutdoor.test'],
            [
                'name' => 'Basecamp Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+62 811 0000 0001',
                'address' => 'Highland Trail No. 7, Basecamp',
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@rentaloutdoor.test'],
            [
                'name' => 'Demo Customer',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '+62 812 3456 7890',
                'address' => 'Jl. Merdeka 15, Bandung',
            ]
        );

        $categories = collect([
            ['name' => 'Tenda & Tempat Berteduh', 'icon' => 'tent', 'description' => 'Tenda dome, terpal, dan tempat berteduh basecamp untuk semua ukuran rombongan.'],
            ['name' => 'Tas & Ransel', 'icon' => 'package', 'description' => 'Ransel ekspedisi, daypack, dan dry bag yang tangguh untuk medan jalur.'],
            ['name' => 'Tidur & Kenyamanan', 'icon' => 'star', 'description' => 'Sleeping bag, matras, dan perlengkapan tidur berkemah untuk malam yang dingin.'],
            ['name' => 'Masak & Dapur', 'icon' => 'settings', 'description' => 'Kompor, peralatan masak, dan perlengkapan dapur berkemah.'],
            ['name' => 'Penerangan & Daya', 'icon' => 'info', 'description' => 'Headlamp, lentera, dan power bank portabel.'],
            ['name' => 'Perabot Outdoor', 'icon' => 'grid', 'description' => 'Kursi lipat, meja, dan hamock untuk kenyamanan basecamp.'],
            ['name' => 'Mendaki & Navigasi', 'icon' => 'compass', 'description' => 'Tongkat trekking, kompas, dan alat navigasi jalur.'],
            ['name' => 'Keselamatan & Darurat', 'icon' => 'shield', 'description' => 'P3K, peluit, dan perlengkapan darurat.'],
            ['name' => 'Hidrasi & Penyimpanan', 'icon' => 'wallet', 'description' => 'Botol minum, filter air, dan wadah penyimpanan makanan.'],
            ['name' => 'Aksesori Outdoor', 'icon' => 'external', 'description' => 'Multi-tool, tali, dan perlengkapan jalur lainnya.'],
        ]);

        $categoryModels = [];
        foreach ($categories as $index => $data) {
            $categoryModels[$data['name']] = Category::updateOrCreate(
                ['name' => $data['name']],
                [
                    'slug' => Category::slugify($data['name']),
                    'description' => $data['description'],
                    'icon' => $data['icon'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }

        $activityNames = ['Berkemah', 'Mendaki', 'Treking', 'Piknik', 'Perjalanan', 'Backpacking'];
        $activityModels = [];
        foreach ($activityNames as $name) {
            $activityModels[$name] = Activity::updateOrCreate(
                ['name' => $name],
                ['slug' => strtolower($name)]
            );
        }

        $products = [
            ['Tenda Dome Geodesik 4 Orang', 'Tenda & Tempat Berteduh', 120000, 8, ['Berkemah', 'Treking'], true, 'Dome geodesik empat orang dengan rainfly, tiang aluminium, dan interior nyaman siap lentera.'],
            ['Terpal Ultra Ringan', 'Tenda & Tempat Berteduh', 65000, 6, ['Backpacking', 'Mendaki'], false, 'Terpal silnylon ringkas untuk bivouac ringan-cepat dan perlindungan darurat.'],
            ['Ransel Ekspedisi 65L', 'Tas & Ransel', 95000, 10, ['Treking', 'Backpacking', 'Mendaki'], true, 'Ransel rangka anatomis dengan torso dapat disetel, rain cover, dan transfer beban sabuk pinggang.'],
            ['Daypack 28L Trail', 'Tas & Ransel', 45000, 12, ['Mendaki', 'Piknik'], false, 'Daypack berventilasi dengan sleeve hidrasi dan loop tongkat trekking.'],
            ['Sleeping Bag Down -5C', 'Tidur & Kenyamanan', 85000, 8, ['Berkemah', 'Treking'], true, 'Sleeping bag down fill 800 dengan rating minus lima derajat dan compression sack.'],
            ['Matras Tidur Self-Inflating', 'Tidur & Kenyamanan', 40000, 10, ['Berkemah', 'Piknik'], false, 'Matras busa setebal sentimeter dengan katup pengatur untuk kenyamanan basecamp.'],
            ['Set Kompor Camping Titanium', 'Masak & Dapur', 70000, 7, ['Berkemah', 'Piknik'], true, 'Set masak bertumpuk dengan panci titanium, wajan, dan kompor pemicu piezo.'],
            ['Lentera Gas + Bahan Bakar', 'Penerangan & Daya', 35000, 9, ['Berkemah', 'Piknik'], false, 'Lentera berkemah bercahaya hangat dengan mantel dan satu kaleng bahan bakar.'],
            ['Headlamp LED 500lm', 'Penerangan & Daya', 30000, 14, ['Mendaki', 'Treking', 'Backpacking'], true, 'Headlamp isi ulang dengan mode merah malam dan jangkauan 500 lumen.'],
            ['Kursi Lipat Camping', 'Perabot Outdoor', 38000, 12, ['Berkemah', 'Piknik'], false, 'Kursi rangka aluminium ringan dengan tas jinjing dan penahan gelas.'],
            ['Sepasang Tongkat Trekking', 'Mendaki & Navigasi', 40000, 11, ['Mendaki', 'Treking'], false, 'Tongkat dapat disetel dengan pegangan karet, ujung karbida, dan snow basket.'],
            ['Kompas Kuningan Trail', 'Mendaki & Navigasi', 25000, 8, ['Mendaki', 'Treking', 'Backpacking'], true, 'Kompas kuningan berpendar dengan bezel putar dan kaca pembesar.'],
            ['Kotak P3K Trail', 'Keselamatan & Darurat', 55000, 9, ['Mendaki', 'Treking', 'Berkemah'], false, 'Kit P3K ringkas dengan trauma pad, bidai, dan kantong obat.'],
            ['Filter Air Gravity 6L', 'Hidrasi & Penyimpanan', 60000, 7, ['Berkemah', 'Treking', 'Backpacking'], true, 'Kantong gravity enam liter dengan filter serat hampa untuk hidrasi rombongan.'],
            ['Botol Termos 1L', 'Hidrasi & Penyimpanan', 25000, 15, ['Mendaki', 'Perjalanan', 'Piknik'], false, 'Botol baja dinding ganda yang menjaga minuman dingin hingga 24 jam.'],
            ['Pisau Multi-Tool Camping', 'Aksesori Outdoor', 45000, 10, ['Berkemah', 'Backpacking', 'Perjalanan'], false, 'Multi-tool dua belas fungsi dengan pisau, gergaji, dan pembuka botol.'],
        ];

        $productModels = [];
        foreach ($products as $index => [$name, $category, $price, $stock, $tags, $featured, $description]) {
            $product = Product::updateOrCreate(
                ['slug' => strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $name), '-'))],
                [
                    'category_id' => $categoryModels[$category]->id,
                    'name' => $name,
                    'description' => $description,
                    'specs' => [
                        ['label' => 'Bobot', 'value' => (2 + ($index % 5)) . '.' . ($index % 9) . ' kg'],
                        ['label' => 'Kondisi', 'value' => $index % 3 === 0 ? 'Sangat Baik' : 'Baik'],
                        ['label' => 'Rating cuaca', 'value' => $index % 2 === 0 ? 'Siap hujan & angin' : 'Tiga musim'],
                    ],
                    'daily_price' => $price,
                    'total_stock' => $stock,
                    'maintenance_stock' => $index % 7 === 0 ? 1 : 0,
                    'damaged_stock' => 0,
                    'condition_status' => $index % 3 === 0 ? 'Sangat Baik' : 'Baik',
                    'is_featured' => $featured,
                    'is_active' => true,
                    'rental_count' => random_int(2, 40),
                ]
            );

            $product->activities()->sync(
                collect($tags)->map(fn ($t) => $activityModels[$t]->id)->values()->all()
            );

            $productModels[$name] = $product;
        }

        $packages = [
            ['Duo Weekend Camping', 'Tenda untuk dua orang, matras tidur, kompor, dan lentera. Semua untuk liburan dua malam.', 280000, ['Tenda Dome Geodesik 4 Orang', 'Matras Tidur Self-Inflating', 'Set Kompor Camping Titanium', 'Lentera Gas + Bahan Bakar']],
            ['Paket Pendaki Puncak', 'Ransel, tongkat, navigasi, dan hidrasi untuk pendakian dataran tinggi.', 240000, ['Ransel Ekspedisi 65L', 'Sepasang Tongkat Trekking', 'Kompas Kuningan Trail', 'Filter Air Gravity 6L']],
            ['Set Piknik Basecamp', 'Kursi, peralatan masak, penerangan, dan kenyamanan untuk hari outdoor yang santai.', 180000, ['Kursi Lipat Camping', 'Set Kompor Camping Titanium', 'Headlamp LED 500lm', 'Botol Termos 1L']],
        ];

        foreach ($packages as [$name, $description, $price, $itemNames]) {
            $package = Package::updateOrCreate(
                ['slug' => strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $name), '-'))],
                [
                    'name' => $name,
                    'description' => $description,
                    'daily_price' => $price,
                    'is_active' => true,
                ]
            );

            foreach ($itemNames as $productName) {
                if (isset($productModels[$productName])) {
                    PackageItem::updateOrCreate(
                        [
                            'package_id' => $package->id,
                            'product_id' => $productModels[$productName]->id,
                        ],
                        ['quantity' => 1]
                    );
                }
            }
        }

        $this->call(DemoBookingSeeder::class);
    }
}
