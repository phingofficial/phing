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

namespace Phing\Task\Ext\PhpUnit\Subscriber;

use Phing\Project;
use Phing\Task\Ext\PhpUnit\Formatter\PHPUnitResultFormatter;
use Phing\Task\Ext\PhpUnit\Result\TestInfo;
use Phing\Task\Ext\PhpUnit\Result\TestProblem;
use Phing\Task\Ext\PhpUnit\Result\TestSuiteInfo;
use PHPUnit\Event\Code\ComparisonFailure;
use PHPUnit\Event\Code\Test;
use PHPUnit\Event\Code\TestMethod;
use PHPUnit\Event\Code\Throwable;
use PHPUnit\Event\Event;
use PHPUnit\Event\Telemetry\HRTime;
use PHPUnit\Event\Test\BeforeFirstTestMethodErrored;
use PHPUnit\Event\Test\ConsideredRisky;
use PHPUnit\Event\Test\Errored;
use PHPUnit\Event\Test\Failed;
use PHPUnit\Event\Test\Finished as TestFinished;
use PHPUnit\Event\Test\MarkedIncomplete;
use PHPUnit\Event\Test\PhpunitWarningTriggered;
use PHPUnit\Event\Test\PhpWarningTriggered;
use PHPUnit\Event\Test\PreparationStarted;
use PHPUnit\Event\Test\PrintedUnexpectedOutput;
use PHPUnit\Event\Test\Skipped as TestSkipped;
use PHPUnit\Event\Test\WarningTriggered;
use PHPUnit\Event\TestRunner\ExecutionFinished;
use PHPUnit\Event\TestRunner\WarningTriggered as TestRunnerWarningTriggered;
use PHPUnit\Event\TestSuite\Finished as TestSuiteFinished;
use PHPUnit\Event\TestSuite\Skipped as TestSuiteSkipped;
use PHPUnit\Event\TestSuite\Started as TestSuiteStarted;
use PHPUnit\Event\TestSuite\TestSuite;
use PHPUnit\Event\TestSuite\TestSuiteForTestClass;

/**
 * Turns the PHPUnit 11+ events of one test run into result formatter calls
 * and the outcome summary the task acts on.
 */
final class EventTranslator
{
    /**
     * @var PHPUnitResultFormatter[]
     */
    private array $formatters = [];

    /**
     * Tests of the test classes whose suites started, by class name.
     *
     * @var array<string, Test[]>
     */
    private array $testsOfClass = [];

    private ?TestInfo $currentTest = null;

    private ?string $currentTestId = null;

    private ?HRTime $currentTestStart = null;

    private int $currentTestAssertions = 0;

    private string $currentTestOutput = '';

    private string $lastErrorMessage = '';

    private string $lastFailureMessage = '';

    private string $lastWarningMessage = '';

    private string $lastIncompleteMessage = '';

    private string $lastSkippedMessage = '';

    private string $lastRiskyMessage = '';

    private bool $hasErrors = false;

    private bool $hasFailures = false;

    private bool $hasWarnings = false;

    private bool $hasIncomplete = false;

    private bool $hasSkipped = false;

    private bool $hasRisky = false;

    public function __construct(private Project $project)
    {
    }

    public function addFormatter(PHPUnitResultFormatter $formatter): void
    {
        $this->formatters[] = $formatter;
    }

