<x-mail::message preheader="Tu cuenta JAKAWI te está esperando.">
# ¡Qué alegría darte la bienvenida!

Tu cuenta JAKAWI te está esperando. Elige tu contraseña y empieza a disfrutar de tu espacio.

Puedes activarla cuando te resulte cómodo. Este enlace es personal y de un solo uso; si pides uno nuevo, usaremos el más reciente.

<x-mail::button :url="$activationUrl">ACTIVAR MI CUENTA</x-mail::button>

Si no solicitaste esta cuenta, puedes ignorar este correo.

¡Nos vemos dentro! El equipo JAKAWI

<x-slot:subcopy>Si el botón no funciona, copia y abre este enlace en tu navegador:
[{{ $activationUrl }}]({{ $activationUrl }})</x-slot:subcopy>
</x-mail::message>
