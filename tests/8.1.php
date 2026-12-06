<?php
echo strftime('%Y');

$clean = filter_var($input, FILTER_SANITIZE_STRING);

ini_set('auto_detect_line_endings', '1');

// Not deprecated: array pointer functions on arrays
$array = [1, 2, 3];
reset($array);
echo current($array), key($array), next($array), end($array);
