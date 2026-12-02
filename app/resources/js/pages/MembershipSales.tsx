import { Head } from '@inertiajs/react';
import { Footer, Header } from '../components/UI';
import PioneerOffer, { type PioneerData } from '../components/pioneer-offer';
import type { Landing } from '../types';
export default function MembershipSales({ landing, membership_offer, membership_checkout_url }: { landing: Landing; membership_offer: PioneerData | null; membership_checkout_url: string }) {
    return <><Head title="HAZTE JAKAWI PIONERO"><meta head-key="description" name="description" content={`15 meses de beneficios + un producto digital de regalo + ventajas exclusivas${membership_offer ? ` por Bs ${Number(membership_offer.amount)}` : ''}. Un solo pago anticipado.`} />{landing.social && <link head-key="canonical" rel="canonical" href={landing.social.canonical} />}</Head><Header capture />{landing.preview && <p className="message text-center">Vista previa del borrador · compra deshabilitada</p>}<PioneerOffer offer={membership_offer} href={membership_checkout_url} preview={landing.preview} /><Footer capture /></>;
}
