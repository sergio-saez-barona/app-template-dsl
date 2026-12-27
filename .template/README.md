# Notes for the author of the template

This is the DSL layer. It extends `ssaezba/app-template-cli` and `ssaezba/app-template-model`
(`extra.app-template.layers`, in that order) and the `setup.php` of the cli template does the work
(`@php vendor/ssaezba/app-template-cli/setup.php`); see the notes in its `.template/README.md`.
This directory is removed by `setup.php`.

* Own files win: `composer.json`, `config/console.php` (hello, tasks, parse, check), `README.md`, `Makefile`,
  `spec/model/tasks.cdml`, `src/Model/*` and the test and example files here replace those of the lower layers. The rest
  (bootstrap, `app/Console.php`, `config/app.php`, `bin/`, logo, `HelloCommand`, `TasksCommand`) comes from them.
* `spec/model/tasks.cdml` has the same classes as the model layer (the class set must not shrink: the lower tests and the
  `tasks` command use them) extending `Input::ParserNode`. `src/Model/*Operations.php` are copies of the hand-written
  ones.
* `Makefile`, `spec/model/tasks.cdml` and `spec/grammar/tasks.ebnf` use `MyApp` (`auto/php/MyApp/Model`, `--ns 'MyApp\Parser'`);
  setup replaces it, then runs `make all` and `php-file-header`.
* The generated code in `src/Model` and `src/Parser` is committed. Regenerate with `make` and run
  `vendor/bin/php-file-header`; the second `make` must leave `git status` clean.
* Parser errors call `die()` (exit status 0). `TaskLoader` registers a shutdown function that exits with 1 unless the
  parse completed; the tests of the error paths run it in a subprocess.
* Do not commit path repositories in `composer.json`. For development use `tools/dev-install.sh app-template-dsl`.
