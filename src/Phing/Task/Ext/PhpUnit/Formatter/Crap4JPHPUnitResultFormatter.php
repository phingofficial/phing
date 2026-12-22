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

namespace Phing\Task\Ext\PhpUnit\Formatter;

use Phing\Task\Ext\PhpUnit\PHPUnitTask;
use Phing\Task\Ext\PhpUnit\PHPUnitUtil;
use PHPUnit\Runner\Version;
use SebastianBergmann\CodeCoverage\CodeCoverage;

/**
 * Prints Clover XML output of the test
 *
 * @author  Daniel Kreckel <daniel@kreckel.koeln>
 * @package phing.tasks.ext.formatter
 */
class Crap4JPHPUnitResultFormatter extends PHPUnitResultFormatter
{
    private ?CodeCoverage $coverage = null;
    /**
     * PHPUnit version
     *
     * @var string
     */
    private $version = null;

    /**
     * @param PHPUnitTask $parentTask
     */
    public function __construct(PHPUnitTask $parentTask)
    {
        parent::__construct($parentTask);
        $this->version = Version::id();
    }

    /**
     * @return string
     */
    public function getExtension()
    {
        return '.xml';
    }

    /**
     * @return string
     */
    public function getPreferredOutfile()
    {
        return 'crap4j-coverage';
    }

    public function processCodeCoverage(?CodeCoverage $coverage): void
    {
        $this->coverage = $coverage;
    }

    public function endTestRun()
    {
        $coverage = $this->coverage;
        if (!empty($coverage)) {
            $crapClass = '\SebastianBergmann\CodeCoverage\Report\Crap4j';
            $crap = new $crapClass();
            $contents = $crap->process(PHPUnitUtil::coverageReportInput($crap, $coverage));
            if ($this->out) {
                $this->out->write($contents);
                $this->out->close();
            }
        }
        parent::endTestRun();
    }
}
