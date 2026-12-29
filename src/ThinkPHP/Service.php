<?php

declare(strict_types=1);

namespace Erikwang2013\Season\ThinkPHP;

use Erikwang2013\Season\SeasonService;
use think\Service as ThinkService;

class Service extends ThinkService
{
    public function register(): void
    {
        // ThinkPHP does not auto-merge package config; merge defaults here with
        // user config taking precedence, matching Laravel's mergeConfigFrom().
        $defaults = require \dirname(__DIR__, 2) . '/config/country_season.php';
        $current = $this->app->config->get('country_season', []);
        $this->app->config->set(
            \array_merge(\is_array($defaults) ? $defaults : [], \is_array($current) ? $current : []),
            'country_season'
        );

        // ThinkPHP invokes bound closures without injecting `$app`, so capture it.
        $app = $this->app;
        $this->app->bind(SeasonService::class, function () use ($app) {
            $config = $app->config->get('country_season', []);
            $code = \is_array($config) ? ($config['default_country_code'] ?? null) : null;

            return new SeasonService(\is_string($code) ? $code : null);
        });
    }

    public function boot(): void
    {
    }
}
