<?php

namespace Tests\Unit;

use App\Support\PlatformConfiguration;
use Tests\TestCase;

class CanonicalPlatformConfigurationTest extends TestCase
{
    public function test_canonical_configuration_requires_no_routing_outcome_or_stored_placement_context(): void
    {
        $this->assertTrue(PlatformConfiguration::isSafe());
        $this->assertArrayNotHasKey('regional_oauth_routes', config('platform'));
        $this->assertArrayNotHasKey('oauth_routing_signing_key', config('platform'));
        $this->assertArrayNotHasKey('runtime_cell_code', config('platform'));
    }

    public function test_oauth_and_api_routes_require_exact_canonical_https_origins(): void
    {
        foreach (['auth_url', 'api_url'] as $field) {
            $original = config('platform.'.$field);

            foreach ([
                'https://user:password@api.zigpaw.test',
                'https://api.zigpaw.test?redirect=https://attacker.example',
                'https://api.zigpaw.test#fragment',
                'https://api.zigpaw.test:444',
                "https://api.zigpaw.test\nattacker",
                ' https://api.zigpaw.test',
                'https://api.zigpaw.test\\oauth',
                'https://api.zigpaw.test.attacker.example',
            ] as $url) {
                config()->set('platform.'.$field, $url);
                $this->assertFalse(PlatformConfiguration::isSafe(), $field.': '.$url);
            }

            config()->set('platform.'.$field, $original);
        }
    }

    public function test_api_endpoint_is_one_configured_authority_for_every_country(): void
    {
        $this->assertSame('https://api.zigpaw.test', config('platform.api_url'));
        $this->assertSame('https://api.zigpaw.test', config('platform_clinical.api_url'));
    }

    public function test_cache_and_cookie_namespaces_are_stable_without_placement_suffixes(): void
    {
        $values = [
            'CACHE_PREFIX' => 'custom-cache',
            'SESSION_COOKIE' => '__Host-custom-session',
        ];
        $previous = [];

        foreach (array_keys($values) as $key) {
            $previous[$key] = [
                'process' => getenv($key),
                'env_present' => array_key_exists($key, $_ENV),
                'env' => $_ENV[$key] ?? null,
                'server_present' => array_key_exists($key, $_SERVER),
                'server' => $_SERVER[$key] ?? null,
            ];
        }

        try {
            foreach ($values as $key => $value) {
                putenv("{$key}={$value}");
                $_ENV[$key] = $value;
                $_SERVER[$key] = $value;
            }

            $cache = require config_path('cache.php');
            $session = require config_path('session.php');

            $this->assertSame('custom-cache-', $cache['prefix']);
            $this->assertSame('__Host-custom-session', $session['cookie']);
        } finally {
            foreach ($previous as $key => $value) {
                putenv($value['process'] === false ? $key : "{$key}={$value['process']}");

                if ($value['env_present']) {
                    $_ENV[$key] = $value['env'];
                } else {
                    unset($_ENV[$key]);
                }

                if ($value['server_present']) {
                    $_SERVER[$key] = $value['server'];
                } else {
                    unset($_SERVER[$key]);
                }
            }
        }
    }

    public function test_request_context_cannot_select_a_second_api_authority(): void
    {
        config()->set('platform.api_url', 'https://api-au.zigpaw.test');

        $this->assertFalse(PlatformConfiguration::isSafe());
    }

    public function test_production_configuration_does_not_require_a_runtime_placement_selector(): void
    {
        $this->withProductionConfiguration(function (): void {
            $this->assertTrue(PlatformConfiguration::isSafe());
            $this->assertArrayNotHasKey('runtime_cell_code', config('platform'));
        });
    }

    public function test_production_allows_only_the_configured_canonical_api_and_auth_origins(): void
    {
        $this->withProductionConfiguration(function (): void {
            config()->set('platform.auth_url', 'https://regional-id.zigpaw.app');
            $this->assertFalse(PlatformConfiguration::isSafe());

            config()->set('platform.auth_url', 'https://auth.zigpaw.com');
            config()->set('platform.api_url', 'https://api-au.zigpaw.app');
            $this->assertFalse(PlatformConfiguration::isSafe());
        });
    }

    public function test_retired_routing_configuration_cannot_override_canonical_origins(): void
    {
        config()->set('platform.regional_oauth_routes', [
            'attacker' => ['oauth_url' => 'https://attacker.example', 'api_url' => 'https://attacker.example'],
        ]);

        $this->assertTrue(PlatformConfiguration::isSafe());
        $this->assertSame('https://auth.zigpaw.test', config('platform.auth_url'));
        $this->assertSame('https://api.zigpaw.test', config('platform.api_url'));
    }

    public function test_management_and_clinical_audiences_keep_distinct_callbacks_and_sessions_on_one_origin(): void
    {
        $this->assertTrue(PlatformConfiguration::isSafe(PlatformConfiguration::BUSINESS));
        $this->assertTrue(PlatformConfiguration::isSafe(PlatformConfiguration::CLINICAL));
        $this->assertSame('https://api.zigpaw.test', config('platform.api_url'));
        $this->assertSame('https://api.zigpaw.test', config('platform_clinical.api_url'));
        $this->assertNotSame(config('platform.oauth_redirect_uri'), config('platform_clinical.oauth_redirect_uri'));
        $this->assertNotSame(config('platform.session_endpoint'), config('platform_clinical.session_endpoint'));
    }

