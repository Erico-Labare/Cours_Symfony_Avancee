<?php

namespace App\Controller;

use Psr\Cache\CacheItemPoolInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Cache\Adapter\FilesystemAdapter;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use RuntimeException;

class HomeController extends AbstractController
{
    #[Route('/cache', name: 'app_cache', methods: ['GET'])]
    public function cache(CacheInterface $cache): Response
    {
        $value = $cache->get('monCache', function (ItemInterface $item): string {
            $item->expiresAfter(5);

            return bin2hex(random_bytes(rand(10, 30)));
        });

        dd($value);
    }

    #[Route('/api', name: 'app_api')]
    public function api(
        HttpClientInterface $httpClient,
        CacheInterface $cache,
    ) {
        $json = $cache->get(
            'monApi',
            function(ItemInterface $item) use ($httpClient): \stdClass {
                $item->expiresAfter(5);

                $options = ['timeout' => 2.5];
                $request = $httpClient->request(
                    'GET',
                    'https://127.0.0.1:8001/',
                    $options
                );

                $code = $request->getStatusCode();
                if($code != 200) {
                    throw new RuntimeException("code de retour invalide $code");
                }
                return json_decode($request->getContent());
            }
        );
        dd($json, $json->valeur);
    }
}

