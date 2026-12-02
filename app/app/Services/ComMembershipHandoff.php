<?php

namespace App\Services;

use App\Models\{MarketingLanding, User};
use Illuminate\Http\Request;

class ComMembershipHandoff
{
    public function url(Request $request): string
    {
        $referrals = app(ReferralAttribution::class);
        $code = $request->query('club_ref', $request->query('ref'));
        if (is_string($code)) $referrals->capture($request, $code);
        $original = $request->user()?->referred_by_id ? User::find($request->user()->referred_by_id)?->referral_code : null;
        $ref = $original ?? $referrals->current($request)?->referral_code;
        $landing = MarketingLanding::where('slug', 'membresia')->first();
        $query = ['oferta' => 'pioneer', 'source' => 'club', 'campaign' => $landing?->published_campaign, 'club_ref' => $ref];
        $saved = $request->session()->get('registration_utms.'.$landing?->id, []);
        foreach (['utm_source','utm_medium','utm_campaign','utm_content','utm_term'] as $key) {
            $value = $saved[$key] ?? $request->query($key);
            if (is_string($value) && trim($value) !== '') $query[$key] = mb_substr(strip_tags($value), 0, 200);
        }
        if ($provider = $request->session()->get('ads_provider')) {
            $query['utm_source'] ??= $provider;
            $query['utm_medium'] ??= 'paid_social';
        }
        $origin = $request->session()->get('com_origin');
        if (is_string($origin)) $query['com_origin'] = $origin;
        return 'https://jakawi.com/membresia/checkout?'.http_build_query(array_filter($query, fn ($v) => $v !== null && $v !== ''));
    }
}
