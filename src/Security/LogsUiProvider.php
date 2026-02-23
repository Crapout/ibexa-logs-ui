<?php

declare(strict_types=1);

namespace IbexaLogsUi\Bundle\Security;

use Ibexa\Bundle\Core\DependencyInjection\Security\PolicyProvider\YamlPolicyProvider;

class LogsUiProvider extends YamlPolicyProvider
{
    /**
     * {@inheritdoc}
     * @return string[]
     */
    protected function getFiles(): array
    {
        return [__DIR__ . '/../Resources/config/policies.yaml'];
    }
}