    public function handle(Event $event): void
    {
        if ($event instanceof TestSuiteStarted) {
            $this->closeOpenTest($event->telemetryInfo()->time());
            $suite = self::suite($event->testSuite());

            if ($event->testSuite() instanceof TestSuiteForTestClass) {
                $this->testsOfClass[$event->testSuite()->className()] = $event->testSuite()->tests()->asArray();
            }

            foreach ($this->formatters as $formatter) {
                $formatter->testSuiteStarted($suite);
            }
        } elseif ($event instanceof TestSuiteFinished || $event instanceof TestSuiteSkipped) {
            $this->closeOpenTest($event->telemetryInfo()->time());
            $suite = self::suite($event->testSuite());

            if ($event instanceof TestSuiteSkipped) {
                $this->hasSkipped = true;
                $this->lastSkippedMessage = "Test suite SKIPPED ({$suite->name}): " . $event->message();
            }

            foreach ($this->formatters as $formatter) {
                $formatter->testSuiteFinished($suite);
            }
        } elseif ($event instanceof PreparationStarted) {
            $this->closeOpenTest($event->telemetryInfo()->time());
            $this->openTest($event->test(), $event->telemetryInfo()->time());
        } elseif ($event instanceof PrintedUnexpectedOutput) {
            // PHPUnit 9 runs printed this output as well
            echo $event->output();
            $this->currentTestOutput .= $event->output();
        } elseif ($event instanceof TestFinished) {
            $this->ensureTestIsOpen($event->test(), $event->telemetryInfo()->time());
            $this->currentTestAssertions = $event->numberOfAssertionsPerformed();
            $this->closeOpenTest($event->telemetryInfo()->time());
        } elseif ($event instanceof Failed) {
            $this->hasFailures = true;
            $problem = self::problem($event->throwable(), $event->hasComparisonFailure() ? $event->comparisonFailure() : null);
            $this->lastFailureMessage = $this->report('FAILURE', $event->test(), $event, $problem, 'testFailed');
        } elseif ($event instanceof Errored) {
            $this->hasErrors = true;
            $problem = self::problem($event->throwable());
            $this->lastErrorMessage = $this->report('ERROR', $event->test(), $event, $problem, 'testErrored');
        } elseif ($event instanceof MarkedIncomplete) {
            $this->hasIncomplete = true;
            $problem = self::problem($event->throwable());
            $this->lastIncompleteMessage = $this->report('INCOMPLETE', $event->test(), $event, $problem, 'testMarkedIncomplete');
        } elseif ($event instanceof TestSkipped) {
            $this->hasSkipped = true;
            $problem = TestProblem::withMessage($event->message());
            $this->lastSkippedMessage = $this->report('SKIPPED', $event->test(), $event, $problem, 'testSkipped');
        } elseif ($event instanceof ConsideredRisky) {
            $this->hasRisky = true;
            $problem = TestProblem::withMessage($event->message());
            $this->lastRiskyMessage = $this->report('RISKY', $event->test(), $event, $problem, 'testConsideredRisky');
        } elseif (
            $event instanceof PhpunitWarningTriggered
            || (($event instanceof WarningTriggered || $event instanceof PhpWarningTriggered)
                && !$event->wasSuppressed() && !$event->ignoredByBaseline())
        ) {
            $this->hasWarnings = true;
            $problem = TestProblem::withMessage($event->message());
            $this->lastWarningMessage = $this->report('WARNING', $event->test(), $event, $problem, 'testWarned');
        } elseif ($event instanceof BeforeFirstTestMethodErrored) {
            $this->hasErrors = true;
            $method = $event->calledMethod();
            $problem = self::problem($event->throwable());
            $this->lastErrorMessage = "Test ERROR ({$method->methodName()} in class {$method->className()}): "
                . $problem->message;

            // Like PHPUnit 9 runs, report the error for each test of the class
            foreach ($this->testsOfClass[$event->testClassName()] ?? [] as $test) {
                $this->report('ERROR', $test, $event, $problem, 'testErrored');
                $this->closeOpenTest($event->telemetryInfo()->time());
            }
        } elseif ($event instanceof TestRunnerWarningTriggered) {
            $this->hasWarnings = true;
            $this->lastWarningMessage = 'PHPUnit WARNING: ' . $event->message();
            $this->project->log('PHPUnit: ' . $event->message(), Project::MSG_WARN);
        } elseif ($event instanceof ExecutionFinished) {
            $this->closeOpenTest($event->telemetryInfo()->time());
        }
    }

    public function hasErrors(): bool
    {
        return $this->hasErrors;
    }

    public function hasFailures(): bool
    {
        return $this->hasFailures;
    }

    public function hasWarnings(): bool
    {
        return $this->hasWarnings;
    }

    public function hasIncomplete(): bool
    {
        return $this->hasIncomplete;
    }

