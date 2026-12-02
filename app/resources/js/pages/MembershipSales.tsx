import { Head } from '@inertiajs/react';
import { Footer, Header } from '../components/UI';
import { LandingVideo } from '../components/media/jakawi-vsl-player';
import type { Landing, Launch } from '../types';
const includes = [
    ['01', 'Más para ti, por menos.', 'Precios de miembro en productos digitales seleccionados. Elige lo que te interesa y compara el precio público con el tuyo.'],
    ['02', 'Tu ciudad tiene más para darte.', 'Beneficios de partners para salir, compartir y disfrutar. Consulta los locales, horarios y condiciones de cada propuesta.'],
    ['03', 'Haz espacio para nuevos planes.', 'Accede a las experiencias que requieren membresía. Cada una conserva su precio, sus fechas y sus cupos.'],
];
const questions = [
    ['¿Qué estoy pagando?', 'Un solo pago por 12 meses calendario de membresía estándar desde la confirmación. El precio anual se muestra antes de generar tu orden.'],
    ['¿Necesito una cuenta antes de comprar?', 'No. Puedes comprar con tu nombre y correo. Si ya tienes JAKAWI, usa ese mismo correo. Tras el pago te enviamos el acceso a tu cuenta gratuita.'],
    ['¿Todo está incluido en el precio?', 'La membresía habilita beneficios y precios especiales. Los productos y experiencias pueden tener un coste adicional. Revisa siempre disponibilidad, cupos y condiciones; comprar la membresía no realiza reservas ni inscripciones.'],
    ['¿También puedo participar en retos?', 'Depende de cada convocatoria: algunos permiten participar con cuenta gratuita y otros requieren membresía para participar o recibir el premio. No se garantiza un premio ni disponibilidad permanente.'],
    ['¿Esta compra me convierte en Pionero?', 'No. Esta es la oferta anual estándar. Los miembros Pionero existentes conservan sus condiciones particulares y su vigencia vinculada al lanzamiento oficial.'],
];

