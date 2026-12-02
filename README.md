# Module

[![Release](https://img.shields.io/packagist/v/icanboogie/module.svg)](https://packagist.org/packages/icanboogie/module)
[![Code Coverage](https://coveralls.io/repos/github/ICanBoogie/Module/badge.svg?branch=7.0)](https://coveralls.io/r/ICanBoogie/Module?branch=7.0)
[![Downloads](https://img.shields.io/packagist/dt/icanboogie/module.svg)](https://packagist.org/packages/icanboogie/module)

This package provides support for modules to the framework [ICanBoogie](https://icanboogie.org).

A module is like a tiny application inside your application. It provides its own configuration,
routes, services, templates, locale messages… it contains everything it needs to provide a
functionality, and can be distributed as a Composer package to be reused by multiple applications.



#### Installation

```shell
composer require icanboogie/module
```




## Defining a module

A module is a directory with a configuration fragment, `config/module.php`, that describes it. The
other files are the usual configuration fragments of an ICanBoogie application, they are merged
with the ones of the application, which come last and win. The module directory is usually named
with the identifier of the module.

    nodes
    ├─ config
    │  ├─ module.php      the module
    │  ├─ services.yml    services, and the parameters with their defaults
    │  ├─ routes.php      the controllers of the module
    │  └─ <other configuration fragments>
    ├─ lib
    │  └─ <classes>
    ├─ locale
    │  └─ <message catalogs>
    └─ templates
       └─ <view templates>

Modules are found in the directory defined by the `modules-path` option of the root `composer.json`,
and in the packages of type `icanboogie-module`:

```json
{
  "extra": {
    "icanboogie": {
      "modules-path": "modules"
    }
  }
}
```





### The configuration fragment

The configuration fragment describes the module. At the very least the identifier of the module
must be defined. Define its `path` too, otherwise the module can't provide templates. The modules
configuration takes care of verifying module relationships integrity, computing module weights,
and sorting modules according to their weight.

The following code could be a configuration fragment for a "nodes" module. The module extends
the "contents" module, it uses its templates when it doesn't define them, and it requires the
"users" module.

```php
<?php

use ICanBoogie\Binding\Module\ConfigBuilder;

return fn(ConfigBuilder $config) => $config
    ->add_module(
        id: 'nodes',
        parent: 'contents',
        require: [ 'users' ],
        path: dirname(__DIR__),
    );
```

The `modules:list` console command lists the modules of the application.





### Packaging a module

A module can be distributed as a Composer package, to be reused by multiple applications. Give
the package the type `icanboogie-module`, and require this package:

```json
{
  "name": "acme/module-sso",
  "type": "icanboogie-module",
  "require": {
    "icanboogie/module": "^7.0"
  },
  "autoload": {
    "psr-4": {
      "Acme\\Sso\\": "lib"
    }
  }
}
```

When the application dumps its autoload, the `config` and `locale` directories of the package are
registered with Autoconfig, as the ones of the application modules are.

- **`services.yml`**: Declare the services of the package, and the settings it reads from the
  environment, with a default so that the application doesn't have to define them. The application
  can override both in its own `services.yml`:

  ```yaml
  parameters:
    env(SSO_CLIENT_ID): ''

  services:
    Acme\Sso\Controller:
      autowire: true
      tags: [ routing.controller ]
      arguments:
        $client_id: '%env(SSO_CLIENT_ID)%'
  ```

- **`routes.php`**: The application discovers routes with the attributes collected by
  [olvlvl/composer-attribute-collector][], which only inspects the packages that the _root_
  `composer.json` lists. A package shouldn't expect applications to list it, so it adds its
  controllers itself, and tags their services with `routing.controller`, as shown above:

  ```php
  <?php

  use Acme\Sso\Controller;
  use ICanBoogie\Routing\ConfigBuilder;

  return fn(ConfigBuilder $config) => $config
      ->add_controller(Controller::class);
  ```

- **Templates**: The template of a view is named after its controller, which is of no use to a
  package. Name it after the module, the template is then resolved from the `templates` directory
  of the module, and the application can still override it with its own
  `templates/<module id>/…`. The layout is the one of the application:

  ```php
  <?php

  use ICanBoogie\View\ViewConfigurator;

  /* @var \ICanBoogie\View\ViewProvider $view_provider */

  $view = $view_provider->view(
      $this,
      configure: fn(ViewConfigurator $view) => $view->template('sso/sign-in')
  );
  ```

- **What the application provides**: A package that needs something from the application, such as
  finding the account of a person, defines an interface for it. The application implements the
  interface and aliases it in its own `services.yml`.





## Autoconfig

The package supports the _autoconfig_ feature of [ICanBoogie][].





## Template resolver

A [ModuleTemplateResolver][] instance is added to the chain of template resolvers, after the basic
resolver, so that the application can override the templates of a module. When the _path part_ of
the template name matches the identifier of a module, the template pathname is resolved using the
module and its parents.





----------



## Continuous Integration

The project is continuously tested by [GitHub actions](https://github.com/ICanBoogie/Module/actions).

[![Tests](https://github.com/ICanBoogie/Module/actions/workflows/test.yml/badge.svg?branch=7.0)](https://github.com/ICanBoogie/Module/actions/workflows/test.yml)
[![Static Analysis](https://github.com/ICanBoogie/Module/actions/workflows/static-analysis.yml/badge.svg?branch=7.0)](https://github.com/ICanBoogie/Module/actions/workflows/static-analysis.yml)
[![Code Style](https://github.com/ICanBoogie/Module/actions/workflows/code-style.yml/badge.svg?branch=7.0)](https://github.com/ICanBoogie/Module/actions/workflows/code-style.yml)



## Code of Conduct

This project adheres to a [Contributor Code of Conduct](CODE_OF_CONDUCT.md). By participating in
this project and its community, you're expected to uphold this code.



## Contributing

See [CONTRIBUTING](CONTRIBUTING.md) for details.



[ICanBoogie]:                          https://icanboogie.org/
[ModuleTemplateResolver]:              https://icanboogie.org/api/module/master/class-ICanBoogie.Module.ModuleTemplateResolver.html
[olvlvl/composer-attribute-collector]: https://github.com/olvlvl/composer-attribute-collector
