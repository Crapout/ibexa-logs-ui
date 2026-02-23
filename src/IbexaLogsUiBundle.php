<?php

declare(strict_types=1);

namespace IbexaLogsUi\Bundle;

use IbexaLogsUi\Bundle\Security\LogsUiProvider;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\Bundle;

class IbexaLogsUiBundle extends Bundle
{
    public function build(ContainerBuilder $container): void
    {
        parent::build($container);
        $ibexaExtension = $container->getExtension('ibexa');
        if (method_exists($ibexaExtension, 'addPolicyProvider')) {
            $ibexaExtension->addPolicyProvider(new LogsUiProvider());
        }
    }
}
