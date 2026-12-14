<?php
include('rg.php');
// Separate drinks into nice and naughty.
$nice = array();
$naughty = array();
foreach($settings['drinks'] as $drink) {
	if($drink['value'] < 0)
		$naughty[] = $drink;
	else
		$nice[] = $drink;
}
?><!DOCTYPE html>
<html lang="en">
	<head>
		<title>Drink Menu</title>
		<meta charset="UTF-8"/>
		<meta name="viewport" content="width=device-width, initial-scale=1"/>
		<link rel="icon" type="image/png" href="images/favicon.png"/>
		<link rel="stylesheet" href="styles/rg.css"/>
		<link rel="stylesheet" href="styles/display.css"/>
		<script src="scripts/scroll.js" defer></script>
	</head>
	<body class="display">
		<header>
			<h1>Drink Menu</h1>
		</header>
		<main class="columns">
			<section class="card green">
				<h2>Nice Drinks</h2>
				<ol class="nice drinks cards">
<?php
// List all nice drinks.
foreach($nice as $drink)
	echo(indent(list_item(drink_to_html($drink)), 5) . "\n");
?>
				</ol>
			</section>
			<section class="card">
				<h2>Naughty Drinks</h2>
				<ol class="naughty drinks cards">
<?php
// List all naughty drinks.
foreach($naughty as $drink)
	echo(indent(list_item(drink_to_html($drink)), 5) . "\n");
?>
				</ol>
			</section>
		</main>
	</body>
</html>