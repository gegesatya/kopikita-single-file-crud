<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Outlet;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@kopikita.id'],
            [
                'name'     => 'Admin KopiKita',
                'password' => Hash::make('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'barista@kopikita.id'],
            [
                'name'     => 'Raka Pratama',
                'password' => Hash::make('password'),
            ]
        );

        $outletsData = [
            ['code' => 'KPK-MDN-01', 'name' => 'KopiKita Cabang Kampus', 'city' => 'Deli Serdang', 'phone' => '0812-6500-1010', 'address' => 'Jl. Sei Sikambing Area Kampus, Percut Sei Tuan'],
            ['code' => 'KPK-MDN-02', 'name' => 'KopiKita Merdeka Walk', 'city' => 'Medan', 'phone' => '0812-6500-2020', 'address' => 'Jl. Balai Kota No. 12, Kesawan, Medan Barat'],
            ['code' => 'KPK-MDN-03', 'name' => 'KopiKita Ringroad', 'city' => 'Medan', 'phone' => '0812-6500-3030', 'address' => 'Jl. Gagak Hitam No. 88, Medan Sunggal'],
            ['code' => 'KPK-BIN-01', 'name' => 'KopiKita Sudirman Binjai', 'city' => 'Binjai', 'phone' => '0812-6500-4040', 'address' => 'Jl. Jend. Sudirman No. 45, Binjai Kota'],
        ];

        $outlets = collect($outletsData)->map(fn ($item) => Outlet::firstOrCreate(
            ['code' => $item['code']],
            $item
        ));

        $suppliersData = [
            ['name' => 'Gayo Highland Roastery', 'specialty' => 'Biji Kopi Arabika & House Blend', 'email' => 'order@gayoroastery.id', 'phone' => '0811-600-2100', 'address' => 'Takengon, Aceh Tengah'],
            ['name' => 'Sumatra Dairy & Oat', 'specialty' => 'Susu Segar, Oatmilk & Krimer', 'email' => 'sales@sumatradairy.co.id', 'phone' => '0811-600-3200', 'address' => 'Kawasan Industri Medan II'],
            ['name' => 'Medan Artisan Bakery', 'specialty' => 'Dough Pastry & Croissant Beku', 'email' => 'halo@artisanbakery.id', 'phone' => '0811-600-4300', 'address' => 'Jl. Pattimura No. 21, Medan Baru'],
            ['name' => 'Nusantara Culinary Supply', 'specialty' => 'Bahan Masakan, Sirup & Teh', 'email' => 'kontak@nusantarasupply.id', 'phone' => '0811-600-5400', 'address' => 'Jl. Gatot Subroto KM 6, Medan'],
        ];

        $suppliers = collect($suppliersData)->map(fn ($item) => Supplier::firstOrCreate(
            ['name' => $item['name']],
            $item
        ));

        $menusData = [
            ['code' => 'MNU-001', 'name' => 'Es Kopi Susu Gula Aren', 'type' => 'Signature Coffee', 'price' => 22000, 'stock' => 45, 'out' => 0, 'sup' => 0, 'description' => 'Perpaduan espresso house blend dengan susu segar dan gula aren organik.'],
            ['code' => 'MNU-002', 'name' => 'Salted Caramel Macchiato', 'type' => 'Signature Coffee', 'price' => 28000, 'stock' => 20, 'out' => 0, 'sup' => 1, 'description' => 'Espresso lembut dengan sirup karamel gurih dan foam susu creamy.'],
            ['code' => 'MNU-003', 'name' => 'V60 Arabika Gayo Wine', 'type' => 'Manual Brew', 'price' => 30000, 'stock' => 15, 'out' => 1, 'sup' => 0, 'description' => 'Seduhan manual biji kopi tunggal Aceh Gayo dengan aroma fruity khas.'],
            ['code' => 'MNU-004', 'name' => 'Matcha Oatmilk Latte', 'type' => 'Non-Coffee', 'price' => 29000, 'stock' => 4, 'out' => 1, 'sup' => 1, 'description' => 'Bubuk pure matcha Uji Jepang yang dikocok dengan susu gandum panggang.'],
            ['code' => 'MNU-005', 'name' => 'Butter Croissant Almond', 'type' => 'Pastry & Snack', 'price' => 25000, 'stock' => 18, 'out' => 0, 'sup' => 2, 'description' => 'Pastry berlapis renyah dengan isian krim almond manis panggang.'],
            ['code' => 'MNU-006', 'name' => 'Truffle French Fries', 'type' => 'Pastry & Snack', 'price' => 24000, 'stock' => 0, 'out' => 2, 'sup' => 3, 'description' => 'Kentang goreng renyah dengan taburan keju parmesan dan minyak truffle.'],
            ['code' => 'MNU-007', 'name' => 'Rice Bowl Chicken Sambal Matah', 'type' => 'Main Course', 'price' => 32000, 'stock' => 25, 'out' => 2, 'sup' => 3, 'description' => 'Nasi hangat dengan ayam crispy potong dadu, telur mata sapi, dan sambal matah segar.'],
            ['code' => 'MNU-008', 'name' => 'Lychee Ice Tea Yakult', 'type' => 'Non-Coffee', 'price' => 23000, 'stock' => 30, 'out' => 3, 'sup' => 3, 'description' => 'Teh melati dingin segar berpadu Yakult dan buah leci utuh.'],
        ];

        foreach ($menusData as $m) {
            Menu::firstOrCreate(
                ['code' => $m['code']],
                [
                    'outlet_id'   => $outlets[$m['out']]->id,
                    'supplier_id' => $suppliers[$m['sup']]->id,
                    'name'        => $m['name'],
                    'type'        => $m['type'],
                    'price'       => $m['price'],
                    'stock'       => $m['stock'],
                    'description' => $m['description'],
                ]
            );
        }
    }
}
