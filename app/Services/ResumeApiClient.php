<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ResumeApiClient
{
    public function __construct(
        private string $base = '',
        private ?string $secret = null
    ) {
        $this->base = rtrim(config('app.ai_base_url'), '/');
        $this->secret = config('app.ai_shared_key');
    }

    public function generateResume(array $payload): array
    {
        $headers = ['Accept' => 'application/pdf'];
        if ($this->secret) {
            $headers['X-Internal-Key'] = $this->secret; // match FastAPI if you enforce it
        }

        $resp = Http::timeout(40)
            ->withHeaders($headers)
            ->asJson()
            ->post($this->base.'/generate_resume', $payload);

        return [
            'ok'     => $resp->ok(),
            'status' => $resp->status(),
            'body'   => $resp->body(),
            'error'  => $resp->ok() ? null : $resp->body(),
        ];
    }

    public function health(): bool
    {
        $resp = Http::timeout(5)->get($this->base.'/health');
        return $resp->ok() && ($resp->json('ok') === true);
    }
}