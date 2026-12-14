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
// A function to print a drink as HTML.
function drink_to_html($drink) {
	$string = '<li><div class="drink ' . $drink['name'] . '">';
	$string .= '<span class="title">' . $drink['title'] . '</span>';
	$string .= ' <span class="description">' . $drink['description'] . '</span>';
	$string .= ' ' . score_to_html($drink['value']);
	$string .= '</div></li>';
	return $string;
}
?><!DOCTYPE html>
<html lang="en">
	<head>
		<title>Drink Menu</title>
		<meta charset="UTF-8"/>
		<meta name="viewport" content="width=device-width, initial-scale=1"/>
		<link rel="icon" type="image/png" href="images/favicon.png"/>
		<link rel="stylesheet" href="styles/rg.css"/>
		<script src="scripts/rg.js" defer></script>
	</head>
	<body class="display">
		<header>
			<h1>Drink Menu</h1>
		</header>
		<main class="columns">
			<section class="card green">
			<h2>Nice Drinks</h2>
			<ol class="nice drinks">
<?php
// List all nice drinks.
foreach($nice as $drink)
	echo("\t\t\t\t" . drink_to_html($drink) . "\n");
?>
			</ol>
			</section>
			<section class="card">
			<h2>Naughty Drinks</h2>
			<ol class="naughty drinks">
<?php
// List all naughty drinks.
foreach($naughty as $drink)
	echo("\t\t\t\t" . drink_to_html($drink) . "\n");
?>
			</ol>
			</section>
		</main>
	</body>
</html>