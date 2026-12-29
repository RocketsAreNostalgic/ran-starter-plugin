#!/usr/bin/env bash
set -euo pipefail

repo_root=$(CDPATH='' cd -- "$(dirname -- "$0")/.." && pwd)
quality="$repo_root/.github/workflows/quality.yml"
release="$repo_root/.github/workflows/release-please.yml"
config="$repo_root/release-please-config.json"

require() {
	local file=$1 text=$2
	grep -Fq -- "$text" "$file" || {
		printf 'Missing release workflow contract in %s: %s\n' "$file" "$text" >&2
		exit 1
	}
}
reject() {
	local file=$1 text=$2
	if grep -Fq -- "$text" "$file"; then
		printf 'Forbidden release workflow contract in %s: %s\n' "$file" "$text" >&2
		exit 1
	fi
}

require "$quality" 'push:'
require "$quality" '- main'
require "$quality" 'workflow_dispatch:'
require "$quality" "github.event_name == 'pull_request' && github.event.pull_request.head.sha || github.sha"
require "$quality" 'bash tests/release-workflow-contract.sh'
require "$quality" 'pnpm release:archive:check'
require "$quality" 'ran-starter-plugin-runtime-'
require "$quality" 'ran-profile-b-promotion.json'
require "$quality" 'uses: actions/upload-artifact@cf430e030ddbb5b0abf93d22962f4752f3646cd9'
require "$quality" 'uses: actions/download-artifact@3e5f45b2cfb9172054b4087a40e8e0b5a5461e7c'
require "$quality" 'sha256sum --check --strict'
require "$quality" '- runtime-archive'
require "$quality" '- project'

require "$release" 'workflow_run:'
require "$release" 'workflows: [Quality]'
require "$release" 'types: [completed]'
require "$release" 'branches: [main]'
require "$release" 'permissions: {}'
require "$release" 'contents: write'
require "$release" 'issues: write'
require "$release" 'pull-requests: write'
require "$release" 'actions: write'
require "$release" 'uses: RocketsAreNostalgic/.github/.github/workflows/release-profile-b.yml@593768db30a0101e940e85b9a084b2c773322785'
require "$release" 'expected-workflow-path: .github/workflows/quality.yml'
require "$release" 'release-pr-head: release-please--branches--main--components--ran-starter-plugin'
require "$release" 'artifact-prefix: ran-starter-plugin-runtime'

reject "$release" 'release-profile-a.yml'
reject "$release" 'gh api'
reject "$release" 'release-please-action'
reject "$release" 'autorelease:'
reject "$release" 'RAN_RELEASE'
reject "$release" 'secrets: inherit'

jq -e '
	. as $root
	| $root["always-update"] == true
	and $root.draft == true
	and $root["force-tag-creation"] == true
	and $root["skip-github-release"] != true
	and all(($root.packages // {})[]?;
		type == "object"
		and (if has("draft") then .draft else $root.draft end) == true
		and (if has("force-tag-creation") then .["force-tag-creation"] else $root["force-tag-creation"] end) == true
		and (if has("skip-github-release") then .["skip-github-release"] else $root["skip-github-release"] end) != true
	)
' "$config" >/dev/null || {
	printf 'Release Please config does not satisfy Profile B requirements: %s\n' "$config" >&2
	exit 1
}

printf 'Release workflow contract tests passed.\n'
