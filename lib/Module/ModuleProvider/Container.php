<?php

namespace ICanBoogie\Module\ModuleProvider;

use ICanBoogie\Module;
use ICanBoogie\Module\ModuleProvider;
use Symfony\Contracts\Service\ServiceProviderInterface;
use Traversable;

use function array_combine;
use function array_keys;

final readonly class Container implements ModuleProvider
{
    /**
     * @var string[]
     */
    private array $ids;

    /**
     * @param ServiceProviderInterface<Module> $locator
     */
    public function __construct(
        private ServiceProviderInterface $locator
    ) {
        $keys = array_keys($this->locator->getProvidedServices());
        $this->ids = array_combine($keys, $keys);
    }

    /**
     * @inheritdoc
     */
    public function module_for_id(string $id, ?string $class = null): Module
    {
        $service = $this->locator->get($id);

        if ($class) {
            assert($service instanceof $class);
        }

        // @phpstan-ignore return.type (the service of a module id is the module, an instance of `$class` if given)
        return $service;
    }

    public function has_module(string $id): bool
    {
        return isset($this->ids[$id]);
    }

    public function getIterator(): Traversable
    {
        foreach ($this->ids as $id) {
            yield $id => fn(): Module => $this->locator->get($id);
        }
    }
}
