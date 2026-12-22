<?php

/**
 * THIS SOFTWARE IS PROVIDED BY THE COPYRIGHT HOLDERS AND CONTRIBUTORS
 * "AS IS" AND ANY EXPRESS OR IMPLIED WARRANTIES, INCLUDING, BUT NOT
 * LIMITED TO, THE IMPLIED WARRANTIES OF MERCHANTABILITY AND FITNESS FOR
 * A PARTICULAR PURPOSE ARE DISCLAIMED. IN NO EVENT SHALL THE COPYRIGHT
 * OWNER OR CONTRIBUTORS BE LIABLE FOR ANY DIRECT, INDIRECT, INCIDENTAL,
 * SPECIAL, EXEMPLARY, OR CONSEQUENTIAL DAMAGES (INCLUDING, BUT NOT
 * LIMITED TO, PROCUREMENT OF SUBSTITUTE GOODS OR SERVICES; LOSS OF USE,
 * DATA, OR PROFITS; OR BUSINESS INTERRUPTION) HOWEVER CAUSED AND ON ANY
 * THEORY OF LIABILITY, WHETHER IN CONTRACT, STRICT LIABILITY, OR TORT
 * (INCLUDING NEGLIGENCE OR OTHERWISE) ARISING IN ANY WAY OUT OF THE USE
 * OF THIS SOFTWARE, EVEN IF ADVISED OF THE POSSIBILITY OF SUCH DAMAGE.
 *
 * This software consists of voluntary contributions made by many individuals
 * and is licensed under the LGPL. For more information please see
 * <http://phing.info>.
 */

namespace Phing\Task\Ext\PhpUnit;

use Composer\Autoload\ClassLoader;
use Phing\Exception\BuildException;
use Phing\Io\IOException;
use Phing\Project;
use Phing\Task\Ext\Coverage\CoverageMerger;
use Phing\Task\Ext\PhpUnit\Formatter\PHPUnitResultFormatter;
use Phing\Task\Ext\PhpUnit\Subscriber\EventBridge;
use Phing\Task\Ext\PhpUnit\Subscriber\EventTranslator;
use PHPUnit\Event\Emitter;
use PHPUnit\Event\Facade as EventFacade;
use PHPUnit\Framework\Exception as FrameworkException;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\TestSuite;
use PHPUnit\Runner\CodeCoverage;
use PHPUnit\Runner\ResultCache\NullResultCache;
use PHPUnit\Runner\TestRunHistory\NullTestRunHistory;
use PHPUnit\TextUI\Configuration\Builder;
use PHPUnit\TextUI\Configuration\CodeCoverageFilterRegistry;
use PHPUnit\TextUI\Configuration\Configuration;
use PHPUnit\TextUI\Configuration\ConfigurationCannotBeBuiltException;
use PHPUnit\TextUI\RuntimeException;
use PHPUnit\TextUI\TestRunner;
use PHPUnit\TextUI\XmlConfiguration\Exception as XmlConfigurationException;
use PHPUnit\TextUI\XmlConfiguration\Loader;
use ReflectionClass;
use ReflectionMethod;

/**
 * Runs tests in-process with PHPUnit 11 to 13 and reports results to the
 * task's formatters.
 *
 * With the custom error handler enabled, PHPUnit handles PHP errors raised
 * by tests and reports warnings as test warnings, where PHPUnit 9 runs
 * report them as errors.
 */
class PHPUnitTestRunner
{
    /**
     * Formatter methods that only PHPUnit 9 runs call.
     */
    private const PHPUNIT9_FORMATTER_METHODS = [
        'startTestSuite', 'endTestSuite', 'startTest', 'endTest', 'addError', 'addFailure',
        'addWarning', 'addIncompleteTest', 'addSkippedTest', 'addRiskyTest', 'processResult',
    ];

    private ?Configuration $configuration = null;

    private TestSuite $suite;

    private EventTranslator $translator;

    /**
     * @var PHPUnitResultFormatter[]
     */
    private array $formatters = [];

    private bool $useCustomErrorHandler = true;

    /**
     * @param string[] $groups
     * @param string[] $excludeGroups
     */
    public function __construct(
        private Project $project,
        private array $groups = [],
        private array $excludeGroups = [],
        private bool $processIsolation = false,
        private bool $codeCoverage = false
    ) {
        $this->suite = TestSuite::empty('AllTests', ...self::emitterArguments());
        $this->translator = new EventTranslator($project);
    }

