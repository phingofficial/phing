# Code standards

## PHP and structure

- Support PHP 8.2 and newer. Composer declares `php >= 8.2` and configures PHP
  8.2.36 as its platform version.
- Production code uses the `Phing\\` namespace and PSR-4 autoloading from
  `src/Phing`. Tests use `Phing\\Test\\` from `tests/Phing/Test`; keep new files
  in the matching namespace directory.
- Follow PSR-12 formatting. Use imports instead of inline fully qualified class
  names.
- Add parameter and return types where they accurately describe the contract.
  The existing codebase contains older untyped code; avoid expanding that
  pattern in new code.
- Comments should explain why behavior exists. Keep variables and statements
  self-explanatory. Use docblocks only for information PHP cannot infer or
  represent in declarations.

## Code style checks

CI runs PHP_CodeSniffer with PSR-12 on source and tests:

```sh
vendor/bin/phpcs -s -n --standard="PSR12" src tests/Phing
```

`.php-cs-fixer.dist.php` also configures PHP-CS-Fixer for `src/Phing` and
`tests/Phing` with PSR-12, PHP 8 migration, and the project's additional rules.
To apply those formatting rules:

```sh
vendor/bin/php-cs-fixer fix
```

CI's lint gate is the phpcs command above; PHP-CS-Fixer is configured as a
formatter, not a substitute for that CI check.

## PHPStan

Configuration: `phpstan.neon`, level 1. CI runs PHPStan against its configured
paths (`src/Phing` and `tests/Phing`). Run locally with:

```sh
vendor/bin/phpstan --memory-limit=1G
```

## Documentation
- Wrap markdown prose and PHPDoc text to 80 columns using greedy wrapping. Never
  split a markdown link or an inline code span across a line break; a line that
  cannot be broken may exceed the limit. Avoid em dashes.
- The user guide lives in a separate repository,
  [phingofficial/guide](https://github.com/phingofficial/guide), written in
  DocBook 5. It may be checked out next to this repository as `../guide`. When a
  change adds or modifies a task, type, filter, mapper, selector, logger, or
  command-line option, check whether the guide needs a matching update:
  - Core tasks: `source/appendixes/coretasks/<TaskClass>.xml`, included from
    `source/appendixes/coretasks.xml`.
  - Extension tasks: `source/appendixes/optionaltasks/<TaskClass>.xml`, included
    from `source/appendixes/optionaltasks.xml`.
  - Types, filters, mappers, and loggers: `source/appendixes/coretypes.xml`,
    `corefilters.xml`, `coremappers.xml`, and `coreloggers.xml`.
  - Selectors: `source/appendixes/selectors.xml`.
  - Command-line options: `source/chapters/settingup.xml`.
  - New task pages start from `source/template_for_tasks.xml`.

## Versioning
- Phing follows semantic versioning. Backwards compatible fixes can be pushed as
  part of a patch release. New features (that do not change existing API's,
  behavior, or extension points) can be pushed as part of a minor release.
  Modifications that change existing API's, behavior, or extension points can
  only be pushed as part of a major release.