    public function hasSkipped(): bool
    {
        return $this->hasSkipped;
    }

    public function hasRisky(): bool
    {
        return $this->hasRisky;
    }

    public function getLastErrorMessage(): string
    {
        return $this->lastErrorMessage;
    }

    public function getLastFailureMessage(): string
    {
        return $this->lastFailureMessage;
    }

    public function getLastWarningMessage(): string
    {
        return $this->lastWarningMessage;
    }

    public function getLastIncompleteMessage(): string
    {
        return $this->lastIncompleteMessage;
    }

    public function getLastSkippedMessage(): string
    {
        return $this->lastSkippedMessage;
    }

    public function getLastRiskyMessage(): string
    {
        return $this->lastRiskyMessage;
    }

    /**
     * Passes an outcome to the formatters and returns the message the task
     * reports when it halts on this kind of outcome.
     */
    private function report(string $kind, Test $test, Event $event, TestProblem $problem, string $formatterMethod): string
    {
        $info = $this->ensureTestIsOpen($test, $event->telemetryInfo()->time());
        $time = $this->elapsed($event->telemetryInfo()->time());

        foreach ($this->formatters as $formatter) {
            $formatter->{$formatterMethod}($info, $problem, $time);
        }

        $message = "Test {$kind} ({$info->name} in class {$info->className} {$info->file} on line {$info->line}): "
            . $problem->message;

        if ($problem->diff !== '') {
            $message .= "\n" . $problem->diff;
        }

        return $message;
    }

    /**
     * PHPUnit reports some outcomes, such as skipping a test whose
     * dependency failed, without first announcing the test.
     */
    private function ensureTestIsOpen(Test $test, HRTime $time): TestInfo
    {
        if ($this->currentTest !== null && $this->currentTestId === $test->id()) {
            return $this->currentTest;
        }

        $this->closeOpenTest($time);

        return $this->openTest($test, $time);
    }

    private function openTest(Test $test, HRTime $time): TestInfo
    {
        $info = self::test($test);
        $this->currentTest = $info;
        $this->currentTestId = $test->id();
        $this->currentTestStart = $time;
        $this->currentTestAssertions = 0;
        $this->currentTestOutput = '';

        foreach ($this->formatters as $formatter) {
            $formatter->testStarted($info);
        }

        return $info;
    }

    /**
     * PHPUnit emits no "finished" event for a test that errors or is
     * skipped before its preparation completes, so the next event that
     * follows a test closes it.
     */
    private function closeOpenTest(HRTime $time): void
    {
        if ($this->currentTest === null) {
            return;
        }

        $elapsed = $this->elapsed($time);

        foreach ($this->formatters as $formatter) {
            $formatter->testFinished($this->currentTest, $elapsed, $this->currentTestAssertions, $this->currentTestOutput);
        }

        $this->currentTest = null;
        $this->currentTestId = null;
        $this->currentTestStart = null;
    }

    private function elapsed(HRTime $time): float
    {
        if ($this->currentTestStart === null) {
            return 0.0;
        }

        return $time->duration($this->currentTestStart)->asFloat();
    }

    private static function test(Test $test): TestInfo
    {
        if ($test instanceof TestMethod) {
            return new TestInfo(
                $test->className(),
                $test->methodName(),
                $test->name(),
                $test->nameWithClass(),
                $test->file(),
                $test->line()
            );
        }

        return new TestInfo('', $test->name(), $test->name(), $test->name(), $test->file());
    }

    private static function suite(TestSuite $suite): TestSuiteInfo
    {
        return new TestSuiteInfo($suite->name(), $suite instanceof TestSuiteForTestClass ? $suite->file() : null);
    }

    private static function problem(Throwable $throwable, ?ComparisonFailure $comparisonFailure = null): TestProblem
    {
        return new TestProblem(
            $throwable->className(),
            $throwable->message(),
            rtrim($throwable->description()) . "\n",
            $throwable->stackTrace(),
            $comparisonFailure === null ? '' : $comparisonFailure->diff()
        );
    }
}
