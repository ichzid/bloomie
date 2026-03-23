<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PaymentAccountRequest;
use App\Models\PaymentAccount;
use Illuminate\Http\RedirectResponse;

class PaymentAccountController extends Controller
{
    public function store(PaymentAccountRequest $request): RedirectResponse
    {
        $payload = $request->validated();

        PaymentAccount::query()->create([
            'bank_name' => $payload['bank_name'],
            'account_number' => $payload['account_number'],
            'account_name' => $payload['account_name'],
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $payload['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Rekening pembayaran berhasil ditambahkan.');
    }

    public function update(PaymentAccountRequest $request, int $id): RedirectResponse
    {
        $account = PaymentAccount::query()->findOrFail($id);
        $payload = $request->validated();

        $account->update([
            'bank_name' => $payload['bank_name'],
            'account_number' => $payload['account_number'],
            'account_name' => $payload['account_name'],
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $payload['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Rekening pembayaran berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $account = PaymentAccount::query()->findOrFail($id);
        $account->delete();

        return back()->with('success', 'Rekening pembayaran berhasil dihapus.');
    }
}
