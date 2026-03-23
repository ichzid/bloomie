<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingUpdateRequest;
use App\Models\PaymentAccount;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    private const SHOP_SETTINGS = [
        'name' => [
            'key' => 'shop.name',
            'group' => 'shop',
            'description' => 'Nama toko yang tampil di storefront dan pesan order.',
            'default' => 'Bloome',
        ],
        'tagline' => [
            'key' => 'shop.tagline',
            'group' => 'shop',
            'description' => 'Tagline singkat toko.',
            'default' => 'Flower Atelier',
        ],
        'whatsapp_number' => [
            'key' => 'shop.whatsapp_number',
            'group' => 'shop',
            'description' => 'Nomor WhatsApp toko untuk konfirmasi order.',
            'default' => '6281234567890',
        ],
        'address' => [
            'key' => 'shop.address',
            'group' => 'shop',
            'description' => 'Alamat toko atau workshop.',
            'default' => '',
        ],
        'instagram' => [
            'key' => 'shop.instagram',
            'group' => 'shop',
            'description' => 'Link atau username Instagram.',
            'default' => '',
        ],
        'facebook' => [
            'key' => 'shop.facebook',
            'group' => 'shop',
            'description' => 'Link Facebook page toko.',
            'default' => '',
        ],
    ];

    public function index(): Response
    {
        return Inertia::render('Admin/Settings/Index', [
            'settings' => [
                'shop' => collect(self::SHOP_SETTINGS)
                    ->mapWithKeys(fn (array $meta, string $field) => [
                        $field => SiteSetting::value($meta['key'], $meta['default']),
                    ]),
            ],
            'settingMeta' => [
                'shop' => self::SHOP_SETTINGS,
            ],
            'paymentAccounts' => PaymentAccount::query()
                ->ordered()
                ->get()
                ->map(fn (PaymentAccount $account) => [
                    'id' => $account->id,
                    'bank_name' => $account->bank_name,
                    'account_number' => $account->account_number,
                    'account_name' => $account->account_name,
                    'is_active' => $account->is_active,
                    'sort_order' => $account->sort_order,
                ])
                ->values(),
        ]);
    }

    public function update(SettingUpdateRequest $request): RedirectResponse
    {
        foreach ($request->validated('shop') as $field => $value) {
            $meta = self::SHOP_SETTINGS[$field] ?? ['key' => 'shop.' . $field, 'group' => 'shop', 'description' => null];

            SiteSetting::query()->updateOrCreate(
                ['key' => $meta['key']],
                [
                    'value' => $value,
                    'group' => $meta['group'],
                    'description' => $meta['description'],
                ],
            );
        }

        return back()->with('success', 'Pengaturan toko berhasil diperbarui.');
    }
}
