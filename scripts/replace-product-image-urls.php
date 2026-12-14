<?php

$root = dirname(__DIR__).'/resources/views';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$count = 0;

foreach ($iterator as $file) {
    if (! $file->isFile() || $file->getExtension() !== 'php') {
        continue;
    }
    $path = $file->getPathname();
    $contents = file_get_contents($path);
    $updated = str_replace(
        "asset('storage/products/' . \$product->image)",
        '$product->image_url',
        $contents
    );
    $updated = str_replace(
        "asset('storage/products/'.\$product->image)",
        '$product->image_url',
        $updated
    );
    if ($updated !== $contents) {
        file_put_contents($path, $updated);
        echo "Updated {$path}\n";
        $count++;
    }
}

echo "Files updated: {$count}\n";
