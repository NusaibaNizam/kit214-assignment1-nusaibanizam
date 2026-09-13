<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Http\Request;
use Throwable;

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
                'after_or_equal:1995-06-16',
                'before_or_equal:today',
            ],
        ], [
            'date.required' => 'Please choose a date.',
            'date.date_format' => 'Please enter a valid date.',
            'date.after_or_equal' =>
            'NASA APOD was not available before 16 June 1995.',
            'date.before_or_equal' =>
            'Please choose today or an earlier date.',
        ]);

        $apiKey = config('services.nasa.key');

        if (empty($apiKey)) {
            return redirect()->route('nasa.index')
                ->withInput()
                ->withErrors([
                    'date' =>
                    'The NASA API key has not been configured.',
                ]);
        }

        try {
            $client = new Client([
                'timeout' => 10,
                'http_errors' => false,
            ]);

            $response = $client->get(
                'https://api.nasa.gov/planetary/apod',
                [
                    'query' => [
                        'api_key' => $apiKey,
                        'date' => $validated['date'],
                        'thumbs' => 'true',
                    ],
                ]
            );

            $statusCode = $response->getStatusCode();

            if ($statusCode !== 200) {
                return redirect()->route('nasa.index')
                    ->withInput()
                    ->withErrors([
                        'date' =>
                        'NASA could not provide an image for that date. '
                            . 'Please choose another date.',
                    ]);
            }

            $body = $response
                ->getBody()
                ->getContents();

            $apod = json_decode($body, true);

            if (! is_array($apod) || isset($apod['code'])) {
                return redirect()->route('nasa.index')
                    ->withInput()
                    ->withErrors([
                        'date' =>
                        'NASA returned an unexpected response. '
                            . 'Please try again.',
                    ]);
            }

            return view('nasa.index', [
                'apod' => $apod,
                'selectedDate' => $validated['date'],
            ]);
        } catch (ConnectException $exception) {
            report($exception);

            return redirect()->route('nasa.index')
                ->withInput()
                ->withErrors([
                    'date' =>
                    'NASA could not be reached right now. '
                        . 'Please try again later.',
                ]);
        } catch (RequestException $exception) {
            report($exception);

            return redirect()->route('nasa.index')
                ->withInput()
                ->withErrors([
                    'date' =>
                    'NASA rejected the request. '
                        . 'Please check the date and try again.',
                ]);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('nasa.index')
                ->withInput()
                ->withErrors([
                    'date' =>
                    'Something went wrong while contacting NASA. '
                        . 'Please try again.',
                ]);
        }
    }
}
