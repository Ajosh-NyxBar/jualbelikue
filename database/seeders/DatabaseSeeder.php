<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Produk;
use App\Models\Pesanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@patisserie.com',
            'password' => Hash::make('admin123'),
        ]);

        // Create sample products
        $produks = [
            [
                'nama' => 'Fraise et Rose Entremet',
                'deskripsi' => 'Layers of light vanilla sponge, fresh strawberry compote, and delicate rose infused mousse. Sebuah kreasi eksklusif yang memadukan kelembutan vanilla sponge dengan manisnya strawberry compote segar, dibalut mousse yang dihiasi aroma mawar yang elegan. Setiap gigitan memberikan pengalaman rasa yang harmonis dan mewah.',
                'harga' => 450000,
                'kategori' => 'entremet',
                'stok' => 20,
                'aktif' => true,
            ],
            [
                'nama' => 'Noisette Chocolat Tart',
                'deskripsi' => 'A crisp cocoa buttery shell filled with dark chocolate ganache and roasted Piedmont hazelnuts. Tart coklat premium dengan cangkang mentega kakao yang renyah, diisi ganache dark chocolate yang lembut dan kacang hazelnut panggang dari Piedmont. Kombinasi sempurna antara manis, pahit, dan gurih.',
                'harga' => 380000,
                'kategori' => 'tart',
                'stok' => 15,
                'aktif' => true,
            ],
            [
                'nama' => 'Citron Meringuée',
                'deskripsi' => 'Zesty Amalfi lemon curd atop an almond dacquoise base, crowned with torched Italian meringue. Kue yang menyegarkan dengan lemon curd asam manis dari Amalfi di atas base dacquoise almond, dimahkotai meringue Italia yang dipanggang sempurna.',
                'harga' => 410000,
                'kategori' => 'patisserie',
                'stok' => 18,
                'aktif' => true,
            ],
            [
                'nama' => 'Le Rêve de Chocolat',
                'deskripsi' => 'Sebuah mahakarya cokelat yang memadukan tekstur lembut mousse dark chocolate 70% dengan renyahnya praline hazelnut di bagian dasar. Dilapisi dengan mirror glaze cokelat yang berkilau sempurna, kue ini memberikan sensasi manis, pahit, dan gurih yang seimbang dalam setiap gigitan. Diciptakan khusus oleh Master Pâtissier kami untuk merayakan momen-momen paling berharga Anda.',
                'harga' => 450000,
                'kategori' => 'entremet',
                'stok' => 12,
                'aktif' => true,
            ],
            [
                'nama' => 'Velvet Red Rose Cake',
                'deskripsi' => 'Red velvet cake bertingkat dengan cream cheese frosting yang lembut, dihiasi bunga mawar fondant handmade. Perpaduan sempurna antara kue merah beludru yang lembab dengan keju krim yang creamy.',
                'harga' => 520000,
                'kategori' => 'cake',
                'stok' => 10,
                'aktif' => true,
            ],
            [
                'nama' => 'Matcha Azuki Roll',
                'deskripsi' => 'Swiss roll lembut dengan matcha premium Uji yang diisi krim matcha dan selai kacang merah (azuki) homemade. Kombinasi rasa Jepang yang autentik dan menenangkan.',
                'harga' => 280000,
                'kategori' => 'roll cake',
                'stok' => 25,
                'aktif' => true,
            ],
        ];

        foreach ($produks as $produk) {
            Produk::create($produk);
        }

        // Create sample orders
        $pesananData = [
            [
                'produk_id' => 1,
                'nama_pelanggan' => 'Adam Sandy Azhari',
                'no_hp' => '081398170368',
                'alamat' => 'Purwasari, Karawang',
                'jumlah' => 2,
                'total_harga' => 900000,
                'tanggal_ambil' => Carbon::now()->addDays(3),
                'status' => 'pending',
                'created_at' => Carbon::now()->subDays(1),
            ],
            [
                'produk_id' => 2,
                'nama_pelanggan' => 'Siti Nurhaliza',
                'no_hp' => '085712345678',
                'alamat' => 'Jl. Merdeka No. 10, Karawang',
                'jumlah' => 1,
                'total_harga' => 380000,
                'tanggal_ambil' => Carbon::now()->addDays(2),
                'status' => 'diproses',
                'created_at' => Carbon::now()->subDays(2),
            ],
            [
                'produk_id' => 4,
                'nama_pelanggan' => 'Budi Santoso',
                'no_hp' => '087891234567',
                'alamat' => 'Jl. Sudirman No. 25, Jakarta Selatan',
                'jumlah' => 1,
                'total_harga' => 450000,
                'tanggal_ambil' => Carbon::now()->subDays(1),
                'status' => 'selesai',
                'created_at' => Carbon::now()->subDays(5),
            ],
            [
                'produk_id' => 5,
                'nama_pelanggan' => 'Dewi Lestari',
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Gatot Subroto No. 15, Bandung',
                'jumlah' => 3,
                'total_harga' => 1560000,
                'tanggal_ambil' => Carbon::now()->subDays(2),
                'status' => 'selesai',
                'created_at' => Carbon::now()->subDays(7),
            ],
            [
                'produk_id' => 3,
                'nama_pelanggan' => 'Rina Wati',
                'no_hp' => '085678901234',
                'alamat' => 'Jl. Diponegoro No. 8, Karawang',
                'jumlah' => 2,
                'total_harga' => 820000,
                'tanggal_ambil' => Carbon::now()->addDays(1),
                'status' => 'diproses',
                'created_at' => Carbon::now()->subDays(3),
            ],
        ];

        foreach ($pesananData as $data) {
            Pesanan::create($data);
        }
    }
}
