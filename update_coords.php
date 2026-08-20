<?php
define('FCPATH', __DIR__ . '/public/');
require_once __DIR__ . '/app/Config/Paths.php';
$paths = new Config\Paths();
require_once $paths->systemDirectory . '/bootstrap.php';

$db = \Config\Database::connect();

$coords = [
    'JTN' => ['lat' => '-6.22072231659436', 'lng' => '106.87380758465434', 'name' => 'Jatinegara, Jakarta Timur, DKI Jakarta'],
    'PGG' => ['lat' => '-6.183748431247905', 'lng' => '106.92336302530668', 'name' => 'Penggilingan, Jakarta Timur, DKI Jakarta'],
    'PGB' => ['lat' => '-6.213217293248993', 'lng' => '106.94637443980375', 'name' => 'Pulo Gebang, Jakarta Timur, DKI Jakarta'],
    'RMG' => ['lat' => '-6.19220974706987', 'lng' => '106.89122403403451', 'name' => 'Rawamangun, Jakarta Timur, DKI Jakarta'],
    'PSR' => ['lat' => '-6.3020092776649', 'lng' => '106.86814773879925', 'name' => 'Pasar Rebo, Jakarta Timur, DKI Jakarta'],
    'CWA' => ['lat' => '-6.2612092914915785', 'lng' => '106.87077483879848', 'name' => 'Cawang, Jakarta Timur, DKI Jakarta'],
    'PDK' => ['lat' => '-6.237280797317428', 'lng' => '106.93454406195859', 'name' => 'Pondok Kelapa, Jakarta Timur, DKI Jakarta'],
    'KLD' => ['lat' => '-6.219006106725441', 'lng' => '106.90082656887718', 'name' => 'Klender, Jakarta Timur, DKI Jakarta'],
    'KRG' => ['lat' => '-6.3457411778993675', 'lng' => '106.90569786489361', 'name' => 'Kranggan, Bekasi, Jawa Barat'],
    'GAN' => ['lat' => '-6.3300269520250785', 'lng' => '106.8697118081083', 'name' => 'Gandaria, Jakarta Timur, DKI Jakarta'],
    'RC'  => ['lat' => '-6.22072231659436', 'lng' => '106.87380758465434', 'name' => 'Refurbish Center Area, Jatinegara, Jakarta Timur, DKI Jakarta']
];

foreach ($coords as $code => $data) {
    $db->table('branches')
       ->like('branch_name', $code)
       ->update([
           'address' => $data['name'],
           'latitude' => $data['lat'],
           'longitude' => $data['lng'],
           'google_maps_link' => "https://maps.google.com/maps?q={$data['lat']},{$data['lng']}"
       ]);
    echo "Updated {$code} with lat={$data['lat']}, lng={$data['lng']}\n";
}
unlink(__FILE__);
