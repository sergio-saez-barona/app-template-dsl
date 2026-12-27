<?php
/**
 * This file is part of ssaezba/dsl-app-template.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2026 Sergio Sáez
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

