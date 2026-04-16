<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class WeatherController extends AbstractController
{
    private $client;
    private $apiKey;

    public function __construct(HttpClientInterface $client)
    {
        $this->client = $client;
        $this->apiKey = '9d2f82e2af49851b3555bc545a2fa605';
    }


    public function getWeather()
    {
        $city = 'Tunis';
        $url = "https://api.openweathermap.org/data/2.5/weather?q=$city&units=metric&appid={$this->apiKey}";

        $response = $this->client->request('GET', $url);

        $weatherData = $response->toArray();
        return new JsonResponse($weatherData); // For debugging
    }
}