<?php

namespace App\Http\Controllers;

use App\Services\ReferralAttribution;
use App\Models\MarketingLanding;
use App\Support\LaunchSettings;
use App\Support\LandingContent;
use App\Support\LandingSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class WelcomeController extends Controller
{
    public function __invoke(Request $request, ReferralAttribution $referrals): Response
    {
        $landing = MarketingLanding::where('slug', config('jakawi.home_landing_slug'))->firstOrFail();
        abort_unless($landing->isPublic(), 404);
        return $this->render($request, $referrals, $landing);
    }

    public function show(Request $request, ReferralAttribution $referrals, string $slug): Response
    {
        abort_unless(LandingSlug::allowed($slug), 404);
        $landing = MarketingLanding::where('slug', $slug)->firstOrFail();
        abort_unless($landing->isPublic(), 404);
        return $this->render($request, $referrals, $landing);
    }

    public function legacy(Request $request, string $slug): RedirectResponse
    {
        abort_unless(LandingSlug::allowed($slug), 404);
        $landing = MarketingLanding::where('slug', $slug)->firstOrFail();
        abort_unless($landing->isPublic(), 404);
        $query = $request->getQueryString();
        return redirect('/'.$slug.($query ? '?'.$query : ''), 301);
    }

    public function preview(Request $request, ReferralAttribution $referrals, MarketingLanding $landing): Response
    {
        return $this->render($request, $referrals, $landing, true);
    }

    private function render(Request $request, ReferralAttribution $referrals, MarketingLanding $landing, bool $preview = false): Response
    {
        $utmKey = ($request->route('page') === 'webinar' ? 'webinar_registration_utms.' : 'registration_utms.').$landing->id;
        if (!$preview && !$request->session()->has($utmKey)) {
            $utms = [];
            foreach (['utm_source','utm_medium','utm_campaign','utm_content','utm_term'] as $key) {
                $value = $request->query($key);
                if (is_string($value) && trim($value) !== '') {
                    $utms[$key] = mb_substr(preg_replace('/[\x00-\x1f<>]/u', '', trim($value)) ?? '', 0, 200);
                }
            }
            if ($utms) $request->session()->put($utmKey, $utms);
        }
        if (!$preview) {
            $code = $request->query('ref', $request->query('club_ref'));
            if (is_string($code)) $referrals->capture($request, $code);
        }
        $content = LandingContent::withPresentation($preview ? $landing->configuration : $landing->published_configuration);
        $launch = LaunchSettings::publicData();
        $launch['video_url'] = $content['video']['youtube_url'];
        $launch['video_poster'] = $content['video']['poster'];
        // Group destinations belong to the receipt-protected confirmation only.
        $launch['whatsapp_url'] = null;
        unset($content['whatsapp_group'], $content['confirmation_whatsapp_group']);
        if ($preview) {
            $launch['registration_open'] = false;
        }
        $membershipOffer = $landing->slug === 'membresia' ? app(\App\Services\ComMembershipOffer::class)->current() : null;
        $social = \App\Support\LandingSeo::forLanding($landing, $preview);
        if ($landing->slug === 'membresia') {
            $social['name'] = 'HAZTE JAKAWI PIONERO';
            $social['short_description'] = '15 meses de beneficios + un producto digital de regalo + ventajas exclusivas'.($membershipOffer ? ' por Bs '.number_format((float) $membershipOffer['amount'], 2, ',', '.') : '').'. Un solo pago anticipado.';
        }
        if ($request->is('ads/*')) $social['robots'] = 'noindex, nofollow';
        return Inertia::render($landing->slug === 'membresia' ? 'MembershipSales' : 'Welcome', [
            'launch' => $launch,
            'landing' => ['id' => $landing->id, 'slug' => $landing->slug, 'content' => $content, 'preview' => $preview, 'revision' => $landing->revision, 'social' => $social, 'opportunity_image_url' => app(\App\Services\MediaUrl::class)->url($content['webinar']['opportunity']['image']['asset_id'] ?? null, 'opportunity')],
            'referral_code' => $preview ? null : $referrals->current($request)?->referral_code,
            'membership_offer' => $membershipOffer,
            'membership_checkout_url' => $landing->slug === 'membresia' ? app(\App\Services\ComMembershipHandoff::class)->url($request) : null,
            'commercial_image_url' => $landing->slug === 'membresia' ? app(\App\Services\MediaUrl::class)->url($content['commercial']['image'] ?? null, 'card') : null,
            'referral_preference' => $request->cookie('jakawi_referral_consent'),
        ])->withViewData(['landingSocial' => $social]);
    }
}
