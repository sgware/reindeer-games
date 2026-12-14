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
		<script src="scripts/rg.js" defer></script>
	</head>
	<body>
		<header>
			<h1>Settings</h1>
			<p>Modify <tt>settings.json</tt> to change these settings.</p>
		</header>
		<main>
			<section class="card">
			<h2>Drinks</h2>
			<ol class="drinks">
<?php
// List all drinks.
foreach($settings['drinks'] as $drink) {
	$string = "\t\t\t\t<li><div class=\"drink " . $drink['name'] . "\">";
	$string .= '<span class="title">' . $drink['title'] . '</span> ';
	$string .= '<span class="description">' . $drink['description'] . '</span> ';
	$string .= score_to_html($drink['value']);
	$string .= ' <span class="tags">(';
	for($i = 0; $i < count($drink['tags']); $i++) {
		if($i > 0)
			$string .= ', ';
		$string .= '<span class="tag">' . $drink['tags'][$i] .'</span>';
	}
	$string .= ')</span>';
	$string .= "</div></li>\n";
	echo($string);
}
?>
			</ol>
			</section>
			<section class="card green">
			<h2>Cardinals</h2>
			<ol class="cardinals">
<?php
// List all hidden cardinal locations and their clues.
foreach($settings['cardinals'] as $cardinal) {
	$string = "\t\t\t\t<li><div class=\"cardinal\">";
	$string .= '<span class="title">' . $cardinal['name'] . '</span>';
	foreach($cardinal['clues'] as $clue)
		$string .= ' / <span class="clue">' . $clue . '</span>';
	$string .= "</div></li>\n";
	echo($string);
}
?>
			</ol>
			</section>
			<section class="card">
			<h2>Achievements</h2>
			<ol class="achievements">
<?php
// List all achievements.
foreach($settings['achievements'] as $achievement) {
	$string = "\t\t\t\t<li><div class=\"achievement " . $achievement['name'] . "\">";
	$string .= '<span class="title">' . $achievement['title'] . '</span> ';
	$string .= '<span class="description">' . $achievement['description'] . '</span> ';
	$string .= score_to_html($achievement['value']);
	$string .= "</div></li>\n";
	echo($string);
}
?>
			</ol>
			</section>
		</main>
	</body>
</html>