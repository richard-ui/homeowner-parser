<?php

require_once 'HomeownerParser.php';

// Adjust the CSV filename if needed
$parser = new HomeownerParser(__DIR__ . '/examples.csv');

$people = $parser->parse();

// Output JSON
echo $parser->toJson();
