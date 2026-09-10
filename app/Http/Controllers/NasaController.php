<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Http\Request;

class NasaController extends Controller
{
    public function index()
    {
        return view('nasa.index');
    }
    public function search(Request $request)
    {
        $validated = $request->validate([
            'date' => [
                'required',
                'date_format:Y-m-d',
            ],
        ]);
        $client = new Client([
            'timeout' => 10,
        ]);
        $response = $client->get(
            'https://api.nasa.gov/planetary/apod',
            [
                'query' => [
                    'api_key' => config('services.nasa.key'),
                    'date' => $validated['date'],
                    'thumbs' => 'true',
                ],
            ]
        );
        $apod = json_decode(
            $response->getBody()->getContents(),
            true
        );
        return view('nasa.index', [
            'apod' => $apod,
            'selectedDate' => $validated['date'],
        ]);
    }
}
