<?php
return [
    'commands' => [
        "hello" => \MyApp\App\Commands\HelloCommand::class,
        "tasks" => \MyApp\App\Commands\TasksCommand::class,
        "parse" => \MyApp\App\Commands\ParseCommand::class,
        "check" => \MyApp\App\Commands\CheckCommand::class,
    ]
];
