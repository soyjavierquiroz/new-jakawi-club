<?php
require '/var/www/html/vendor/autoload.php';
$app=require '/var/www/html/bootstrap/app.php';$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (!$app->environment('testing')) throw new RuntimeException('Testing environment required');
use Illuminate\Support\Facades\{Cache,Http};
use App\Services\ComMembershipOffer;
Http::preventStrayRequests();
Http::fake(['jakawi.com/api/membresia/oferta/pionero'=>Http::response(['amount'=>'125.50','currency'=>'BOB','duration_months'=>15,'enabled'=>true,'eligible_product_count'=>112])]);
$offer=app(ComMembershipOffer::class)->current();
if ($offer['amount']!=='125.50'||$offer['duration_months']!==15||$offer['eligible_product_count']!==112||!$offer['enabled']) throw new RuntimeException('COM projection failed');
Cache::flush();Http::swap(new Illuminate\Http\Client\Factory);Http::preventStrayRequests();Http::fake(['*'=>Http::response(['amount'=>'100.00','currency'=>'BOB','duration_months'=>12])]);
if (app(ComMembershipOffer::class)->current()!==null) throw new RuntimeException('Annual offer must not be presented as Pionero');
Cache::flush();Http::swap(new Illuminate\Http\Client\Factory);Http::preventStrayRequests();Http::fake(['*'=>Http::response([],503)]);
if (app(ComMembershipOffer::class)->current()!==null) throw new RuntimeException('Unavailable offer must fail closed');
echo "PASS: COM configurable price, Pionero duration, 112-product projection, standard rejected, outage closed.\n";
