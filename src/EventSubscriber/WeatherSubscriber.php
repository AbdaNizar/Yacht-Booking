<?php

namespace App\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class WeatherSubscriber implements EventSubscriberInterface
{
    private $twig;
    private $client;
    private $apiKey;

    public function __construct(\Twig\Environment $twig, HttpClientInterface $client)
    {
        $this->twig = $twig;
        $this->client = $client;
        $this->apiKey = '9d2f82e2af49851b3555bc545a2fa605';
    }

    public function onKernelController(ControllerEvent $event)
    {
        $city = 'Tunis';
        $url = "https://api.openweathermap.org/data/2.5/weather?q=$city&units=metric&appid={$this->apiKey}";

        try {
            $response = $this->client->request('GET', $url);
            $weatherData = $response->toArray();

            // Share the data with Twig templates
            $this->twig->addGlobal('weather', $weatherData);

        } catch (\Exception $e) {
            // Handle exceptions, such as API errors or connection issues
            $this->twig->addGlobal('weather', [
                'error' => 'Unable to fetch weather data.'
            ]);
        }
    }

    public static function getSubscribedEvents()
    {
        return [
            KernelEvents::CONTROLLER => 'onKernelController',
        ];
    }
}
