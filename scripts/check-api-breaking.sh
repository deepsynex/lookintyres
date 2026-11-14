#!/usr/bin/env bash
# Fails when the OpenAPI spec has a breaking change but the API major version did not change (PLAN §10.3 step 4).
# Usage: scripts/check-api-breaking.sh base.yaml head.yaml
set -euo pipefail

BASE="$1"
HEAD="$2"
OASDIFF_VERSION="1.11.7"

if ! command -v oasdiff >/dev/null 2>&1; then
  curl -fsSL "https://github.com/oasdiff/oasdiff/releases/download/v${OASDIFF_VERSION}/oasdiff_${OASDIFF_VERSION}_linux_amd64.tar.gz" | tar -xz -C /tmp oasdiff
  OASDIFF=/tmp/oasdiff
else
  OASDIFF=oasdiff
fi

major() { grep -E "^\s+version:" "$1" | head -1 | sed -E "s/.*version: *'?\"?([0-9]+).*/\1/"; }
BASE_MAJOR="$(major "$BASE")"
HEAD_MAJOR="$(major "$HEAD")"

if "$OASDIFF" breaking "$BASE" "$HEAD" --fail-on ERR; then
  echo "No breaking API changes."
  exit 0
fi

if [ "$HEAD_MAJOR" -gt "$BASE_MAJOR" ]; then
  echo "Breaking changes found, and the API major version was bumped ($BASE_MAJOR -> $HEAD_MAJOR). OK."
  exit 0
fi

echo "::error::Breaking API change without a major version bump. Ship it as /v$((BASE_MAJOR + 1)) (bump api.contract_version) or make it additive."
exit 1
