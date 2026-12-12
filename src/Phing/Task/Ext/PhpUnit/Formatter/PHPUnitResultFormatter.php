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

namespace Phing\Task\Ext\PhpUnit\Formatter;

use Phing\Io\Writer;
use Phing\Project;
use Phing\Task\Ext\PhpUnit\PHPUnitTask;
use Phing\Task\Ext\PhpUnit\Result\Phpunit9ResultMapper;
use Phing\Task\Ext\PhpUnit\Result\TestInfo;
use Phing\Task\Ext\PhpUnit\Result\TestProblem;
use Phing\Task\Ext\PhpUnit\Result\TestSuiteInfo;
use PHPUnit\Framework\AssertionFailedError;
use PHPUnit\Framework\Test;
use PHPUnit\Framework\TestResult;
use PHPUnit\Framework\TestSuite;
use PHPUnit\Framework\Warning;
use SebastianBergmann\CodeCoverage\CodeCoverage;
use Throwable;

/**
 * This abstract class describes classes that format the results of a PHPUnit testrun.
 *
 * Runners report results through the version-neutral methods (testStarted(),
 * testFailed(), ...), which built-in formatters override. The PHPUnit 9
 * listener methods (startTest(), addFailure(), ...) remain for formatters
 * written against them and forward to the version-neutral methods.
 *
 * @author  Siad Ardroumli <siad.ardroumli@gmail.com>
 * @package phing.tasks.ext.phpunit.formatter
 */
abstract class PHPUnitResultFormatter
{
    protected $out;

    /** @var Project */
    protected $project;

    /**
     * @var array
     */
    private $timers = [];

    /**
     * @var array
     */
    private $runCounts = [];

    /**
     * @var array
     */
    private $failureCounts = [];

    /**
     * @var array
     */
    private $errorCounts = [];

    /**
     * @var array
     */
    private $incompleteCounts = [];

    /**
     * @var array
     */
    private $skipCounts = [];

    /**
     * @var array
     */
    private $warningCounts = [];
    private $riskyCounts = [];

    /**
     * Constructor
     *
     * @param PHPUnitTask $parentTask Calling Task
     */
    public function __construct(PHPUnitTask $parentTask)
    {
        $this->project = $parentTask->getProject();
    }

    /**
     * Sets the writer the formatter is supposed to write its results to.
     *
     * @param Writer $out
     */
    public function setOutput(Writer $out)
    {
        $this->out = $out;
    }

    /**
     * Returns the extension used for this formatter
     *
     * @return string the extension
     */
    public function getExtension()
    {
        return '';
    }

    /**
     * @return string
     */
    public function getPreferredOutfile()
    {
        return '';
    }

    /**
     * @param TestResult $result
     */
    public function processResult(TestResult $result)
    {
        $this->processCodeCoverage($result->getCodeCoverage());
    }

    /**
     * Receives the coverage collected during the run, if any, before
     * endTestRun() is called.
     */
    public function processCodeCoverage(?CodeCoverage $coverage): void
    {
    }

    public function startTestRun()
    {
        $this->timers = [$this->getMicrotime()];
        $this->runCounts = [0];
        $this->failureCounts = [0];
        $this->errorCounts = [0];
        $this->warningCounts = [0];
        $this->incompleteCounts = [0];
        $this->skipCounts = [0];
        $this->riskyCounts = [0];
    }

    public function endTestRun()
    {
    }

    public function testSuiteStarted(TestSuiteInfo $suite): void
    {
        $this->timers[] = $this->getMicrotime();
        $this->runCounts[] = 0;
        $this->failureCounts[] = 0;
        $this->errorCounts[] = 0;
        $this->incompleteCounts[] = 0;
        $this->skipCounts[] = 0;
        $this->warningCounts[] = 0;
        $this->riskyCounts[] = 0;
    }

    public function testSuiteFinished(TestSuiteInfo $suite): void
    {
        $lastRunCount = array_pop($this->runCounts);
        $this->runCounts[count($this->runCounts) - 1] += $lastRunCount;

        $lastFailureCount = array_pop($this->failureCounts);
        $this->failureCounts[count($this->failureCounts) - 1] += $lastFailureCount;

        $lastErrorCount = array_pop($this->errorCounts);
        $this->errorCounts[count($this->errorCounts) - 1] += $lastErrorCount;

        $lastIncompleteCount = array_pop($this->incompleteCounts);
        $this->incompleteCounts[count($this->incompleteCounts) - 1] += $lastIncompleteCount;

        $lastSkipCount = array_pop($this->skipCounts);
        $this->skipCounts[count($this->skipCounts) - 1] += $lastSkipCount;

        $lastWarningCount = array_pop($this->warningCounts);
        $this->warningCounts[count($this->warningCounts) - 1] += $lastWarningCount;

        $lastRiskyCount = array_pop($this->riskyCounts);
        $this->riskyCounts[count($this->riskyCounts) - 1] += $lastRiskyCount;

        array_pop($this->timers);
    }

    public function testStarted(TestInfo $test): void
    {
        $this->runCounts[count($this->runCounts) - 1]++;
    }

