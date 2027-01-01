<?php
/**
 * This file is part of ssaezba/app-template-dsl.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2026-2027 Sergio Sáez
 * @license MIT
 */

namespace MyApp\Tests\Input;

use MyApp\App\Console;
use MyApp\Input\TaskLoader;
use MyApp\Model\Priority;
use PHPUnit\Framework\TestCase;
use Ssaezba\ParserSupport\ParseError;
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

    /** @return string the message of the ParseError thrown when the example is loaded */
    private function errorOf(string $example): string
    {
        try {
            (new TaskLoader())->load("{$this->root}/examples/$example");
        } catch (ParseError $error) {
            return $error->getMessage();
        }
        $this->fail("No ParseError for '$example'");
    }

    public function testSyntaxErrorHasLocation(): void
    {
        $this->assertMatchesRegularExpression('/syntax-error\.tasks:\d+:\d+: Syntax error/', $this->errorOf('syntax-error.tasks'));
    }

    public function testEmptyTitleIsASemanticError(): void
    {
        $this->assertMatchesRegularExpression('/empty-title\.tasks:\d+:\d+: Semantic error/', $this->errorOf('empty-title.tasks'));
    }

    public function testDuplicatedListIsRejected(): void
    {
        $this->assertStringContainsString('Semantic error', $this->errorOf('duplicated-list.tasks'));
    }

    public function testCheckReturnsFalseWithErrors(): void
    {
        $this->assertFalse((new TaskLoader())->check("{$this->root}/examples/syntax-error.tasks"));
    }
}
