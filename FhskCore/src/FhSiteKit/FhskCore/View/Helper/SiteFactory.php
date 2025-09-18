<?php
namespace FhSiteKit\FhskCore\View\Helper;

use Interop\Container\ContainerInterface;
use Laminas\View\Helper\AbstractHelper;
use Laminas\ServiceManager\Factory\FactoryInterface;

class SiteFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestedName, array $options = null)
    {
        // Get the FhskSite service from the container
        $fhskSite = $container->get('FhskSite');
        return new Site($fhskSite);
    }
}