    /**
     * Builds PHPUnit's configuration from the task's settings and the
     * optional XML configuration file. Settings from the file win, as they
     * do with PHPUnit 9.
     *
     * @throws BuildException
     */
    public function configure(?string $configurationFile, string $bootstrap): void
    {
        $argv = ['phpunit'];
        $coverageConfigurationFile = null;

        try {
            if ($configurationFile === null && $this->codeCoverage && $this->project->getProperty('coverage.database')) {
                $coverageConfigurationFile = $this->writeCoverageConfiguration();
                $argv[] = '--configuration';
                $argv[] = $coverageConfigurationFile;
            } elseif ($configurationFile === null) {
                // Otherwise PHPUnit loads a phpunit.xml it finds in the
                // working directory
                $argv[] = '--no-configuration';
            } else {
                $argv[] = '--configuration';
                $argv[] = $configurationFile;

                if ((new Loader(...self::emitterArguments()))->load($configurationFile)->phpunit()->hasBootstrap()) {
                    $bootstrap = '';
                }
            }

            // Tests in separate processes only load PHPUnit's bootstrap
            if ($bootstrap !== '') {
                $argv[] = '--bootstrap';
                $argv[] = $bootstrap;
            }

            if ($this->groups !== []) {
                $argv[] = '--group';
                $argv[] = implode(',', $this->groups);
            }

            if ($this->excludeGroups !== []) {
                $argv[] = '--exclude-group';
                $argv[] = implode(',', $this->excludeGroups);
            }

            if ($this->processIsolation) {
                $argv[] = '--process-isolation';
            }

            $this->configuration = (new Builder())->build($argv);
        } catch (ConfigurationCannotBeBuiltException | XmlConfigurationException $e) {
            throw new BuildException('Unable to load PHPUnit configuration: ' . $e->getMessage(), $e);
        } finally {
            if ($coverageConfigurationFile !== null) {
                @unlink($coverageConfigurationFile);
            }
        }

        if ($this->configuration->extensionBootstrappers() !== []) {
            $this->project->log(
                'PHPUnit extensions in ' . $configurationFile . ' are not loaded by Phing',
                Project::MSG_WARN
            );
        }
    }

    /**
     * Copies the settings of the XML configuration file that the task acts
     * on, as PHPUnitTask::handlePHPUnitConfiguration() does for PHPUnit 9.
     */
    public function applyConfigurationTo(PHPUnitTask $task): void
    {
        $configuration = $this->configuration();

        if (!$configuration->hasConfigurationFile()) {
            return;
        }

        if ($configuration->hasBootstrap()) {
            $task->setBootstrap($configuration->bootstrap());
        }

        $task->setHaltonfailure($configuration->stopOnFailure());
        $task->setHaltonerror($configuration->stopOnError());
        $task->setHaltonskipped($configuration->stopOnSkipped());
        $task->setHaltonincomplete($configuration->stopOnIncomplete());
        $task->setHaltondefect($configuration->stopOnDefect());
        $task->setHaltonwarning($configuration->stopOnWarning());
        $task->setHaltonrisky($configuration->stopOnRisky());
    }

    public function setUseCustomErrorHandler(bool $useCustomErrorHandler): void
    {
        $this->useCustomErrorHandler = $useCustomErrorHandler;
    }

    /**
     * @throws BuildException
     */
    public function addTestClass(string $className): void
    {
        if (!is_subclass_of($className, TestCase::class)) {
            throw new BuildException(
                "Unable to add TestSuite {$className}: with PHPUnit 11 and later, "
                . 'batchtest only supports TestCase classes'
            );
        }

        try {
            $this->suite->addTestSuite(new ReflectionClass($className));
        } catch (FrameworkException $e) {
            throw new BuildException('Unable to add TestSuite ' . $className, $e);
        }
    }

    /**
     * @throws BuildException when the formatter relies on PHPUnit 9 methods
     */
    public function addFormatter(PHPUnitResultFormatter $formatter): void
    {
        foreach (self::PHPUNIT9_FORMATTER_METHODS as $method) {
            $declaringClass = (new ReflectionMethod($formatter, $method))->getDeclaringClass()->getName();

            if ($declaringClass !== PHPUnitResultFormatter::class) {
                throw new BuildException(
                    'Formatter ' . get_class($formatter) . " overrides {$method}(), "
                    . "which PHPUnit 11 and later don't call;"
                    . ' override the methods that take Phing\Task\Ext\PhpUnit\Result types instead'
                );
            }
        }

        $this->formatters[] = $formatter;
        $this->translator->addFormatter($formatter);
    }

    /**
     * @throws BuildException
     */
    public function run(): void
    {
        $configuration = $this->configuration();
        $bridge = EventBridge::install();

        // Before coverage starts, so PHPUnit's warnings about it are logged
        $bridge->forwardTo($this->translator);
        $collectsCoverage = $this->startCodeCoverage($configuration);
        self::defineComposerAutoloadForIsolation();

        if ($this->useCustomErrorHandler) {
            // PHPUnit only installs its error handler while no other handler,
            // such as Phing's own, is active
            set_error_handler(null);
        }

        try {
            (new TestRunner(...self::emitterArguments()))->run($configuration, self::nullRunHistory(), $this->suite);
        } catch (RuntimeException $e) {
            throw new BuildException('Running the tests failed: ' . $e->getMessage(), $e);
        } finally {
            if ($this->useCustomErrorHandler) {
                restore_error_handler();
            }

            $bridge->forwardTo(null);
        }

        $coverage = $collectsCoverage ? CodeCoverage::instance()->codeCoverage() : null;

        foreach ($this->formatters as $formatter) {
            $formatter->processCodeCoverage($coverage);
        }

        if ($collectsCoverage) {
            // The collector is process-wide; a later run starts it again
            CodeCoverage::instance()->deactivate();
        }

        if ($coverage !== null && $this->project->getProperty('coverage.database')) {
            try {
                CoverageMerger::merge($this->project, $coverage->getData());
            } catch (IOException $e) {
                throw new BuildException('Merging code coverage failed.', $e);
            }
        }
    }

