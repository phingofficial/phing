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

namespace Phing\Test\Task\Ext\Http;

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\RedirectMiddleware;
use Phing\Exception\BuildException;

/**
 * @author Alexey Borzov <avb@php.net>
 *
 * @internal
 */
class HttpGetTaskTest extends BaseHttpTaskTest
{
    public function setUp(): void
    {
        if (!class_exists('\GuzzleHttp\Client')) {
            $this->markTestSkipped('The Http tasks depend on the guzzlehttp/guzzle package being installed.');
        }
        $this->configureProject(PHING_TEST_BASE . '/etc/tasks/ext/http/httpget.xml');
    }

    public function testMissingDir(): void
    {
        $this->expectException(BuildException::class);
        $this->expectExceptionMessage('Required attribute \'dir\' is missing');

        $this->executeTarget('missingDir');
    }

    public function testError404(): void
    {
        $this->createMockHandler([new Response(404, [], 'The file you seek is not here')]);

        $this->expectException(BuildException::class);
        $this->expectExceptionMessage('resulted in a `404 Not Found`');

        $this->executeTarget('error404');
    }

    public function testFileNamingOptions(): void
    {
        $this->executeTarget('mkdir');

        $this->createMockHandler(
            [
                new Response(200, [], 'This file is named explicitly'),
                new Response(
                    200,
                    [
                        'Content-Disposition' => 'attachment; filename="disposition.txt"',
                    ],
                    'This file is named according to Content-Disposition header'
                ),
                new Response(200, [], 'This file is named according to an URL part'),
            ]
        );
        $this->executeTarget('filenames');

        $this->assertStringEqualsFile(
            PHING_TEST_BASE . '/tmp/httpget/foobar.txt',
            'This file is named explicitly'
        );
        $this->assertStringEqualsFile(
            PHING_TEST_BASE . '/tmp/httpget/disposition.txt',
            'This file is named according to Content-Disposition header'
        );
        $this->assertStringEqualsFile(
            PHING_TEST_BASE . '/tmp/httpget/foo.bar',
            'This file is named according to an URL part'
        );

        $this->executeTarget('rmdir');
    }

    /**
     * The filename from Content-Disposition is used whatever the disposition type,
     * and the type is matched case-insensitively (RFC 6266).
     *
     * @dataProvider dispositionProvider
     */
    public function testFilenameFromContentDisposition(string $disposition): void
    {
        $this->executeTarget('mkdir');

        $this->createMockHandler(
            [
                new Response(200, ['Content-Disposition' => $disposition], 'Named by Content-Disposition'),
            ]
        );
        $this->executeTarget('disposition');

        $this->assertStringEqualsFile(
            PHING_TEST_BASE . '/tmp/httpget/disposition.txt',
            'Named by Content-Disposition'
        );
        $this->assertFileDoesNotExist(PHING_TEST_BASE . '/tmp/httpget/foo.bar');

        $this->executeTarget('rmdir');
    }

    public static function dispositionProvider(): array
    {
        return [
            'attachment lowercase' => ['attachment; filename="disposition.txt"'],
            'attachment uppercase' => ['ATTACHMENT; filename="disposition.txt"'],
            'attachment title case' => ['Attachment; filename="disposition.txt"'],
            'inline lowercase' => ['inline; filename="disposition.txt"'],
            'inline uppercase' => ['INLINE; filename="disposition.txt"'],
            'inline title case' => ['Inline; filename="disposition.txt"'],
        ];
    }

    public function testExplicitConfiguration(): void
    {
        $this->createMockHandler([new Response(404, [], '')]);

        try {
            $this->executeTarget('configuration');
        } catch (BuildException $e) {
            // ignore 404 Not Found response
        }

        $options = [
            'proxy' => 'socks5://localhost:1080/',
            'verify' => false,
            'allow_redirects' => true,
        ];

        $this->assertEquals($options['proxy'], $this->traces[0]['options']['proxy']);
        $this->assertEquals($options['verify'], $this->traces[0]['options']['verify']);
        $this->assertEquals(RedirectMiddleware::$defaultSettings, $this->traces[0]['options']['allow_redirects']);
    }

    public function testAuthentication(): void
    {
        $this->createMockHandler([new Response(404, [], '')]);

        try {
            $this->executeTarget('authentication');
        } catch (BuildException $e) {
            // ignore 404 Not Found response
        }

        $this->assertEquals(
            ['luser', 'secret', 'basic'],
            $this->traces[0]['options']['auth']
        );
    }

    public function testConfigAndHeaderTags(): void
    {
        $this->createMockHandler([new Response(404, [], '')]);

        try {
            $this->executeTarget('nested-tags');
        } catch (BuildException $e) {
            // ignore 404 Not Found response
        }

        $this->assertEquals(15, $this->traces[0]['options']['timeout']);
        $this->assertEquals('Phing HttpGetTask', $this->traces[0]['request']->getHeader('user-agent')[0]);
    }

    public function testConfigurationViaProperties(): void
    {
        $this->createMockHandler([new Response(404, [], '')]);

        try {
            $this->executeTarget('config-properties');
        } catch (BuildException $e) {
            // ignore 404 Not Found response
        }

        $options = [
            'proxy' => 'http://localhost:8080/',
            'timeout' => 20,
        ];

        $this->assertEquals($options['proxy'], $this->traces[0]['options']['proxy']);
        $this->assertEquals($options['timeout'], $this->traces[0]['options']['timeout']);
    }

    public function testConfigurationViaEmptyProperty(): void
    {
        $this->createMockHandler([new Response(404, [], '')]);

        try {
            $this->executeTarget('config-properties-empty');
        } catch (BuildException $e) {
            // ignore 404 Not Found response
        }

        $options = [
            'proxy' => null,
            'timeout' => 20,
        ];

        $this->assertEquals($options['proxy'], $this->traces[0]['options']['proxy']);
        $this->assertEquals($options['timeout'], $this->traces[0]['options']['timeout']);
    }
}
