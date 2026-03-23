<?php

namespace Database\Seeders;

use App\Models\PaymentAccount;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'shop.name',
                'value' => 'Bloome',
                'group' => 'shop',
                'description' => 'Nama toko yang tampil di storefront dan pesan order.',
            ],
            [
                'key' => 'shop.tagline',
                'value' => 'Flower Atelier',
                'group' => 'shop',
                'description' => 'Tagline singkat toko.',
            ],
            [
                'key' => 'shop.whatsapp_number',
                'value' => '6281234567890',
                'group' => 'shop',
                'description' => 'Nomor WhatsApp toko untuk konfirmasi order.',
            ],
            [
                'key' => 'shop.address',
                'value' => 'Jakarta, Indonesia',
                'group' => 'shop',
                'description' => 'Alamat toko atau workshop.',
            ],
            [
                'key' => 'shop.instagram',
                'value' => 'https://instagram.com/bloome',
                'group' => 'shop',
                'description' => 'Link atau username Instagram.',
            ],
            [
                'key' => 'shop.facebook',
                'value' => 'https://facebook.com/bloome',
                'group' => 'shop',
                'description' => 'Link Facebook page toko.',
            ],
        ];

        foreach ($settings as $setting) {
            SiteSetting::query()->updateOrCreate(
                ['key' => $setting['key']],
                $setting,
            );
        }

        $accounts = [
            [
                'bank_name' => 'BCA',
                'account_number' => '1234567890',
                'account_name' => 'PT Bloome Florist',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'bank_name' => 'Mandiri',
                'account_number' => '9876543210',
                'account_name' => 'PT Bloome Florist',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'bank_name' => 'DANA',
                'account_number' => '081234567890',
                'account_name' => 'Bloome',
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($accounts as $account) {
            PaymentAccount::query()->updateOrCreate(
                [
                    'bank_name' => $account['bank_name'],
                    'account_number' => $account['account_number'],
                ],
                $account,
            );
        }
    }
}
