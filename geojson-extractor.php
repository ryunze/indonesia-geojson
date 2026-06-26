<?php

function getFileName($json)
{
    $fileName = strtolower($json['properties']['NAME_2']);
    $fileName = str_replace(' ', '-', $fileName) . '.geojson';
    return $fileName;
}

if (!is_dir('geojson')) {
    mkdir('geojson');
}

// $geofile = __DIR__ . '/../public/geojson/kabupaten.geojson';
$geofile = __DIR__ . '/../public/geojson/kecamatan.geojson';

$json = file_get_contents($geofile);
$json = json_decode($json, true);

$datas = $json['features'];

$collections = [
    "type" => "FeatureCollection",
    "features" => []
];

$provName = 'Maluku';

foreach ($datas as $data) {
    
    if ($data['properties']['NAME_1'] == $provName) {
        // echo $data['properties']['NAME_2'] . PHP_EOL;
        $collections['features'][] = $data;
    }
    
}

file_put_contents('geojson/maluku.kec.geojson', json_encode($collections));
