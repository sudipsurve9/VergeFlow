<?php

namespace Tests\Unit;

use App\Models\Client;
use App\Services\ThemeLayoutResolver;
use Tests\TestCase;

class ThemeLayoutResolverTest extends TestCase
{
    public function test_modern_client_theme_resolves_to_modern_layout(): void
    {
        $client = new Client(['theme' => 'modern']);

        $this->assertSame('layouts.app_modern', ThemeLayoutResolver::resolve($client, 'layouts.app'));
    }

    public function test_unknown_client_theme_falls_back_to_global_layout(): void
    {
        $client = new Client(['theme' => 'unknown-theme']);

        $this->assertSame('layouts.app_classic', ThemeLayoutResolver::resolve($client, 'layouts.app_classic'));
    }

    public function test_default_fallback_is_modern_layout(): void
    {
        $this->assertSame('layouts.app_modern', ThemeLayoutResolver::resolve(null, null));
    }
}
