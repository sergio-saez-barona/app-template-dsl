<?php
/**
 * This file is part of ssaezba/app-template-dsl.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2026-2027 Sergio Sáez
 * @license MIT
 */

namespace MyApp\Tests\Commands;

use MyApp\App\Console;
use PHPUnit\Framework\TestCase;
use Psr\Log\LogLevel;
use Ssaezba\AppSupport\Support\Facades\Log;

final class ParseCommandTest extends TestCase
{
    public function testPrintsTheBoard(): void
    {
        $root = realpath(__DIR__ . '/../..');
        $console = new Console($root);
        Log::setLevel(LogLevel::INFO);
        ob_start();
        try {
            $console->parseCommand(['app', 'parse', "$root/examples/valid.tasks"])->execute();
        } finally {
            $output = ob_get_clean();
        }
        $output = preg_replace('/\e\[[0-9;]*m/', '', $output);
        $this->assertStringContainsString("shopping (2 pending)\n", $output);
        $this->assertStringContainsString("  [ ] Buy milk (high) urgent\n", $output);
        $this->assertStringContainsString("  [x] Pay rent (normal)\n", $output);
        $this->assertStringContainsString("work (1 pending)\n", $output);
    }
}