    public function hasErrors(): bool
    {
        return $this->translator->hasErrors();
    }

    public function hasFailures(): bool
    {
        return $this->translator->hasFailures();
    }

    public function hasWarnings(): bool
    {
        return $this->translator->hasWarnings();
    }

    public function hasIncomplete(): bool
    {
        return $this->translator->hasIncomplete();
    }

    public function hasSkipped(): bool
    {
        return $this->translator->hasSkipped();
    }

    public function hasRisky(): bool
    {
        return $this->translator->hasRisky();
    }

    public function getLastErrorMessage(): string
    {
        return $this->translator->getLastErrorMessage();
    }

    public function getLastFailureMessage(): string
    {
        return $this->translator->getLastFailureMessage();
    }

    public function getLastWarningMessage(): string
    {
        return $this->translator->getLastWarningMessage();
    }

    public function getLastIncompleteMessage(): string
    {
        return $this->translator->getLastIncompleteMessage();
    }

    public function getLastSkippedMessage(): string
    {
        return $this->translator->getLastSkippedMessage();
    }

    public function getLastRiskyMessage(): string
    {
        return $this->translator->getLastRiskyMessage();
    }

    private function configuration(): Configuration
    {
        if ($this->configuration === null) {
            throw new BuildException('PHPUnit configuration was not loaded');
        }

        return $this->configuration;
    }

    /**
     * Tests in separate processes load PHPUnit through the autoloader that
     * PHPUnit's own command line runner records in this constant.
     */
    private static function defineComposerAutoloadForIsolation(): void
    {
        if (defined('PHPUNIT_COMPOSER_INSTALL') || !class_exists(ClassLoader::class, false)) {
            return;
        }

        foreach (ClassLoader::getRegisteredLoaders() as $vendorDir => $loader) {
            if ($loader->findFile(TestSuite::class) !== false) {
                define('PHPUNIT_COMPOSER_INSTALL', $vendorDir . '/autoload.php');

                return;
            }
        }
    }

    /**
     * PHPUnit 13 passes the event emitter to its test suites, test runner and
     * configuration loader.
     *
     * @return list<Emitter>
     */
    private static function emitterArguments(): array
    {
        if ((new ReflectionMethod(TestSuite::class, 'empty'))->getNumberOfParameters() > 1) {
            return [EventFacade::emitter()];
        }

        return [];
    }

    /**
     * PHPUnit 13 replaced the result cache with a test run history.
     */
    private static function nullRunHistory(): NullResultCache|NullTestRunHistory
    {
        if (class_exists(NullTestRunHistory::class)) {
            return new NullTestRunHistory();
        }

        return new NullResultCache();
    }

    /**
     * Writes a PHPUnit configuration that selects the files of coverage-setup
     * as source, so PHPUnit 13 and tests in separate processes cover them.
     *
     * The PHP coverage report is never written, as Phing does not run
     * PHPUnit's reports; without one PHPUnit 11 and 12 do not collect
     * coverage in separate processes.
     *
     * @return string the path of the configuration file
     */
    private function writeCoverageConfiguration(): string
    {
        $file = tempnam(sys_get_temp_dir(), 'phing-phpunit-');

        if ($file === false) {
            throw new BuildException('Unable to create a PHPUnit configuration for code coverage');
        }

        $sourceFiles = '';

        foreach (CoverageMerger::getWhiteList($this->project) as $sourceFile) {
            $sourceFiles .= '      <file>' . htmlspecialchars($sourceFile, ENT_XML1) . "</file>\n";
        }

        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
            . "<phpunit>\n"
            . "  <source>\n    <include>\n" . $sourceFiles . "    </include>\n  </source>\n"
            . "  <coverage>\n    <report>\n"
            . '      <php outputFile="' . htmlspecialchars($file, ENT_XML1) . ".cov\"/>\n"
            . "    </report>\n  </coverage>\n"
            . "</phpunit>\n";

        if (file_put_contents($file, $xml) === false) {
            throw new BuildException('Unable to write a PHPUnit configuration for code coverage to ' . $file);
        }

        return $file;
    }

    private function startCodeCoverage(Configuration $configuration): bool
    {
        if (!$this->codeCoverage) {
            return false;
        }

        $registry = CodeCoverageFilterRegistry::instance();

        // Without a coverage report configured PHPUnit leaves the filter
        // uninitialized unless forced
        $registry->init($configuration, true);

        if ($this->project->getProperty('coverage.database')) {
            $registry->get()->includeFiles(CoverageMerger::getWhiteList($this->project));
        }

        CodeCoverage::instance()->init($configuration, $registry, true);

        return CodeCoverage::instance()->isActive();
    }
}
