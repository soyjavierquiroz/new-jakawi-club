<?php
// Direct MailChannel + array transport: no queue, database or outbound email.
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
config(['mail.default'=>'array', 'mail.mailers.array'=>['transport'=>'array'], 'mail.from.address'=>'info@jakawi.com', 'mail.from.name'=>'JAKAWI']);
$project = str_contains(config('app.url'), '.club') ? 'CLUB' : 'COM';
$user = new App\Models\User;
$user->forceFill(['id'=>4321,'name'=>'Ana Prueba','email'=>'email-brand@qa.invalid']);
$link = config('app.url').'/prueba?token=controlado&expires=1234567890&signature='.str_repeat('a',64);
$cases = $project === 'COM' ? [
 'pedido'=>[new App\Notifications\DigitalOrderStatus('Producto de prueba','TEST-100','Bs 100',$link,'order',true), '¡Tu pedido está registrado!', 'VER MI PEDIDO'],
 'pago'=>[new App\Notifications\PurchaseAccessReady($link,'Producto de prueba',false), '¡Pago confirmado!', 'DISFRUTAR MI COMPRA'],
 'pionero'=>[new App\Notifications\PurchaseAccessReady($link,'Membresía JAKAWI PIONERO',true), '¡Bienvenido a JAKAWI PIONERO!', 'ELEGIR MI REGALO DIGITAL'],
 'membresia'=>[new App\Notifications\MembershipBankActivated('TEST-100'), '¡Tu membresía está activa!', 'DISFRUTAR MI MEMBRESÍA'],
 'cuenta'=>[new App\Notifications\SecureAccountAccess('token-controlado'), 'Asegura tu acceso', 'ASEGURA TU ACCESO A JAKAWI'],
 'recuperacion'=>[new Illuminate\Auth\Notifications\ResetPassword('token-controlado'), 'Recupera el acceso a JAKAWI', 'RESTABLECER MI CONTRASEÑA'],
 'verificacion'=>[new Illuminate\Auth\Notifications\VerifyEmail, 'Confirma tu correo electrónico', 'VERIFICAR MI CORREO'],
] : [
 'activacion'=>[new App\Notifications\ActivateAccount('token-controlado',true), '¡Qué alegría darte la bienvenida!', 'ACTIVAR MI CUENTA'],
 'verificacion'=>[new App\Notifications\ConfirmIdentityEmail('token-controlado'), 'Confirma tu correo', 'VERIFICAR MI CORREO'],
 'recuperacion'=>[new Illuminate\Auth\Notifications\ResetPassword('token-controlado'), 'Recupera el acceso a JAKAWI', 'RESTABLECER MI CONTRASEÑA'],
];
function check($condition, string $message): void { if (!$condition) { throw new RuntimeException($message); } }
$result=[];
foreach ($cases as $name => [$notification,$heading,$cta]) {
 $message=$notification->toMail($user);
 $expected=$message->actionUrl ?? $message->viewData['activationUrl'];
 $sent=$app->make(Illuminate\Notifications\Channels\MailChannel::class)->send($user,$notification);
 $email=$sent->getOriginalMessage(); $html=$email->getHtmlBody(); $text=$email->getTextBody();
 check(str_contains($html,$heading) || str_contains($email->getSubject(),$heading), "$name: Spanish heading");
 check(str_contains($html,$cta), "$name: CTA");
 check(str_contains($html,'/email-assets/jakawi-logo.png') && str_contains($html,'alt="JAKAWI"'), "$name: official logo");
 check(str_contains($html,'#ff5a4f') && str_contains($html,'#fff8f2') && str_contains($html,'lang="es"'), "$name: brand");
 check($text && str_contains($text,'Vive más. Gasta menos.'), "$name: plain alternative");
 check(str_contains(html_entity_decode($html,ENT_QUOTES,'UTF-8'),$expected) && str_contains($text,$expected), "$name: original URL in both parts");
 check($email->getTo()[0]->getAddress()==='email-brand@qa.invalid', "$name: controlled recipient");
 check(!preg_match('/Regards|If you.re having trouble|Hello!|All rights reserved|Reset Password|Verify Email Address/', $html.' '.$text.' '.$email->getSubject()), "$name: no English defaults");
 check(str_contains($email->toString(),'multipart/alternative'), "$name: multipart MIME");
 if ($name==='pedido') check(!str_contains($html,'¡Pago confirmado!'), 'Pending never announces payment');
 if ($project==='CLUB' && $name==='activacion') check(str_contains($expected,'continue=membership'), 'Activation continuation unchanged');
 if (in_array($name,['pedido','pago','pionero'])) check($expected===$link, 'Provided operation URL unchanged');
 if (getenv('EMAIL_RENDER_DIR')) { file_put_contents(getenv('EMAIL_RENDER_DIR').'/'.strtolower($project).'-'.$name.'.html',$html); }
 $result[$name]=['html'=>true,'text'=>true,'url_preserved'=>true,'spanish'=>true];
}
echo json_encode(['project'=>$project,'result'=>'PASS','cases'=>$result,'transport'=>'array','database'=>'not used'],JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE)."\n";
