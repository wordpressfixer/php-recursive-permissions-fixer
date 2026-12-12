<?php
function fix_permissions($path) {
if (is_dir($path)) {
chmod($path, 0755);
$files = scandir($path);
foreach ($files as $file) {
if ($file != '.' && $file != '..') {
fix_permissions($path . '/' . $file);
}
}
} else {
chmod($path, 0644);
}
}

$root = __DIR__; // current directory
fix_permissions($root);

echo "Permissions fixed successfully.";
?>