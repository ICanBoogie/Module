<?php

namespace Test\ICanBoogie;

use ICanBoogie\Binding\Module\Config;
use ICanBoogie\Render\TemplateResolver;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function ICanBoogie\app;

final class ContainerTest extends TestCase
{
    /**
     * @param class-string $class
     */
    #[DataProvider('provide_service')]
    public function test_service(string $id, string $class): void
    {
        $this->assertInstanceOf($class, app()->service_for_id($id, $class));
    }

    /**
     * @return array<array{ string, class-string }>
     */
    public static function provide_service(): array
    {
        return [

            [ 'test.config', Config::class ],
            [ 'test.template_resolver', TemplateResolver::class ],

        ];
    }
}
