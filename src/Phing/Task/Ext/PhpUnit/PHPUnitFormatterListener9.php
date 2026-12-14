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

use Phing\Task\Ext\PhpUnit\Formatter\PHPUnitResultFormatter;
use PHPUnit\Framework\AssertionFailedError;
use PHPUnit\Framework\Test;
use PHPUnit\Framework\TestListener;
use PHPUnit\Framework\TestResult;
use PHPUnit\Framework\TestSuite;
use PHPUnit\Framework\Warning;
use Throwable;

/**
 * Registers a result formatter as a PHPUnit 9 listener, calling the
 * formatter's PHPUnit 9 methods so that formatters overriding them keep
 * working.
 */
class PHPUnitFormatterListener9 implements TestListener
{
    public function __construct(private PHPUnitResultFormatter $formatter)
    {
    }

    public function processResult(TestResult $result): void
    {
        $this->formatter->processResult($result);
    }

    public function addError(Test $test, Throwable $t, float $time): void
    {
        $this->formatter->addError($test, $t, $time);
    }

    public function addWarning(Test $test, Warning $e, float $time): void
    {
        $this->formatter->addWarning($test, $e, $time);
    }

    public function addFailure(Test $test, AssertionFailedError $e, float $time): void
    {
        $this->formatter->addFailure($test, $e, $time);
    }

    public function addIncompleteTest(Test $test, Throwable $t, float $time): void
    {
        $this->formatter->addIncompleteTest($test, $t, $time);
    }

    public function addRiskyTest(Test $test, Throwable $t, float $time): void
    {
        $this->formatter->addRiskyTest($test, $t, $time);
    }

    public function addSkippedTest(Test $test, Throwable $t, float $time): void
    {
        $this->formatter->addSkippedTest($test, $t, $time);
    }

    public function startTestSuite(TestSuite $suite): void
    {
        $this->formatter->startTestSuite($suite);
    }

    public function endTestSuite(TestSuite $suite): void
    {
        $this->formatter->endTestSuite($suite);
    }

    public function startTest(Test $test): void
    {
        $this->formatter->startTest($test);
    }

    public function endTest(Test $test, float $time): void
    {
        $this->formatter->endTest($test, $time);
    }
}
