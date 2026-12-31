# Notes for the author of the template

This is the DSL layer. It extends `ssaezba/app-template-cli` and `ssaezba/app-template-model`
(`extra.app-template.layers`, in that order) and the `setup.php` of the cli template does the work
(`@php vendor/ssaezba/app-template-cli/setup.php`); see the notes in its `.template/README.md`.
This directory is removed by `setup.php`.

* Own files win: `composer.json`, `config/console.php` (hello, tasks, parse, check), `README.md`, `spec/Makefile`,
  `spec/model/tasks.cdml`, `src/Model/*` and the test and example files here replace those of the lower layers. The rest
  (bootstrap, `app/Console.php`, `config/app.php`, `bin/`, logo, `HelloCommand`, `TasksCommand`) comes from them.
* `spec/model/tasks.cdml` has the same classes as the model layer (the class set must not shrink: the lower tests and the
  `tasks` command use them) extending `Input::ParserNode`. `src/Model/*Operations.php` are copies of the hand-written
  ones.
* `spec/Makefile`, `spec/model/tasks.cdml` and `spec/grammar/tasks.ebnf` use `MyApp` (`auto/php/MyApp/Model`,
  `--ns 'MyApp\Parser'`); setup replaces it, then runs `make -C spec all` and `php-file-header`.
* The generated code in `src/Model` and `src/Parser` is committed. Regenerate with `composer generate` and run
  `vendor/bin/php-file-header`; the second run must leave `git status` clean.
* Parser errors (syntax, lexical and semantic) throw a `ParseError` (parser-support 0.2): its message has one
  `file:line:column: ...` line per error, and `getDiagnostics()` the same as objects. `TaskLoader::load()` lets it
  through; `check()` prints the messages and returns false, and the commands `parse` and `generate` print them and
  exit with status 1. The tests of the error paths call the loader directly, without subprocesses.
* Do not commit path repositories in `composer.json`. For development use `tools/dev-install.sh app-template-dsl`.
