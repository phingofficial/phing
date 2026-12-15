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

namespace Phing\Test\Listener;

use Exception;
use Phing\Io\FileUtils;
use Phing\Listener\BuildEvent;
use Phing\Listener\JsonLogger;
use Phing\Project;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
class JsonLoggerTest extends TestCase
{
    private string $logFile;

    protected function setUp(): void
    {
        $this->logFile = tempnam(FileUtils::getTempDir(), 'phing-json-logger');
    }

    protected function tearDown(): void
    {
        @unlink($this->logFile);
    }

    /**
     * @test
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function logsMessageText(): void
    {
        $build = $this->runBuild('hello');

        $this->assertSame('hello', $build['message'][0]['_']);
        $this->assertSame('info', $build['message'][0]['@attribute']['priority']);
    }

    /**
     * "0" is falsy in PHP, but it is still text.
     *
     * @test
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function logsZeroAsMessageText(): void
    {
        $build = $this->runBuild('0');

        $this->assertSame('0', $build['message'][0]['_']);
    }

    /**
     * @test
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function omitsTextKeyWhenElementHasNoText(): void
    {
        $build = $this->runBuild('hello');

        $this->assertArrayHasKey('time', $build['@attribute']);
        $this->assertArrayNotHasKey('_', $build);
    }

    /**
     * @test
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function logsBuildFailure(): void
    {
        $build = $this->runBuild('hello', new Exception('oops'));

        $this->assertSame('oops', $build['@attribute']['error']);
        $this->assertNotEmpty($build['stacktrace'][0]['_']);
    }

    /**
     * Simulates a build logging a single message, and returns the decoded "build" element.
     */
    private function runBuild(string $message, ?Exception $exception = null): array
    {
        $project = new Project();
        $project->setProperty('JsonLogger.file', $this->logFile);

        $event = new BuildEvent($project);
        $event->setMessage($message, Project::MSG_INFO);
        if (null !== $exception) {
            $event->setException($exception);
        }

        $logger = new JsonLogger();
        $logger->buildStarted($event);
        $logger->messageLogged($event);
        $logger->buildFinished($event);

        $log = json_decode(file_get_contents($this->logFile), true, 512, JSON_THROW_ON_ERROR);

        return $log['build'][0];
    }
}
