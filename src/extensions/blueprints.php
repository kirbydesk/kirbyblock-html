<?php

return [
	'blocks/pwhtml' => pwBlueprint::main('pwhtml', fn ($cfg) => [
		'name'            => 'kirbyblock-html.name',
		'icon'            => 'code',
		// no tagline, heading or text: the code is the block
		'noContentHeader' => true,
		'contentFields'   => [
			'htmlLabel' => [
				'type'  => 'pwhtmllabel',
				'label' => 'kirbyblock-html.label',
				'help'  => 'kirbyblock-html.label.help',
			],
			'htmlCode' => [
				'type'       => 'pwhtmlcode',
				'label'      => 'kirbyblock-html.code',
				'help'       => 'kirbyblock-html.code.help',
				'font'       => 'monospace',
				'buttons'    => false,
				'spellcheck' => false,
				'counter'    => false,
				'size'       => 'large',
			],
		],
	]),
];
