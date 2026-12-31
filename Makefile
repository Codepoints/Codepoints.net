SHELL := /bin/bash
DOCROOT := codepoints.net/
DEBUG := 1

PHP := php

PHP_ALL := $(shell find $(DOCROOT) -type f -not -path \*/vendor/\* -name \*.php)
JS_ALL := $(shell find src/js -type f -name \*.\?s)

COMPOSER := composer
COMPOSER_ARGS := --no-dev
ifeq ($(DEBUG), 1)
	COMPOSER_ARGS :=
endif

PHPCS_ARGS :=
PSALM_ARGS := --show-info=true
VITE_ARGS :=

all: css sw fonts views
.PHONY: all

css: vite-build
.PHONY: css

vite-build:
	@npm run build $(VITE_ARGS)
.PHONY: vite-build

fonts: src/fonts/Literata.woff2 src/fonts/Literata-Italic.woff2
.PHONY: fonts

src/fonts/Literata.woff2 src/fonts/Literata-Italic.woff2: src/fonts/%.woff2: src/fonts/%.ttf
	pyftsubset "$<" \
		--layout-features='*' \
		--flavor=woff2 \
		--unicodes='U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD, U+2714, U+2718' \
		--output-file="$@"

sw: codepoints.net/sw.js
.PHONY: sw

codepoints.net/sw.js: workbox-config.js codepoints.net/static/*/*
	rm -f codepoints.net/workbox-*.js
	./node_modules/.bin/workbox generateSW workbox-config.js

views: codepoints.net/views/api.html
.PHONY: views

codepoints.net/views/api.html: openapi.yml
	./node_modules/.bin/redoc-cli bundle "$<"
	mv redoc-static.html "$@"

test: test-php test-js test-codeception
.PHONY: test

test-php: test-phpcs test-php-psalm
.PHONY: test-php

test-phpcs:
	@./codepoints.net/vendor/bin/phpcs $(PHPCS_ARGS)
.PHONY: test-phpcs

test-php-psalm:
	@./codepoints.net/vendor/bin/psalm --php-version=8.5 $(PSALM_ARGS)
.PHONY: test-php-psalm

test-js:
	@npx eslint src/js/
.PHONY: test-js

test-codeception:
	@docker compose run --rm codeception run
.PHONY: test-codeception

vendor: $(DOCROOT)vendor/autoload.php

$(DOCROOT)vendor/autoload.php: composer.lock
	$(COMPOSER) install $(COMPOSER_ARGS)
	@touch $@

composer.lock: composer.json
	@touch $@

clear-cache:
	@./codepoints.net/vendor/bin/psalm --clear-cache
	@-rm -fr tests/_output/*
	@# TODO if we implement response caching, clear that here, too
.PHONY: clear-cache

shell:
	-@cd codepoints.net && php -d auto_prepend_file=init.php -a
.PHONY: shell

run:
	-@docker compose up
.PHONY: run

po: $(DOCROOT)locale/messages.pot $(DOCROOT)locale/js.pot
.PHONY: po

$(DOCROOT)locale/messages.pot: $(PHP_ALL)
	$(info * Compile PHP translation strings)
	@xgettext -LPHP --from-code UTF-8 -k__ -k_q -k_f -kgettext -o $@ $(PHP_ALL)

$(DOCROOT)locale/js.pot: $(JS_ALL)
	$(info * Compile JS translation strings)
	@xgettext -LJavaScript --from-code UTF-8 -k__ -kgettext -o $@ $^

mo:
	$(info * Compile po to mo)
	@find codepoints.net/locale -type f -name '*.po' -print0 | \
		while IFS= read -r -d '' po; do \
			msgfmt "$$po" -o "$${po/.po/.mo}"; \
		done
	@mkdir -p codepoints.net/static/locale
	@find codepoints.net/locale -type f -name 'js.po' -print0 | \
		while IFS= read -r -d '' po; do \
			./node_modules/.bin/po2json --format mf "$$po" "src/public/locale/$$(basename $$(dirname $$(dirname "$$po"))).json"; \
		done
.PHONY: mo

check:
	cd ops/playbook && \
	ansible-playbook --check --diff --inventory ./inventory ./playbook.yml
.PHONY: check
