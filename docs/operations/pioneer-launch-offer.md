# Landing JAKAWI Pionero

`/membresia` muestra la oferta de pre-lanzamiento de COM, sus cinco beneficios y
el precio actual. `ComMembershipOffer` consulta exclusivamente la API Pionero de
COM, con caché de 30 segundos. Falla cerrada si el contrato no es válido o COM
no responde. La oferta anual estándar nunca se presenta como Pionero.

El CTA entrega a COM `oferta=pioneer` junto con el referente original y los UTM
existentes. No crea usuarios ni cobra en CLUB. La cuenta, CobraFácil, membresía,
regalo posterior, insignia y condiciones comerciales se cumplen en COM. La landing
explica 30% directo y hasta 50% Partners; no cambia el motor ni activa reglas de
comisiones. El webinar y los leads permanecen en su flujo existente.

Preparación: scripts de build y empaquetado existentes. Despliegue específico:
`scripts/release-pioneer-offer.py prepare|deploy|verify|promote`. Requiere que COM
ya publique la oferta Pionero y exige pruebas y revisión visual. Mantiene Compose,
BD, atribución y assets históricos. Rollback independiente:
`python3 scripts/release-pioneer-offer.py rollback`. Restaura el SHA operativo y
el manifest anterior; no restaura BD. Evidencia privada en
`/srv/workspaces/jakawi/club/pioneer-launch-evidence`.
