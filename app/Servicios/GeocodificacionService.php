<?php

namespace App\Servicios;

use GuzzleHttp\Client;

class GeocodificacionService
{
    public function geocodificar(string $direccion, string $ciudad): array
    {
        $client = new Client(['timeout' => 6]);
        $resp = $client->get('https://nominatim.openstreetmap.org/search', [
            'query' => [
                'q' => "$direccion, $ciudad, Colombia",
                'format' => 'json',
                'limit' => 1
            ],
            'headers' => [
                'User-Agent' => 'inmobiliaria-api'
            ]
        ]);
        $json = json_decode($resp->getBody()->getContents(), true);
        if (!$json || !isset($json[0])) return [null, null];
        return [isset($json[0]['lat']) ? $json[0]['lat'] : null, isset($json[0]['lon']) ? $json[0]['lon'] : null];
    }
}
