#!/usr/bin/env bash
# Print start message.
echo "Installing latest version of Reindeer Games from GitHub..."
# Remove everything in the current directory.
rm -rf *
# Remove the temporary directory where the update will be downloaded, if it exists.
rm -rf /tmp/reindeer-games
# Download the latest version.
git clone https://github.com/sgware/reindeer-games.git /tmp/reindeer-games
# Copy the game files into this directory.
cp -rf /tmp/reindeer-games/app/* .
# Make the Apache user the owner of all files and directories in this directory.
chown -R www-data:www-data .
# Remove the temporary directory where the update was downloaded.
rm -rf /tmp/reindeer-games