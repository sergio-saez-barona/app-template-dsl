# my-app
<!-- app:description -->

## Usage

```
bin/my-app list
bin/my-app hello [--shout] [name]
bin/my-app tasks [--pending]
bin/my-app parse <file>
bin/my-app check <file>
```

The commands are classes in `app/Commands`, registered in `config/console.php`. The information that `about` and
`version` show is the `'info'` block of `config/app.php`. The logo is `resources/logo.txt`.

* `tasks` builds a sample board of task lists in code and prints it.
* `parse <file>` reads a task file and prints its board.
* `check <file>` only loads the file, to find its errors. It prints `<file>: OK` and exits with status 0, or prints the
  parser messages (`file:line:column: Syntax error ...`, `file:line:column: Semantic error ...`) and exits with status 1.
  A file that cannot be read also gives status 1.

## The task language

A file has task lists. Each list has a name and tasks; a task has a title and, optionally, a priority (`low`, `normal`,
`high`) and the keyword `done`. Comments start with `#` and last until the end of the line.

```
# examples/valid.tasks
list shopping {
    task "Buy milk" priority high;
    task "Pay rent" done;
}
```

The grammar is in `spec/grammar/tasks.ebnf` (EBNF with annotations for `ssaezba/grammar-gen`, see its `doc/GRAMMAR.md`):
the rules build the model objects (`<task_list>`, `<task>`), items such as `name=` or `title=` fill their members, and
`task=?title+` adds the task to the map of its list, so a repeated list name or task title is a semantic error.

The examples in `examples/` are `valid.tasks` and three wrong ones: `syntax-error.tasks`, `duplicated-list.tasks` and
`empty-title.tasks`.

Hand-written code:

* `src/Input/TaskScanner.php`: subclass of the generated scanner (the `#` line comments).
* `src/Input/TaskParser.php`: subclass of the generated parser. `ModelCheckTrait` calls `checkTask()` at the end of the
  rule that creates a `Task`; the check rejects an empty title with `semanticError()`.
* `src/Input/TaskLoader.php`: parses a file. When the file has errors the parser throws a `ParseError` (parser-support) with one
  `file:line:column: ...` line per error; `check` prints them and the other commands print them and exit with status 1.

The parser uses the facades of app-support (`Log`, `Config`), so it needs the application container: it is available
inside the commands, and in tests you create `new \MyApp\App\Console($root)` first.

## Data model and parser

The model is described in `spec/model/tasks.cdml` (package `MyApp.Model`): the same classes as the model template, but
extending `Input::ParserNode` (from `parser-support.cdml`), which adds the location of each node for the error
messages. Everything generated is committed:

```
composer generate            # runs spec/Makefile (make -C spec): model and parser of every language
make -C spec model           # src/Model with cdt-datamodel-tool, merged with cdt-merge-php
make -C spec parser          # src/Parser with cdt-grammar-gen
make -C spec model-tasks     # only the model of the language "tasks"
make -C spec parser-tasks    # only its parser
make -C spec clean           # removes the temporary directory spec/auto/
```
The paths of `spec/Makefile` are relative to `spec/`.

Edit `spec/model/tasks.cdml` or `spec/grammar/tasks.ebnf`, run `composer generate` and commit the result. Do not edit the generated files
(`Board.php`, `TaskList.php`, `Task.php`, `Priority.php`, `ModelFactory.php` in `src/Model`, and `src/Parser/*`).
The operations declared in the model (`countPending()`, `isUrgent()`) are written by hand in
`src/Model/TaskListOperations.php` and `src/Model/TaskOperations.php`; the generation keeps them. Running
`composer generate` twice changes nothing.

**Several languages.** A language of the project is a pair `spec/model/<name>.cdml` and `spec/grammar/<name>.ebnf`, with
its own pair of targets in `spec/Makefile` (`model-<name>` and `parser-<name>`) and its own directories. This
project has one, `tasks` (`src/Model`, `src/Parser`). To add another one (for instance `schema`), copy the two targets of
`tasks`, change the names and use `src/Model/Schema` and `src/Parser/Schema` (packages `MyApp.Model.Schema`, namespace
`MyApp\Parser\Schema`), and add the two targets to `MODELS` and `PARSERS` (the comment at the top of `spec/Makefile`
shows it). The parser targets remove only their own directory, and `cdt-merge-php` only looks at the files of the
directory it merges, so the languages do not touch each other. Each language needs its own scanner, parser subclass and
loader in `src/Input`, and a command in `app/Commands` registered in `config/console.php`.

## Tests

```
composer install
vendor/bin/phpunit
```

## Versions and headers

The version is in `composer.json` and in `config/app.php` (`info.version`, `info.date`). To change it:

```
vendor/bin/php-bump-version --patch    # or --minor, --major
```

The header comment of the PHP files is built from `composer.json` (name, authors, license, `extra.copyright-year`):

```
vendor/bin/php-file-header --check     # lists the outdated headers
vendor/bin/php-file-header             # writes them
```
