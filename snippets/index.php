<?php

// The code as it is: no escaping, no KirbyText (scripts and their
// placeholders, e.g. a cookie list, stand where the block stands)
$code = (string) $block->content()->htmlCode()->value();
if (trim($code) === '') return;

// Config
$config   = pwConfig::load('pwhtml');
$settings = $config['content'];

// Section + Grid open
echo pwSnippet::sectionOpen('html', $block, $settings);
echo pwSnippet::gridOpen($block);
?>
<div class="pw-html">
<?= $code ?>
</div>
<?php
// Close
echo pwSnippet::gridClose();
echo pwSnippet::sectionClose();
