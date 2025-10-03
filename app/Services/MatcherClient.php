<?php
declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

final class MatcherClient
{
    private string $baseUrl;

    public function __construct(string $baseUrl)
    {
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    public function upsertCandidate(array $payload): array
    {
        $r = Http::timeout(10)->post("{$this->baseUrl}/candidates/upsert", $payload);
        if (!$r->successful()) {
            throw new RuntimeException($r->body() ?? 'Matcher upsertCandidate failed');
        }
        return $r->json();
    }

    public function upsertJob(array $payload): array
    {
        $r = Http::timeout(10)->post("{$this->baseUrl}/jobs/upsert", $payload);
        if (!$r->successful()) {
            throw new RuntimeException($r->body() ?? 'Matcher upsertJob failed');
        }
        return $r->json();
    }

    public function recommendCandidates(string $jobId, int $k = 50): array
    {
        $r = Http::timeout(10)->get("{$this->baseUrl}/recommend/candidates/{$jobId}", ['k' => $k]);
        if (!$r->successful()) {
            throw new RuntimeException($r->body() ?? 'Matcher recommendCandidates failed');
        }
        return $r->json();
    }

    public function recommendJobs(string $candId, int $k = 20): array
    {
        $r = Http::timeout(10)->get("{$this->baseUrl}/recommend/jobs/{$candId}", ['k' => $k]);
        if (!$r->successful()) {
            throw new RuntimeException($r->body() ?? 'Matcher recommendJobs failed');
        }
        return $r->json();
    }
}