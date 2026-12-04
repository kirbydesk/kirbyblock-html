<?php

// The block's fields as types of their own: the Content Wizard and the
// Translate Wizard leave unknown types alone – the AI writes no code into
// the block, a translation does not touch it. Kirby 6 only knows fields as
// classes (src/classes/fields.php), Kirby 5 as arrays.
if (version_compare(Kirby::version(), '6', '>=')) {
	require_once __DIR__ . '/../classes/fields.php';
	return [
		'pwhtmlcode'  => PwhtmlcodeField::class,
		'pwhtmllabel' => PwhtmllabelField::class,
	];
}

return [
	'pwhtmlcode'  => ['extends' => 'textarea'],
	'pwhtmllabel' => ['extends' => 'text'],
];
