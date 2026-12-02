<?php

namespace App\Services;

use Illuminate\Support\Facades\{Cache, Http};

/** Marketing projection only. Price and accepted terms always belong to COM. */
class ComMembershipOffer
{
    public function current(): ?array
    {
        try {
            return Cache::remember('com-membership-pioneer-offer', 30, function () {
                $response = Http::connectTimeout(2)->timeout(4)->acceptJson()->get('https://jakawi.com/api/membresia/oferta/pionero');
                $data = $response->json();
                if (!$response->successful() || !is_array($data) || ($data['currency'] ?? null) !== 'BOB'
                    || ($data['duration_months'] ?? null) !== 15 || !is_string($data['amount'] ?? null)
                    || !preg_match('/^\d+\.\d{2}$/D', $data['amount'])) throw new \RuntimeException('Offer unavailable');
                return ['amount' => $data['amount'], 'currency' => 'BOB', 'duration_months' => 15, 'enabled' => ($data['enabled'] ?? false) === true, 'eligible_product_count' => (int) ($data['eligible_product_count'] ?? 0)];
            });
        } catch (\Throwable) { return null; }
    }
}
