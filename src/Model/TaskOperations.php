<?php
/**
 * This file is part of ssaezba/app-template-dsl.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2026-2027 Sergio Sáez
 * @license MIT
 */

namespace MyApp\Model;

trait TaskOperations
{
    // isUrgent () : EBoolean
    public function isUrgent(): bool
    {
        return !$this->isDone() && $this->getPriority() === Priority::High;
    }

}

