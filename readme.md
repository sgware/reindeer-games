# Reindeer Games

Reindeer Games is a light-hearted Christmas party game that tracks points earned
by drinking holiday-themed drinks, finding cardinals hidden around the house,
and earning party achievements. It was developed for a 2026 Christmas party and
also as an exercise in programming with
[Claude Code](https://claude.com/product/claude-code).

> [!WARNING]
> This game is free and open source for anyone who wants to use it, but be
> warned: it is not secure and relies on the honor system! Also, it was
> partially vibe-coded by Claude, so the quality and reliability of the code is
> uncertain. Install and play this game at your own risk!

## Download and Run

This repository is set up as a [Docker image](https://docker.com) to make it
easy to test this game locally. The [Dockerfile](Dockerfile) also serves as
documentation for how to install this game on a web server.

Assuming [Git](https://git-scm.com) and [Docker](https://docker.com) are on your
path, open a terminal and run these commands:
```
git clone https://github.com/sgware/reindeer-games.git
cd reindeer-games
docker compose up --build
```

Then open a web browser and navigate to [localhost](http://localhost) to see the
game running. This main page is where players join and play the game from.

The following pages are also available:
- [Drink Menu](http://localhost/drinks.php): A menu of available drinks.
- [Nice List](http://localhost/list.php): A list of players with the highest
  positive scores.
- [Naughty List](http://localhost/list.php?naughty): A list of players with the
  lowest negative scores.
- [Achievements](http://localhost/achievements.php): A list of who has achieved
  which achievements.
- [Rotating Page](http://localhost/rotate.php): This page rotates between the
  drink menu, nice list, naughty list, and achievements page. It is meant to be
	displayed on a main screen somewhere central to the party.
- [Admin Tools](http://localhost/admin.php): View players, grant achievements,
  and reset the database. Note there is no password, so any player can visit
	this page if they know where to find it.
- [Settings](http://localhost/settings.php): See the list of drinks, hidden
  cardinal locations, and achievements.

## Project Structure

- [Dockerfile](Dockerfile) and [compose.yaml](compose.yaml): The Docker and
  Docker Compose configurations.
- [app](app): All files for the web game are here.
- [app/update.sh](app/update.sh): A Unix shell script to delete the current
  version of this project and download the latest version from GitHub.
- [app/settings.json](app/settings.json): Modify this file to change the drink
  menu, hidden cardinal locations, or achievements.
- [app/database.json](app/database.json): Data for all players is stored in this
  file. You can see some example data in
	[app/database.json.example](app/database.json.example).
- [app/rg.php](app/rg.php): Most of the important PHP functions are defined in
  this file.
- [app/images](app/images): All images used in the game are stored here.
- [app/styles](app/styles): All CSS stylesheets and fonts are stored here.
- [app/scripts](app/scripts): All JavaScript is stored here.

## Authorship License

This game was originally created by [Stephen Ware](https://sgware.com) for a
Christmas party in 2026. He also used this project as a way to explore
programming with [Claude Code](https://claude.com/product/claude-code).

The parts of this code written by the author are released under the
[MIT License](license.txt). Because a significant portion of the code and most
of the art assets were created by Claude, the source and attribution of those
elements is unknown.

## Version History

- Version 0.6.0: Small bugs and typos found and fixed automatically be Claude.
- Version 0.5.0: Original prototype, with all code written by hand by the human
  author.