export default function MembershipSales({ landing, launch, membership_offer, membership_checkout_url }: { landing: Landing; launch: Launch; referral_code: string | null; commercial_image_url: string | null; membership_offer: { amount: string; duration_months: number } | null; membership_checkout_url: string }) {
    const c = landing.content;
    const href = membership_checkout_url;
    const price = membership_offer ? `Bs ${new Intl.NumberFormat('es-BO', { maximumFractionDigits: 2 }).format(Number(membership_offer.amount))}` : 'Consulta el precio vigente';
    return <><Head title="Membresía anual JAKAWI CLUB">
        <meta head-key="description" name="description" content="Precios de miembro en productos digitales, beneficios de partners y nuevas experiencias. Un solo pago por 12 meses de JAKAWI CLUB." />
        {landing.social && <link head-key="canonical" rel="canonical" href={landing.social.canonical} />}
        {landing.social && Object.entries({ 'og:type': 'website', 'og:title': 'Membresía anual JAKAWI CLUB', 'og:description': 'Que tus próximos planes te den más. Descubre los beneficios de ser miembro.', 'og:url': landing.social.canonical, 'og:site_name': landing.social.site_name, ...(landing.social.image_url ? { 'og:image': landing.social.image_url } : {}) }).map(([key, value]) => <meta key={key} head-key={key} property={key} content={value} />)}
    </Head><Header capture />{landing.preview && <p className="message text-center">Vista previa del borrador · compra deshabilitada</p>}
        <main className="membership-sales" data-membership-sales>
            <section className="ms-shell ms-hero">
                <div className="ms-intro"><p className="ms-eyebrow">MEMBRESÍA ANUAL JAKAWI CLUB</p><h1>Que tus próximos planes<br /><em>te den más.</em></h1><p className="ms-lead">Más motivos para salir. Más por descubrir. Precios especiales para eso que quieres aprender y disfrutar.</p><p className="ms-description">Hazte miembro y abre la puerta a los beneficios de JAKAWI, en tu ciudad y en tu mundo digital.</p><a className="ms-explore" href="#que-incluye">Descubre lo que puedes disfrutar ↓</a></div>
                <aside className="ms-offer" aria-label="Oferta anual"><div className="ms-card-top"><span>JAKAWI CLUB</span><span>ANUAL</span></div><p className="ms-card-title">Un año.<br />Más posibilidades.</p><div className="ms-price">{price}<span> / año</span></div><p className="ms-payment">Un solo pago. {membership_offer?.duration_months ?? 12} meses de membresía.</p><ul className="ms-checks"><li>Precios de miembro en productos digitales</li><li>Beneficios de partners</li><li>Experiencias con acceso para miembros</li></ul>
                    <a href={href} onClick={event => { if (landing.preview) event.preventDefault(); }} aria-disabled={landing.preview} className="ms-cta">ACTIVAR MI MEMBRESÍA <span aria-hidden>↗</span></a><p className="ms-card-note">QR CobraFácil · Confirmación automática<br />Compra en JAKAWI.COM sin registro previo</p>
                </aside>
            </section>
            <section id="que-incluye" className="ms-value"><div className="ms-shell"><p className="ms-eyebrow">LO QUE TE ESPERA COMO MIEMBRO</p><h2>Es encontrar más formas<br />de disfrutar lo que te gusta.</h2><div className="ms-includes">{includes.map(([number, title, description]) => <article key={number}><span className="ms-number">{number}</span><h3>{title}</h3><p>{description}</p></article>)}</div><p className="ms-conditions">Tú eliges qué aprovechar. Cada beneficio y experiencia tiene sus propias condiciones, fechas y disponibilidad.</p></div></section>
            <section className="ms-shell ms-how"><div><p className="ms-eyebrow">EMPIEZA SIN COMPLICARTE</p><h2>Elige. Paga. Disfruta.</h2></div><ol><li><strong>Un solo JAKAWI.</strong><p>Tu cuenta gratuita sigue siendo tuya. La membresía suma posibilidades.</p></li><li><strong>Tu QR, tu orden.</strong><p>Paga con CobraFácil. La confirmación llega automáticamente.</p></li><li><strong>Todo en Mi JAKAWI.</strong><p>Consulta tu membresía y continúa con el beneficio o experiencia que elegiste.</p></li></ol></section>

            {c.presentation.show_video && launch.video_url && <section className="ms-shell ms-video"><LandingVideo video={c.video} url={launch.video_url} poster={launch.video_poster} /></section>}
            {!!c.testimonials?.filter(item => item.authorized).length && <section className="ms-shell ms-testimonials"><p className="ms-eyebrow">EXPERIENCIAS COMPARTIDAS</p><h2>Así lo viven nuestros miembros.</h2><div>{c.testimonials.filter(item => item.authorized).map((item, i) => <figure key={i}><blockquote>{item.quote}</blockquote><figcaption>{item.name}</figcaption></figure>)}</div></section>}
            <section className="ms-shell ms-faq"><p className="ms-eyebrow">ANTES DE DAR EL PASO</p><h2>Lo que necesitas saber.</h2>{questions.map(([question, answer]) => <details key={question}><summary>{question}<span aria-hidden>+</span></summary><p>{answer}</p></details>)}</section>
            <section className="ms-shell ms-closing"><p className="ms-eyebrow">TU PRÓXIMO PLAN EMPIEZA AQUÍ</p><h2>Dale más posibilidades a tu año.</h2><p>{price} / año · Un solo pago. {membership_offer?.duration_months ?? 12} meses de membresía.</p><a href={href} onClick={event => { if (landing.preview) event.preventDefault(); }} aria-disabled={landing.preview} className="ms-cta">ACTIVAR MI MEMBRESÍA <span aria-hidden>↗</span></a></section>
        </main><Footer capture /></>;
}
