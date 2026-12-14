<?php
include('rg.php');
// Get the player's name, if it was given.
$player_name = $_GET['player'] ?? null;
if($player_name != null)
	$player = get_player($player_name);
// If a name was given, but the player does not exist, make a new player.
if($player_name != null && $player == null) {
	$player = array();
	$player['drinks'] = array();
	$player['cardinals'] = array();
	$player['achievements'] = array();
	$database[$player_name] = $player;
}
// The message to be displayed, if any.
$message = '';
// Check if a drink is being claimed.
$drink_name = $_GET['drink'] ?? null;
if($drink_name != null) {
	$drink = require_drink($drink_name);
	$drink['time'] = time();
	$database[$player_name]['drinks'][] = $drink;
	$message .= '<p class="message">You drank <span class="title">' . $drink['title'] . '</span>! ';
	$message .= score_to_html($drink['value']) . "</p>\n";
}
// Check if a cardinal has been found.
$clue = $_GET['clue'] ?? null;
if($clue != null)
	$clue = strtolower(trim(preg_replace('/\s+/', ' ', $clue)));
if($clue != null) {
	$result = get_cardinal($clue);
	foreach($player['cardinals'] as $cardinal) {
		if($cardinal['name'] == $result['name']) {
			if($result['valid'])
				$message .= "<p class=\"message\">You already found that cardinal!</p>\n";
			else
				$message .= "<p class=\"message\">You already guessed that!</p>\n";
		}
	}
	if($message == '' && get_remaining_cardinal_guesses($player_name) <= 0)
		$message .= "<p class=\"message\">Sorry, but you have used all your guesses!</p>\n";
	if($message == '') {
		$database[$player_name]['cardinals'][] = $result;
		if($result['valid']) {
			$message = '<p class="message">You found the cardinal ';
			$message .= '<span class="title">' . $result['name'] . '</span>. ';
			$message .= "<span class=\"nice score\">+1 point</span></p>\n";
		}
		else
			$message = "<p class=\"message\">Sorry! There is no cardinal there! <span class=\"naughty score\">-1 point</span></p>\n";
	}
}
// Check for automatic achievements.
if($player_name != null)
	$message .= check_achievements($player_name);
// Save the database.
if($message != '')
	safe_write_json_file('database.json', $database);
?><!DOCTYPE html>
<html lang="en">
	<head>
		<title>Reindeer Games</title>
		<meta charset="UTF-8"/>
		<meta name="viewport" content="width=device-width, initial-scale=1"/>
		<link rel="icon" type="image/png" href="images/favicon.png"/>
		<link rel="stylesheet" href="styles/rg.css"/>
		<script src="scripts/rg.js" defer></script>
	</head>
	<body class="player-page">
<?php if($player_name == null) { ?>
		<!-- Sign Up Form -->
		<header>
			<h1>Welcome to Reindeer Games!</h1>
		</header>
		<main>
			<p>Type your name below to join the party! Earn nice points and naughty points by having drinks, finding hidden cardinals, and earning achievements.</p>
			<form action="index.php" method="GET">
				<label for="name_text">Name:</label>
				<input type="text" id="name_text" name="player" required/>
				<button type="submit">Join</button>
			</form>
		</main>
<?php } else { ?>
		<!-- Player Page -->
		<header>
			<h1>Welcome <?php echo($player_name); ?>!</h1>
<?php
// Print messages, if any.
if($message != '') {
	echo("\t\t\t<div class=\"messages\">\n");
	$message = str_replace("\n", "\n\t\t\t\t", trim($message));
	echo("\t\t\t\t" . $message. "\n");
	echo("\t\t\t\t<form action=\"index.php\">\n");
	echo("\t\t\t\t\t<input type=\"hidden\" name=\"player\" value=\"" . $player_name . "\"/>\n");
	echo("\t\t\t\t\t<button type=\"submit\">Dismiss</button>\n");
	echo("\t\t\t\t</form>\n");
	echo("\t\t\t</div>\n");
}
?>
		</header>
		<main>
			<section class="card">
			<h3>Have a Drink</h3>
			<p>Claim each drink you have for points! Alcoholic drinks give you naughty points, and non-alcoholic drinks give you nice points. This game uses the honor system, so remember: he knows if you've been bad or good!</p>
			<form method="GET">
				<input type="hidden" name="player" value="<?php echo($player_name); ?>"/>
				<select id="drink_select" name="drink" required>
<?php
// List all drinks by title.
foreach($settings['drinks'] as $drink)
	echo("\t\t\t\t\t<option value=\"" . $drink['name'] . "\">" . $drink['title'] . "</option>\n");
?>
				</select>
				<button type="submit">Claim Drink</button>
			</form>
			</section>
			<section class="card green">
			<h3>Find Hidden Cardinals</h3>
			<p>There are tiny cardinals hidden in the rooms where the party is happening! If you find one, type the location below. A location is always a preposition like "in" or "on" followed by one or two words. For example, "above front door" would be a valid guess. Each correct guess gives you a nice point, but each wrong guess gives you a naughty point.</p>
			<form method="GET">
				<input type="hidden" name="player" value="<?php echo($player_name); ?>"/>
				<label for="cardinal_text">Location:</label>
				<input type="text" id="cardinal_text" name="clue" required/>
				<button type="submit">Submit Clue</button>
			</form>
			<p class="hint">You have <?php echo(get_remaining_cardinal_guesses($player_name)); ?> guesses left.</p>
			</section>
		</main>
		<footer>
			<section class="card score-banner">
			<h2>Your Score: <?php echo(score_to_html(get_score($player_name))); ?></h2>
			</section>
			<section class="card">
			<h3>Your Drinks</h3>
			<ol class="drinks">
<?php
// List all drinks in reverse order.
$drinks = array_reverse($database[$player_name]['drinks']);
foreach($drinks as $drink)
	echo("\t\t\t\t<li><div class=\"drink " . $drink['name'] . "\"><span class=\"title\">" . $drink['title'] . "</span> " . score_to_html($drink['value']) . "</div></li>\n");
?>
			</ol>
			</section>
			<section class="card green">
			<h3>Cardinals</h3>
			<p class="subheading">Cardinals found:</p>
			<ol class="valid cardinals">
<?php
// List all valid cardinals in reverse order.
$cardinals = array_reverse($database[$player_name]['cardinals']);
foreach($cardinals as $cardinal)
	if($cardinal['valid'])
		echo("\t\t\t\t<li><div class=\"cardinal\"><span class=\"title\">" . $cardinal['name'] . "</span></div></li>\n");
?>
			</ol>
			<p class="subheading">Wrong guesses:</p>
			<ol class="invalid cardinals">
<?php
// List all invalid cardinals in reverse order.
$cardinals = array_reverse($database[$player_name]['cardinals']);
foreach($cardinals as $cardinal)
	if(!$cardinal['valid'])
		echo("\t\t\t\t<li><div class=\"cardinal\"><span class=\"title\">" . $cardinal['name'] . "</span></div></li>\n");
?>
			</ol>
			</section>
			<section class="card">
			<h3>Your Achievements</h3>
			<ol class="achievements">
<?php
// List all achievements in reverse order.
$achievements = array_reverse($database[$player_name]['achievements']);
foreach($achievements as $achievement)
	echo("\t\t\t\t<li><div class=\"achievement " . $achievement['name'] . "\"><span class=\"title\">" . $achievement['title'] . "</span> <span class=\"description\">" . $achievement['description'] . "</span> " . score_to_html($achievement['value']) . "</div></li>\n");
?>
			</ol>
			</section>
		</footer>
<?php } ?>
	</body>
</html>