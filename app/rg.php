<?php

// The maximum number of guesses a player can make when trying to find cardinals.
const CARDINAL_GUESSES = 20;

/**
 * Reads a JSON file, parses its contents, and returns it as an object. This
 * method acquires a read lock on the file, so it is safe to use even if other
 * processes read and write to the same file. If the file does not exist, an
 * empty JSON object is returned.
 */
function safe_read_json_file(string $file): mixed {
	$handle = @fopen($file, 'r');
	if($handle === false)
		return new stdClass();
	try {
		if(!flock($handle, LOCK_SH))
			throw new RuntimeException("The requested file could not be locked for reading.");
		$contents = stream_get_contents($handle);
		flock($handle, LOCK_UN);
	}
	finally {
		fclose($handle);
	}
	if($contents === false || trim($contents) === '')
		return array();
	else
		return json_decode($contents, true, JSON_THROW_ON_ERROR);
}

/**
 * Encodes a JSON object and writes it to a file. This method acquires an
 * exclusive lock on the file, so it is safe to use even if other processes
 * read and write to the same file. If the file does not exist, it is created.
 */
function safe_write_json_file(string $file, mixed $object): void {
	$contents = json_encode($object, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
	$handle = fopen($file, 'c');
	if($handle === false)
		throw new RuntimeException("The requested file could not be opened.");
	try {
		if(!flock($handle, LOCK_EX))
			throw new RuntimeException("The requested file could not be locked for writing.");
		ftruncate($handle, 0);
		rewind($handle);
		if(fwrite($handle, $contents) === false)
			throw new RuntimeException("An error occurred while writing to the requested file.");
		fflush($handle);
		flock($handle, LOCK_UN);
	}
	finally {
		fclose($handle);
	}
}

/**
 * Returns the database entry for a player based on their name, or null if no
 * player with that name exists.
 */
function get_player($name) {
	global $database;
	if($name == null)
		return null;
	else
		return $database[$name] ?? null;
}

/**
 * Returns the database entry for a player based on their name, or throws an
 * exception if no player with that name exists.
 */
function require_player($name) {
	$player = get_player($name);
	if($player == null)
		throw new InvalidArgumentException('Player "' . $name . '" does not exist.');
	else
		return $player;
}

/**
 * Returns the settings entry for a drink based on its name, or null if no drink
 * with that name exists.
 */
function get_drink($name) {
	global $settings;
	foreach($settings['drinks'] as $drink)
		if($drink['name'] == $name)
			return $drink;
	return null;
}

/**
 * Returns the settings entry for a drink based on its name, or throws an
 * exception if no drink with that name exists.
 */
function require_drink($name) {
	$drink = get_drink($name);
	if($drink == null)
		throw new InvalidArgumentException('Drink "' . $name . '" does not exist.');
	else
		return $drink;
}

/**
 * Returns the drinks a player has had that match a given tag.
 */
function get_drinks_by_tag($name, $tag, $unique=false) {
	$player = require_player($name);
	global $database;
	$names = array();
	$result = array();
	foreach($database[$name]['drinks'] as $drink) {
		if(in_array($tag, $drink['tags'])) {
			if($unique && in_array($drink['name'], $names))
				continue;
			$names[] = $drink['name'];
			$result[] = $drink;
		}
	}
	return $result;
}

/**
 * Returns an entry for a hidden cardinal based on one of its clues. If the clue
 * matches the name or one of the alternate clues in the settings, a valid entry
 * is returned. Otherwise, an invalid entry is returned.
 */
function get_cardinal($clue) {
	global $settings;
	foreach($settings['cardinals'] as $cardinal) {
		if($cardinal['name'] == $clue || in_array($clue, $cardinal['clues'])) {
			$result = array();
			$result['name'] = $cardinal['name'];
			$result['valid'] = true;
			return $result;
		}
	}
	$result = array();
	$result['name'] = $clue;
	$result['valid'] = false;
	return $result;
}

/**
 * Returns the number of guesses a player has left for finding hidden cardinals.
 */
function get_remaining_cardinal_guesses($name) {
	$player = require_player($name);
	return max(CARDINAL_GUESSES - count($player['cardinals']), 0);
}

/**
 * Returns the settings entry for an achievement based on its name, or null if
 * no achievement with that name exists.
 */
function get_achievement($name) {
	global $settings;
	foreach($settings['achievements'] as $achievement)
		if($achievement['name'] == $name)
			return $achievement;
	return null;
}

/**
 * Returns the settings entry for an achievement based on its name, or throws an
 * exception if no achievement with that name exists.
 */
function require_achievement($name) {
	$achievement = get_achievement($name);
	if($achievement == null)
		throw new InvalidArgumentException('Achievement "' . $name . '" does not exist.');
	else
		return $achievement;
}

/**
 * Checks whether a given player has a given achievement.
 */
function has_achievement($player_name, $achievement_name) {
	$player = require_player($player_name);
	global $database;
	require_achievement($achievement_name);
	global $settings;
	foreach($player['achievements'] as $achievement)
		if($achievement['name'] == $achievement_name)
			return true;
	return false;
}

/**
 * Returns the score for a player based on their name.
 */
function get_score($name) {
	$score = 0;
	// Drinks
	foreach(require_player($name)['drinks'] as $drink)
		$score += $drink['value'];
	// Cardinals
	foreach(require_player($name)['cardinals'] as $cardinal) {
		if($cardinal['valid'])
			$score += 1;
		else
			$score -= 1;
	}
	// Achievements
	foreach(require_player($name)['achievements'] as $achievement)
		$score += $achievement['value'];
	return $score;
}

/**
 * Wraps a score (which should be an integer) in an HTML span tag whose class is
 * either nice or naughty depending on whether the number is positive or
 * negative.
 */
function score_to_html($number) {
	if($number < 0)
		return '<span class="naughty score">' . $number . ' points</span>';
	else if($number == 1)
		return '<span class="nice score">+1 point</span>';
	else if($number > 1)
		return '<span class="nice score">+' . $number . ' points</span>';
	else
		return '<span class="nice score">' . $number . ' points</span>';
}

/**
 * Returns the URL of a card's background image. Images are kept in the images
 * folder and named after the thing they show (for example, "images/welcome.svg"
 * for an achievement or "images/drink-sage.svg" for a drink). Any of several
 * image types can be used. If there is no image, the fallback is used instead.
 */
function card_image($file_name, $fallback) {
	foreach(['svg', 'png', 'jpg', 'jpeg', 'webp'] as $extension) {
		if(is_file('images/' . $file_name . '.' . $extension))
			return 'images/' . rawurlencode($file_name) . '.' . $extension;
	}
	return 'images/' . $fallback;
}

/**
 * Returns the URL of the background image for an achievement, or the generic
 * "images/unknown.svg" if it has no image.
 */
function achievement_image($name) {
	return card_image($name, 'unknown.svg');
}

/**
 * Returns the URL of the background image for a drink, or the generic
 * "images/drink-unknown.svg" if it has no image. Drink images start with
 * "drink-" so they never mix up with achievement images.
 */
function drink_image($name) {
	return card_image('drink-' . $name, 'drink-unknown.svg');
}

/**
 * Indents every line of some HTML by a number of tab stops, so that HTML made
 * by PHP lines up neatly with the HTML around it.
 */
function indent($html, $tabs) {
	return preg_replace('/^(?=.)/m', str_repeat("\t", $tabs), $html);
}

/**
 * Returns an achievement as an HTML card with its background image. If a
 * player name is given, the card says that player has achieved it.
 * Otherwise, the card shows the achievement's description.
 */
function achievement_to_html($achievement, $player_name = null) {
	$string = '<div class="achievement picture-card ' . $achievement['name'] . '"';
	$string .= ' style="background-image: url(\'' . achievement_image($achievement['name']) . '\');">' . "\n";
	if($player_name != null)
		$string .= "\t" . '<span class="player">' . $player_name . '</span> has achieved' . "\n";
	$string .= "\t" . '<span class="title">' . $achievement['title'] . '</span>' . "\n";
	if($player_name == null && isset($achievement['description']))
		$string .= "\t" . '<span class="description">' . $achievement['description'] . '</span>' . "\n";
	$string .= "\t" . score_to_html($achievement['value']) . "\n";
	$string .= '</div>';
	return $string;
}

/**
 * Returns a drink as an HTML card with its background image. If tags is true,
 * the drink's tags are shown too.
 */
function drink_to_html($drink, $tags = false) {
	$string = '<div class="drink picture-card ' . $drink['name'] . '"';
	$string .= ' style="background-image: url(\'' . drink_image($drink['name']) . '\');">' . "\n";
	$string .= "\t" . '<span class="title">' . $drink['title'] . '</span>' . "\n";
	$string .= "\t" . '<span class="description">' . $drink['description'];
	if($tags)
		$string .= ' <span class="tags">(' . implode(', ', $drink['tags']) . ')</span>';
	$string .= '</span>' . "\n";
	$string .= "\t" . score_to_html($drink['value']) . "\n";
	$string .= '</div>';
	return $string;
}

/**
 * Returns a guessed cardinal location as HTML.
 */
function cardinal_to_html($cardinal) {
	return "<div class=\"cardinal\">\n\t<span class=\"title\">" . $cardinal['name'] . "</span>\n</div>";
}

/**
 * Returns some HTML wrapped in a list item, with the HTML indented one more
 * tab stop than the list item.
 */
function list_item($html) {
	return "<li>\n" . indent($html, 1) . "\n</li>";
}

// This map holds custom conditions for automatic achievements.
$conditions = array();

// Achievement: "Welcome to the party, pal!" (join game)
$conditions['welcome'] = function($name) {
	global $database;
	return count($database[$name]['achievements']) == 0;
};
// Achievement: "Guide my Sleigh Tonight" (2 nice drinks)
$conditions['sleigh'] = function($name) {
	global $database;
	return count(get_drinks_by_tag($name, 'nice')) >= 2;
};
// Achievement: "I Saw Three Sips" (3 unique nice drinks)
$conditions['sips'] = function($name) {
	global $database;
	return count(get_drinks_by_tag($name, 'nice', true)) >= 3;
};
// Achievement: "Silent Nightcap" (2 naughty drinks)
$conditions['nightcap'] = function($name) {
	global $database;
	return count(get_drinks_by_tag($name, 'naughty')) >= 2;
};
// Achievement: "Three Spirits" (3 unique naughty drinks)
$conditions['spirits'] = function($name) {
	global $database;
	return count(get_drinks_by_tag($name, 'naughty', true)) >= 3;
};
// Achievement: "Mug Chuggin" (3 unique hot drinks)
$conditions['mug'] = function($name) {
	global $database;
	return count(get_drinks_by_tag($name, 'hot', true)) >= 3;
};
// Achievement: "Cardinal Directions" (1 correct cardinal)
$conditions['cardinal+1'] = function($name) {
	global $database;
	$correct = array_filter($database[$name]['cardinals'], fn($c) => $c['valid']);
	return count($correct) >= 1;
};
// Achievement: "Three French Hens" (3 correct cardinals)
$conditions['cardinal+3'] = function($name) {
	global $database;
	$correct = array_filter($database[$name]['cardinals'], fn($c) => $c['valid']);
	return count($correct) >= 3;
};
// Achievement: "High Cardinality" (7 correct cardinals)
$conditions['cardinal+7'] = function($name) {
	global $database;
	$correct = array_filter($database[$name]['cardinals'], fn($c) => $c['valid']);
	return count($correct) >= 7;
};
// Achievement: "Cardinal Sins" (3 incorrect cardinals)
$conditions['cardinal-3'] = function($name) {
	global $database;
	$incorrect = array_filter($database[$name]['cardinals'], fn($c) => !$c['valid']);
	return count($incorrect) >= 3;
};

/**
 * Check whether a player meets the requirements for any of the automatic
 * achievements.
 */
function check_achievements($name) {
	$player = require_player($name);
	global $settings;
	global $database;
	global $conditions;
	$message = '';
	foreach($settings['achievements'] as $achievement) {
		$condition = $conditions[$achievement['name']] ?? null;
		if($condition != null && !has_achievement($name, $achievement['name']) && $condition($name)) {
			$achievement['time'] = time();
			$database[$name]['achievements'][] = $achievement;
			$message .= "<p class=\"message\">You earned a new achievement!</p>\n";
			$message .= achievement_to_html($achievement) . "\n";
		}
	}
	if($message == '')
		$message = null;
	return $message;
}

// Read settings file.
$settings = safe_read_json_file('settings.json');

// Read database.
if(is_file('database.json'))
	$database = safe_read_json_file('database.json');
else
	$database = json_decode('{}');

?>