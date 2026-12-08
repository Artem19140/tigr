<?php

namespace App\Modules\ExternalApi;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Dadata
{
    public function __construct(
        protected string | null $token,
        protected string | null $secret,
        protected string | null $url
    ) {
        $this->ensureNotEmpty(
            $this->url,
            $this->token,
            $this->secret
        );
    }

    public function suggest(string $suggestion)
    {
        try {

            $response = $this->executeRequest($suggestion);

            return array_column(
                $response->json('suggestions', []),
                'value'
            );

        } catch (RequestException $e) {

            $logKey = config('dadata.log_key');

            $this->logWithTrottle(
                "$logKey code {$e->response->status()}",
                $e->getMessage()
            );

        } catch (ConnectionException $e) {

            $this->logWithTrottle(
                "Dadata connection failed",
                $e->getMessage()
            );
        } 
        
        return [];
    }

    protected function logWithTrottle(
        string $logKey,
        string $message = ''
    ){
        $minutes = config('dadata.log_trottle_minutes');

        if(Cache::add($logKey, true, $minutes)){
            Log::warning($logKey, [
                'message' => $message
            ]);
        }
    }
    
    protected function ensureNotEmpty(
        ?string $url,
        ?string $token,
        ?string $secret,
    ): void {
        $empty = [];

        if (empty($url)) {
            $empty[] = 'DADATA_URL';
        }

        if (empty($token)) {
            $empty[] = 'DADATA_TOKEN';
        }

        if (empty($secret)) {
            $empty[] = 'DADATA_SECRET';
        }

        if (!empty($empty)) {
            throw new \RuntimeException(
                'Missing Dadata configuration: ' . implode(', ', $empty)
            );
        }
    }

    protected function executeRequest(string $suggestion)
    {
        return Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => "Token $this->token",
                'X-Secret' => $this->secret,
            ])
            ->post("$this->url/suggest/address", [
                'query' => $suggestion,
                'count' => 5,
            ])->throw();
    }
    
}