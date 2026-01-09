<?php

use Illuminate\Support\Facades\Route;
use Symfony\Component\Finder\Finder;

Route::get('/assets/javascripts/localization.bundle.js', function () {
    // Get the current locale
    $current = app()->getLocale();

    // Check if the cache already exists
    $strings = cache()->get("{$current}.lang.js");

    // If the cache doesn't exist, generate and store it
    if (! $strings) {
        // Find the language files for the current locale
        $finder = (new Finder)->files()->in(resource_path("languages/{$current}"))->name('*.php'); // Locate language files for the current locale

        // Initialize an array to hold the language strings
        $strings = [];

        foreach ($finder as $file) {
            // Extract the file name without the '.php' extension
            $name = $file->getBasename('.php');

            // Add the file content to the $strings array
            $strings[$name] = require $file->getRealPath();
        }

        // Cache the language strings array
        cache()->forever("{$current}.lang.js", $strings);
    }

    // Create a JavaScript variable with the JSON-encoded language strings
    return response('window.i18n = ' . json_encode($strings) . ';')
        // Set the response type to 'text/javascript'
        ->header('Content-Type', 'text/javascript');
});
