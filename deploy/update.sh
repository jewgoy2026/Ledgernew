#!/usr/bin/env bash
set -euo pipefail

repo=/opt/ledger-site
lock=/run/lock/ledger-deploy.lock

exec 9>"$lock"
flock -n 9 || exit 0

cd "$repo"
git fetch --quiet origin main

remote_sha=$(git rev-parse origin/main)
local_sha=$(git rev-parse HEAD 2>/dev/null || true)

if [[ "$local_sha" == "$remote_sha" ]]; then
  exit 0
fi

git reset --hard "$remote_sha"
sudo -n docker compose -f "$repo/deploy/compose.production.yml" up -d --build
