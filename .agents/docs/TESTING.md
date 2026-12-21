# Testing

## Test layout and style

- PHPUnit tests live under `tests/Phing/Test`, organized by the production area
  they cover. Regression tests are in `Regression`; reusable test helpers and
  fixture classes are in `Support`.
- Use `PHPUnit\\Framework\\TestCase` for isolated unit tests. Extend
  `Phing\\Test\\Support\\BuildFileTest` when the behavior should be verified by
  configuring and executing targets from a Phing build file.
- `BuildFileTest` provides `configureProject()` and `executeTarget()` plus
  helpers for checking build logs, output, properties, and expected build
  exceptions. Keep build XML and other fixtures alongside the relevant test area
  or in the existing `tests/etc` fixture tree, following nearby tests.
- Name test classes with the `Test` suffix and test methods with the `test`
  prefix. Prefer descriptive names and typed method signatures for new tests.
- PHPUnit data providers should be static and referenced with both a
  `@dataProvider` docblock and a
  `#[\PHPUnit\Framework\Attributes\DataProvider(...)]` attribute naming the same
  method. The project's PHPUnit 9.6 baseline only reads the docblock, because
  the attribute class does not exist before PHPUnit 10; PHPUnit 10 and later
  read the attribute. Keep other PHPUnit APIs compatible with PHPUnit 9.6.
- Tests can modify files, environment, global state, or Phing's static state.
  Follow the cleanup and setup pattern of nearby tests, and avoid leaving
  generated artifacts behind.

## Running tests

CI runs the project's Phing test target from the `tests` directory. This is the
canonical CI command: it runs the tests through `tests/build.xml`, with Phing's
test setup and CI-specific environment. With dependencies installed, run:

```sh
cd tests
../bin/phing -Dtests.codecoverage=false -listener "Phing\\Listener\\StatisticsListener"
```

`tests/phpunit.xml` is the PHPUnit suite configuration. Running PHPUnit directly
is useful for focused debugging, but it bypasses the Phing test target and its
setup, so it is not fully equivalent to CI. To run the configured suite
directly:

```sh
vendor/bin/phpunit -c tests/phpunit.xml
```

Run one test file with:

```sh
vendor/bin/phpunit -c tests/phpunit.xml tests/Phing/Test/Util/SizeHelperTest.php
```

The `tests/phpunit-sparse.xml` file is an alternate configuration used for
sparse/coverage runs; ordinary changes should use the standard CI test target
above. CI configures Git identity for tests that invoke Git and sets
`BROWSER=/usr/bin/true` for `OpenTaskTest`. Tests also depend on host
capabilities and services, so direct and Phing-driven runs can fail differently
across environments.
