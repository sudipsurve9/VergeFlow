<?php

namespace Tests\Unit;

use App\Services\ThemeLayoutResolver;
use Tests\TestCase;

class ProductionTemplatesTest extends TestCase
{
    public function test_all_registered_storefront_templates_are_production_ready(): void
    {
        $failures = [];

        foreach (ThemeLayoutResolver::REGISTERED_LAYOUTS as $slug => $name) {
            if (! ThemeLayoutResolver::isProductionReady($slug)) {
                $failures[] = $name.' ('.$slug.')';
            }
        }

        $this->assertSame([], $failures, 'Templates not production ready: '.implode(', ', $failures));
    }
}
