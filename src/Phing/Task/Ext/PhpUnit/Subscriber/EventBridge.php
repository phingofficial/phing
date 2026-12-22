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

namespace Phing\Task\Ext\PhpUnit\Subscriber;

use Phing\Exception\BuildException;
use PHPUnit\Event\Event;
use PHPUnit\Event\EventFacadeIsSealedException;
use PHPUnit\Event\Facade;
use PHPUnit\Event\Tracer\Tracer;
use PHPUnit\Runner\DeprecationCollector\Facade as DeprecationCollector;
use PHPUnit\TestRunner\TestResult\Facade as TestResultFacade;

/**
 * Receives every PHPUnit 11+ event and hands it to the translator of the
 * test run in progress.
 *
 * PHPUnit accepts event listeners only until its event facade is sealed,
 * once per process, so one bridge is installed and reused by every
 * <phpunit> task the process runs.
 */
final class EventBridge implements Tracer
{
    private static ?self $instance = null;

    private ?EventTranslator $translator = null;

    /**
     * Requires PHPUnit's configuration registry to be initialized.
     *
     * @throws BuildException when PHPUnit sealed its event facade already,
     *                        such as when Phing runs inside a PHPUnit 11+
     *                        test
     */
    public static function install(): self
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        $bridge = new self();

        try {
            Facade::instance()->registerTracer($bridge);
            // Both register event subscribers on first use, which PHPUnit
            // only allows before sealing; running tests uses both
            TestResultFacade::init();
            DeprecationCollector::init();
            Facade::instance()->seal();
        } catch (EventFacadeIsSealedException $e) {
            throw new BuildException(
                'Cannot run PHPUnit 11+ tests in a process where PHPUnit already started, '
                . 'such as from within a PHPUnit test',
                $e
            );
        }

        return self::$instance = $bridge;
    }

    public function forwardTo(?EventTranslator $translator): void
    {
        $this->translator = $translator;
    }

    public function trace(Event $event): void
    {
        $this->translator?->handle($event);
    }
}
