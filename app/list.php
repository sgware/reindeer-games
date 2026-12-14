<?php
include('rg.php');
// Map all players to their score.
$list = array();
foreach($database as $player_name => $player)
	$list[$player_name] = get_score($player_name);
arsort($list);
// If this is the naughty list, reverse the list.
if(isset($_GET['naughty'])) {
	$type = 'Naughty';
	$list = array_reverse($list);
	$list = array_filter($list, fn($value) => $value < 0);
}
// Otherwise, assume this is the nice list.
else {
	$type = 'Nice';
	$list = array_filter($list, fn($value) => $value >= 0);
}
?><!DOCTYPE html>
<html lang="en">
	<head>
		<title><?php echo($type); ?> List</title>
		<meta charset="UTF-8"/>
		<meta name="viewport" content="width=device-width, initial-scale=1"/>
		<link rel="icon" type="image/png" href="images/favicon.png"/>
		<link rel="stylesheet" href="styles/rg.css"/>
		<script src="scripts/rg.js" defer></script>
	</head>
	<body class="display <?php echo(strtolower($type)); ?>-list">
		<header>
			<h1><?php echo($type); ?> List</h1>
		</header>
		<main>
			<ol class="players">
<?php
// List all players.
foreach($list as $player_name => $score) {
	$string = "\t\t\t\t<li><div class=\"player\">";
	$string .= '<span class="title">' . $player_name . '</span> ';
	$string .= score_to_html($score);
	$string .= "</div></li>\n";
	echo($string);
}
?>
			</ol>
		</main>
	</body>
</html>