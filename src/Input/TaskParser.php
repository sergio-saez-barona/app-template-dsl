<?php
/**
 * This file is part of ssaezba/app-template-dsl.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2026-2027 Sergio Sáez
 * @license MIT
 */

namespace MyApp\Input;

use MyApp\Model\Task;
use MyApp\Parser\Parser;
use Ssaezba\ParserSupport\ModelCheckTrait;
use Ssaezba\ParserSupport\ScannerBase;

class TaskParser extends Parser
{
    // beginRule()/endRule() call the optional beginRule<Rule>(), endRule<Rule>() and check<Type>() methods
    use ModelCheckTrait;

    protected function init(): void
    {
        $this->initRuleStack();
    }

    protected function getScanner(): ScannerBase
    {
        if (is_null($this->scanner)) {
            $this->setScanner(new TaskScanner());
        }
        return $this->scanner;
    }

    // Semantic check called at the end of every rule that creates a Task
    protected function checkTask(Task $task): void
    {
        if (trim($task->getTitle()) === "") {
            $task->semanticError("The title of a task cannot be empty");
        }
    }
}
