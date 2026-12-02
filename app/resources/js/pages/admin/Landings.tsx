import AdminLayout from '../../components/admin/AdminLayout';
import { Head, Link } from '@inertiajs/react';

import { LandingAiKit } from '../../components/admin/LandingAiKit';
import type { LandingRecord } from '../../types';

export const statusLabel = { draft: 'Borrador', published: 'Publicada', archived: 'Archivada' };

export default function Landings({ landings, home_slug, ai_kit_zip_available = false }: { landings: LandingRecord[]; home_slug: string; ai_kit_zip_available?: boolean }) {
    return <><Head title="Administrar páginas de campaña" /><AdminLayout>
        <div className="mb-8 flex flex-wrap items-end justify-between gap-5"><div><p className="eyebrow">JAKAWI CLUB</p><h1 className="section-title mt-4">Tus landings</h1><p className="mt-4 text-text-secondary">Crea un borrador, revísalo y publica cuando esté listo.</p></div><Link className="btn btn-primary" href="/admin/landings/crear">Crear página de campaña</Link></div>
        <LandingAiKit zipAvailable={ai_kit_zip_available} />
        <nav aria-label="Administración" className="mb-8 flex flex-wrap gap-3"><Link className="btn btn-secondary" href="/admin/ofertas-comerciales">OFERTAS COMERCIALES</Link><Link className="btn btn-secondary" href="/admin/conversiones-com">CONVERSIONES COM</Link></nav>
        <div className="grid gap-4 md:grid-cols-2">{landings.map(landing => <article className="feature-card" key={landing.id}>
            <div className="flex flex-wrap items-center gap-3"><span className="eyebrow">{statusLabel[landing.status]}</span>{landing.slug === home_slug && <span className="message text-xs font-bold">PORTADA PRINCIPAL</span>}</div>
            <h2 className="mt-4 text-xl font-bold">{landing.title}</h2><p className="mt-3 break-all text-sm text-text-secondary">{landing.slug === home_slug ? '/ · ' : ''}/{landing.slug}</p><p className="mt-2 text-sm">Campaña: {landing.campaign || 'Sin asignar'}</p>
            <div className="mt-6 flex flex-wrap gap-3"><Link className="btn btn-secondary" href={`/admin/landings/${landing.id}/editar`}>Editar</Link>{landing.status === 'published' && <a className="btn btn-secondary" href={`/${landing.slug}`} target="_blank" rel="noreferrer">Ver pública</a>}</div>
        </article>)}</div>
    </AdminLayout></>;
}
