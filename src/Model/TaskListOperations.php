<?php
/**
 * This file is part of ssaezba/dsl-app-template.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2026 Sergio Sáez
 * @license MIT
 */

namespace MyApp\Model;

trait TaskListOperations
{
    // countPending () : EInt
    public function countPending(): int
    {
        $pending = 0;
        foreach ($this->getTasks() as $task) {
            if (!$task->isDone()) {
                $pending++;
            }
        }
        return $pending;
    }

}

