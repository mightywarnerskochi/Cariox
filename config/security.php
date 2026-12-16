<?php

$list = fn (?string $value) => array_values(array_filter(array_map('trim', explode(',', (string) $value))));

return [

    /*
    |--------------------------------------------------------------------------
    | Application firewall
    |--------------------------------------------------------------------------
    |
    | Runs before every request. Blocks known scanners and exploit probes,
    | limits request rates per IP, and temporarily bans IPs that keep
    | misbehaving. Blocks are logged to storage/logs/security-*.log.
    |
    | Manage bans with:  php artisan firewall:bans
    |                    php artisan firewall:unban 1.2.3.4
    |
    */

    'firewall' => [
        'enabled' => env('FIREWALL_ENABLED', true),

        // Never blocked or rate limited (e.g. your office IP). Comma-separated.
        'whitelist' => $list(env('FIREWALL_WHITELIST')),

        // Always blocked. Comma-separated.
        'blacklist' => $list(env('FIREWALL_BLACKLIST')),

        // Set when the site sits behind a proxy/CDN such as Cloudflare, so the
        // real visitor IP is used: '*' or comma-separated proxy IPs/ranges.
        // Leave empty when visitors connect directly to the server.
        'trusted_proxies' => env('TRUSTED_PROXIES'),

        // Cache store holding strike counts and bans (file keeps working if the DB is down).
        'cache_store' => env('FIREWALL_CACHE_STORE', 'file'),

        // Dynamic page requests per IP per minute (static files are served by Apache and not counted).
        'requests_per_minute' => (int) env('FIREWALL_REQUESTS_PER_MINUTE', 240),

        // Strikes within the window that get an IP banned, and for how long.
        'strikes_to_ban' => (int) env('FIREWALL_STRIKES_TO_BAN', 5),
        'strike_window_minutes' => 10,
        'ban_minutes' => (int) env('FIREWALL_BAN_MINUTES', 1440),

        // Paths only vulnerability scanners ask for: answered with a bare 404 and a strike.
        'blocked_paths' => [
            '#(^|/)\.(env|git|svn|hg|htaccess|htpasswd|ds_store|aws|ssh|vscode|idea|docker)#i',
            '#(^|/)(wp-admin|wp-login|wp-content|wp-includes|wp-json|wp-config|xmlrpc\.php|wordpress|wlwmanifest)#i',
            '#(^|/)(phpmyadmin|pma|myadmin|mysqladmin|adminer|cgi-bin|server-status|server-info|actuator|solr|jenkins|boaform|hnap1|owa/|autodiscover)#i',
            '#(^|/)(vendor/phpunit|eval-stdin|_ignition|telescope|\.well-known/.+\.php)#i',
            '#(^|/)(etc/passwd|proc/self|win\.ini|boot\.ini)#i',
        ],

        // File types this site never serves from Laravel: counted as a strike,
        // but still passed on so old-URL redirects and the normal 404 page work.
        'suspicious_paths' => [
            '#\.(php\d?|phtml|phar|asp|aspx|jsp|cgi|pl|sql|bak|old|orig|swp|tar|gz|tgz|7z|rar|ini|log|sh|yml|yaml|env)$#i',
        ],

        // Attack payloads in the URL or query string (POST bodies are not scanned,
        // so admin content editing is never affected). Answered with 403 and a strike.
        'attack_patterns' => [
            '/union(\s|\+|\/\*.*?\*\/)+(all(\s|\+)+)?select/i',
            '/select.+from.+information_schema/i',
            '/\b(sleep|benchmark|pg_sleep|waitfor\s+delay)\s*\(\s*\d/i',
            '/<\s*\/?\s*(script|iframe|svg|object|embed)\b/i',
            '/javascript\s*:/i',
            '/\bon(error|load|mouseover|focus|click)\s*=/i',
            '/\.\.(\/|\\\\)/',
            '/(etc\/passwd|proc\/self\/environ|c:\\\\windows)/i',
            '/\b(base64_decode|shell_exec|passthru|proc_open|phpinfo|call_user_func)\s*\(/i',
            '/\$\{\s*(jndi|env|sys)\s*:/i',
            '/<\?php/i',
        ],

        // Attack tools: banned on sight.
        'bad_user_agents' => [
            'sqlmap', 'nikto', 'nmap', 'masscan', 'acunetix', 'netsparker', 'wpscan', 'dirbuster',
            'gobuster', 'feroxbuster', 'ffuf', 'nuclei', 'zgrab', 'havij', 'w3af', 'jorgee',
            'commix', 'whatweb', 'openvas', 'nessus', 'arachni', 'skipfish', 'xsstrike',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Enquiry spam protection
    |--------------------------------------------------------------------------
    |
    | Applied to the public contact, enquiry, brochure and newsletter forms,
    | on top of reCAPTCHA. Spam is dropped quietly (the bot is shown the
    | normal thank-you page) and logged to the security log.
    |
    */

    'spam' => [
        // Submissions per IP before the forms are rate limited.
        'per_minute' => (int) env('SPAM_FORMS_PER_MINUTE', 5),
        'per_day' => (int) env('SPAM_FORMS_PER_DAY', 30),

        // A person needs at least this long to fill a form in.
        'min_seconds' => 3,

        // More links than this in the message is treated as spam.
        'max_links' => 2,

        // Words and phrases typical of enquiry spam (matched case-insensitively).
        'blocked_words' => [
            'viagra', 'cialis', 'casino', 'porn', 'xxx', 'escort', 'crypto investment', 'bitcoin investment',
            'forex signal', 'payday loan', 'seo services', 'rank your website', 'first page of google',
            'backlinks', 'guest post', 'web traffic', 'increase your traffic', 'buy followers',
            'cheap followers', 'whatsapp marketing', 'email list', 'lead list', 'mail-order',
            'telegram @', 't.me/',
        ],
    ],

];
