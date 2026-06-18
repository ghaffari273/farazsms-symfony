<?php

// FarazSMS · IranPayamak (فراز اس ام اس · ایران پیامک) — https://farazsms.com

declare(strict_types=1);

namespace FarazSMS\SymfonyBundle;

use FarazSMS\FarazSMS;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

/**
 * FarazSMS · IranPayamak (فراز اس ام اس · ایران پیامک).
 *
 * @see https://farazsms.com
 * @see https://iranpayamak.com
 */
final class FarazSMSBundle extends AbstractBundle
{
    public function configure(DefinitionConfigurator $definition): void
    {
        $definition->rootNode()
            ->children()
                ->scalarNode('api_key')
                    ->isRequired()
                    ->cannotBeEmpty()
                    ->info('FarazSMS API key.')
                ->end()
                ->scalarNode('base_url')
                    ->defaultValue('https://api.iranpayamak.com')
                    ->cannotBeEmpty()
                    ->info('FarazSMS / IranPayamak API base URL.')
                ->end()
            ->end();
    }

    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $services = $container->services();

        $services
            ->set(FarazSMS::class)
            ->args([
                $config['api_key'],
                $config['base_url'],
            ])
            ->public();

        // Alias for autowiring by type-hint.
        $services->alias('farazsms.client', FarazSMS::class);
    }
}