    /**
     * @param string $output output the test printed without expecting it
     */
    public function testFinished(TestInfo $test, float $time, int $assertions, string $output): void
    {
    }

    public function testErrored(TestInfo $test, TestProblem $problem, float $time): void
    {
        $this->errorCounts[count($this->errorCounts) - 1]++;
    }

    public function testFailed(TestInfo $test, TestProblem $problem, float $time): void
    {
        $this->failureCounts[count($this->failureCounts) - 1]++;
    }

    public function testWarned(TestInfo $test, TestProblem $problem, float $time): void
    {
        $this->warningCounts[count($this->warningCounts) - 1]++;
    }

    public function testMarkedIncomplete(TestInfo $test, TestProblem $problem, float $time): void
    {
        $this->incompleteCounts[count($this->incompleteCounts) - 1]++;
    }

    public function testSkipped(TestInfo $test, TestProblem $problem, float $time): void
    {
        $this->skipCounts[count($this->skipCounts) - 1]++;
    }

    public function testConsideredRisky(TestInfo $test, TestProblem $problem, float $time): void
    {
        $this->riskyCounts[count($this->riskyCounts) - 1]++;
    }

    /**
     * @param TestSuite $suite
     */
    public function startTestSuite(TestSuite $suite): void
    {
        $this->testSuiteStarted(Phpunit9ResultMapper::suite($suite));
    }

    /**
     * @param TestSuite $suite
     */
    public function endTestSuite(TestSuite $suite): void
    {
        $this->testSuiteFinished(Phpunit9ResultMapper::suite($suite));
    }

    /**
     * @param Test $test
     */
    public function startTest(Test $test): void
    {
        $this->testStarted(Phpunit9ResultMapper::test($test));
    }

    /**
     * @param Test $test
     * @param float $time
     */
    public function endTest(Test $test, float $time): void
    {
        $this->testFinished(
            Phpunit9ResultMapper::test($test),
            $time,
            Phpunit9ResultMapper::assertions($test),
            Phpunit9ResultMapper::output($test)
        );
    }

    /**
     * @param Test $test
     * @param Throwable $e
     * @param float $time
     */
    public function addError(Test $test, Throwable $e, float $time): void
    {
        $this->testErrored(Phpunit9ResultMapper::test($test), Phpunit9ResultMapper::problem($e), $time);
    }

    /**
     * @param Test $test
     * @param AssertionFailedError $e
     * @param float $time
     */
    public function addFailure(
        Test $test,
        AssertionFailedError $e,
        float $time
    ): void {
        $this->testFailed(Phpunit9ResultMapper::test($test), Phpunit9ResultMapper::problem($e), $time);
    }

    /**
     * @param Test $test
     * @param Warning $e
     * @param float $time
     */
    public function addWarning(Test $test, Warning $e, float $time): void
    {
        $this->testWarned(Phpunit9ResultMapper::test($test), Phpunit9ResultMapper::problem($e), $time);
    }

    /**
     * @param Test $test
     * @param Throwable $e
     * @param float $time
     */
    public function addIncompleteTest(Test $test, Throwable $e, float $time): void
    {
        $this->testMarkedIncomplete(Phpunit9ResultMapper::test($test), Phpunit9ResultMapper::problem($e), $time);
    }

    /**
     * @param Test $test
     * @param Throwable $e
     * @param float $time
     */
    public function addSkippedTest(Test $test, Throwable $e, float $time): void
    {
        $this->testSkipped(Phpunit9ResultMapper::test($test), Phpunit9ResultMapper::problem($e), $time);
    }

    /**
     * @param Test $test
     * @param Throwable $e
     * @param float $time
     */
    public function addRiskyTest(Test $test, Throwable $e, float $time): void
    {
        $this->testConsideredRisky(Phpunit9ResultMapper::test($test), Phpunit9ResultMapper::problem($e), $time);
    }

    /**
     * @return mixed
     */
    public function getRunCount()
    {
        return end($this->runCounts);
    }

    /**
     * @return mixed
     */
    public function getFailureCount()
    {
        return end($this->failureCounts);
    }

    /**
     * @return mixed
     */
    public function getWarningCount()
    {
        return end($this->warningCounts);
    }

    /**
     * @return mixed
     */
    public function getRiskyCount()
    {
        return end($this->riskyCounts);
    }

    /**
     * @return mixed
     */
    public function getErrorCount()
    {
        return end($this->errorCounts);
    }

    /**
     * @return mixed
     */
    public function getIncompleteCount()
    {
        return end($this->incompleteCounts);
    }

    /**
     * @return mixed
     */
    public function getSkippedCount()
    {
        return end($this->skipCounts);
    }

    /**
     * @return float|int
     */
    public function getElapsedTime()
    {
        if (end($this->timers)) {
            return $this->getMicrotime() - end($this->timers);
        }

        return 0;
    }

    /**
     * @return float
     */
    private function getMicrotime()
    {
        [$usec, $sec] = explode(' ', microtime());

        return (float) $usec + (float) $sec;
    }
}
