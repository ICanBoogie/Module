<?php

namespace Test\ICanBoogie\Module;

use ICanBoogie\Render\TemplateResolver;
use PHPUnit\Framework\TestCase;

use function dirname;
use function ICanBoogie\app;

final class ModuleTemplateResolverTest extends TestCase
{
    private TemplateResolver $sut;

    protected function setUp(): void
    {
        parent::setUp();

        $this->sut = app()->service_for_id('test.module_template_resolver', TemplateResolver::class);
    }

    public function test_resolves_a_template_of_a_module(): void
    {
        $actual = $this->sut->resolve('packaged/show', [ '.phtml' ]);

        $this->assertSame(dirname(__DIR__, 2) . '/modules/packaged/templates/show.phtml', $actual);
    }

    public function test_does_not_resolve_a_missing_template(): void
    {
        $actual = $this->sut->resolve('packaged/missing', [ '.phtml' ]);

        $this->assertNull($actual);
    }

    public function test_does_not_resolve_a_template_of_an_unknown_module(): void
    {
        $actual = $this->sut->resolve('unknown/show', [ '.phtml' ]);

        $this->assertNull($actual);
    }

    /**
     * A module without a path has no templates. The resolver once looped forever on it.
     */
    public function test_does_not_resolve_a_template_of_a_module_without_path(): void
    {
        $actual = $this->sut->resolve('sample/show', [ '.phtml' ]);

        $this->assertNull($actual);
    }
}
