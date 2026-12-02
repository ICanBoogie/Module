<?php

namespace Test\ICanBoogie\Binding\Module;

use ICanBoogie\Binding\Module\Config;
use ICanBoogie\Binding\Module\ConfigBuilder;
use ICanBoogie\Module\Descriptor;
use LogicException;
use PHPUnit\Framework\TestCase;

use function array_keys;
use function array_slice;
use function dirname;
use function ICanBoogie\app;

final class ConfigBuilderTest extends TestCase
{
    public function testConfig(): void
    {
        $config = app()->configs->config_for_class(Config::class);

        $ids = array_keys($config->descriptors);

        // The order of modules of equal weight is the one of the directory iterator, which is not specified.
        $this->assertEqualsCanonicalizing([ 'a', 'packaged', 'sample' ], array_slice($ids, 0, 3));
        $this->assertSame([ 'b', 'c', 'd' ], array_slice($ids, 3));

        $this->assertEquals([

            'a' => new Descriptor(
                id: 'a',
                path: dirname(__DIR__, 3) . '/modules/a/',
            ),
            'packaged' => new Descriptor(
                id: 'packaged',
                path: dirname(__DIR__, 3) . '/modules/packaged/',
            ),
            'sample' => new Descriptor(
                id: 'sample',
            ),
            'b' => new Descriptor(
                id: 'b',
                parent: 'a',
            ),
            'c' => new Descriptor(
                id: 'c',
                parent: 'b',
            ),
            'd' => new Descriptor(
                id: 'd',
                required: [ 'b' ],
            ),

        ], $config->descriptors);
    }

    public function test_refuses_an_undefined_parent(): void
    {
        $builder = new ConfigBuilder();
        $builder->add_module('a', parent: 'missing');

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage("module 'a' have undefined parent 'missing'");

        $builder->build();
    }

    public function test_refuses_an_undefined_required_module(): void
    {
        $builder = new ConfigBuilder();
        $builder->add_module('a', require: [ 'missing' ]);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage("module 'a' cannot require undefined module 'missing'");

        $builder->build();
    }

    public function test_refuses_a_module_defined_twice(): void
    {
        $builder = new ConfigBuilder();
        $builder->add_module('a');

        $this->expectException(LogicException::class);

        $builder->add_module('a');
    }
}
