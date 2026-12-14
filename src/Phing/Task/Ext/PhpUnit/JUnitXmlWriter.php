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

use DOMDocument;
use DOMElement;
use Phing\Task\Ext\PhpUnit\Result\TestInfo;
use Phing\Task\Ext\PhpUnit\Result\TestProblem;
use Phing\Task\Ext\PhpUnit\Result\TestSuiteInfo;

/**
 * Builds a log of the test execution in the XML markup of the JUnit Ant task,
 * from results reported by any supported PHPUnit version.
 */
class JUnitXmlWriter
{
    private DOMDocument $document;

    private DOMElement $root;

    /**
     * @var DOMElement[]
     */
    private array $testSuites = [];

    /**
     * @var int[]
     */
    private array $testSuiteTests = [0];

    /**
     * @var int[]
     */
    private array $testSuiteAssertions = [0];

    /**
     * @var int[]
     */
    private array $testSuiteErrors = [0];

    /**
     * @var int[]
     */
    private array $testSuiteFailures = [0];

    /**
     * @var int[]
     */
    private array $testSuiteSkipped = [0];

    /**
     * @var float[]
     */
    private array $testSuiteTimes = [0];

    private int $testSuiteLevel = 0;

    private ?DOMElement $currentTestCase = null;

    public function __construct(private bool $reportUselessTests = false)
    {
        $this->document = new DOMDocument('1.0', 'UTF-8');
        $this->document->formatOutput = true;

        $this->root = $this->document->createElement('testsuites');
        $this->document->appendChild($this->root);
    }

    public function addError(TestInfo $test, TestProblem $problem): void
    {
        $this->addFault($test, $problem, 'error');
        $this->testSuiteErrors[$this->testSuiteLevel]++;
    }

    public function addWarning(TestInfo $test, TestProblem $problem): void
    {
        $this->addFault($test, $problem, 'warning');
        $this->testSuiteFailures[$this->testSuiteLevel]++;
    }

    public function addFailure(TestInfo $test, TestProblem $problem): void
    {
        $this->addFault($test, $problem, 'failure');
        $this->testSuiteFailures[$this->testSuiteLevel]++;
    }

    public function addIncomplete(): void
    {
        $this->addSkippedElement();
    }

    public function addSkipped(): void
    {
        $this->addSkippedElement();
    }

    public function addRisky(TestProblem $problem): void
    {
        if (!$this->reportUselessTests || $this->currentTestCase === null) {
            return;
        }

        $error = $this->document->createElement(
            'error',
            self::prepareString("Risky Test\n" . $problem->stackTrace)
        );

        $error->setAttribute('type', $problem->className);

        $this->currentTestCase->appendChild($error);

        $this->testSuiteErrors[$this->testSuiteLevel]++;
    }

    public function startTestSuite(TestSuiteInfo $suite): void
    {
        $testSuite = $this->document->createElement('testsuite');
        $testSuite->setAttribute('name', $suite->name);

        if ($suite->file !== null) {
            $testSuite->setAttribute('file', $suite->file);
        }

        if ($this->testSuiteLevel > 0) {
            $this->testSuites[$this->testSuiteLevel]->appendChild($testSuite);
        } else {
            $this->root->appendChild($testSuite);
        }

        $this->testSuiteLevel++;
        $this->testSuites[$this->testSuiteLevel] = $testSuite;
        $this->testSuiteTests[$this->testSuiteLevel] = 0;
        $this->testSuiteAssertions[$this->testSuiteLevel] = 0;
        $this->testSuiteErrors[$this->testSuiteLevel] = 0;
        $this->testSuiteFailures[$this->testSuiteLevel] = 0;
        $this->testSuiteSkipped[$this->testSuiteLevel] = 0;
        $this->testSuiteTimes[$this->testSuiteLevel] = 0;
    }

