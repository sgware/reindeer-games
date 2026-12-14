<?php
include('rg.php');
?><!DOCTYPE html>
<html lang="en">
	<head>
		<title>Settings</title>
		<meta charset="UTF-8"/>
		<meta name="viewport" content="width=device-width, initial-scale=1"/>
		<link rel="icon" type="image/png" href="images/favicon.png"/>
		<link rel="stylesheet" href="styles/rg.css"/>
	</head>
	<body>
		<header>
			<h1>Settings</h1>
			<p>Modify <tt>settings.json</tt> to change these settings.</p>
		</header>
		<main>
			<section class="card">
				<h2>Drinks</h2>
				<ol class="drinks cards">
<?php
// List all drinks as cards.
foreach($settings['drinks'] as $drink)
	echo(indent(list_item(drink_to_html($drink, true)), 5) . "\n");
?>
				</ol>
			</section>
			<section class="card green">
				<h2>Cardinals</h2>
				<ol class="cardinals">
<?php
// List all hidden cardinal locations and their clues.
foreach($settings['cardinals'] as $cardinal) {
	$string = "<div class=\"cardinal\">\n";
	$string .= "\t" . '<span class="title">' . $cardinal['name'] . '</span>';
	foreach($cardinal['clues'] as $clue)
		$string .= ' / <span class="clue">' . $clue . '</span>';
	$string .= "\n</div>";
	echo(indent(list_item($string), 5) . "\n");
}
?>
				</ol>
			</section>
			<section class="card">
				<h2>Achievements</h2>
				<ol class="achievements cards">
<?php
// List all achievements as cards.
foreach($settings['achievements'] as $achievement)
	echo(indent(list_item(achievement_to_html($achievement)), 5) . "\n");
?>
				</ol>
			</section>
		</main>
	</body>
</html>