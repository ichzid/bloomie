<?php

namespace App\Support;

use App\Models\Order;
use App\Models\PaymentAccount;
use App\Models\SiteSetting;

class OrderWhatsappUrlGenerator
{
    public function generate(Order $order): string
    {
        $number = preg_replace('/\D+/', '', SiteSetting::value('shop.whatsapp_number', '6281234567890'));
        $message = urlencode($this->message($order));

        return "https://wa.me/{$number}?text={$message}";
    }

    public function message(Order $order): string
    {
        $paymentAccount = $this->resolvePaymentAccount($order);
        $buyerName = $order->user?->name ?: $order->recipient_name;
        $shopName = SiteSetting::value('shop.name', 'Bloome');

        $items = $order->items
            ->map(function ($item): string {
                $variantParts = array_filter([$item->variant_size, $item->variant_color]);
                $variantLabel = $variantParts ? ' (' . implode(' / ', $variantParts) . ')' : '';

                return sprintf(
                    '- %s%s x %d = %s',
                    $item->product?->name ?? 'Produk',
                    $variantLabel,
                    $item->quantity,
                    $this->formatCurrency((float) $item->subtotal),
                );
            })
            ->implode("\n");

        $transferLine = $paymentAccount
            ? sprintf(
                'Saya sudah transfer ke %s a.n %s',
                $paymentAccount->bank_name,
                $paymentAccount->account_name,
            )
            : 'Saya sudah melakukan transfer pembayaran';

        return trim(implode("\n", [
            "Halo {$shopName}!",
            'Saya ingin konfirmasi pembayaran:',
            '',
            "No. Order: #{$order->order_number}",
            "Nama: {$buyerName}",
            'Total: ' . $this->formatCurrency((float) $order->total),
            '',
            'Item:',
            $items,
            '',
            $transferLine,
            'Mohon dikonfirmasi. Terima kasih!',
        ]));
    }

    private function resolvePaymentAccount(Order $order): ?PaymentAccount
    {
        $paymentMethod = $order->payment_method?->value;

        if (! $paymentMethod) {
            return null;
        }

        return PaymentAccount::query()
            ->active()
            ->ordered()
            ->get()
            ->first(function (PaymentAccount $account) use ($paymentMethod): bool {
                $normalized = strtolower(trim($account->bank_name));

                return $normalized === $paymentMethod || str_contains($normalized, $paymentMethod);
            });
    }

    private function formatCurrency(float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
