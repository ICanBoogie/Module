<?php

use ICanBoogie\Binding\Module\ConfigBuilder;

return fn(ConfigBuilder $config) => $config
    ->add_module(
        id: 'packaged',
        path: dirname(__DIR__),
    );
