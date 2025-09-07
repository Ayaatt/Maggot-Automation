<?php
$dir = __DIR__;
$files = scandir($dir);

echo "<h1>Daftar Project</h1><ul>";
foreach ($files as $file) {
    if ($file !== '.' && $file !== '..' && is_dir($file)) {
        echo "<li><a href='/$file'>$file</a></li>";
    }
}
echo "</ul>";
?>