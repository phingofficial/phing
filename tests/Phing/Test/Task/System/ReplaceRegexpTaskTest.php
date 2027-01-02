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

namespace Phing\Test\Task\System;

use Phing\Project;
use Phing\Test\Support\BuildFileTest;

/**
 * Test ReplaceRegexpTask.
 *
 * @author Siad Ardroumli <siad.ardroumli@gmail.com>
 *
 * @internal
 */
class ReplaceRegexpTaskTest extends BuildFileTest
{
    public function setUp(): void
    {
        $this->configureProject(
            PHING_TEST_BASE
            . '/etc/tasks/system/ReplaceRegexpTaskTest.xml'
        );
        $this->executeTarget('setup');
    }

    public function tearDown(): void
    {
        $this->executeTarget('clean');
    }

    public function testReplaceRegexp(): void
    {
        $this->executeTarget(__FUNCTION__);
        $this->assertStringEqualsFile('test.properties', 'NewProperty=12345');
    }

    public function testFailOnError(): void
    {
        $this->expectBuildExceptionContaining(
            __FUNCTION__,
            'failonerror has to fail',
            "Error reading file:"
        );
    }

    public function testFlags(): void
    {
        $this->executeTarget(__FUNCTION__);
        $this->assertStringEqualsFile('test.properties', 'NewProperty=12345');
    }

    public function testKeepFileOnRegexpError(): void
    {
        $contents = "OldProperty=Caf\xE9";
        file_put_contents('test.properties', $contents);

        $this->executeTarget(__FUNCTION__);

        $this->assertStringEqualsFile('test.properties', $contents);
        $this->assertInLogs('Error performing regexp replace: Pattern "OldProperty" failed', Project::MSG_WARN);
    }

    public function testFailOnRegexpError(): void
    {
        $contents = "OldProperty=Caf\xE9";
        file_put_contents('test.properties', $contents);

        $this->expectBuildExceptionContaining(
            __FUNCTION__,
            'failonerror has to fail',
            'Error performing regexp replace on file'
        );

        $this->assertStringEqualsFile('test.properties', $contents);
    }
}
