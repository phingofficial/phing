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

namespace Phing\Test\Filter;

use Phing\Io\FileUtils;
use Phing\Io\IOException;
use Phing\Test\Support\BuildFileTest;

/**
 * @author  Michiel Rook <mrook@php.net>
 *
 * @internal
 */
class StripPhpCommentsTest extends BuildFileTest
{
    /**
     * @var FileUtils
     */
    protected $fu;

    public function setUp(): void
    {
        $this->configureProject(PHING_TEST_BASE . '/etc/filters/stripphpcomments.xml');
        $this->fu = new FileUtils();
    }

    public function tearDown(): void
    {
        $this->executeTarget('cleanup');
    }

    /**
     * @throws IOException
     * @requires OSFAMILY Windows|Linux
     */
    public function testStripPhpComments(): void
    {
        $this->executeTarget(__FUNCTION__);

        $expectedFile = $this->getProject()->resolveFile('expected/stripphpcomments.test');
        $resultFile = $this->getProject()->resolveFile('result/stripphpcomments.test');

        $expected = file_get_contents($expectedFile->getAbsolutePath());
        $result = file_get_contents($resultFile->getAbsolutePath());

        $this->assertEquals($expected, $result, "Files don't match!");
    }

    /**
     * Files are read in blocks of 64 KB, a comment can continue in the next one.
     */
    public function testStripPhpCommentsFromLargeFile(): void
    {
        $source = $expected = "<?php\n";
        for ($i = 0; $i < 2000; ++$i) {
            $source .= "/**\n * Returns {$i}.\n * No more, no less.\n */\nfunction number{$i}() { return {$i}; } // {$i}\n";
            $expected .= "\nfunction number{$i}() { return {$i}; } \n";
        }

        $this->assertGreaterThan(2 * 65536, strlen($source));
        $this->assertSame($expected, $this->copyWithFilter('testLargeFile', $source));
    }

    /**
     * Filters like prefixlines ask for one character at a time.
     */
    public function testStripPhpCommentsBeforePrefixLines(): void
    {
        $source = "<?php\n/* one */\necho '# two'; # three\n";

        $this->assertSame(
            "> <?php\n> \n> echo '# two'; \n",
            $this->copyWithFilter('testBeforePrefixLines', $source)
        );
    }

    /**
     * The filters before this one get the whole file, not blocks which are cut inside of a line.
     */
    public function testStripPhpCommentsAfterReplaceTokensInLargeFile(): void
    {
        $line = "echo 'some text'; // comment\n";
        $source = "<?php\n" . str_repeat($line, 2250);
        $source .= str_repeat(' ', 65536 - strlen($source) - 3) . "@NAME@\n" . str_repeat($line, 100);

        $this->executeTarget('init');
        file_put_contents($this->getProject()->resolveFile('result/source.php')->getAbsolutePath(), $source);
        $this->executeTarget('testLoadLargeFile');

        $this->assertPropertyEquals('loaded', str_replace(['@NAME@', '// comment'], ['x', ''], $source));
    }

    public function testStripPhpCommentsFromProperty(): void
    {
        $this->executeTarget('testProperty');

        $this->assertPropertyEquals('concatenated', '<?php echo 1;  echo 2; ');
        $this->assertPropertyEquals('constants', 'ONE=1' . PHP_EOL);
        $this->assertPropertyEquals('empty', '');
    }

    private function copyWithFilter(string $target, string $source): string
    {
        $this->executeTarget('init');
        $result = $this->getProject()->resolveFile('result');
        file_put_contents($result->getAbsolutePath() . '/source.php', $source);
        $this->executeTarget($target);

        return file_get_contents($result->getAbsolutePath() . '/filtered.php');
    }
}
