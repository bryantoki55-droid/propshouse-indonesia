<?php

/**
 * Vercel serverless entry point for the Propshouse Laravel application.
 *
 * Vercel's PHP runtime executes this file for every dynamic request. Laravel
 * runs with a read-only filesystem there: sessions live in encrypted cookies,
 * cache uses the array store and logs go to stderr. Compiled Blade views are
 * the only thing that needs a writable directory, so point them at /tmp.
 */

$viewCache = getenv('VIEW_COMPILED_PATH') ?: '/tmp/views';

if (! is_dir($viewCache)) {
    @mkdir($viewCache, 0775, true);
}

require __DIR__.'/../public/index.php';
