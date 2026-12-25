<?php

namespace Templates\Green\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class GreenTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Green';

    protected string $moduleNameLower = 'green';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