    public function test_local_staged_browser_mode_accepts_only_the_exact_qa_origins(): void
    {
        $originalEnvironment = app()->environment();

        try {
            config()->set([
                'app.url' => 'https://qa-business.zigpaw.test',
                'platform.staged_browser_qa' => true,
                'platform.api_url' => 'https://qa-api.zigpaw.test',
                'platform.auth_url' => 'https://qa-auth.zigpaw.test',
                'platform.oauth_redirect_uri' => 'https://qa-business.zigpaw.test/auth/callback',
                'platform_clinical.api_url' => 'https://qa-api.zigpaw.test',
                'platform_clinical.auth_url' => 'https://qa-auth.zigpaw.test',
                'platform_clinical.oauth_redirect_uri' => 'https://qa-business.zigpaw.test/clinical/auth/callback',
            ]);

            $this->assertTrue(PlatformConfiguration::isSafe(PlatformConfiguration::BUSINESS));
            $this->assertTrue(PlatformConfiguration::isSafe(PlatformConfiguration::CLINICAL));

            config()->set('platform.api_url', 'https://api.zigpaw.test');
            $this->assertFalse(PlatformConfiguration::isSafe(PlatformConfiguration::BUSINESS));

            app()->detectEnvironment(fn (): string => 'production');
            config()->set('platform.api_url', 'https://qa-api.zigpaw.test');
            $this->assertFalse(PlatformConfiguration::isSafe(PlatformConfiguration::BUSINESS));
        } finally {
            app()->detectEnvironment(fn (): string => $originalEnvironment);
        }
    }

    public function test_partners_origins_and_exact_callbacks_are_required_for_both_audiences(): void
    {
        $originalEnvironment = app()->environment();

        try {
            foreach (['local' => 'zigpaw.test', 'testing' => 'zigpaw.test', 'staging' => 'staging.zigpaw.app', 'production' => 'zigpaw.com'] as $environment => $suffix) {
                app()->detectEnvironment(fn (): string => $environment);
                config()->set(['app.url' => "https://partners.{$suffix}", 'platform.staged_browser_qa' => false]);

                foreach ([PlatformConfiguration::BUSINESS => ['platform', '/auth/callback'], PlatformConfiguration::CLINICAL => ['platform_clinical', '/clinical/auth/callback']] as $context => [$prefix, $callback]) {
                    config()->set([
                        "{$prefix}.api_url" => "https://api.{$suffix}",
                        "{$prefix}.auth_url" => "https://auth.{$suffix}",
                        "{$prefix}.oauth_redirect_uri" => "https://partners.{$suffix}{$callback}",
                    ]);
                    $this->assertTrue(PlatformConfiguration::isSafe($context), $environment.': '.$context);

                    foreach ([
                        "https://business.{$suffix}{$callback}",
                        "https://partners.{$suffix}.attacker.example{$callback}",
                        "https://partners.{$suffix}{$callback}/extra",
                        "https://partners.{$suffix}{$callback}?next=/",
                    ] as $redirectUri) {
                        config()->set("{$prefix}.oauth_redirect_uri", $redirectUri);
                        $this->assertFalse(PlatformConfiguration::isSafe($context), $redirectUri);
                    }

                    config()->set([
                        'app.url' => "https://business.{$suffix}",
                        "{$prefix}.oauth_redirect_uri" => "https://business.{$suffix}{$callback}",
                    ]);
                    $this->assertFalse(PlatformConfiguration::isSafe($context), 'Retired origin: '.$environment.': '.$context);
                    config()->set('app.url', "https://partners.{$suffix}");
                    if ($environment === 'production') {
                        config()->set("{$prefix}.oauth_redirect_uri", "https://partners.zigpaw.app{$callback}");
                        $this->assertFalse(PlatformConfiguration::isSafe($context), 'Former production callback: '.$context);
                        config()->set("{$prefix}.oauth_redirect_uri", "https://partners.{$suffix}{$callback}");
                        config()->set("{$prefix}.api_url", 'https://api.zigpaw.app');
                        $this->assertFalse(PlatformConfiguration::isSafe($context), 'Former production API origin: '.$context);
                    }
                }
            }
        } finally {
            app()->detectEnvironment(fn (): string => $originalEnvironment);
        }
    }

    private function withProductionConfiguration(callable $assertions): void
    {
        $originalEnvironment = app()->environment();
        app()->detectEnvironment(fn (): string => 'production');

        try {
            config()->set([
                'app.url' => 'https://partners.zigpaw.com',
                'platform.api_url' => 'https://api.zigpaw.com',
                'platform.auth_url' => 'https://auth.zigpaw.com',
                'platform.oauth_redirect_uri' => 'https://partners.zigpaw.com/auth/callback',
            ]);
            $assertions();
        } finally {
            app()->detectEnvironment(fn (): string => $originalEnvironment);
        }
    }
}
