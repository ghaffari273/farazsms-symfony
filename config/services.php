<?php

// FarazSMS · IranPayamak (فراز اس ام اس · ایران پیامک) — https://farazsms.com

declare(strict_types=1);

use FarazSMS\FarazSMS;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

/*
 * Reference service definition.
 *
 * The bundle registers the FarazSMS client directly in
 * FarazSMSBundle::loadExtension() using the resolved configuration
 * (api_key, base_url). This file documents the equivalent definition
 * and can be imported by applications that prefer file-based config.
 */
return static function ($container): void {
    $services = $container->services();

    $services
        ->set(FarazSMS::class)
        ->args([
            '%env(FARAZSMS_API_KEY)%',
            '%env(default:https://api.iranpayamak.com:FARAZSMS_BASE_URL)%',
        ])
        ->public();

    $services->alias('farazsms.client', FarazSMS::class);
};
