#
# Generates the model (cdt-datamodel-tool) and the parser (cdt-grammar-gen).
#
CDMT = vendor/bin/cdt-datamodel-tool
MERGE = vendor/bin/cdt-merge-php
GRAMMAR_GEN = vendor/bin/cdt-grammar-gen
.PHONY: all model parser clean
all: model parser
# Model classes in src/Model; the hand-written operations traits are kept by the merge
model:
	mkdir -p src/Model
	${CDMT} php -o auto spec/model/tasks.cdml
	${MERGE} auto/php/MyApp/Model src/Model
	rm -rf auto
# Parser, scanner and constants in src/Parser (namespace MyApp\Parser), building objects of MyApp\Model
parser:
	rm -rf src/Parser
	${GRAMMAR_GEN} generate --lang php --ns 'MyApp\Parser' --model 'MyApp\Model' -o src/Parser spec/grammar/tasks.ebnf
clean:
	rm -rf auto
