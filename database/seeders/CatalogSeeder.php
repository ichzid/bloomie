<?php

namespace Database\Seeders;

use App\Enums\ProductBadge;
use App\Enums\ProductVariantType;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect([
            [
                'name' => 'Bucket Bunga Segar',
                'description' => 'Rangkaian bunga segar untuk momen romantis, ucapan selamat, dan hadiah spesial.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Hampers',
                'description' => 'Paket hadiah premium yang memadukan bunga, snack, dan item personal.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Parcel',
                'description' => 'Parcel elegan untuk hari raya, corporate gifting, atau ucapan terima kasih.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Custom Gift',
                'description' => 'Gift box dan rangkaian fleksibel yang bisa disesuaikan tema dan isi hadiahnya.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Dekorasi Wedding',
                'description' => 'Kebutuhan dekorasi bunga untuk akad, resepsi, bridal bouquet, dan pelaminan.',
                'sort_order' => 5,
            ],
        ])->mapWithKeys(function (array $category): array {
            $slug = Str::slug($category['name']);

            $record = Category::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'image' => null,
                    'is_active' => true,
                    'sort_order' => $category['sort_order'],
                ]
            );

            return [$record->name => $record];
        });

        $products = [
            [
                'category' => 'Bucket Bunga Segar',
                'name' => 'Rose Whisper Bouquet',
                'description' => 'Bouquet mawar pastel dengan sentuhan eucalyptus untuk hadiah romantis yang lembut.',
                'price' => 325000,
                'stock' => 20,
                'weight' => 600,
                'is_featured' => true,
                'badge' => ProductBadge::Terlaris,
                'variants' => [
                    ['type' => ProductVariantType::Size, 'value' => 'Small', 'price_modifier' => 0, 'stock' => 10],
                    ['type' => ProductVariantType::Size, 'value' => 'Large', 'price_modifier' => 85000, 'stock' => 10],
                    ['type' => ProductVariantType::Color, 'value' => 'Pink', 'price_modifier' => 0, 'stock' => 12],
                    ['type' => ProductVariantType::Color, 'value' => 'White', 'price_modifier' => 15000, 'stock' => 8],
                ],
            ],
            [
                'category' => 'Bucket Bunga Segar',
                'name' => 'Sunset Tulip Bloom',
                'description' => 'Perpaduan tulip oranye dan peach yang hangat untuk ucapan selamat dan anniversary.',
                'price' => 415000,
                'stock' => 12,
                'weight' => 750,
                'is_featured' => true,
                'badge' => ProductBadge::Premium,
                'variants' => [
                    ['type' => ProductVariantType::Size, 'value' => 'Medium', 'price_modifier' => 0, 'stock' => 7],
                    ['type' => ProductVariantType::Size, 'value' => 'Large', 'price_modifier' => 95000, 'stock' => 5],
                ],
            ],
            [
                'category' => 'Hampers',
                'name' => 'Sweet Serenity Hampers',
                'description' => 'Hampers bunga, artisan cookies, dan scented candle untuk hadiah yang manis dan elegan.',
                'price' => 485000,
                'stock' => 15,
                'weight' => 1200,
                'is_featured' => true,
                'badge' => ProductBadge::Hits,
                'variants' => [
                    ['type' => ProductVariantType::Color, 'value' => 'Cream', 'price_modifier' => 0, 'stock' => 8],
                    ['type' => ProductVariantType::Color, 'value' => 'Rose', 'price_modifier' => 25000, 'stock' => 7],
                ],
            ],
            [
                'category' => 'Parcel',
                'name' => 'Festive Gratitude Parcel',
                'description' => 'Parcel premium berisi bunga kering, teh artisan, dan cookies untuk hadiah corporate.',
                'price' => 575000,
                'stock' => 10,
                'weight' => 1800,
                'is_featured' => false,
                'badge' => ProductBadge::Eksklusif,
                'variants' => [],
            ],
            [
                'category' => 'Custom Gift',
                'name' => 'Personal Touch Gift Box',
                'description' => 'Gift box fleksibel untuk kejutan ulang tahun dengan bunga, foto, dan pesan personal.',
                'price' => 295000,
                'stock' => 18,
                'weight' => 900,
                'is_featured' => true,
                'badge' => ProductBadge::Unik,
                'variants' => [
                    ['type' => ProductVariantType::Size, 'value' => 'Standard', 'price_modifier' => 0, 'stock' => 10],
                    ['type' => ProductVariantType::Size, 'value' => 'Deluxe', 'price_modifier' => 110000, 'stock' => 8],
                ],
            ],
            [
                'category' => 'Dekorasi Wedding',
                'name' => 'Blush Aisle Arrangement',
                'description' => 'Rangkaian bunga lorong pernikahan dengan nuansa blush dan ivory yang anggun.',
                'price' => 1850000,
                'stock' => 6,
                'weight' => 5000,
                'is_featured' => false,
                'badge' => ProductBadge::Populer,
                'variants' => [
                    ['type' => ProductVariantType::Color, 'value' => 'Blush', 'price_modifier' => 0, 'stock' => 3],
                    ['type' => ProductVariantType::Color, 'value' => 'White Sage', 'price_modifier' => 175000, 'stock' => 3],
                ],
            ],
            [
                'category' => 'Dekorasi Wedding',
                'name' => 'Ivory Bridal Bouquet',
                'description' => 'Bouquet pengantin bernuansa ivory dengan aksen pearl untuk momen sakral.',
                'price' => 650000,
                'stock' => 9,
                'weight' => 850,
                'is_featured' => true,
                'badge' => ProductBadge::Premium,
                'variants' => [
                    ['type' => ProductVariantType::Size, 'value' => 'Classic', 'price_modifier' => 0, 'stock' => 5],
                    ['type' => ProductVariantType::Size, 'value' => 'Lush', 'price_modifier' => 150000, 'stock' => 4],
                ],
            ],
            [
                'category' => 'Parcel',
                'name' => 'Bloom Celebration Basket',
                'description' => 'Basket bunga dan buah premium untuk ucapan grand opening atau perayaan keluarga.',
                'price' => 735000,
                'stock' => 11,
                'weight' => 2200,
                'is_featured' => false,
                'badge' => ProductBadge::Terlaris,
                'variants' => [],
            ],
        ];

        foreach ($products as $productData) {
            $product = Product::updateOrCreate(
                ['slug' => Str::slug($productData['name'])],
                [
                    'category_id' => $categories[$productData['category']]->id,
                    'name' => $productData['name'],
                    'description' => $productData['description'],
                    'price' => $productData['price'],
                    'stock' => $productData['stock'],
                    'weight' => $productData['weight'],
                    'is_active' => true,
                    'is_featured' => $productData['is_featured'],
                    'badge' => $productData['badge'],
                ]
            );

            foreach ($productData['variants'] as $variant) {
                $product->variants()->updateOrCreate(
                    [
                        'type' => $variant['type'],
                        'value' => $variant['value'],
                    ],
                    [
                        'price_modifier' => $variant['price_modifier'],
                        'stock' => $variant['stock'],
                    ]
                );
            }
        }
    }
}
