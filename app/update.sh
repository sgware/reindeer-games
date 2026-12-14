#!/usr/bin/env bash
echo "Installing latest version of Reindeer Games from GitHub..."
THIS_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd -P)"
find "$THIS_DIR" -mindepth 1 -delete
rm -rf /tmp/reindeer-games
git clone https://github.com/sgware/reindeer-games.git /tmp/reindeer-games
cp -rf /tmp/reindeer-games/app/* .
rm -rf /tmp/reindeer-games