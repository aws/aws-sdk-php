PHP ?= php
COMPOSER ?= composer
LINT_JOBS ?= 8
MODELS_DIR ?= ../aws-models
FRESH ?=
PREVIEW_SERVICES ?= s3:S3 sts:Sts lambda:Lambda ec2:Ec2 sso:Sso sso-oidc:SsoOidc sns:Sns sesv2:Sesv2 iam:Iam sqs:Sqs
# Hand-written files in src/Services/<name>/ that regeneration keeps.
SERVICE_KEEP_FILES ?= composer.json LICENSE NOTICE

.DEFAULT_GOAL := help

.PHONY: help install autoload test integ fuzz lint static-analysis codegen generate-services license-check changelog-add changelog-check changelog-compile check clean
.NOTPARALLEL: check

help: ## List available targets
	@awk 'BEGIN {FS = ":.*## "}; /^[a-zA-Z0-9_-]+:.*## / {printf "  %-24s %s\n", $$1, $$2}' $(MAKEFILE_LIST)

install: ## Install Composer dependencies
	$(COMPOSER) install $(ARGS)

autoload: ## Regenerate Composer autoload files
	$(COMPOSER) dump-autoload $(ARGS)

test: ## Run the test suite
	$(PHP) vendor/bin/phpunit $(ARGS)

integ: ## Run integration tests against real AWS (needs credentials; not run in CI)
	$(PHP) vendor/bin/phpunit --testsuite integ $(ARGS)

fuzz: ## Run fuzz targets; pass targets and --max-duration with ARGS
	$(COMPOSER) fuzz $(if $(ARGS),-- $(ARGS))

lint: ## Check PHP syntax
	@set -e; \
	dirs=""; \
	for d in src tests tools codegen examples fuzz; do \
		[ -d "$$d" ] && dirs="$$dirs $$d"; \
	done; \
	if [ -z "$$dirs" ]; then printf 'No PHP source directories yet.\n'; exit 0; fi; \
	count=$$(find $$dirs -type f -name '*.php' | wc -l | tr -d ' '); \
	find $$dirs -type f -name '*.php' -print0 \
		| xargs -0 -n 32 -P $(LINT_JOBS) sh -c \
			'for file do $(PHP) -l "$$file" >/dev/null || exit; done' sh; \
	printf 'Checked %d PHP files.\n' "$$count"

static-analysis: ## Run PHPStan
	$(COMPOSER) static-analysis $(if $(ARGS),-- $(ARGS))

codegen: ## Run the code generator; pass options with ARGS
	$(PHP) codegen/bin/aws-php-codegen $(ARGS)

generate-services: ## Regenerate the preview services; MODELS_DIR=<dir>, FRESH=1 deletes old output first
	@set -e; \
	for entry in $(PREVIEW_SERVICES); do \
		model="$(MODELS_DIR)/$${entry%%:*}/smithy/model.json"; \
		name="$${entry##*:}"; \
		[ -f "$$model" ] || { printf 'Model not found: %s\n' "$$model" >&2; exit 1; }; \
		dir="src/Services/$$name"; \
		keep="$$(mktemp -d)"; \
		for file in $(SERVICE_KEEP_FILES); do \
			[ ! -f "$$dir/$$file" ] || cp -p "$$dir/$$file" "$$keep/$$file"; \
		done; \
		if [ -n "$(FRESH)" ]; then rm -rf "$$dir" "tests/Services/$$name/Endpoint"; fi; \
		printf 'Generating %s\n' "$$name"; \
		$(PHP) codegen/bin/aws-php-codegen "$$model" \
			"--namespace=Aws\\Services\\$$name" \
			"--output=$$dir" \
			"--tests-output=tests/Services/$$name/Endpoint" \
			--array-access=output --array-serialization=all; \
		for file in $(SERVICE_KEEP_FILES); do \
			[ ! -f "$$keep/$$file" ] || cp -p "$$keep/$$file" "$$dir/$$file"; \
		done; \
		rm -rf "$$keep"; \
	done

license-check: ## Check source license headers
	$(PHP) tools/check-license-headers.php

changelog-add: ## Add a changelog entry; pass flags with ARGS, e.g. ARGS="--type=bugfix --packages=core --description=..."
	$(PHP) tools/changelog/add.php $(ARGS)

changelog-check: ## Validate the files in .changes/nextrelease
	$(PHP) tools/changelog/check.php

changelog-compile: ## Write entries into the changelogs; VERSION=<version>
	$(PHP) tools/changelog/compile.php $(VERSION)

check: ## Run checks used by CI
	$(MAKE) lint
	$(MAKE) static-analysis ARGS=
	$(MAKE) test ARGS=
	$(MAKE) license-check
	$(MAKE) changelog-check

clean: ## Remove generated build and test artifacts
	rm -rf build .phpunit.cache
