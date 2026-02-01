<?php
// Script to copy components/*.html -> components/*.php with a small PHP header
$dir = __DIR__ . '/../components';
$files = glob($dir . '/*.html');
foreach ($files as $file) {
    $basename = basename($file, '.html');
    $newfile = $dir . '/' . $basename . '.php';
    if (file_exists($newfile)) {
        echo "Skipping existing: $newfile\n";
        continue;
    }
    $content = file_get_contents($file);
    $phpHeader = "<?php /* Converted copy of $basename.html - safe copy for GitHub linguist */ ?>\n";
    file_put_contents($newfile, $phpHeader . $content);
    echo "Created: $newfile\n";
}
echo "Done.\n";
