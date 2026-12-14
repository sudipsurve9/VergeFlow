<?php

if (! function_exists('product_image_url')) {
    function product_image_url(?object $product): string
    {
        if (! $product) {
            return asset('images/products/placeholder.svg');
        }

        $candidates = array_filter([
            $product->image ?? null,
            isset($product->slug) ? $product->slug.'.svg' : null,
            isset($product->slug) ? $product->slug.'.jpg' : null,
            isset($product->slug) ? $product->slug.'.png' : null,
        ]);

        foreach ($candidates as $file) {
            $file = ltrim((string) $file, '/');
            $basename = basename($file);

            foreach ([
                public_path('storage/products/'.$basename),
                public_path('images/products/'.$basename),
                storage_path('app/public/products/'.$basename),
            ] as $path) {
                if (is_file($path)) {
                    if (str_contains($path, DIRECTORY_SEPARATOR.'images'.DIRECTORY_SEPARATOR.'products'.DIRECTORY_SEPARATOR)) {
                        return asset('images/products/'.$basename);
                    }

                    return asset('storage/products/'.$basename);
                }
            }
        }

        return asset('images/products/placeholder.svg');
    }
}

if (! function_exists('category_image_url')) {
    function category_image_url(?object $category): ?string
    {
        if (! $category) {
            return null;
        }

        $candidates = array_filter([
            $category->image ?? null,
            isset($category->slug) ? $category->slug.'.svg' : null,
            isset($category->slug) ? $category->slug.'.jpg' : null,
            isset($category->slug) ? $category->slug.'.png' : null,
        ]);

        foreach ($candidates as $file) {
            $file = ltrim((string) $file, '/');
            $basename = basename($file);

            foreach ([
                public_path('storage/'.$file),
                public_path('storage/categories/'.$basename),
                public_path('images/categories/'.$basename),
            ] as $path) {
                if (is_file($path)) {
                    if (str_contains($path, DIRECTORY_SEPARATOR.'images'.DIRECTORY_SEPARATOR.'categories'.DIRECTORY_SEPARATOR)) {
                        return asset('images/categories/'.$basename);
                    }

                    return asset('storage/'.(str_contains($file, '/') ? $file : 'categories/'.$basename));
                }
            }
        }

        return null;
    }
}
