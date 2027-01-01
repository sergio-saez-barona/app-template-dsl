<?php
/**
 * This file is part of ssaezba/app-template-dsl.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2026-2027 Sergio Sáez
 * @license MIT
 */

namespace MyApp\App\Commands;

use MyApp\Input\TaskLoader;
use Ssaezba\AppSupport\Console\Argument;
use Ssaezba\AppSupport\Console\Command;

class CheckCommand extends Command
{
    public function __construct()
    {
        parent::__construct();
        $this->setName("check");
        $this->setDescription("Loads a task file only, to find its syntax and semantic errors");
        $this->setUsage("check <file>");
    }

    public function boot(): void
    {
        $this->addArgument(new Argument("file", "File with the task lists", true));
    }

    public function execute(): void
    {
        $filename = $this->getActualArguments()[0];
        if (!(new TaskLoader())->check($filename)) {
            exit(1);
        }
        echo "$filename: OK\n";
    }
}
