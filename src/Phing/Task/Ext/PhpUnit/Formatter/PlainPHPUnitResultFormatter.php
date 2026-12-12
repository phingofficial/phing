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

use Phing\Task\Ext\PhpUnit\Result\TestInfo;
use Phing\Task\Ext\PhpUnit\Result\TestProblem;
use Phing\Task\Ext\PhpUnit\Result\TestSuiteInfo;

/**
 * Prints plain text output of the test to a specified Writer.
 *
 * @author  Siad Ardroumli <siad.ardroumli@gmail.com>
 * @package phing.tasks.ext.phpunit.formatter
 */
class PlainPHPUnitResultFormatter extends PHPUnitResultFormatter
{
    private $inner = "";

    /**
     * @return string
     */
    public function getExtension()
    {
        return ".txt";
    }

    /**
     * @return string
     */
    public function getPreferredOutfile()
    {
        return "testresults";
    }

    public function testSuiteStarted(TestSuiteInfo $suite): void
    {
        parent::testSuiteStarted($suite);

        $this->inner = "";
    }

    public function testSuiteFinished(TestSuiteInfo $suite): void
    {
        if ($suite->name === 'AllTests') {
            return;
        }

        $sb = "Testsuite: " . $suite->name . "\n";
        $sb .= "Tests run: " . $this->getRunCount();
        $sb .= ", Risky: " . $this->getRiskyCount();
        $sb .= ", Warnings: " . $this->getWarningCount();
        $sb .= ", Failures: " . $this->getFailureCount();
        $sb .= ", Errors: " . $this->getErrorCount();
        $sb .= ", Incomplete: " . $this->getIncompleteCount();
        $sb .= ", Skipped: " . $this->getSkippedCount();
        $sb .= ", Time elapsed: " . sprintf('%0.5f', $this->getElapsedTime()) . " s\n";

        if ($this->out !== null) {
            $this->out->write($sb);
            $this->out->write($this->inner);
        }

        parent::testSuiteFinished($suite);
    }

    public function testErrored(TestInfo $test, TestProblem $problem, float $time): void
    {
        parent::testErrored($test, $problem, $time);

        $this->formatError("ERROR", $test, $problem);
    }

    public function testFailed(TestInfo $test, TestProblem $problem, float $time): void
    {
        parent::testFailed($test, $problem, $time);
        $this->formatError("FAILED", $test, $problem);
    }

    public function testWarned(TestInfo $test, TestProblem $problem, float $time): void
    {
        parent::testWarned($test, $problem, $time);
        $this->formatError("WARNING", $test, $problem);
    }

    public function testConsideredRisky(TestInfo $test, TestProblem $problem, float $time): void
    {
        parent::testConsideredRisky($test, $problem, $time);
        $this->formatError("RISKY", $test, $problem);
    }

    public function testMarkedIncomplete(TestInfo $test, TestProblem $problem, float $time): void
    {
        parent::testMarkedIncomplete($test, $problem, $time);

        $this->formatError("INCOMPLETE", $test);
    }

    public function testSkipped(TestInfo $test, TestProblem $problem, float $time): void
    {
        parent::testSkipped($test, $problem, $time);
        $this->formatError("SKIPPED", $test);
    }

    private function formatError(string $type, TestInfo $test, ?TestProblem $problem = null): void
    {
        $this->inner .= $test->name . " " . $type . "\n";

        if ($problem !== null) {
            $this->inner .= $problem->message . $problem->diff . "\n";
        }
    }

    public function endTestRun()
    {
        parent::endTestRun();

        if ($this->out != null) {
            $this->out->close();
        }
    }
}
