#
# Generates the model (cdt-datamodel-tool) and the parser (cdt-grammar-gen) from the specifications of this directory.
#
# Run it from the root of the project with 'composer generate' (or 'make -C spec'): the paths are relative to spec/.
# Everything is written in auto/ (spec/auto) first, merged into the project with cdt-merge-php (which keeps the
# hand-written *Operations.php traits) and removed. Running it twice must change nothing.
#
# A language of the project is a pair of specifications, model/<name>.cdml and grammar/<name>.ebnf, with one pair of
# targets, model-<name> and parser-<name>. The example language is "tasks" (../src/Model and ../src/Parser).
# To add a language, for instance "schema", copy the pair of targets of "tasks" and change the names and directories:
#
#   model/schema.cdml    (package MyApp.Model.Schema)      ->  ../src/Model/Schema   (merge: auto/php/MyApp/Model/Schema)
#   grammar/schema.ebnf  (namespace MyApp\Parser\Schema)   ->  ../src/Parser/Schema
#
# and add the two targets to MODELS and PARSERS. The parser target of "tasks" removes only the files of ../src/Parser,
# not its subdirectories: 'rm -rf ../src/Parser' would also remove the parsers of the other languages.
#
ROOTDIR = ..
CDMT = ${ROOTDIR}/vendor/bin/cdt-datamodel-tool
MERGE = ${ROOTDIR}/vendor/bin/cdt-merge-php
GRAMMAR_GEN = ${ROOTDIR}/vendor/bin/cdt-grammar-gen

MODELS = model-tasks
PARSERS = parser-tasks

.PHONY: all model parser clean $(MODELS) $(PARSERS)

all: model parser

model: $(MODELS)

parser: $(PARSERS)

# Model classes of "tasks" in ../src/Model; the hand-written operations traits are kept by the merge
model-tasks:
	mkdir -p ${ROOTDIR}/src/Model
	${CDMT} php -o auto model/tasks.cdml
	${MERGE} auto/php/MyApp/Model ${ROOTDIR}/src/Model
	rm -rf auto

# Parser, scanner and constants of "tasks" in ../src/Parser (namespace MyApp\Parser), building objects of MyApp\Model
parser-tasks:
	mkdir -p ${ROOTDIR}/src/Parser
	find ${ROOTDIR}/src/Parser -maxdepth 1 -type f -delete
	${GRAMMAR_GEN} generate --lang php --ns 'MyApp\Parser' --model 'MyApp\Model' -o ${ROOTDIR}/src/Parser grammar/tasks.ebnf

clean:
	rm -rf auto
