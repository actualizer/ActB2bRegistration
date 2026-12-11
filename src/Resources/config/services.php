<?php declare(strict_types=1);

use Actualize\ActB2bRegistration\Storefront\Route\B2bRegisterRoute;
use Shopware\Core\Checkout\Customer\SalesChannel\RegisterRoute;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $containerConfigurator): void {
    $services = $containerConfigurator->services();

    $services->set(B2bRegisterRoute::class)
        ->decorate(RegisterRoute::class)
        ->args([
            service(B2bRegisterRoute::class . '.inner'),
            service(SystemConfigService::class),
        ]);
};
