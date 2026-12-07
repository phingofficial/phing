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

namespace Phing\Test\Task\Ext\Archive;

use Archive_Tar;
use Phing\Test\Support\BuildFileTest;

/**
 * Tests the Tar task.
 *
 * @internal
 */
class TarTaskTest extends BuildFileTest
{
    private string $fixtureDir;
    private int $originalErrorReporting;

    public function setUp(): void
    {
        $this->originalErrorReporting = error_reporting();
        error_reporting($this->originalErrorReporting & ~E_DEPRECATED);
        $this->fixtureDir = PHING_TEST_BASE . '/etc/tasks/ext/tar-tmp';
        @mkdir($this->fixtureDir . '/relative', 0777, true);
        file_put_contents($this->fixtureDir . '/build.xml', 'fixture');
        file_put_contents($this->fixtureDir . '/relative/input.txt', 'relative');
        $this->configureProject(PHING_TEST_BASE . '/etc/tasks/ext/TarTaskTest.xml');
    }

    public function tearDown(): void
    {
        error_reporting($this->originalErrorReporting);
        foreach (['referenced.tar.bz2', 'relative.tar.bz2', 'basedir.tar.bz2', 'prefix.tar.bz2', 'nested.tar.bz2'] as $archive) {
            @unlink($this->fixtureDir . '/' . $archive);
        }
        @unlink($this->fixtureDir . '/build.xml');
        @unlink($this->fixtureDir . '/relative/input.txt');
        @rmdir($this->fixtureDir . '/relative');
        @rmdir($this->fixtureDir);
    }

    public function testReferencedFilesetArchivesBuildFileWithRelativeEntryName(): void
    {
        $this->executeTarget('referenced');
        $archive = new Archive_Tar($this->fixtureDir . '/referenced.tar.bz2');
        $contents = $archive->listContent();

        $this->assertIsArray($contents);
        $this->assertSame(['build.xml'], array_column($contents, 'filename'));
    }

    public function testRelativeFilesetArchivesFileWithRelativeEntryName(): void
    {
        $this->executeTarget('relative');
        $archive = new Archive_Tar($this->fixtureDir . '/relative.tar.bz2');
        $contents = $archive->listContent();

        $this->assertIsArray($contents);
        $this->assertSame(['input.txt'], array_column($contents, 'filename'));
    }

    public function testBasedirArchiveRetainsRelativeEntryName(): void
    {
        $this->executeTarget('basedir');

        $this->assertSame(['build.xml', 'relative/input.txt'], $this->getEntryNames('basedir'));
    }

    public function testPrefixIsAppliedToEntryName(): void
    {
        $this->executeTarget('prefix');

        $this->assertSame(['bundle/build.xml'], $this->getEntryNames('prefix'));
    }

    public function testNestedTarFileSetKeepsPrefixAndRelativeEntryName(): void
    {
        $this->executeTarget('nested');

        $this->assertSame(['build.xml'], $this->getEntryNames('nested'));
    }

    private function getEntryNames(string $archiveName): array
    {
        $archive = new Archive_Tar($this->fixtureDir . '/' . $archiveName . '.tar.bz2');
        $contents = $archive->listContent();

        $this->assertIsArray($contents);

        return array_column($contents, 'filename');
    }
}
