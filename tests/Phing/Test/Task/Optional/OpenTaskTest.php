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

namespace Phing\Test\Task\Optional;

use Phing\Io\FileUtils;
use Phing\Project;
use Phing\Test\Support\BuildFileTest;

/**
 * @internal
 * @covers \Phing\Task\Ext\OpenTask
 * @author Jawira Portugal <dev@tugal.be>
 */
class OpenTaskTest extends BuildFileTest
{
    /** @var string */
    private $originalPath;

    public function setUp(): void
    {
        $this->configureProject(PHING_TEST_BASE . '/etc/tasks/ext/OpenTaskTest.xml');

        // Use a fake opener, so the tests don't really open anything
        $this->originalPath = getenv('PATH');
        putenv('PATH=' . PHING_TEST_BASE . '/etc/tasks/ext/open' . PATH_SEPARATOR . $this->originalPath);
    }

    public function tearDown(): void
    {
        putenv('PATH=' . $this->originalPath);
    }

    public function testOpenXml(): void
    {
        $this->executeTarget(__FUNCTION__);
        $this->assertInLogs('Opening OpenTaskTest.xml', Project::MSG_INFO);
    }

    public function testPathNotSet(): void
    {
        $this->expectBuildException(__FUNCTION__, 'Error while opening');
        $this->assertInLogs('"path" is required', Project::MSG_ERR);
    }

    public function testInvalidPath(): void
    {
        $this->executeTarget(__FUNCTION__);
        $this->assertInLogs('Opening /foo/bar/baz', Project::MSG_INFO);
    }

    public function testOpenUrl(): void
    {
        $file = tempnam(FileUtils::getTempDir(), 'phing-opentest-');
        putenv('OPENED_FILE=' . $file);
        $this->executeTarget(__FUNCTION__);
        putenv('OPENED_FILE');
        for ($i = 0; $i < 50 && '' === file_get_contents($file); ++$i) {
            usleep(100000);
        }
        $opened = trim(file_get_contents($file), "\"\r\n");
        unlink($file);
        $this->assertSame('http://localhost/?a=1&b=c%20d&e=%PATH%%CMDCMDLINE:~-1%', $opened);
    }
}
