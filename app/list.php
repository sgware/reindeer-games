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
		<link rel="stylesheet" href="styles/display.css"/>
		<link rel="stylesheet" href="styles/list.css"/>
	</head>
	<body class="display <?php echo(strtolower($type)); ?>-list">
		<header>
			<img class="mascot" src="images/list-<?php echo(strtolower($type)); ?>.svg" alt=""/>
			<h1><?php echo($type); ?> List</h1>
		</header>
		<main class="scroll">
			<ol class="players">
<?php
// List all players.
foreach($list as $player_name => $score) {
	$string = "<div class=\"player\">\n";
	$string .= "\t" . '<span class="title">' . $player_name . "</span>\n";
	$string .= "\t" . score_to_html($score) . "\n";
	$string .= "</div>";
	echo(indent(list_item($string), 4) . "\n");
}
?>
			</ol>
		</main>
	</body>
</html>