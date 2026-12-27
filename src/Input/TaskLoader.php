<?php
/**
 * This file is part of ssaezba/dsl-app-template.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2026 Sergio Sáez
 * @license MIT
 */

namespace MyApp\Input;

use MyApp\Model\Board;

/**
 * Loads task files. The parser reports its errors with die(), whose exit status is 0: while a file is being
 * parsed a shutdown function ends the process with status 1 unless the parsing completed.
 */
class TaskLoader
{
    /**
     * Parses the file and returns its board
     *
     * @throws \InvalidArgumentException if the file cannot be read
     */
    public function load(string $filename): Board
    {
        if (!is_file($filename) || !is_readable($filename)) {
            throw new \InvalidArgumentException("Cannot read the file '$filename'");
        }
        $completed = false;
        register_shutdown_function(static function () use (&$completed): void {
            if (!$completed) {
                exit(1);
            }
        });
        $parser = new TaskParser();
        $parser->parseFile($filename);
        $completed = true;
        return $parser->getBoard();
    }

    /**
     * Loads the file only, to find its errors. Syntax and semantic errors are reported by the parser as
     * 'file:line:column: ...' and end the process with status 1 (see above), so a false result means that
     * the file cannot be read.
     */
    public function check(string $filename): bool
    {
        try {
            $this->load($filename);
        } catch (\InvalidArgumentException $e) {
            fwrite(STDERR, $e->getMessage() . "\n");
            return false;
        }
        return true;
    }
}
