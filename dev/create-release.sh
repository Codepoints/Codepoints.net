#!/bin/bash
#
# This script is meant to run from within a Docker container!
# See ./release.Dockerfile for the accompanying image definition.
#

set -euo pipefail

VERSION="${1:-$(date +%Y-%m-%d-%H-%M-%S)}"

case "$VERSION" in
    "" | "--help" | "-h" )
        echo "usage: create-release.sh VERSION"
        exit
        ;;
    "*" )
        ;;
esac

if [[ ! -d /app/.git ]]; then
    echo "please mount the project as /app into the container" >&2
    exit 2
fi

mkdir /workspace

cd /workspace

# check out the current state of the main branch
git --git-dir=/app/.git archive main | tar x

# install composer packages
# ext-curl is needed for Codeception, which we do not run during build time
composer install --quiet --ignore-platform-req=ext-curl

# install npm packages
# --include=dev is needed, because NODE_ENV=production will auto-skip it otherwise,
# but we need it for vite and the tests
npm ci --silent --audit false --fund false --include=dev

# run vite to build static files
npm run --silent build -- --logLevel silent

# run tests
make test-js test-php "PSALM_ARGS=--output-format=compact"

# remove PHP dev packages again
composer install --quiet --optimize-autoloader --no-dev

# publish current version
echo "$VERSION" > codepoints.net/version.txt

# create zip file for release in mounted directory
zip -r --quiet "/app/codepoints-$VERSION" codepoints.net

git --git-dir=/app/.git tag "deploy-$VERSION" main

echo "codepoints-$VERSION.zip"
