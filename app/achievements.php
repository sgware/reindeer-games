<?php
include('rg.php');
// List achievements for all players from most recent to least recent.
$achievements = array();
foreach($database as $player_name => $player) {
	foreach($player['achievements'] as $achievement) {
		$entry = array();
		$entry['player'] = $player_name;
		$entry['title'] = $achievement['title'];
		$entry['time'] = $achievement['time'];
		$achievements[] = $entry;
	}
}
usort($achievements, fn($a1, $a2) => $a2['time'] <=> $a1['time']);
?><!DOCTYPE html>
<html lang="en">
	<head>
		<title>Achievements</title>
		<meta charset="UTF-8"/>
		<meta name="viewport" content="width=device-width, initial-scale=1"/>
		<link rel="icon" type="image/png" href="images/favicon.png"/>
		<link rel="stylesheet" href="styles/rg.css"/>
		<script src="scripts/rg.js" defer></script>
	</head>
	<body class="display">
		<header>
			<h1>Achievements</h1>
		</header>
		<main>
			<ol class="achievements">
<?php
foreach($achievements as $achievement) {
	$string = "\t\t\t\t<li><div class=\"achievement\">";
	$string .= '<span class="player">' . $achievement['player'] . '</span> has achieved ';
	$string .= '<span class="title">' . $achievement['title'] . '</span>';
	$string .= "</div></li>\n";
	echo($string);
}
?>
			</ol>
		</main>
	</body>
</html>