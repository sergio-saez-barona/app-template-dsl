#
# Generates the model (cdt-datamodel-tool) and the parser (cdt-grammar-gen).
#
# A language of the project is a pair of specifications, spec/model/<name>.cdml and spec/grammar/<name>.ebnf, with
# one pair of targets, model-<name> and parser-<name>. The example language is "tasks" (src/Model and src/Parser).
# To add a language, for instance "schema", copy the pair of targets of "tasks" and change the names and directories:
#
#   spec/model/schema.cdml    (package MyApp.Model.Schema)  ->  src/Model/Schema   (merge: auto/php/MyApp/Model/Schema)
#   spec/grammar/schema.ebnf  (namespace MyApp\Parser\Schema) ->  src/Parser/Schema
#
# and add the two targets to MODELS and PARSERS. The parser target of "tasks" removes only the files of src/Parser,
# not its subdirectories: 'rm -rf src/Parser' would also remove the parsers of the other languages.
#
CDMT = vendor/bin/cdt-datamodel-tool
MERGE = vendor/bin/cdt-merge-php
GRAMMAR_GEN = vendor/bin/cdt-grammar-gen

MODELS = model-tasks
PARSERS = parser-tasks

.PHONY: all model parser clean $(MODELS) $(PARSERS)

all: model parser

model: $(MODELS)

parser: $(PARSERS)

# Model classes of "tasks" in src/Model; the hand-written operations traits are kept by the merge
model-tasks:
	mkdir -p src/Model
	${CDMT} php -o auto spec/model/tasks.cdml
	${MERGE} auto/php/MyApp/Model src/Model
	rm -rf auto

# Parser, scanner and constants of "tasks" in src/Parser (namespace MyApp\Parser), building objects of MyApp\Model
parser-tasks:
	mkdir -p src/Parser
	find src/Parser -maxdepth 1 -type f -delete
	${GRAMMAR_GEN} generate --lang php --ns 'MyApp\Parser' --model 'MyApp\Model' -o src/Parser spec/grammar/tasks.ebnf

clean:
	rm -rf auto
