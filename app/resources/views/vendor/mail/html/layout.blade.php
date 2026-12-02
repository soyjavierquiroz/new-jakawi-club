@props(['preheader' => 'Una comunicación de JAKAWI'])
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="color-scheme" content="light"><title>JAKAWI</title><style>@media only screen and (max-width:620px){.inner-body,.footer{width:100%!important}.content-cell,.header{padding-left:22px!important;padding-right:22px!important}.wrapper{padding:16px 8px!important}h1{font-size:25px!important}.button{max-width:100%!important;box-sizing:border-box!important}}</style>{!! $head ?? '' !!}</head>
<body><div style="display:none!important;font-size:1px;line-height:1px;max-height:0;max-width:0;opacity:0;overflow:hidden;mso-hide:all">{{mb_substr(strip_tags((string)$preheader),0,180)}}</div>
<table class="wrapper" width="100%" cellpadding="0" cellspacing="0" role="presentation"><tr><td align="center">
<!--[if mso]><table role="presentation" width="600" cellpadding="0" cellspacing="0"><tr><td><![endif]-->
<table class="inner-body" align="center" width="600" cellpadding="0" cellspacing="0" role="presentation">{!! $header ?? '' !!}<tr><td class="content-cell">{!! Illuminate\Mail\Markdown::parse($slot) !!}{!! $subcopy ?? '' !!}</td></tr></table>
{!! $footer ?? '' !!}
<!--[if mso]></td></tr></table><![endif]-->
</td></tr></table></body></html>
