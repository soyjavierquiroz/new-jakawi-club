<x-mail::layout>
<x-slot:header>JAKAWI</x-slot:header>
{{ $slot }}
@isset($subcopy)
<x-slot:subcopy>{{ $subcopy }}</x-slot:subcopy>
@endisset
<x-slot:footer>
JAKAWI
Vive más. Gasta menos.
{{config('app.url')}}
</x-slot:footer>
</x-mail::layout>
