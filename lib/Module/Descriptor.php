<?php

namespace ICanBoogie\Module;

/**
 * Module descriptor options.
 */
final readonly class Descriptor
{
    /**
     * @param array{
     *     id: string,
     *     parent: ?string,
     *     required: string[],
     *     path: ?string
     * } $an_array
     *
     * @return self
     */
    public static function __set_state(array $an_array): object
    {
        return new self(...$an_array);
    }

    /**
     * @param string $id
     *     The identifier of the module.
     * @param ?string $parent
     *     The parent module, whose templates are used when the module doesn't define them.
     * @param string[] $required
     *     The modules required by this module.
     * @param ?string $path
     *     Path to the root of the module. Required for the module to provide templates.
     */
    public function __construct(
        public string $id,
        public ?string $parent = null,
        public array $required = [],
        public ?string $path = null,
    ) {
    }
}
