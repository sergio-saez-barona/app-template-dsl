<?php
/**
 * This file is part of ssaezba/app-template-dsl.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2026-2027 Sergio Sáez
 * @license MIT
 */

namespace MyApp\Input;

use MyApp\Model\Board;
use Ssaezba\ParserSupport\ParseError;

/**
 * Loads task files. When the file has errors the parser throws a ParseError, whose message has one line
 * 'file:line:column: Syntax error ...' or 'file:line:column: Semantic error ...' per error.
 */
class TaskLoader
{
    /**
     * Parses the file and returns its board
     *
     * @throws \InvalidArgumentException if the file cannot be read
     * @throws ParseError if the file has syntax or semantic errors
     */
    public function load(string $filename): Board
    {
        if (!is_file($filename) || !is_readable($filename)) {
            throw new \InvalidArgumentException("Cannot read the file '$filename'");
        }
        $parser = new TaskParser();
        $parser->parseFile($filename);
        return $parser->getBoard();
    }

    /**
     * Loads the file only, to find its errors. Prints them to the error output (the parser messages
     * 'file:line:column: ...' or the failure to read the file) and returns false if there are any.
     */
    public function check(string $filename): bool
    {
        try {
            $this->load($filename);
        } catch (\InvalidArgumentException | ParseError $e) {
            fwrite(STDERR, $e->getMessage() . "\n");
            return false;
        }
        return true;
    }
}
