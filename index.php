<?php
// Simple solution: include the public site directly
$projectRoot = __DIR__;

// Set the include path to include the project root
set_include_path(get_include_path() . PATH_SEPARATOR . $projectRoot);

// Include the public site
include 'public/index.php';
?>
