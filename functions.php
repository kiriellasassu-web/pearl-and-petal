<?php
// utility functions for Pearl & Petal

/**
 * Return appropriate image path for a product.
 * If the product record contains an `image` filename and the file exists
 * in the assets folder, that path is returned.
 * Otherwise, the function selects a pseudo‑random image from assets
 * (excluding "iconn.png" which is reserved for the favicon) so that
 * every product still shows a picture even if the database isn't populated.
 *
 * @param array $product
 * @return string
 */
function getProductImage(array $product): string {
    $assetsDir = __DIR__ . DIRECTORY_SEPARATOR . 'assets';

    if (!empty($product['image'])) {
        $path = $assetsDir . DIRECTORY_SEPARATOR . $product['image'];
        if (file_exists($path)) {
            return 'assets/' . $product['image'];
        }
    }

    // gather all image files in assets (jpg, png, gif, webp)
    $glob = glob($assetsDir . DIRECTORY_SEPARATOR . '*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);
    // filter out the favicon
    $files = array_filter($glob, function($f) {
        return basename($f) !== 'iconn.png';
    });

    if (!empty($files)) {
        // stable selection based on product id if available
        $count = count($files);
        $index = 0;
        if (isset($product['id']) && $count > 0) {
            $index = intval($product['id']) % $count;
        }
        return str_replace(
            '\\', '/', // windows path fix
            substr($files[$index], strlen(__DIR__) + 1)
        );
    }

    // fallback
    return 'assets/iconn.png';
}
