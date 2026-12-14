<?php
include('rg.php');
// Get player name.
$player_name = $_GET['player'] ?? null;
$modified = false;
// Add achievement.
if(isset($_GET['add-achievement'])) {
	$achievement = require_achievement($_GET['add-achievement']);
	$achievement['time'] = time();
	$database[$player_name]['achievements'][] = $achievement;
	$modified = true;
}
// Remove drink.
if(isset($_GET['remove-drink'])) {
	$new_drinks = array();
	foreach($database[$player_name]['drinks'] as $drink)
		if($drink['name'] != $_GET['remove-drink'])
			$new_drinks[] = $drink;
	$database[$player_name]['drinks'] = $new_drinks;
	$modified = true;
}
// Remove cardinal guess.
if(isset($_GET['remove-cardinal'])) {
	$new_cardinals = array();
	foreach($database[$player_name]['cardinals'] as $cardinal)
		if($cardinal['name'] != $_GET['remove-cardinal'])
			$new_cardinals[] = $cardinal;
	$database[$player_name]['cardinals'] = $new_cardinals;
	$modified = true;
}
// Remove achievement.
if(isset($_GET['remove-achievement'])) {
	$new_achievements = array();
	foreach($database[$player_name]['achievements'] as $achievement)
		if($achievement['name'] != $_GET['remove-achievement'])
			$new_achievements[] = $achievement;
	$database[$player_name]['achievements'] = $new_achievements;
	$modified = true;
}
// Reset database.
if(isset($_GET['reset'])) {
	$database = json_decode('{}');
	$modified = true;
}
// If the database has been modified, save it and redirect.
if($modified) {
	safe_write_json_file('database.json', $database);
	header("Location: admin.php");
	exit;
}
?><!DOCTYPE html>
<html lang="en">
	<head>
		<title>Admin Tools</title>
		<meta charset="UTF-8"/>
		<meta name="viewport" content="width=device-width, initial-scale=1"/>
		<link rel="icon" type="image/png" href="images/favicon.png"/>
		<link rel="stylesheet" href="styles/rg.css"/>
		<link rel="stylesheet" href="styles/admin.css"/>
	</head>
	<body>
		<header>
			<h1>Admin Tools</h1>
		</header>
		<main>
			<section class="card">
				<h2>Grant Achievements</h2>
				<form method="GET">
					<button type="submit">Grant</button>
					<select name="player">
<?php
// List all players.
foreach($database as $player_name => $player)
	echo("\t\t\t\t\t\t<option value=\"" . $player_name . "\">" . $player_name . "</option>\n");
?>
					</select>
					<select name="add-achievement">
<?php
// List all achievements.
foreach($settings['achievements'] as $achievement)
	echo("\t\t\t\t\t\t<option value=\"" . $achievement['name'] . "\">" . $achievement['title'] . "</option>\n");
?>
					</select>
				</form>
			</section>
			<section class="card green">
				<h2>Modify Players</h2>
				<p class="hint">Click on a player's name to play as them. From a player's page, you can claim drinks and make hidden cardinal guesses.</p>
<?php
// Returns a small form with a button that removes something from a player.
function remove_form($player_name, $field, $value, $label) {
	$string = "<form method=\"GET\">\n";
	$string .= "\t" . '<input type="hidden" name="player" value="' . $player_name . "\"/>\n";
	$string .= "\t" . '<input type="hidden" name="' . $field . '" value="' . $value . "\"/>\n";
	$string .= "\t" . '<button type="submit">' . $label . "</button>\n";
	$string .= "</form>";
	return $string;
}
// List every player.
foreach($database as $player_name => $player) {
	$string = "<div class=\"player\">\n";
	$string .= "\t<h3><a href=\"index.php?player=" . $player_name . "\">" . $player_name . "</a>: " . score_to_html(get_score($player_name)) . "</h3>\n";
	// List player drinks.
	foreach($player['drinks'] as $drink)
		$string .= indent(remove_form($player_name, 'remove-drink', $drink['name'], 'Remove drink "' . $drink['title'] . '"'), 1) . "\n";
	// List hidden cardinal guesses.
	foreach($player['cardinals'] as $cardinal)
		$string .= indent(remove_form($player_name, 'remove-cardinal', $cardinal['name'], 'Remove cardinal guess "' . $cardinal['name'] . '" (' . ($cardinal['valid'] ? 'correct' : 'incorrect') . ')'), 1) . "\n";
	// List achievements.
	foreach($player['achievements'] as $achievement)
		$string .= indent(remove_form($player_name, 'remove-achievement', $achievement['name'], 'Remove achievement "' . $achievement['title'] . '"'), 1) . "\n";
	$string .= "</div>";
	echo(indent($string, 4) . "\n");
}
?>
			</section>
			<section class="card danger">
				<h2>Reset Database</h2>
				<p>Danger: This will remove all current data. It cannot be undone.</p>
				<form method="GET">
					<input type="hidden" name="reset"/>
					<button type="submit">Reset Database</button>
				</form>
			</section>
		</main>
	</body>
</html>