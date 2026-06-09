<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class LinkSecurityService
{
    protected array $blockedKeywords = [
        'porn', 'xxx', 'sex', 'adult', 'nsfw',
        'malware', 'virus', 'trojan', 'ransomware', 'exploit',
        'phishing', 'hack', 'crack', 'warez', 'illegal',
        'drugs', 'casino', 'gambling',
    ];

    protected array $blockedDomains = [];

    public function check(string $url): array
    {
        $issues = [];

        $url = trim($url);
        if (!str_starts_with($url, 'http://') && !str_starts_with($url, 'https://')) {
            $url = 'https://' . $url;
        }

        $parsed = parse_url($url);
        $host = $parsed['host'] ?? '';

        $hostLower = strtolower($host);
        foreach ($this->blockedKeywords as $keyword) {
            if (str_contains($hostLower, $keyword)) {
                $issues[] = "Domain contains blocked keyword: {$keyword}";
            }
        }

        $fullLower = strtolower($url);
        foreach ($this->blockedKeywords as $keyword) {
            if (str_contains($fullLower, $keyword)) {
                $issues[] = "URL contains blocked keyword: {$keyword}";
            }
        }

        try {
            $response = Http::timeout(5)
                ->withOptions(['allow_redirects' => false])
                ->get($url);

            $statusCode = $response->status();
            if ($statusCode >= 300 && $statusCode < 400) {
                $location = $response->header('Location');
                if ($location) {
                    $issues[] = "URL redirects to another location: {$location}";
                    $redirectCheck = $this->checkRedirectChain($url, 3);
                    if ($redirectCheck['is_redirecting']) {
                        $issues[] = "Final redirect destination: {$redirectCheck['final_url']}";
                    }
                }
            }
        } catch (\Exception $e) {
            $issues[] = "Could not verify URL: " . $e->getMessage();
        }

        return [
            'safe' => empty($issues),
            'issues' => $issues,
        ];
    }

    protected function checkRedirectChain(string $url, int $maxFollows = 3): array
    {
        $followed = 0;
        $currentUrl = $url;

        while ($followed < $maxFollows) {
            try {
                $response = Http::timeout(3)
                    ->withOptions(['allow_redirects' => false])
                    ->get($currentUrl);

                if ($response->status() >= 300 && $response->status() < 400) {
                    $location = $response->header('Location');
                    if ($location) {
                        $currentUrl = $location;
                        $followed++;
                        continue;
                    }
                }
                break;
            } catch (\Exception $e) {
                break;
            }
        }

        return [
            'is_redirecting' => $followed > 0,
            'hops' => $followed,
            'final_url' => $currentUrl,
        ];
    }
}
