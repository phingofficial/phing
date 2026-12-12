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

namespace Phing\Test\Task\Ext\PhpUnit\Formatter;

use Phing\Io\Writer;
use Phing\Project;
use Phing\Task\Ext\PhpUnit\Formatter\PlainPHPUnitResultFormatter;
use Phing\Task\Ext\PhpUnit\PHPUnitTask;
use Phing\Task\Ext\PhpUnit\Result\TestInfo;
use Phing\Task\Ext\PhpUnit\Result\TestProblem;
use Phing\Task\Ext\PhpUnit\Result\TestSuiteInfo;
use PHPUnit\Framework\TestCase;

class PlainPHPUnitResultFormatterTest extends TestCase
{
    public function testReportsFailureOfSuite(): void
    {
        $task = new PHPUnitTask();
        $task->setProject(new Project());
        $formatter = new PlainPHPUnitResultFormatter($task);
        $out = new class extends Writer {
            public string $buffer = '';

            public function write($buf, $off = null, $len = null)
            {
                $this->buffer .= $buf;
            }

            public function close()
            {
            }

            public function getResource()
            {
                return 'memory';
            }
        };
        $formatter->setOutput($out);
        $suite = new TestSuiteInfo('ExampleTest');
        $test = new TestInfo('ExampleTest', 'testFoo', 'testFoo', 'ExampleTest::testFoo');

        $formatter->startTestRun();
        $formatter->testSuiteStarted($suite);
        $formatter->testStarted($test);
        $formatter->testFailed($test, new TestProblem('Failure', 'Expected', diff: ' diff'), 0.1);
        $formatter->testFinished($test, 0.1, 1, '');
        $formatter->testSuiteFinished($suite);

        $this->assertStringStartsWith(
            "Testsuite: ExampleTest\nTests run: 1, Risky: 0, Warnings: 0, Failures: 1, Errors: 0",
            $out->buffer
        );
        $this->assertStringEndsWith("testFoo FAILED\nExpected diff\n", $out->buffer);
    }
}
