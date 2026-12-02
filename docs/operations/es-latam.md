# Español latinoamericano

Idioma y fallback de Laravel: es. Catálogos completos de validación, autenticación,
recuperación y paginación en app/lang/es. Textos de acceso, administración,
comisiones y páginas de campaña alineados con el glosario JAKAWI.

Los valores internos de estados, rutas, UUID y contratos permanecen intactos.
La presentación monetaria y de fechas conserva es-BO y America/La_Paz.

Validación: scripts/spanish-check.php sin base de datos, tres correos mediante
transporte array, TypeScript, compilación y navegador móvil/escritorio.

Rollback independiente: python3 /srv/workspaces/jakawi/es-latam-evidence/release-club.py rollback
Restaura código y manifiesto anteriores; no restaura datos ni contactos.
