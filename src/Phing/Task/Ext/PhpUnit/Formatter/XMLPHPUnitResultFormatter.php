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

use Phing\Task\Ext\PhpUnit\JUnitXmlWriter;
use Phing\Task\Ext\PhpUnit\PHPUnitTask;
use Phing\Task\Ext\PhpUnit\Result\TestInfo;
use Phing\Task\Ext\PhpUnit\Result\TestProblem;
use Phing\Task\Ext\PhpUnit\Result\TestSuiteInfo;

/**
 * Prints XML output of the test to a specified Writer
 *
 * @author  Michiel Rook <mrook@php.net>
 * @package phing.tasks.ext.formatter
 * @since   2.1.0
 */
class XMLPHPUnitResultFormatter extends PHPUnitResultFormatter
{
    private JUnitXmlWriter $logger;

    /**
     * @param PHPUnitTask $parentTask
     */
    public function __construct(PHPUnitTask $parentTask)
    {
        parent::__construct($parentTask);

        $logIncompleteSkipped = $parentTask->getHaltonincomplete() || $parentTask->getHaltonskipped();

        $this->logger = new JUnitXmlWriter($logIncompleteSkipped);
    }

    /**
     * @return string
     */
    public function getExtension()
    {
        return ".xml";
    }

    /**
     * @return string
     */
    public function getPreferredOutfile()
    {
        return "testsuites";
    }

    public function testSuiteStarted(TestSuiteInfo $suite): void
    {
        parent::testSuiteStarted($suite);

        $this->logger->startTestSuite($suite);
    }

    public function testSuiteFinished(TestSuiteInfo $suite): void
    {
        parent::testSuiteFinished($suite);

        $this->logger->endTestSuite();
    }

    public function testStarted(TestInfo $test): void
    {
        parent::testStarted($test);

        $this->logger->startTest($test);
    }

    public function testFinished(TestInfo $test, float $time, int $assertions, string $output): void
    {
        parent::testFinished($test, $time, $assertions, $output);

        $this->logger->endTest($time, $assertions, $output);
    }

    public function testErrored(TestInfo $test, TestProblem $problem, float $time): void
    {
        parent::testErrored($test, $problem, $time);

        $this->logger->addError($test, $problem);
    }

    public function testFailed(TestInfo $test, TestProblem $problem, float $time): void
    {
        parent::testFailed($test, $problem, $time);

        $this->logger->addFailure($test, $problem);
    }

    public function testWarned(TestInfo $test, TestProblem $problem, float $time): void
    {
        parent::testWarned($test, $problem, $time);

        $this->logger->addWarning($test, $problem);
    }

    public function testMarkedIncomplete(TestInfo $test, TestProblem $problem, float $time): void
    {
        parent::testMarkedIncomplete($test, $problem, $time);

        $this->logger->addIncomplete();
    }

    public function endTestRun()
    {
        parent::endTestRun();

        if ($this->out) {
            $this->out->write($this->logger->getXML());
            $this->out->close();
        }
    }
}
