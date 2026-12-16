<?php

namespace App\Support;

use Illuminate\Support\Facades\URL;

/**
 * Builds public links (sitemap.xml, llms.txt, robots.txt) on the live domain,
 * whichever machine or URL the generator happens to run on.
 */
class CanonicalUrl
{
    public static function root(): string
    {
        return rtrim((string) config('app.canonical_url'), '/');
    }

    /**
     * Run $callback with route()/url() pointing at the canonical domain, then restore.
     */
    public static function using(callable $callback): mixed
    {
        $root = self::root();
        if ($root === '') {
            return $callback();
        }

        URL::forceRootUrl($root);
        URL::forceScheme(parse_url($root, PHP_URL_SCHEME) ?: 'https');

        try {
            return $callback();
        } finally {
            URL::forceRootUrl(null);
            URL::forceScheme(null);
        }
    }
}
