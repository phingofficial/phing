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

namespace Phing\Test\Mapper;

use Phing\Mapper\GlobMapper;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @covers \Phing\Mapper\GlobMapper
 */
class GlobMapperTest extends TestCase
{
    public function testHandleDirSepIsDisabledByDefault(): void
    {
        $this->assertFalse((new GlobMapper())->getHandleDirSep());
    }

    /**
     * @dataProvider handleDirSepProvider
     */
    public function testHandleDirSep(string $source, ?array $expected): void
    {
        $mapper = $this->createMapper(true, true);

        $this->assertSame($expected, $mapper->main($source));
    }

    public static function handleDirSepProvider(): array
    {
        return [
            'single backslash' => ['src\Bar.php', ['build/Bar.txt']],
            // Separators are only converted for matching, the part matched by "*" keeps them (as in Ant).
            'nested backslashes' => ['src\foo\Bar.php', ['build/foo\Bar.txt']],
            'mixed separators' => ['src\foo/Bar.php', ['build/foo/Bar.txt']],
            'double backslash' => ['src\\\\Bar.php', ['build/\Bar.txt']],
            'forward slashes are unchanged' => ['src/Bar.php', ['build/Bar.txt']],
            'other directory' => ['lib\Bar.php', null],
            'leading backslash' => ['\src\Bar.php', null],
            'shorter than pattern' => ['src\\', null],
            'empty string' => ['', null],
            'case differs' => ['SRC\Bar.PHP', null],
        ];
    }

    /**
     * @dataProvider withoutHandleDirSepProvider
     */
    public function testWithoutHandleDirSep(string $source, ?array $expected): void
    {
        $mapper = $this->createMapper(false, true);

        $this->assertSame($expected, $mapper->main($source));
    }

    public static function withoutHandleDirSepProvider(): array
    {
        return [
            'single backslash' => ['src\Bar.php', null],
            'nested backslashes' => ['src\foo\Bar.php', null],
            'mixed separators' => ['src\foo/Bar.php', null],
            'forward slashes' => ['src/Bar.php', ['build/Bar.txt']],
            'nested forward slashes' => ['src/foo/Bar.php', ['build/foo/Bar.txt']],
        ];
    }

    /**
     * @dataProvider caseInsensitiveProvider
     */
    public function testHandleDirSepWhenCaseInsensitive(string $source, ?array $expected): void
    {
        $mapper = $this->createMapper(true, false);

        $this->assertSame($expected, $mapper->main($source));
    }

    public static function caseInsensitiveProvider(): array
    {
        return [
            'uppercase' => ['SRC\Bar.PHP', ['build/Bar.txt']],
            'title case' => ['Src\Bar.Php', ['build/Bar.txt']],
            'nested backslashes' => ['SRC\Foo\Bar.PHP', ['build/Foo\Bar.txt']],
            'other directory' => ['LIB\Bar.PHP', null],
        ];
    }

    private function createMapper(bool $handleDirSep, bool $caseSensitive): GlobMapper
    {
        $mapper = new GlobMapper();
        $mapper->setFrom('src/*.php');
        $mapper->setTo('build/*.txt');
        $mapper->setHandleDirSep($handleDirSep);
        $mapper->setCaseSensitive($caseSensitive);

        return $mapper;
    }
}
