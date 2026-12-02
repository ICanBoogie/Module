# CHANGELOG

## v7.0.0

### New Requirements

- PHP 8.4+
- `icanboogie/icanboogie` ^7.0

### New features

- A module is now only a descriptor: an identifier, a path, a parent and required modules. It provides configuration,
  routes, services, templates and locale messages, and needs no class.
- The README explains how to package a module as a Composer package.

### Deprecated Features

None

### Backward Incompatible Changes

- Removed `ICanBoogie\Module`, and with it `getBlock()`, the permission constants and the module models.
  Define models with the ActiveRecord configuration instead.
- Removed `ModuleProvider`, `ModuleCollection`, `ModuleNotDefined`, `ModuleInstaller` and its implementations.
  Modules are no longer services, only the `Config` holds their descriptors.
- Removed the module operations, `ModuleOperationDispatcher`, `SaveOperation` and `DeleteOperation`. Operations are
  replaced by the message bus. The package no longer replaces `icanboogie/operation`.
- Removed the `class` and `models` of `Descriptor`, and the matching arguments of `ConfigBuilder::add_module()`, whose
  `parent`, `require` and `path` arguments are now second to fourth.
- Removed the dependencies on `icanboogie/errors` and `icanboogie/event`, and the suggestion of `icanboogie/facets`.

### Other Changes

- `ModuleTemplateResolver` no longer loops forever when a module has no `path`: it skips the module and moves on to
  its parent.
- The README no longer documents the `routing.collect_routes:before` event, which doesn't exist.
- The license is now BSD-3-Clause, as for the other ICanBoogie packages. It was MIT.
- Replaced PHP Code Sniffer with PHP-CS-Fixer.
- Tooling updated: PHPUnit 13.4, PHPStan 2.3, CI tests the lowest and the latest dependencies.
- PHPStan runs at level `max` on `lib` and `tests`. The `@phpstan-ignore` comments name the error they ignore and why.
- `Module::model()` and `Module::$model` document their generic `ICanBoogie\ActiveRecord\Model<*>` type.
- The tests use test stubs instead of mocks without expectations, which PHPUnit 13 reports.



## v6.0.0

### New Requirements

- PHP 8.2+

### New features

- Added a configuration builder for module descriptors.
- Added `ModuleProvider` interface, implemented by `ModuleProvider\Container`. Modules are now loaded from the dependency-injection container.
- Added the console command `modules:list` (and alias `modules`).

### Backward Incompatible Changes

- Modules are now defined using configuration fragments instead of `descriptor.php` files.
- Module descriptors are now instances of `Descriptor` instead of arrays.
- Renamed `Descriptor::INHERIT` as `Descriptor::$parent`.
- Removed `Descriptor::NS`.
- Modules no longer maintain models, they need to be defined with `activerecord` config
  fragments. `Descriptor::$models` now only hold model identifiers.
- Removed all bindings to `ControllerAbstract` since it doesn't extend `Prototyped` anymore.
- Removed prototype method `Application::get_modules`.
- Renamed `ModuleCollectionInstallFailed` as `ModuleInstallFailed`.
- Moved module installation from `ModuleCollection` to `BasicModuleInstaller`.

### Deprecated Features

None

### Other Changes

None
