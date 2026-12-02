<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (config('app.locale') !== 'es') throw new RuntimeException('El idioma debe ser español.');
$errors = Illuminate\Support\Facades\Validator::make(['email'=>'invalid','password'=>'abcdef','password_confirmation'=>'different'], ['email'=>'email','name'=>'required','password'=>'confirmed'])->errors();
foreach (['email'=>'Ingresa un correo electrónico válido.','name'=>'Este campo es obligatorio.','password'=>'Las contraseñas no coinciden.'] as $key=>$expected) {
    if ($errors->first($key) !== $expected) throw new RuntimeException('Validación: '.$key);
}
$english = require 'vendor/laravel/framework/src/Illuminate/Translation/lang/en/validation.php';
$spanish = require 'lang/es/validation.php';
$missing = array_diff_key($english, $spanish);
if ($missing) throw new RuntimeException('Faltan reglas: '.implode(',', array_keys($missing)));
if (__('pagination.next') !== 'Siguiente »') throw new RuntimeException('Paginación');
echo json_encode(['result'=>'PASS','locale'=>'es','validation_rules'=>count($spanish),'validation_cases'=>3,'pagination'=>true,'database_used'=>false,'emails_sent'=>false], JSON_UNESCAPED_UNICODE).PHP_EOL;
