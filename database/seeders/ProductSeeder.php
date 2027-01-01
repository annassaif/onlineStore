<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed the products table with some sample products.
     *
     * @return void
     */
    public function run()
    {
        $products = [
            [
                'name' => 'Nintendo Switch',
                'description' => 'Konsol game hybrid dari Nintendo. Bisa dipakai di TV (docked mode) atau dibawa bepergian sebagai konsol genggam (handheld mode). Cocok untuk main sendiri maupun bersama teman dengan Joy-Con yang bisa dilepas.',
                'image' => 'nintendo-switch.jpg',
                'price' => 4799000,
            ],
            [
                'name' => 'Google Pixel 7',
                'description' => 'Smartphone flagship dari Google dengan chip Google Tensor G2, kamera andalan dengan kemampuan komputasional fotografi, serta pengalaman Android murni yang mendapat update terbaru lebih cepat.',
                'image' => 'google-pixel-7.jpg',
                'price' => 9999000,
            ],
            [
                'name' => 'RTX 5090',
                'description' => 'Kartu grafis kelas atas untuk gaming dan rendering berat, menawarkan performa tertinggi di kelasnya untuk 4K gaming, ray tracing, serta workload AI/produktivitas.',
                'image' => 'rtx-5090.png',
                'price' => 32999000,
            ],
        ];

        foreach ($products as $productData) {
            $product = new Product();
            $product->setName($productData['name']);
            $product->setDescription($productData['description']);
            $product->setImage($productData['image']);
            $product->setPrice($productData['price']);
            $product->save();
        }
    }
}
