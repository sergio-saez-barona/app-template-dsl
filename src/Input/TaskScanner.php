<?php
/**
 * This file is part of ssaezba/app-template-dsl.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2026-2027 Sergio Sáez
 * @license MIT
 */

namespace MyApp\Input;

use MyApp\Parser\Scanner;

class TaskScanner extends Scanner
{
    protected function init(): void
    {
        // Comments in the parsed files (the defaults are the ANSI C ones)
        $this->setLineComment("#");
    }
}