    public function endTestSuite(): void
    {
        $level = $this->testSuiteLevel;
        $testSuite = $this->testSuites[$level];

        $testSuite->setAttribute('tests', (string) $this->testSuiteTests[$level]);
        $testSuite->setAttribute('assertions', (string) $this->testSuiteAssertions[$level]);
        $testSuite->setAttribute('errors', (string) $this->testSuiteErrors[$level]);
        $testSuite->setAttribute('failures', (string) $this->testSuiteFailures[$level]);
        $testSuite->setAttribute('skipped', (string) $this->testSuiteSkipped[$level]);
        $testSuite->setAttribute('time', sprintf('%F', $this->testSuiteTimes[$level]));

        if ($level > 1) {
            $this->testSuiteTests[$level - 1] += $this->testSuiteTests[$level];
            $this->testSuiteAssertions[$level - 1] += $this->testSuiteAssertions[$level];
            $this->testSuiteErrors[$level - 1] += $this->testSuiteErrors[$level];
            $this->testSuiteFailures[$level - 1] += $this->testSuiteFailures[$level];
            $this->testSuiteSkipped[$level - 1] += $this->testSuiteSkipped[$level];
            $this->testSuiteTimes[$level - 1] += $this->testSuiteTimes[$level];
        }

        $this->testSuiteLevel--;
    }

    public function startTest(TestInfo $test): void
    {
        $testCase = $this->document->createElement('testcase');
        $testCase->setAttribute('name', $test->name);

        if ($test->file !== null) {
            $testCase->setAttribute('class', $test->className);
            $testCase->setAttribute('classname', str_replace('\\', '.', $test->className));
            $testCase->setAttribute('file', $test->file);
            $testCase->setAttribute('line', (string) $test->line);
        }

        $this->currentTestCase = $testCase;
    }

    public function endTest(float $time, int $assertions, string $output): void
    {
        if ($this->currentTestCase === null) {
            return;
        }

        $this->testSuiteAssertions[$this->testSuiteLevel] += $assertions;

        $this->currentTestCase->setAttribute('assertions', (string) $assertions);
        $this->currentTestCase->setAttribute('time', sprintf('%F', $time));

        $this->testSuites[$this->testSuiteLevel]->appendChild($this->currentTestCase);

        $this->testSuiteTests[$this->testSuiteLevel]++;
        $this->testSuiteTimes[$this->testSuiteLevel] += $time;

        if ($output !== '') {
            $systemOut = $this->document->createElement('system-out', self::prepareString($output));

            $this->currentTestCase->appendChild($systemOut);
        }

        $this->currentTestCase = null;
    }

    public function getXML(): string
    {
        return $this->document->saveXML();
    }

    private function addFault(TestInfo $test, TestProblem $problem, string $type): void
    {
        if ($this->currentTestCase === null) {
            return;
        }

        $buffer = '';

        if ($test->displayName !== '') {
            $buffer = $test->displayName . "\n";
        }

        $buffer .= $problem->description . "\n" . $problem->stackTrace;

        $fault = $this->document->createElement($type, self::prepareString($buffer));
        $fault->setAttribute('type', $problem->className);

        $this->currentTestCase->appendChild($fault);
    }

    private function addSkippedElement(): void
    {
        if ($this->currentTestCase === null) {
            return;
        }

        $this->currentTestCase->appendChild($this->document->createElement('skipped'));

        $this->testSuiteSkipped[$this->testSuiteLevel]++;
    }

    /**
     * Escapes text for an XML text node, as PHPUnit's own XML loggers do.
     */
    private static function prepareString(string $string): string
    {
        if (!mb_check_encoding($string, 'UTF-8')) {
            $string = mb_convert_encoding($string, 'UTF-8');
        }

        return preg_replace(
            '/[\\x00-\\x08\\x0b\\x0c\\x0e-\\x1f\\x7f]/',
            '',
            htmlspecialchars($string, ENT_QUOTES)
        );
    }
}
