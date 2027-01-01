<?php

namespace Phing\Task\Ext;

use Exception;
use Phing\Exception\BuildException;
use Phing\Io\{FileSystem, UnixFileSystem, WindowsFileSystem};
use Phing\{Project, Task};
use Phing\Task\System\ExecTask;
use Phing\Type\Commandline;
use Throwable;

/**
 * Opens a file or URL in the user's preferred application.
 *
 * @author Jawira Portugal <dev@tugal.be>
 */
class OpenTask extends Task
{
    /**
     * @var string Can be a file, directory or URL
     */
    protected $path;

    /**
     * @var UnixFileSystem|WindowsFileSystem
     */
    protected $fileSystem;

    /**
     * @var ExecTask
     */
    protected $execTask;

    /**
     * Path to be opened later
     */
    public function setPath(string $path): void
    {
        $this->path = $path;
    }

    /**
     * Initialize dependencies
     */
    public function init(): void
    {
        $this->path       = '';
        $this->fileSystem = FileSystem::getFileSystem();
        $this->execTask   = new ExecTask();
    }

    /**
     * Main method
     */
    public function main(): void
    {
        try {
            $this->log("Path: $this->path", Project::MSG_VERBOSE);
            if (empty($this->path)) {
                throw new Exception('"path" is required');
            }
            $executable = $this->retrieveOpenerTool();
            $this->openPath($executable, $this->path);
        } catch (Throwable $th) {
            $this->log($th->getMessage(), Project::MSG_ERR);
            throw new BuildException("Error while opening $this->path");
        }
    }

    /**
     * Retrieves right opener tool to call according to current OS
     */
    public function retrieveOpenerTool(): string
    {
        if ($this->fileSystem instanceof WindowsFileSystem) {
            // Built into cmd.exe, so it usually isn't on the PATH
            return $this->fileSystem->which('start', 'start');
        }

        $which = null;

        foreach (['xdg-open', 'wslview', 'open'] as $executable) {
            $which = $this->fileSystem->which($executable, null);
            if ($which) {
                $this->log("Opener tool found: $which", Project::MSG_VERBOSE);
                break;
            }
        }

        if (empty($which)) {
            throw new Exception('Cannot retrieve opener tool');
        }

        return $which;
    }

    /**
     * Run executable with path as argument
     */
    protected function openPath(string $executable, string $path): void
    {
        $this->log("Opening $path");

        if ($this->fileSystem instanceof WindowsFileSystem) {
            $this->openPathOnWindows($executable, $path);

            return;
        }

        $this->execTask->setProject($this->getProject());
        $this->execTask->setLocation($this->getLocation());
        $this->execTask->setExecutable($executable);
        $this->execTask->setSpawn(true);
        $this->execTask->setPassthru(false);
        $this->execTask->setEscape(true);
        $this->execTask->createArg()->setValue($path);
        $this->execTask->main();
    }

    /**
     * Run "start" with path as argument, after an empty window title
     */
    protected function openPathOnWindows(string $executable, string $path): void
    {
        $isUrl = 1 === preg_match('/^[a-z][a-z0-9+.-]+:/i', $path);

        // "start" shows a dialog and waits if the path does not exist
        if (!$isUrl && !$this->getProject()->resolveFile($path)->exists()) {
            $this->log("$path does not exist", Project::MSG_WARN);

            return;
        }

        // cmd.exe expands %NAME% even inside quotes. %cd:~,% is always empty,
        // so putting it after each % leaves just the % itself
        $path = str_replace(['"', '%'], ['%22', '%%cd:~,%'], $path);

        proc_open(
            Commandline::quoteArgument($executable) . ' "" "' . $path . '"',
            [['file', 'NUL', 'r'], ['file', 'NUL', 'w'], ['file', 'NUL', 'w']],
            $pipes,
            $this->getProject()->getBasedir()->getPath()
        );
    }
}
