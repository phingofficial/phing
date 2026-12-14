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

namespace Phing\Test\Task\Ext\PhpUnit;

use Phing\Task\Ext\PhpUnit\JUnitXmlWriter;
use Phing\Task\Ext\PhpUnit\Result\TestInfo;
use Phing\Task\Ext\PhpUnit\Result\TestProblem;
use Phing\Task\Ext\PhpUnit\Result\TestSuiteInfo;
use PHPUnit\Framework\TestCase;
use SimpleXMLElement;

class JUnitXmlWriterTest extends TestCase
{
    public function testWritesFailedTestCase(): void
    {
        $writer = new JUnitXmlWriter();
        $test = new TestInfo('Ns\ExampleTest', 'testFoo', 'testFoo', 'Ns\ExampleTest::testFoo', 'Example.php', 12);

        $writer->startTestSuite(new TestSuiteInfo('Ns\ExampleTest'));
        $writer->startTest($test);
        $writer->addFailure($test, new TestProblem('Failure', 'Expected', 'Expected <a>', 'Example.php:13'));
        $writer->endTest(0.5, 2, 'printed');
        $writer->endTestSuite();

        $xml = new SimpleXMLElement($writer->getXML());
        $this->assertSame('1', (string) $xml->testsuite['failures']);
        $this->assertSame('Ns.ExampleTest', (string) $xml->testsuite->testcase['classname']);
        $this->assertSame(
            "Ns\ExampleTest::testFoo\nExpected <a>\nExample.php:13",
            (string) $xml->testsuite->testcase->failure
        );
        $this->assertSame('printed', (string) $xml->testsuite->testcase->{'system-out'});
    }
}
