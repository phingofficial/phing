<?php

namespace Phing\Test\Task\Ext\PhpUnit;

use DOMDocument;
use DOMXPath;
use Phing\Task\Ext\PhpUnit\PHPUnitReportTask;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
class PHPUnitReportTaskTest extends TestCase
{
    /**
     * @dataProvider reportDocuments
     */
    public function testNormalizeReportWithWhitespaceAndMultipleContainers(string $xml): void
    {
        $xpath = $this->normalize($xml);
        $this->assertSame(2, $xpath->query('/testsuites/testsuite[@package="Example"]')->length);
        $this->assertSame(2, $xpath->query('/testsuites/testsuite/testcase')->length);
        $this->assertSame(0, $xpath->query('/testsuites/testsuite/testsuite')->length);
    }

    public static function reportDocuments(): array
    {
        $suite = '<testsuite name="ExampleTest" namespace="Example"><testcase name="example"/></testsuite>';
        $documents = [];
        foreach ([false, true] as $nested) {
            $container = $nested ? "<testsuite>\n{$suite}\n</testsuite>" : $suite;
            $xml = "<testsuites>\n<testsuite>\n{$container}\n</testsuite>\n"
                . "<testsuite>\n{$container}\n</testsuite>\n</testsuites>";
            $documents[($nested ? 'nested' : 'shallow') . ' formatted'] = [$xml];
            $documents[($nested ? 'nested' : 'shallow') . ' compact'] = [str_replace("\n", '', $xml)];
            $documents[($nested ? 'nested' : 'shallow') . ' leading comment'] = ['<!-- report -->' . $xml];
        }

        return $documents;
    }

    /**
     * @dataProvider dataProviderReportDocuments
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('dataProviderReportDocuments')]
    public function testNormalizeReportKeepsTestsOfClassWithDataProvider(string $xml): void
    {
        $xpath = $this->normalize($xml);
        $this->assertSame(['MixTest'], array_map(
            fn ($suite) => $suite->getAttribute('name'),
            iterator_to_array($xpath->query('/testsuites/testsuite'))
        ));
        $this->assertEquals(3, $xpath->evaluate('sum(/testsuites/testsuite/@tests)'));
        $listed = '/testsuites/testsuite/testcase | /testsuites/testsuite/testsuite/testcase';
        $this->assertSame(3, $xpath->query($listed)->length);
    }

    public static function dataProviderReportDocuments(): array
    {
        $class = '<testsuite name="MixTest" file="MixTest.php" tests="3"><testcase name="testBroken"/>'
            . '<testsuite name="MixTest::testData" tests="2"><testcase name="a"/><testcase name="b"/></testsuite>'
            . '</testsuite>';
        $container = fn ($content) => "<testsuite name=\"\" tests=\"3\">{$content}</testsuite>";

        return [
            'single class' => ["<testsuites>{$class}</testsuites>"],
            'one container' => ['<testsuites>' . $container($class) . '</testsuites>'],
            'two containers' => ['<testsuites>' . $container($container($class)) . '</testsuites>'],
        ];
    }

    private function normalize(string $xml): DOMXPath
    {
        $document = new DOMDocument();
        $document->loadXML($xml);

        $task = new class extends PHPUnitReportTask {
            public function normalize(DOMDocument $document): void
            {
                $this->fixDocument($document);
            }
        };
        $task->normalize($document);

        return new DOMXPath($document);
    }
}
