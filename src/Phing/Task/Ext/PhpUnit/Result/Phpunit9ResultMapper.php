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

namespace Phing\Task\Ext\PhpUnit\Result;

use PHPUnit\Framework\ExceptionWrapper;
use PHPUnit\Framework\ExpectationFailedException;
use PHPUnit\Framework\SelfDescribing;
use PHPUnit\Framework\Test;
use PHPUnit\Framework\TestFailure;
use PHPUnit\Framework\TestSuite;
use PHPUnit\Util\Filter;
use ReflectionClass;
use ReflectionException;
use Throwable;

/**
 * Converts PHPUnit 9 listener arguments into the version-neutral result types.
 *
 * Only load this class when PHPUnit 9 is installed: it calls APIs that later
 * PHPUnit versions removed.
 */
final class Phpunit9ResultMapper
{
    public static function test(Test $test): TestInfo
    {
        $name = method_exists($test, 'getName') ? $test->getName() : '';
        $methodName = $name;

        if (method_exists($test, 'usesDataProvider') && $test->usesDataProvider()) {
            $methodName = $test->getName(false);
        }

        $file = null;
        $line = null;
        $class = new ReflectionClass($test);

        if ($methodName !== '' && $class->hasMethod($methodName)) {
            $file = $class->getFileName() ?: null;
            $line = $class->getMethod($methodName)->getStartLine() ?: null;
        }

        return new TestInfo(
            $class->getName(),
            $methodName,
            $name,
            $test instanceof SelfDescribing ? $test->toString() : '',
            $file,
            $line
        );
    }

    public static function suite(TestSuite $suite): TestSuiteInfo
    {
        $file = null;

        if (class_exists($suite->getName(), false)) {
            try {
                $file = (new ReflectionClass($suite->getName()))->getFileName() ?: null;
            } catch (ReflectionException) {
            }
        }

        return new TestSuiteInfo($suite->getName(), $file);
    }

    public static function problem(Throwable $throwable): TestProblem
    {
        $message = $throwable->getMessage();
        $className = get_class($throwable);

        if ($throwable instanceof ExceptionWrapper) {
            $className = $throwable->getClassName();
            $previous = $throwable->getPreviousWrapped();

            if ($previous !== null) {
                $message = $previous->getMessage();
            }
        }

        $diff = '';

        if ($throwable instanceof ExpectationFailedException && $throwable->getComparisonFailure()) {
            $diff = $throwable->getComparisonFailure()->getDiff();
        }

        return new TestProblem(
            $className,
            $message,
            TestFailure::exceptionToString($throwable),
            Filter::getFilteredStacktrace($throwable),
            $diff
        );
    }

    public static function assertions(Test $test): int
    {
        return method_exists($test, 'getNumAssertions') ? $test->getNumAssertions() : 0;
    }

    public static function output(Test $test): string
    {
        if (method_exists($test, 'hasOutput') && method_exists($test, 'getActualOutput')) {
            return $test->hasOutput() ? $test->getActualOutput() : '';
        }

        return '';
    }
}
