@props(['preheader' => 'Una comunicación de JAKAWI'])
<x-mail::layout :preheader="$preheader">
<x-slot:header>
<x-mail::header :url="config('app.url')">JAKAWI</x-mail::header>
</x-slot:header>
{!! $slot !!}
@isset($subcopy)
<x-slot:subcopy>
<x-mail::subcopy>{!! $subcopy !!}</x-mail::subcopy>
</x-slot:subcopy>
@endisset
<x-slot:footer>
<x-mail::footer>JAKAWI<br>Vive más. Gasta menos.<br><a href="{{config('app.url')}}">{{parse_url(config('app.url'), PHP_URL_HOST)}}</a></x-mail::footer>
</x-slot:footer>
</x-mail::layout>
