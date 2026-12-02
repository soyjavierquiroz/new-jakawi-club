<x-mail::message :preheader="$introLines[0] ?? $greeting ?? 'Una comunicación de JAKAWI'">
# {{ match ($actionText ?? '') { 'RESTABLECER MI CONTRASEÑA' => 'Recupera el acceso a JAKAWI', 'VERIFICAR MI CORREO' => 'Confirma tu correo electrónico', default => $greeting ?: 'Hola' } }}

@foreach ($introLines as $line)
{{ $line }}

@endforeach
@isset($actionText)
<x-mail::button :url="$actionUrl">{{ $actionText }}</x-mail::button>
@endisset
@foreach ($outroLines as $line)
{{ $line }}

@endforeach
{{ $salutation ?: 'Equipo JAKAWI' }}

@isset($actionText)
<x-slot:subcopy>
Si el botón no funciona, copia y abre este enlace en tu navegador:
<span class="break-all">[{{ $displayableActionUrl }}]({{ $actionUrl }})</span>
</x-slot:subcopy>
@endisset
</x-mail::message>
