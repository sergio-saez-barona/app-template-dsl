<?php
/**
 * This file is part of ssaezba/app-template-dsl.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2026 Sergio Sáez
 * @license MIT
 */

namespace MyApp\Tests\Input;

use MyApp\App\Console;
use MyApp\Input\TaskLoader;
use MyApp\Model\Priority;
use PHPUnit\Framework\TestCase;
use Psr\Log\LogLevel;
use Ssaezba\AppSupport\Support\Facades\Log;

final class TaskLoaderTest extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        $this->root = realpath(__DIR__ . '/../..');
        // parser-support uses the facades of app-support: an application container is required
        new Console($this->root);
        Log::setLevel(LogLevel::INFO);
    }

    public function testBuildsTheBoardOfTheValidExample(): void
    {
        $board = (new TaskLoader())->load("{$this->root}/examples/valid.tasks");
        $lists = $board->getLists();
        $this->assertSame(['shopping', 'work'], array_keys($lists));
        $shopping = $lists['shopping'];
        $this->assertSame(['Buy milk', 'Pay rent', 'Water the plants'], array_keys($shopping->getTasks()));
        $milk = $shopping->getTasks()['Buy milk'];
        $this->assertSame(Priority::High, $milk->getPriority());
        $this->assertFalse($milk->isDone());
        $this->assertTrue($milk->isUrgent());
        $rent = $shopping->getTasks()['Pay rent'];
        $this->assertTrue($rent->isDone());
        $this->assertSame(Priority::Normal, $rent->getPriority());
        $this->assertSame(2, $shopping->countPending());
        $this->assertSame(1, $lists['work']->countPending());
    }

    public function testChecksTheValidExample(): void
    {
        $this->assertTrue((new TaskLoader())->check("{$this->root}/examples/valid.tasks"));
    }

    public function testRejectsAMissingFile(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new TaskLoader())->load("{$this->root}/examples/missing.tasks");
    }

    /** @return array{0: int, 1: string} exit status and output of the loader run in its own process */
    private function loadInSubprocess(string $example): array
    {
        $code = 'require ' . var_export("{$this->root}/vendor/autoload.php", true) . ';'
            . 'new \MyApp\App\Console(' . var_export($this->root, true) . ');'
            . '(new \MyApp\Input\TaskLoader())->check(' . var_export("{$this->root}/examples/$example", true) . ');'
            . 'echo "COMPLETED\n";';
        $process = proc_open([PHP_BINARY, '-r', $code], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
        $output = stream_get_contents($pipes[1]) . stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $status = proc_close($process);
        return [$status, preg_replace('/\e\[[0-9;]*m/', '', $output)];
    }

    public function testSyntaxErrorEndsWithStatus1AndLocation(): void
    {
        [$status, $output] = $this->loadInSubprocess('syntax-error.tasks');
        $this->assertSame(1, $status);
        $this->assertMatchesRegularExpression('/syntax-error\.tasks:\d+:\d+: Syntax error/', $output);
        $this->assertStringNotContainsString('COMPLETED', $output);
    }

    public function testEmptyTitleIsASemanticError(): void
    {
        [$status, $output] = $this->loadInSubprocess('empty-title.tasks');
        $this->assertSame(1, $status);
        $this->assertMatchesRegularExpression('/empty-title\.tasks:\d+:\d+: Semantic error/', $output);
    }

    public function testDuplicatedListIsRejected(): void
    {
        [$status, $output] = $this->loadInSubprocess('duplicated-list.tasks');
        $this->assertSame(1, $status);
        $this->assertStringNotContainsString('COMPLETED', $output);
    }

    public function testValidExampleCompletes(): void
    {
        [$status, $output] = $this->loadInSubprocess('valid.tasks');
        $this->assertSame(0, $status);
        $this->assertStringContainsString('COMPLETED', $output);
    }
}
