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

use Phing\Mapper\RegexpMapper;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @covers \Phing\Mapper\RegexpMapper
 */
class RegexpMapperTest extends TestCase
{
    public function testHandleDirSepIsDisabledByDefault(): void
    {
        $this->assertFalse((new RegexpMapper())->getHandleDirSep());
    }

    /**
     * @dataProvider handleDirSepProvider
     */
    public function testHandleDirSep(string $source, ?array $expected): void
    {
        $mapper = $this->createMapper('^src/(.*)\.php$', true);

        $this->assertSame($expected, $mapper->main($source));
    }

    public static function handleDirSepProvider(): array
    {
        return [
            'single backslash' => ['src\Bar.php', ['build/Bar.txt']],
            // The whole name is converted, so the captured group contains forward slashes too.
            'nested backslashes' => ['src\foo\Bar.php', ['build/foo/Bar.txt']],
            'mixed separators' => ['src\foo/Bar.php', ['build/foo/Bar.txt']],
            'double backslash' => ['src\\\\Bar.php', ['build//Bar.txt']],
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
        $mapper = $this->createMapper('^src/(.*)\.php$', false);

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
     * A pattern that expects a backslash can no longer match once backslashes are converted.
     *
     * @dataProvider backslashPatternProvider
     */
    public function testPatternWithBackslash(bool $handleDirSep, ?array $expected): void
    {
        $mapper = $this->createMapper('^src\\\\(.*)\.php$', $handleDirSep);

        $this->assertSame($expected, $mapper->main('src\Bar.php'));
    }

    public static function backslashPatternProvider(): array
    {
        return [
            'without handleDirSep' => [false, ['build/Bar.txt']],
            'with handleDirSep' => [true, null],
        ];
    }

    private function createMapper(string $from, bool $handleDirSep): RegexpMapper
    {
        $mapper = new RegexpMapper();
        $mapper->setFrom($from);
        $mapper->setTo('build/\1.txt');
        $mapper->setHandleDirSep($handleDirSep);

        return $mapper;
    }
}
