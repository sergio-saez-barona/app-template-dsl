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
use MyApp\Model\Priority;
use Ssaezba\AppSupport\Console\Argument;
use Ssaezba\AppSupport\Console\Command;
use Ssaezba\ParserSupport\ParseError;

class ParseCommand extends Command
{
    public function __construct()
    {
        parent::__construct();
        $this->setName("parse");
        $this->setDescription("Parses a task file and prints its board");
        $this->setUsage("parse <file>");
    }

    public function boot(): void
    {
        $this->addArgument(new Argument("file", "File with the task lists", true));
    }

    public function execute(): void
    {
        try {
            $board = (new TaskLoader())->load($this->getActualArguments()[0]);
        } catch (ParseError $error) {
            fwrite(STDERR, $error->getMessage() . "\n");
            exit(1);
        }
        foreach ($board->getLists() as $list) {
            echo $list->getName() . " (" . $list->countPending() . " pending)\n";
            foreach ($list->getTasks() as $task) {
                echo sprintf(
                    "  [%s] %s (%s)%s\n",
                    $task->isDone() ? "x" : " ",
                    $task->getTitle(),
                    Priority::toString($task->getPriority()),
                    $task->isUrgent() ? " urgent" : ""
                );
            }
        }
    }
}
