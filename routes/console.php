<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('sitemap:generate', function (\App\Services\SitemapGenerator $generator) {
    $count = $generator->generate();
    $this->info("Sitemap generated with {$count} URLs at public/sitemap.xml");
})->purpose('Generate public/sitemap.xml from the active website content');

Artisan::command('llms:generate', function (\App\Services\LlmsTxtGenerator $generator) {
    $count = $generator->generate();
    $this->info("llms.txt generated with {$count} links at public/llms.txt");
})->purpose('Generate public/llms.txt from the active website content');

Artisan::command('firewall:bans', function (\App\Services\Firewall $firewall) {
    $bans = $firewall->bans();
    if ($bans === []) {
        $this->info('No IPs are currently banned.');
        return;
    }
    $this->table(['IP', 'Banned until', 'Reason'], collect($bans)->map(
        fn ($ban, $ip) => [$ip, \Illuminate\Support\Carbon::parse($ban['until'])->toDayDateTimeString(), $ban['reason']]
    )->values()->all());
})->purpose('List IPs currently banned by the firewall');

Artisan::command('firewall:unban {ip}', function (\App\Services\Firewall $firewall, string $ip) {
    $firewall->unban($ip)
        ? $this->info("{$ip} has been unbanned.")
        : $this->warn("{$ip} was not banned (any strikes against it were cleared).");
})->purpose('Remove a firewall ban from an IP address');

Artisan::command('firewall:ban {ip} {--minutes=1440}', function (\App\Services\Firewall $firewall, string $ip) {
    $firewall->ban($ip, 'banned manually', (int) $this->option('minutes'));
    $this->info("{$ip} banned for {$this->option('minutes')} minutes.");
})->purpose('Ban an IP address');
